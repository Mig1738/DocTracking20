<?php

namespace App\Controllers;

use App\Models\DocumentTypeModel;
use CodeIgniter\Controller;

class DocumentTypes extends Controller
{
    protected $documentTypeModel;
    protected $session;

    public function __construct()
    {
        $this->documentTypeModel = new DocumentTypeModel();
        $this->session = \Config\Services::session();
    }

    /**
     * Display the document types management page
     */
    public function page()
    {
        if (!$this->session->get('user_id')) {
            return redirect()->to('/auth');
        }

        // Check if user is admin or dev
        $userRole = $this->session->get('role');
        if ($userRole !== 'admin' && $userRole !== 'dev') {
            return redirect()->to('/error/access-denied');
        }

        // Get search parameter
        $search = $this->request->getGet('search');
        
        // Get limit from request with default
        $limit = $this->request->getGet('limit') ?? 250; // Default to 250
        
        // Enforce maximum limit of 100
        if ($limit > 100) {
            $limit = 100;
        }

        // Get document types - use search if provided, otherwise get all
        if ($search) {
            $documentTypes = $this->documentTypeModel->searchDocumentTypes($search, $limit);
        } else {
            $documentTypes = $this->documentTypeModel->getAllDocumentTypesWithPresets($limit);
        }

        // Load presets for dropdown
        $presetModel = new \App\Models\PresetModel();
        $presets = $presetModel->orderBy('name', 'ASC')->findAll();

        $data = [
            'documentTypes' => $documentTypes,
            'presets' => $presets
        ];

        return view('Admin/document_types/document_types_list', $data);
    }

    /**
     * Get all document types
     */
    public function index()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        try {
            // Get limit from request with default
            $limit = $this->request->getGet('limit') ?? 250; // Default to 250
            
            // Enforce maximum limit of 100
            if ($limit > 100) {
                $limit = 100;
            }
            
            $documentTypes = $this->documentTypeModel->getAllDocumentTypesWithPresets($limit);
            
            return $this->response->setJSON([
                'success' => true,
                'data' => $documentTypes
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error loading document types: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Store a new document type
     */
    public function store()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        // Check if user is admin or dev
        $userRole = $this->session->get('role');
        if ($userRole !== 'admin' && $userRole !== 'dev') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }

        $documentType = $this->request->getPost('document_type');
        $presetId = $this->request->getPost('preset_id');

        if (empty($documentType)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document type name is required'
            ]);
        }

        // Check if document type already exists
        if ($this->documentTypeModel->documentTypeExists($documentType)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'This document type already exists'
            ]);
        }

        try {
            $data = [
                'name' => trim($documentType),
                'preset_id' => !empty($presetId) ? $presetId : null
            ];

            if ($this->documentTypeModel->insert($data)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Document type added successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to add document type',
                    'errors' => $this->documentTypeModel->errors()
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error adding document type: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Update a document type
     */
    public function update()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        // Check if user is admin or dev
        $userRole = $this->session->get('role');
        if ($userRole !== 'admin' && $userRole !== 'dev') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }

        $id = $this->request->getPost('id');
        $documentType = $this->request->getPost('document_type');
        $presetId = $this->request->getPost('preset_id');

        if (empty($id)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid document type ID'
            ]);
        }

        // Get existing document type data
        $existingDocType = $this->documentTypeModel->find($id);
        if (!$existingDocType) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document type not found'
            ]);
        }

        // Prepare update data
        $data = [];
        $nameChanged = false;
        
        // If document type name is provided and different from current, validate and update it
        if (!empty($documentType) && trim($documentType) !== $existingDocType['name']) {
            // Check if document type already exists (excluding current record)
            if ($this->documentTypeModel->documentTypeExists($documentType, $id)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'This document type already exists'
                ]);
            }
            $data['name'] = trim($documentType);
            $nameChanged = true;
        }
        
        // Always update preset_id (can be null)
        $data['preset_id'] = !empty($presetId) ? $presetId : null;

        try {
            // Skip validation if only updating preset (name not changed)
            if (!$nameChanged) {
                $this->documentTypeModel->skipValidation(true);
            }
            
            if ($this->documentTypeModel->update($id, $data)) {
                // Re-enable validation
                if (!$nameChanged) {
                    $this->documentTypeModel->skipValidation(false);
                }
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Document type updated successfully'
                ]);
            } else {
                // Re-enable validation even on failure
                if (!$nameChanged) {
                    $this->documentTypeModel->skipValidation(false);
                }
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to update document type',
                    'errors' => $this->documentTypeModel->errors()
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error updating document type: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Delete a document type
     */
    public function delete()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        // Check if user is admin or dev
        $userRole = $this->session->get('role');
        if ($userRole !== 'admin' && $userRole !== 'dev') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }

        $id = $this->request->getPost('id');

        if (empty($id)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid document type ID'
            ]);
        }

        try {
            if ($this->documentTypeModel->delete($id)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Document type deleted successfully'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Failed to delete document type'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error deleting document type: ' . $e->getMessage()
            ]);
        }
    }
}
