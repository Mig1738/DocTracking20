<?php

namespace App\Controllers;

use App\Models\DocumentModel;
use App\Models\PresetModel;
use App\Models\AccountModel;
use App\Models\SystemLogModel;
use App\Models\SignatoryModel;
use App\Models\DocumentHistoryModel;
use App\Models\DepartmentModel;
use App\Models\DocumentTypeModel;
use CodeIgniter\Controller;

class Documents extends Controller
{
    protected $documentModel;
    protected $presetModel;
    protected $accountModel;
    protected $systemLogModel;
    protected $signatoryModel;
    protected $documentHistoryModel;
    protected $departmentModel;
    protected $documentTypeModel;
    protected $session;

    public function __construct()
    {
        $this->documentModel = new DocumentModel();
        $this->presetModel = new PresetModel();
        $this->accountModel = new AccountModel();
        $this->systemLogModel = new SystemLogModel();
        $this->signatoryModel = new SignatoryModel();
        $this->documentHistoryModel = new DocumentHistoryModel();
        $this->departmentModel = new DepartmentModel();
        $this->documentTypeModel = new DocumentTypeModel();
        $this->session = \Config\Services::session();
    }

    public function tracking()
    {
        if (!$this->session->get('user_id')) {
            return redirect()->to('/auth');
        }

        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('role');
        
        // Get all departments and sort them alphabetically
        $allDepartments = $this->departmentModel->findAll();
        usort($allDepartments, function($a, $b) {
            return strcmp($a['office_name'], $b['office_name']);
        });
        
        // Get current user's department
        $userInfo = $this->accountModel->getAccountWithDepartment($userId);
        $currentUserDepartment = $userInfo['office_name'] ?? null;
        
        // Include all departments (including current user's department)
        $departments = $allDepartments;

        // Get document types with preset information
        $documentTypes = $this->documentTypeModel->getAllDocumentTypesWithPresets();

        // Create department acronym mapping
        $departmentAcronyms = [];
        foreach ($allDepartments as $dept) {
            $departmentAcronyms[$dept['office_name']] = $dept['acronym'] ?? $dept['office_name'];
        }

        $data = [
            'title' => ($userRole === 'admin' || $userRole === 'dev' || $userRole === 'staff') ? 'User Documents' : 'My Documents',
            'user' => $userInfo,
            'presets' => $this->presetModel->findAll(),
            'departments' => $departments,
            'documentTypes' => $documentTypes,
            'currentUserDepartment' => $currentUserDepartment,
            'departmentAcronyms' => $departmentAcronyms
        ];

        return view('Employee/documents/document_tracking', $data);
    }

    public function getDocuments()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('role');
        $status = $this->request->getGet('status');
        $type = $this->request->getGet('type');
        $search = $this->request->getGet('search');
        $statusFilter = $this->request->getGet('statusFilter'); // New filter parameter
        $entriesLimit = $this->request->getGet('entriesLimit') ?: 250; // Default to 250

        $documents = [];

        if ($userRole === 'admin' || $userRole === 'dev') {
            // Admin and dev users see all documents across all departments
            // Use entriesLimit from request with a maximum cap of 250
            $limit = min((int)$entriesLimit, 250);
            
            if ($search) {
                // Search returns all matching documents
                $documents = $this->documentModel->searchDocuments($search, null);
                
                // Apply type filter to search results
                if ($type) {
                    $documents = array_filter($documents, function($doc) use ($type) {
                        return $doc['type'] === $type;
                    });
                    $documents = array_values($documents);
                }
            } elseif ($type) {
                // Get documents by type if no search
                $documents = $this->documentModel->getDocumentsByType($type, null);
            } else {
                // Get all documents
                $documents = $this->documentModel->getDocumentsWithDetails(null);
            }
        } else {
            // Staff and regular users only see documents they created
            // Use entriesLimit from request with a maximum cap of 250
            $limit = min((int)$entriesLimit, 250);
            
            $userInfo = $this->accountModel->getAccountWithDepartment($userId);
            $userDepartment = $userInfo['office_name'] ?? null;
            
            if (!$userDepartment) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'User department not found'
                ]);
            }

            // Get documents created by the current user
            $filters = [
                'status' => $status,
                'type' => $type,
                'search' => $search
            ];

            if ($search) {
                $documents = $this->documentModel->searchDocumentsByCreator($userId, $search);
            } else {
                $documents = $this->documentModel->getDocumentsByCreatorWithFilters($userId, $filters);
            }
            
            // Filter out archived documents for regular users
            $documents = array_filter($documents, function($doc) {
                return $doc['status'] !== 'archived';
            });
            
            // Re-index array after filtering
            $documents = array_values($documents);
        }

        // Apply status filter - this works for all user roles
        if ($statusFilter && $statusFilter !== 'all') {
            if ($statusFilter === 'completed') {
                // Filter for completed documents
                $documents = array_filter($documents, function($doc) {
                    return $doc['status'] === 'completed';
                });
            } elseif ($statusFilter === 'rejected') {
                // Filter for rejected documents
                $documents = array_filter($documents, function($doc) {
                    return $doc['status'] === 'rejected';
                });
            } elseif ($statusFilter === 'pending') {
                // Filter for pending documents (not completed, not rejected, not archived)
                $documents = array_filter($documents, function($doc) {
                    return $doc['status'] !== 'completed' && $doc['status'] !== 'rejected' && $doc['status'] !== 'archived';
                });
            } elseif ($statusFilter === 'forwarded') {
                // Filter for forwarded documents (processing status)
                $documents = array_filter($documents, function($doc) {
                    return $doc['status'] === 'processing' || $doc['status'] === 'review' || $doc['status'] === 'approved' || $doc['status'] === 'sent' || $doc['status'] === 'received';
                });
            }
            // Re-index array after filtering
            $documents = array_values($documents);
        }

        // Apply limit after all filtering
        if (count($documents) > $limit) {
            $documents = array_slice($documents, 0, $limit);
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => $documents
        ]);
    }

    public function getDocumentsSummary()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('role');
        $status = $this->request->getGet('status');
        $type = $this->request->getGet('type');
        $search = $this->request->getGet('search');

        $documents = [];

        if ($userRole === 'admin' || $userRole === 'dev') {
            // Admin and dev users see all documents across all departments
            if ($search) {
                $documents = $this->documentModel->searchDocuments($search, null);
            } elseif ($status) {
                $documents = $this->documentModel->getDocumentsByStatus($status, null);
            } elseif ($type) {
                $documents = $this->documentModel->getDocumentsByType($type, null);
            } else {
                $documents = $this->documentModel->getDocumentsWithDetails(null);
            }
        } else {
            // Staff and regular users only see documents they created
            $userInfo = $this->accountModel->getAccountWithDepartment($userId);
            $userDepartment = $userInfo['office_name'] ?? null;
            
            if (!$userDepartment) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'User department not found'
                ]);
            }

            // Get documents created by the current user
            $filters = [
                'status' => $status,
                'type' => $type,
                'search' => $search
            ];

            if ($search) {
                $documents = $this->documentModel->searchDocumentsByCreator($userId, $search);
            } else {
                $documents = $this->documentModel->getDocumentsByCreatorWithFilters($userId, $filters);
            }
            
            // Filter out archived documents for regular users
            $documents = array_filter($documents, function($doc) {
                return $doc['status'] !== 'archived';
            });
            
            // Re-index array after filtering
            $documents = array_values($documents);
        }

        // Return ALL documents without limit for summary cards
        return $this->response->setJSON([
            'success' => true,
            'data' => $documents
        ]);
    }

    public function create()
    {
        if (!$this->session->get('user_id')) {
            return redirect()->to('/auth');
        }

        // Get all departments and sort them alphabetically
        $allDepartments = $this->departmentModel->findAll();
        usort($allDepartments, function($a, $b) {
            return strcmp($a['office_name'], $b['office_name']);
        });
        
        // Get current user's department
        $userId = $this->session->get('user_id');
        $userInfo = $this->accountModel->getAccountWithDepartment($userId);
        $currentUserDepartment = $userInfo['office_name'] ?? null;
        
        // Include all departments (including current user's department)
        $departments = $allDepartments;

        // Get document types with preset information
        $documentTypes = $this->documentTypeModel->getAllDocumentTypesWithPresets();
        
        $data = [
            'title' => 'Add Documents',
            'presets' => $this->presetModel->findAll(),
            'departments' => $departments,
            'documentTypes' => $documentTypes,
            'user' => $userInfo,
            'currentUserDepartment' => $currentUserDepartment
        ];

        return view('Employee/documents/create', $data);
    }

    public function store()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        $rules = [
            'title' => 'required|max_length[250]',
            'information' => 'permit_empty',
            'document_type' => 'required|max_length[100]',
            'presets_id' => 'permit_empty|integer'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        // Get the logged-in employee's department information
        $userId = $this->session->get('user_id');
        $employeeInfo = $this->accountModel->getAccountWithDepartment($userId);
        $currentOffice = $employeeInfo['office_name'] ?? null;

        // Get office workflow from form data
        $officeWorkflow = $this->request->getPost('office_workflow');
        $authorizedDepartments = [];
        $hasManualWorkflow = false;
        
        // Validate that office workflow is not empty
        if (empty($officeWorkflow)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please add at least one office to the Office Lineup before creating the document.'
            ]);
        }
        
        if (!empty($officeWorkflow)) {
            // Parse the JSON office workflow
            $workflowData = json_decode($officeWorkflow, true);
            
            // Additional validation: check if parsed workflow is empty
            if (!is_array($workflowData) || empty($workflowData)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Please add at least one office to the Office Lineup before creating the document.'
                ]);
            }
            
            if (is_array($workflowData) && !empty($workflowData)) {
                $hasManualWorkflow = true;
                // Get department names from the workflow codes
                $departmentModel = new \App\Models\DepartmentModel();
                $departments = $departmentModel->findAll();
                $departmentMap = [];
                
                foreach ($departments as $dept) {
                    $code = strtolower(str_replace(' ', '_', $dept['office_name']));
                    $departmentMap[$code] = $dept['office_name'];
                }
                
                // IMPORTANT: Creator's department is FIRST in the workflow
                if ($currentOffice) {
                    $authorizedDepartments[] = $currentOffice;
                }
                
                // Map workflow codes to department names (middle departments)
                foreach ($workflowData as $workflowCode) {
                    if (isset($departmentMap[$workflowCode])) {
                        // Skip if it's the creator's department (already added as first)
                        if ($departmentMap[$workflowCode] !== $currentOffice) {
                            $authorizedDepartments[] = $departmentMap[$workflowCode];
                        }
                    }
                }
                
                // REMOVED: Creator's department is NO LONGER added at the end of the workflow
                // The document will not return to the creator after going through other offices
            }
        } else {
            // No manual workflow - just include creator's department
            if ($currentOffice) {
                $authorizedDepartments[] = $currentOffice;
            }
        }

        // Generate unique barcode number with department ID
        $departmentId = $employeeInfo['department_id'] ?? '00';
        $barcodeNumber = $this->generateUniqueBarcode($departmentId);
        log_message('debug', 'Generated barcode number: ' . $barcodeNumber);
        
        // Always start with the document creator's department first
        $initialOffice = $currentOffice; // Start with the creator's department
        
        log_message('debug', 'Document created by: ' . $currentOffice . ', starting workflow at creator department');
        
        // If manual workflow is used, force presets_id to null to ensure manual workflow is used
        $presetId = $this->request->getPost('presets_id');
        if ($hasManualWorkflow) {
            $presetId = null;
            log_message('debug', 'Manual workflow detected - setting presets_id to null');
        } else {
            $presetId = $presetId ?: null;
        }
        
        $data = [
            'title' => $this->request->getPost('title'),
            'information' => $this->request->getPost('information'),
            'document_type' => $this->request->getPost('document_type'),
            'presets_id' => $presetId,
            'account_id' => $userId,
            'status' => 'pending',
            'current_office' => $initialOffice, // Set to first department in workflow or user's department
            'barcode_number' => $barcodeNumber,
            'authorized_departments' => json_encode($authorizedDepartments)
        ];

        if ($this->documentModel->insert($data)) {
            $documentId = $this->documentModel->getInsertID();
            
            // Log document creation in history
            $this->documentHistoryModel->logAction($documentId, 'created', [
                'from_office' => $initialOffice,
                'to_office' => $initialOffice,
                'performed_by' => $this->session->get('user_id'),
                'performed_by_name' => $this->session->get('first_name') . ' ' . $this->session->get('last_name'),
                'comments' => null
            ]);
            
            $this->systemLogModel->logActivity('document_created', 'Document created: ' . $data['title'], $this->session->get('user_id'), $documentId);
            
            // Get the full document details for the modal
            $document = $this->documentModel->find($documentId);
            $creator = $this->accountModel->find($userId);
            $preset = $data['presets_id'] ? $this->presetModel->find($data['presets_id']) : null;
            
            $responseData = [
                'success' => true,
                'message' => 'Document created successfully',
                'data' => [
                    'id' => $documentId,
                    'barcode_number' => $barcodeNumber,
                    'document' => $document,
                    'creator' => $creator,
                    'preset' => $preset
                ]
            ];
            
            log_message('debug', 'Sending response: ' . json_encode($responseData));
            
            return $this->response->setJSON($responseData);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Document creation failed'
        ]);
    }

    public function show($id)
    {
        if (!$this->session->get('user_id')) {
            return redirect()->to('/auth');
        }

        // Use simple find instead of complex join
        $document = $this->documentModel->find($id);
        
        if (!$document) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Document not found');
        }

        // Get user info safely
        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('role');
        
        // Check department-based access control (admin, dev, and staff users have full access)
        if ($userRole !== 'admin' && $userRole !== 'dev' && $userRole !== 'staff') {
            $userInfo = $this->accountModel->getAccountWithDepartment($userId);
            $userDepartment = $userInfo['office_name'] ?? null;
            
            // Check if user's department is authorized to access this document
            if ($userDepartment && !$this->documentModel->isDepartmentAuthorized($id, $userDepartment)) {
                throw new \CodeIgniter\Exceptions\PageNotFoundException('Access denied.');
            }
        }
        
        $user = null;
        try {
            $user = $this->accountModel->find($userId);
        } catch (Exception $e) {
            // Fallback user data
            $user = [
                'id' => $userId,
                'first_name' => 'User',
                'last_name' => 'User',
                'employee_number' => 'EMP001'
            ];
        }

        // Get logs safely
        $logs = [];
        try {
            $logs = $this->systemLogModel->where('document_id', $id)->findAll();
        } catch (Exception $e) {
            // Logs are optional, continue without them
            $logs = [];
        }

        $data = [
            'document' => $document,
            'logs' => $logs,
            'user' => $user
        ];

        return view('Employee/documents/show', $data);
    }

    public function edit($id)
    {
        if (!$this->session->get('user_id')) {
            return redirect()->to('/auth');
        }

        $document = $this->documentModel->find($id);
        
        if (!$document) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Document not found');
        }

        $data = [
            'document' => $document,
            'presets' => $this->presetModel->findAll(),
            'user' => $this->accountModel->getAccountWithDepartment($this->session->get('user_id'))
        ];

        return view('Employee/documents/edit', $data);
    }

    public function update($id)
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        $document = $this->documentModel->find($id);
        
        if (!$document) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document not found'
            ]);
        }

        // Check if user is the creator or admin/dev/staff
        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('role');
        
        if ($userRole !== 'admin' && $userRole !== 'dev' && $userRole !== 'staff' && $document['account_id'] != $userId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You can only edit documents you created.'
            ]);
        }

        $rules = [
            'title' => 'required|max_length[250]',
            'information' => 'permit_empty',
            'document_type' => 'required|max_length[100]',
            'presets_id' => 'permit_empty|integer'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $this->validator->getErrors()
            ]);
        }

        // Get the logged-in employee's department information
        $employeeInfo = $this->accountModel->getAccountWithDepartment($userId);
        $currentOffice = $employeeInfo['office_name'] ?? null;

        // Get office workflow from form data
        $officeWorkflow = $this->request->getPost('office_workflow');
        $authorizedDepartments = [];
        $hasManualWorkflow = false;
        
        // Validate that office workflow is not empty
        if (empty($officeWorkflow)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please add at least one office to the Office Lineup before updating the document.'
            ]);
        }
        
        if (!empty($officeWorkflow)) {
            // Parse the JSON office workflow
            $workflowData = json_decode($officeWorkflow, true);
            
            // Additional validation: check if parsed workflow is empty
            if (!is_array($workflowData) || empty($workflowData)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Please add at least one office to the Office Lineup before updating the document.'
                ]);
            }
            
            if (is_array($workflowData) && !empty($workflowData)) {
                $hasManualWorkflow = true;
                // Get department names from the workflow codes
                $departmentModel = new \App\Models\DepartmentModel();
                $departments = $departmentModel->findAll();
                $departmentMap = [];
                
                foreach ($departments as $dept) {
                    $code = strtolower(str_replace(' ', '_', $dept['office_name']));
                    $departmentMap[$code] = $dept['office_name'];
                }
                
                // IMPORTANT: Creator's department is FIRST in the workflow
                if ($currentOffice) {
                    $authorizedDepartments[] = $currentOffice;
                }
                
                // Map workflow codes to department names (middle departments)
                foreach ($workflowData as $workflowCode) {
                    if (isset($departmentMap[$workflowCode])) {
                        // Skip if it's the creator's department (already added as first)
                        if ($departmentMap[$workflowCode] !== $currentOffice) {
                            $authorizedDepartments[] = $departmentMap[$workflowCode];
                        }
                    }
                }
            }
        } else {
            // No manual workflow - just include creator's department
            if ($currentOffice) {
                $authorizedDepartments[] = $currentOffice;
            }
        }

        // If manual workflow is used, force presets_id to null to ensure manual workflow is used
        $presetId = $this->request->getPost('presets_id');
        if ($hasManualWorkflow) {
            $presetId = null;
            log_message('debug', 'Manual workflow detected - setting presets_id to null');
        } else {
            $presetId = $presetId ?: null;
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'information' => $this->request->getPost('information'),
            'document_type' => $this->request->getPost('document_type'),
            'presets_id' => $presetId,
            'authorized_departments' => json_encode($authorizedDepartments)
        ];

        if ($this->documentModel->update($id, $data)) {
            $this->systemLogModel->logActivity('document_updated', 'Document updated: ' . $data['title'], $this->session->get('user_id'), $id);
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Document updated successfully'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Document update failed'
        ]);
    }

    public function updateStatus($id)
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        $action = $this->request->getPost('action');
        $currentOffice = $this->request->getPost('current_office');
        $handoverOffice = $this->request->getPost('handover_office');
        $notes = $this->request->getPost('notes');

        $validActions = ['received', 'processing', 'reviewed', 'approved', 'rejected', 'handover', 'completed'];

        if (!in_array($action, $validActions)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid action'
            ]);
        }

        $document = $this->documentModel->find($id);
        
        if (!$document) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document not found'
            ]);
        }

        // Prepare update data
        $updateData = [
            'dt_updated' => date('Y-m-d H:i:s')
        ];

        // Get workflow progression logic (same as DocumentStatus controller)
        $workflowUpdate = $this->getWorkflowProgression($document, $action, $currentOffice, $handoverOffice);
        
        // Apply workflow updates
        $updateData = array_merge($updateData, $workflowUpdate);

        // Update notes
        if ($notes) {
            $updateData['notes'] = $notes;
        }

        if ($this->documentModel->update($id, $updateData)) {
            // Create log message
            $logMessage = "Document action: {$action}";
            if ($currentOffice) {
                $logMessage .= " at {$currentOffice}";
            }
            if ($action === 'handover' && $handoverOffice) {
                $logMessage .= " - handed over to {$handoverOffice}";
            }
            if ($notes) {
                $logMessage .= " - Notes: {$notes}";
            }

            $this->systemLogModel->logActivity('document_workflow_updated', $logMessage, $this->session->get('user_id'), $id);
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Document status updated successfully'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Status update failed'
        ]);
    }


    public function getDocumentWorkflow($id)
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        $document = $this->documentModel->find($id);
        
        if (!$document) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document not found'
            ]);
        }

        $workflow = $document['presets_id'] ? $this->signatoryModel->getSignatoriesByPreset($document['presets_id']) : [];

        return $this->response->setJSON([
            'success' => true,
            'data' => $workflow
        ]);
    }

    /**
     * Update document workflow and status
     */
    public function updateWorkflowStatus($id)
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Authentication required'
            ]);
        }

        $status = $this->request->getPost('status');
        $currentOffice = $this->request->getPost('current_office');
        $notes = $this->request->getPost('notes');
        $action = $this->request->getPost('action');

        // Debug logging
        log_message('debug', "Documents::updateWorkflowStatus called with ID: $id");
        log_message('debug', "Status: $status, CurrentOffice: $currentOffice, Action: $action, Notes: $notes");

        $validActions = ['received', 'processing', 'reviewed', 'approved', 'rejected', 'completed'];

        if (!in_array($action, $validActions)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid action'
            ]);
        }

        $document = $this->documentModel->find($id);
        
        if (!$document) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document not found'
            ]);
        }

        // Prepare update data
        $updateData = [
            'dt_updated' => date('Y-m-d H:i:s')
        ];

        // Get workflow progression logic
        $workflowUpdate = $this->getWorkflowProgression($document, $action, $currentOffice, null);
        
        // Apply workflow updates
        $updateData = array_merge($updateData, $workflowUpdate);

        // Override with manual values if provided
        if ($status) {
            $updateData['status'] = $status;
        }
        if ($currentOffice) {
            $updateData['current_office'] = $currentOffice;
        }

        // Update notes
        if ($notes) {
            $updateData['notes'] = $notes;
        }

        // Debug: Log what we're trying to update
        log_message('debug', "Updating document $id with data: " . json_encode($updateData));
        
        // Use direct database update to avoid validation issues
        $db = \Config\Database::connect();
        
        // Build the SET clause for the update
        $setClause = [];
        $values = [];
        
        foreach ($updateData as $field => $value) {
            $setClause[] = "`$field` = ?";
            $values[] = $value;
        }
        
        $values[] = $id; // Add ID for WHERE clause
        
        $sql = "UPDATE documents SET " . implode(', ', $setClause) . " WHERE id = ?";
        
        log_message('debug', "Direct SQL update: $sql with values: " . json_encode($values));
        
        $query = $db->query($sql, $values);
        
        if ($query) {
            // Create log message
            $logMessage = "Workflow updated: {$action}";
            if ($currentOffice) {
                $logMessage .= " at {$currentOffice}";
            }
            if ($notes) {
                $logMessage .= " - Notes: {$notes}";
            }
            
            log_message('debug', "Document $id workflow updated successfully. Log message: $logMessage");

            // Log the activity safely
            try {
                $this->systemLogModel->insert([
                    'activity_type' => 'workflow_updated',
                    'activity_description' => $logMessage,
                    'activity_date' => date('Y-m-d H:i:s'),
                    'status' => 'success',
                    'ip_address' => $this->request->getIPAddress(),
                    'user_agent' => $this->request->getUserAgent(),
                    'documents_id' => $id
                ]);
            } catch (Exception $e) {
                // Log error but don't fail the request
                log_message('error', 'Failed to log workflow activity: ' . $e->getMessage());
            }
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Workflow and status updated successfully',
                'data' => [
                    'status' => $updateData['status'],
                    'current_office' => $updateData['current_office']
                ]
            ]);
        } else {
            log_message('error', "Document $id workflow update failed");
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Workflow update failed'
            ]);
        }
    }

    /**
     * Get workflow progression based on action and current state
     */
    private function getWorkflowProgression($document, $action, $currentOffice, $handoverOffice)
    {
        $updateData = [];
        
        // Get the document's workflow steps
        $signatoryModel = new \App\Models\SignatoryModel();
        $workflowSteps = $document['presets_id'] ? $signatoryModel->getSignatoriesByPreset($document['presets_id']) : [];
        
        if (empty($workflowSteps)) {
            // No workflow defined, use simple status mapping
            $statusMap = [
                'received' => 'processing',
                'processing' => 'processing',
                'reviewed' => 'review',
                'approved' => 'approved',
                'rejected' => 'rejected',
                'handover' => 'processing',
                'completed' => 'completed'
            ];
            
            $updateData['status'] = $statusMap[$action] ?? 'processing';
            
            // Set current office
            if ($currentOffice) {
                $updateData['current_office'] = $currentOffice;
            }
            
            return $updateData;
        }
        
        // Sort workflow steps by order
        usort($workflowSteps, function($a, $b) {
            return $a['order'] - $b['order'];
        });
        
        $currentOfficeName = $document['current_office'] ?? '';
        $currentStepIndex = -1;
        
        // Find current step in workflow
        foreach ($workflowSteps as $index => $step) {
            if (strtolower($step['office_name']) === strtolower($currentOfficeName)) {
                $currentStepIndex = $index;
                break;
            }
        }
        
        // If no current office is set, start at first step (after creation)
        if ($currentStepIndex === -1) {
            $currentStepIndex = 0;
        }
        
        // Handle different actions
        switch ($action) {
            case 'received':
                // Document received at current office
                $updateData['status'] = 'processing';
                if ($currentOffice) {
                    $updateData['current_office'] = $currentOffice;
                }
                break;
                
            case 'processing':
                // Continue processing at current office
                $updateData['status'] = 'processing';
                break;
                
            case 'reviewed':
                // Document reviewed, move to next step
                $updateData['status'] = 'review';
                $nextStep = $this->getNextWorkflowStep($workflowSteps, $currentStepIndex);
                if ($nextStep) {
                    $updateData['current_office'] = $nextStep['office_name'];
                }
                break;
                
            case 'approved':
                // Document approved, move to next step or complete
                $nextStep = $this->getNextWorkflowStep($workflowSteps, $currentStepIndex);
                if ($nextStep) {
                    $updateData['status'] = 'processing';
                    $updateData['current_office'] = $nextStep['office_name'];
                } else {
                    // No more steps, document is completed
                    $updateData['status'] = 'completed';
                    $updateData['current_office'] = 'completed';
                }
                break;
                
            case 'rejected':
                // Document rejected, stop workflow
                $updateData['status'] = 'rejected';
                $updateData['current_office'] = 'rejected';
                break;
                
            case 'handover':
                // Hand over to specific office
                if ($handoverOffice) {
                    $updateData['status'] = 'processing';
                    $updateData['current_office'] = $handoverOffice;
                } else {
                    // Move to next step in workflow
                    $nextStep = $this->getNextWorkflowStep($workflowSteps, $currentStepIndex);
                    if ($nextStep) {
                        $updateData['status'] = 'processing';
                        $updateData['current_office'] = $nextStep['office_name'];
                    } else {
                        $updateData['status'] = 'completed';
                        $updateData['current_office'] = 'completed';
                    }
                }
                break;
                
            case 'completed':
                // Mark as completed
                $updateData['status'] = 'completed';
                $updateData['current_office'] = 'completed';
                break;
                
            default:
                $updateData['status'] = 'processing';
                break;
        }
        
        return $updateData;
    }
    
    /**
     * Get next step in workflow
     */
    private function getNextWorkflowStep($workflowSteps, $currentStepIndex)
    {
        $nextIndex = $currentStepIndex + 1;
        return isset($workflowSteps[$nextIndex]) ? $workflowSteps[$nextIndex] : null;
    }

    /**
     * Office action on document (receive/forward/complete)
     */
    public function officeAction($id)
    {
        try {
            if (!$this->session->get('user_id')) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Authentication required'
                ]);
            }

            $action = $this->request->getPost('action'); // 'receive', 'forward', 'complete'
            $comments = $this->request->getPost('comments');
            $forwardToOffice = $this->request->getPost('forward_to_office');

            // Log the request for debugging
            log_message('debug', 'Office Action Request - ID: ' . $id . ', Action: ' . $action . ', Comments: ' . $comments);
            
            // Additional debugging for comments
            if (!empty($comments)) {
                log_message('debug', 'Comments received: "' . $comments . '"');
            } else {
                log_message('debug', 'No comments received or comments are empty');
            }

        $document = $this->documentModel->find($id);
        if (!$document) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document not found'
            ]);
        }

        $userId = $this->session->get('user_id');
        $employeeInfo = $this->accountModel->getAccountWithDepartment($userId);
        $currentOffice = $employeeInfo['office_name'];

        // Check if it's this office's turn
        if ($document['current_office'] !== $currentOffice) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not yet your turn. Document is currently at: ' . $document['current_office']
            ]);
        }

        // Check if document is already completed
        if ($document['status'] === 'completed') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document is already completed'
            ]);
        }

        switch ($action) {
            case 'receive':
                return $this->handleReceiveDocument($id, $currentOffice, $employeeInfo, $comments);
                
            case 'forward':
                return $this->handleForwardDocument($id, $currentOffice, $employeeInfo, $forwardToOffice, $comments);
                
            case 'complete':
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Document has been completed'
                ]);
                
            case 'signed':
                return $this->handleSignedDocument($id, $currentOffice, $employeeInfo, $comments);
                
            default:
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid action'
                ]);
        }
        } catch (\Exception $e) {
            log_message('error', 'Office Action Error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Handle document reception
     */
    private function handleReceiveDocument($documentId, $officeName, $employeeInfo, $comments)
    {
        // Log reception
        try {
            log_message('debug', 'Logging received action with comments: "' . $comments . '"');
            $this->documentHistoryModel->logAction($documentId, 'received', [
                'from_office' => $officeName,
                'performed_by' => $employeeInfo['id'],
                'performed_by_name' => $employeeInfo['first_name'] . ' ' . $employeeInfo['last_name'],
                'comments' => $comments
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Document History Log Error: ' . $e->getMessage());
            // Continue with the action even if logging fails
        }

        // Update document status
        $this->documentModel->update($documentId, [
            'status' => 'received'
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Document received successfully by ' . $officeName,
            'data' => [
                'status' => 'received',
                'current_office' => $officeName,
                'action_count' => $this->documentHistoryModel->where('document_id', $documentId)->countAllResults(false)
            ]
        ]);
    }

    /**
     * Handle document forwarding
     */
    private function handleForwardDocument($documentId, $fromOffice, $employeeInfo, $toOffice, $comments)
    {
        if (empty($toOffice)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Please specify the office to forward to'
            ]);
        }

        // Log forwarding
        try {
            log_message('debug', 'Logging forwarded action with comments: "' . $comments . '"');
            $this->documentHistoryModel->logAction($documentId, 'forwarded', [
                'from_office' => $fromOffice,
                'to_office' => $toOffice,
                'performed_by' => $employeeInfo['id'],
                'performed_by_name' => $employeeInfo['first_name'] . ' ' . $employeeInfo['last_name'],
                'comments' => $comments
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Document History Log Error: ' . $e->getMessage());
            // Continue with the action even if logging fails
        }

        // Update document status only (current_office will change when next department receives/scans)
        $this->documentModel->update($documentId, [
            'status' => 'sent'
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Document forwarded to ' . $toOffice . '. Current office will update when they receive it.',
            'data' => [
                'status' => 'sent',
                'current_office' => $fromOffice,
                'action_count' => $this->documentHistoryModel->where('document_id', $documentId)->countAllResults(false)
            ]
        ]);
    }


    /**
     * Handle document signing
     */
    private function handleSignedDocument($documentId, $officeName, $employeeInfo, $comments)
    {
        // Log signing
        try {
            log_message('debug', 'Logging signed action with comments: "' . $comments . '"');
            $this->documentHistoryModel->logAction($documentId, 'signed', [
                'from_office' => $officeName,
                'performed_by' => $employeeInfo['id'],
                'performed_by_name' => $employeeInfo['first_name'] . ' ' . $employeeInfo['last_name'],
                'comments' => $comments
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Document History Log Error: ' . $e->getMessage());
            // Continue with the action even if logging fails
        }

        // Update document status to processing (document stays in current office)
        $this->documentModel->update($documentId, [
            'status' => 'processing'
        ]);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Document signed successfully',
            'data' => [
                'status' => 'processing',
                'current_office' => $officeName,
                'action_count' => $this->documentHistoryModel->where('document_id', $documentId)->countAllResults(false)
            ]
        ]);
    }

    /**
     * Get document history
     */
    public function getDocumentHistory($id)
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Authentication required'
            ]);
        }

        $history = $this->documentHistoryModel->getDocumentHistory($id);

        return $this->response->setJSON([
            'success' => true,
            'data' => $history
        ]);
    }

    /**
     * Check if document is ready for current office
     */
    public function checkDocumentStatus($id)
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Authentication required'
            ]);
        }

        $document = $this->documentModel->find($id);
        if (!$document) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document not found'
            ]);
        }

        $userId = $this->session->get('user_id');
        $employeeInfo = $this->accountModel->getAccountWithDepartment($userId);
        $currentOffice = $employeeInfo['office_name'];

        $isReady = ($document['current_office'] === $currentOffice && $document['status'] !== 'completed');
        $message = '';

        if ($document['status'] === 'completed') {
            $message = 'Document is already completed';
        } elseif ($document['current_office'] !== $currentOffice) {
            $message = 'Not yet your turn. Document is currently at: ' . $document['current_office'];
        } else {
            $message = 'Document is ready for your office';
        }

        return $this->response->setJSON([
            'success' => true,
            'isReady' => $isReady,
            'message' => $message,
            'document' => $document,
            'currentOffice' => $currentOffice
        ]);
    }

    /**
     * Generate a unique barcode number
     * Format: DDYYYYYMMDDNNN (13 digits)
     * - DD: Department ID (2 digits)
     * - YYYY: Year (4 digits)
     * - MM: Month (2 digits)
     * - DD: Day (2 digits)
     * - NNN: Sequential counter (3 digits, 001-999)
     * Example: 0120251014001 (Department ID 01, October 14, 2025, 1st document)
     */
    private function generateUniqueBarcode($departmentId = '00')
    {
        // Get the last 2 digits of department ID or pad if less than 2 digits
        $deptNum = substr(strval($departmentId), -2);
        // Pad with 0 if department ID is less than 2 digits
        $deptNum = str_pad($deptNum, 2, '0', STR_PAD_LEFT);
        
        // Generate date part: YYYYMMDD
        $datePart = date('Ymd');
        
        // Try to find the next available sequence number for this department and date
        $baseBarcode = $deptNum . $datePart;
        
        // Start with sequence 001 and increment until we find an available barcode
        for ($sequence = 1; $sequence <= 999; $sequence++) {
            $seqNum = str_pad($sequence, 3, '0', STR_PAD_LEFT);
            $barcode = $baseBarcode . $seqNum;
            
            // Check if barcode already exists
            $existing = $this->documentModel->where('barcode_number', $barcode)->first();
            
            if (!$existing) {
                return $barcode;
            }
        }
        
        // If we've exhausted all sequences (1-999), fall back to random
        $random = str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        return $baseBarcode . $random;
    }

    public function checkUpdates()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        $lastUpdate = $this->request->getGet('lastUpdate');
        $status = $this->request->getGet('status');
        $type = $this->request->getGet('type');
        $search = $this->request->getGet('search');

        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('role');

        // Get documents that have been updated since lastUpdate
        $query = $this->documentModel->select('documents.*, account.first_name, account.last_name, account.employee_number, presets.name as preset_name')
            ->join('account', 'documents.account_id = account.id', 'left')
            ->join('presets', 'documents.presets_id = presets.id', 'left');

        if ($userRole !== 'admin') {
            $query->where('documents.account_id', $userId);
        }

        // Apply filters
        if ($status) {
            $query->where('documents.status', $status);
        }
        if ($type) {
            $query->where('documents.document_type', $type);
        }
        if ($search) {
            $query->groupStart()
                ->like('documents.title', $search)
                ->orLike('documents.barcode_number', $search)
                ->orLike('documents.information', $search)
                ->groupEnd();
        }

        // Check for updates since lastUpdate timestamp
        if ($lastUpdate) {
            $lastUpdateDate = date('Y-m-d H:i:s', $lastUpdate / 1000);
            $query->where('documents.dt_updated >', $lastUpdateDate);
        }

        $updatedDocuments = $query->findAll();

        return $this->response->setJSON([
            'success' => true,
            'hasUpdates' => count($updatedDocuments) > 0,
            'updateCount' => count($updatedDocuments),
            'data' => $updatedDocuments
        ]);
    }

    /**
     * Regenerate barcode for a document
     */
    public function regenerateBarcode($id)
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        $document = $this->documentModel->find($id);
        
        if (!$document) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document not found'
            ]);
        }

        // Check department-based access control for non-admin users
        $userRole = $this->session->get('role');
        if ($userRole !== 'admin') {
            $userId = $this->session->get('user_id');
            $userInfo = $this->accountModel->getAccountWithDepartment($userId);
            $userDepartment = $userInfo['office_name'] ?? null;
            
            if (!$userDepartment || $document['current_office'] !== $userDepartment) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Access denied. You can only regenerate barcodes for documents from your department.'
                ]);
            }
        }

        // Get employee number from document creator
        $creatorInfo = $this->accountModel->find($document['account_id']);
        $departmentId = $creatorInfo['department_id'] ?? '00';
        
        // Generate new unique barcode
        $newBarcode = $this->generateUniqueBarcode($departmentId);
        
        // Update the document with new barcode
        if ($this->documentModel->update($id, ['barcode_number' => $newBarcode])) {
            $this->systemLogModel->logActivity('barcode_regenerated', 'Barcode regenerated for document: ' . $document['title'], $this->session->get('user_id'), $id);
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Barcode regenerated successfully',
                'data' => [
                    'barcode_number' => $newBarcode
                ]
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to regenerate barcode'
        ]);
    }

    /**
     * Get document details for modal display
     */
    public function getDocumentDetails($id)
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        $document = $this->documentModel->find($id);
        
        if (!$document) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document not found'
            ]);
        }

        // Check department-based access control for non-admin, non-dev, and non-staff users
        $userRole = $this->session->get('role');
        if ($userRole !== 'admin' && $userRole !== 'dev' && $userRole !== 'staff') {
            $userId = $this->session->get('user_id');
            $userInfo = $this->accountModel->getAccountWithDepartment($userId);
            $userDepartment = $userInfo['office_name'] ?? null;
            
            if (!$userDepartment || !$this->documentModel->isDepartmentAuthorized($id, $userDepartment)) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Access denied.'
                ]);
            }
        }

        // Get document creator info
        $creator = $this->accountModel->find($document['account_id']);
        $preset = $document['presets_id'] ? $this->presetModel->find($document['presets_id']) : null;

        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'document' => $document,
                'creator' => $creator,
                'preset' => $preset
            ]
        ]);
    }

    /**
     * Get document details for editing
     */
    public function getDocumentForEdit($id)
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        $document = $this->documentModel->find($id);
        
        if (!$document) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document not found'
            ]);
        }

        // Check if user is the creator or admin/dev/staff
        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('role');
        
        if ($userRole !== 'admin' && $userRole !== 'dev' && $userRole !== 'staff' && $document['account_id'] != $userId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'You can only edit documents you created.'
            ]);
        }

        // Parse authorized departments
        $authorizedDepartments = [];
        if (!empty($document['authorized_departments'])) {
            $authorizedDepartments = json_decode($document['authorized_departments'], true);
            if (!is_array($authorizedDepartments)) {
                $authorizedDepartments = [];
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'document' => $document,
                'authorized_departments' => $authorizedDepartments
            ]
        ]);
    }

        /**
     * Get create document form for modal
     */
    public function getCreateForm()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        // Get all departments and sort them alphabetically
        $allDepartments = $this->departmentModel->findAll();
        usort($allDepartments, function($a, $b) {
            return strcmp($a['office_name'], $b['office_name']);
        });
        
        // Get current user's department to exclude it from workflow options
        $userId = $this->session->get('user_id');
        $userInfo = $this->accountModel->getAccountWithDepartment($userId);
        $currentUserDepartment = $userInfo['office_name'] ?? null;
        
        // Filter out current user's department from workflow options
        $departments = [];
        foreach ($allDepartments as $dept) {
            if ($currentUserDepartment && $dept['office_name'] === $currentUserDepartment) {
                continue; // Skip current user's department
            }
            $departments[] = $dept;
        }

        // Get document types
        $documentTypes = $this->documentTypeModel->getAllDocumentTypes();
        
        $data = [
            'presets' => $this->presetModel->findAll(),
            'departments' => $departments,
            'documentTypes' => $documentTypes,
            'user' => $userInfo,
            'currentUserDepartment' => $currentUserDepartment
        ];

        // Render the form partial
        $html = view('Employee/documents/partials/create_form', $data);

        return $this->response->setJSON([
            'success' => true,
            'html' => $html
        ]);
    }

    /**
     * Inbox - Show documents shared with current user's department
     */
    public function inbox()
    {
        if (!$this->session->get('user_id')) {
            return redirect()->to('/auth');
        }

        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('role');
        
        // Get user's department
        $userInfo = $this->accountModel->getAccountWithDepartment($userId);
        $userDepartment = $userInfo['office_name'] ?? null;
        
        if (!$userDepartment && $userRole !== 'admin' && $userRole !== 'dev' && $userRole !== 'staff') {
            return redirect()->to('/dashboard')->with('error', 'Your department information is not available.');
        }

        // Get all departments and create acronym mapping
        $allDepartments = $this->departmentModel->findAll();
        $departmentAcronyms = [];
        foreach ($allDepartments as $dept) {
            $departmentAcronyms[$dept['office_name']] = $dept['acronym'] ?? $dept['office_name'];
        }

        $data = [
            'title' => 'Shared Documents',
            'user' => $userInfo,
            'userDepartment' => $userDepartment,
            'departmentAcronyms' => $departmentAcronyms
        ];

        return view('Employee/documents/inbox', $data);
    }

    /**
     * Get documents shared with current user's department (for inbox)
     * Only shows documents that have been forwarded to the user's department
     */
    public function getInboxDocuments()
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('role');
        $status = $this->request->getGet('status');
        $search = $this->request->getGet('search');
        $statusFilter = $this->request->getGet('statusFilter'); // Filter parameter
        $entriesLimit = $this->request->getGet('entriesLimit') ?: 100; // Default to 100

        $documents = [];

        if ($userRole === 'admin' || $userRole === 'dev') {
            // Admin and dev users see all documents
            // Use entriesLimit from request with a maximum cap of 500
            $limit = min((int)$entriesLimit, 500);
            
            // Use statusFilter if provided, otherwise fall back to status parameter
            $effectiveStatus = $statusFilter && $statusFilter !== 'all' ? $statusFilter : $status;
            
            if ($search) {
                $documents = $this->documentModel->searchDocuments($search, $limit);
            }
            
            if ($effectiveStatus && !$search) {
                $documents = $this->documentModel->getDocumentsByStatus($effectiveStatus, $limit);
            }
            
            if (!$search && !$effectiveStatus) {
                $documents = $this->documentModel->getDocumentsWithDetails($limit);
            }
        } else {
            // Staff and regular users see ONLY documents that have been forwarded to their department
            // Use entriesLimit from request with a maximum cap of #
            $limit = min((int)$entriesLimit, 250    );
            
            $userInfo = $this->accountModel->getAccountWithDepartment($userId);
            $userDepartment = $userInfo['office_name'] ?? null;
            
            if (!$userDepartment) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'User department not found'
                ]);
            }

            // Get only documents that have been forwarded to this department
            $filters = [
                'status' => null, // Don't filter by status in the query for complex filters
                'search' => $search
            ];

            // For simple status filters (completed, rejected), pass them to the query
            if ($statusFilter && $statusFilter !== 'all' && $statusFilter !== 'pending' && $statusFilter !== 'forwarded') {
                $filters['status'] = $statusFilter;
            }

            // Handle "forwarded" filter differently - show documents this department HAS forwarded
            if ($statusFilter === 'forwarded') {
                // Get documents that this department has forwarded
                $documents = $this->documentModel->getDocumentsForwardedByDepartment($userDepartment, $limit);
                
                // Apply search filter to forwarded documents if search term is provided
                if ($search) {
                    $searchLower = strtolower($search);
                    $documents = array_filter($documents, function($doc) use ($searchLower) {
                        return stripos($doc['title'], $searchLower) !== false ||
                               stripos($doc['barcode_number'], $searchLower) !== false ||
                               stripos($doc['document_type'], $searchLower) !== false ||
                               stripos($doc['information'] ?? '', $searchLower) !== false ||
                               stripos($doc['current_office'] ?? '', $searchLower) !== false;
                    });
                    $documents = array_values($documents);
                }
            } else {
                // Get documents forwarded TO this department (pending action)
                if ($search) {
                    $documents = $this->documentModel->searchForwardedDocumentsInDepartment($userDepartment, $search);
                } else {
                    $documents = $this->documentModel->getForwardedDocumentsByDepartment($userDepartment, $filters);
                }
                
                // Apply status filter to search results
                if ($statusFilter === 'pending') {
                    // Filter for pending documents (not completed, not rejected)
                    $documents = array_filter($documents, function($doc) {
                        return $doc['status'] !== 'completed' && 
                               $doc['status'] !== 'rejected';
                    });
                    $documents = array_values($documents);
                } elseif ($statusFilter === 'rejected') {
                    // Filter for rejected documents only
                    $documents = array_filter($documents, function($doc) {
                        return $doc['status'] === 'rejected';
                    });
                    $documents = array_values($documents);
                } elseif ($statusFilter === 'completed') {
                    // Filter for completed documents only
                    $documents = array_filter($documents, function($doc) {
                        return $doc['status'] === 'completed';
                    });
                    $documents = array_values($documents);
                }
            }
            
            // Apply limit for regular users AFTER filtering
            if (count($documents) > $limit) {
                $documents = array_slice($documents, 0, $limit);
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => $documents
        ]);
    }

    /**
     * Debug method to check document_history table
     */
    public function debugForwardHistory()
    {
        $db = \Config\Database::connect();
        
        echo "<h2>Document History - Forward Actions Debug</h2>";
        echo "<pre>";
        
        // Get all forward actions
        $query = $db->query("
            SELECT 
                dh.*,
                d.barcode_number,
                d.title,
                d.current_office as doc_current_office
            FROM document_history dh
            LEFT JOIN documents d ON dh.document_id = d.id
            WHERE dh.action IN ('forward', 'forwarded')
            ORDER BY dh.action_date DESC
            LIMIT 20
        ");
        
        $results = $query->getResultArray();
        
        if (empty($results)) {
            echo "❌ No forward actions found in document_history table.\n\n";
        } else {
            echo "✅ Found " . count($results) . " forward action(s):\n\n";
            foreach ($results as $row) {
                echo "Document ID: " . $row['document_id'] . "\n";
                echo "Barcode: " . ($row['barcode_number'] ?? 'N/A') . "\n";
                echo "Title: " . ($row['title'] ?? 'N/A') . "\n";
                echo "Action: '" . $row['action'] . "'\n";
                echo "From Office: '" . ($row['from_office'] ?? 'NULL') . "'\n";
                echo "To Office: '" . ($row['to_office'] ?? 'NULL') . "'\n";
                echo "Document Current Office: '" . ($row['doc_current_office'] ?? 'NULL') . "'\n";
                echo "Action Date: " . $row['action_date'] . "\n";
                echo "Performed By: " . ($row['performed_by_name'] ?? 'N/A') . "\n";
                echo "-----------------------------------\n\n";
            }
        }
        
        // Check for "Information and Communications Technology Office"
        echo "\n<h2>Checking for 'Information and Communications Technology Office'</h2>";
        $testDept = "Information and Communications Technology Office";
        
        $query2 = $db->query("
            SELECT 
                dh.document_id,
                dh.action,
                dh.from_office,
                dh.to_office,
                d.barcode_number,
                d.title,
                d.status,
                d.current_office,
                dept.office_name as creator_dept
            FROM document_history dh
            LEFT JOIN documents d ON dh.document_id = d.id
            LEFT JOIN account a ON d.account_id = a.id
            LEFT JOIN department dept ON a.department_id = dept.id
            WHERE (dh.action = 'forwarded' OR dh.action = 'forward')
            AND dh.to_office = ?
        ", [$testDept]);
        
        $results2 = $query2->getResultArray();
        
        if (empty($results2)) {
            echo "❌ No documents forwarded to '$testDept'\n\n";
            
            // Check with LIKE to see if there's a case/spacing issue
            $query3 = $db->query("
                SELECT DISTINCT to_office
                FROM document_history
                WHERE to_office LIKE '%Information%'
                AND (action = 'forwarded' OR action = 'forward')
            ");
            $results3 = $query3->getResultArray();
            
            if (!empty($results3)) {
                echo "⚠️ But found similar office names:\n";
                foreach ($results3 as $r) {
                    echo "- '" . $r['to_office'] . "' (length: " . strlen($r['to_office']) . ")\n";
                }
            }
        } else {
            echo "✅ Found " . count($results2) . " document(s) forwarded to '$testDept':\n\n";
            foreach ($results2 as $row) {
                echo "Document ID: " . $row['document_id'] . "\n";
                echo "Barcode: " . $row['barcode_number'] . "\n";
                echo "Title: " . $row['title'] . "\n";
                echo "From: '" . $row['from_office'] . "' -> To: '" . $row['to_office'] . "'\n";
                echo "Status: " . $row['status'] . "\n";
                echo "Current Office: " . $row['current_office'] . "\n";
                echo "Creator Dept: " . ($row['creator_dept'] ?? 'N/A') . "\n";
                echo "---\n";
            }
        }
        
        echo "</pre>";
        die();
    }

    public function archive($id = null)
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        if (!$id) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document ID is required'
            ]);
        }

        try {
            // Get document details before archiving
            $document = $this->documentModel->find($id);
            
            if (!$document) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Document not found'
                ]);
            }

            // Archive document to archived_documents table
            $archivedDocumentModel = new \App\Models\ArchivedDocumentModel();
            $userId = $this->session->get('user_id');
            
            if ($archivedDocumentModel->archiveDocument($document, $userId, 'Document deleted by user')) {
                // Now delete from the main documents table
                if ($this->documentModel->delete($id)) {
                    // Log as "deleted" in system logs
                    $this->systemLogModel->insert([
                        'user_id' => $userId,
                        'action' => 'document_deleted',
                        'description' => "Deleted document: {$document['title']} (ID: {$id})",
                        'created_at' => date('Y-m-d H:i:s')
                    ]);

                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Document deleted successfully'
                    ]);
                }
            }
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to delete document'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Archive document error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'An error occurred while deleting the document'
            ]);
        }
    }

    /**
     * View archived documents page (dev only)
     */
    public function viewArchive()
    {
        if (!$this->session->get('user_id')) {
            return redirect()->to('/auth');
        }

        // Only dev users can view archived documents
        if ($this->session->get('role') !== 'dev') {
            return redirect()->to('/error/access-denied');
        }

        try {
            $archivedDocumentModel = new \App\Models\ArchivedDocumentModel();
            
            // Get search parameter
            $searchTerm = $this->request->getGet('search') ?? '';
            
            // Get archived documents with optional search
            if (!empty($searchTerm)) {
                $archivedDocuments = $archivedDocumentModel->searchArchivedDocuments($searchTerm);
            } else {
                $archivedDocuments = $archivedDocumentModel->getArchivedDocuments();
            }

            // Get user who archived each document
            foreach ($archivedDocuments as &$archivedDoc) {
                $archivedBy = $this->accountModel->find($archivedDoc['archived_by']);
                $archivedDoc['archived_by_name'] = $archivedBy 
                    ? $archivedBy['first_name'] . ' ' . $archivedBy['last_name']
                    : 'Unknown';
            }

            $data = [
                'title' => 'Archive Documents',
                'archivedDocuments' => $archivedDocuments
            ];

            return view('Dev/documents_archive', $data);
        } catch (\Exception $e) {
            log_message('error', 'Archive Documents Error: ' . $e->getMessage());
            return redirect()->to('/dashboard')->with('error', 'Error loading archived documents: ' . $e->getMessage());
        }
    }

    /**
     * Manual approve document from inbox
     */
    public function manualApprove($id = null)
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        if (!$id) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document ID is required'
            ]);
        }

        $userId = $this->session->get('user_id');
        $comments = $this->request->getPost('comments');

        // Get user's department
        $userInfo = $this->accountModel->getAccountWithDepartment($userId);
        $userDepartment = $userInfo['office_name'] ?? null;

        if (!$userDepartment) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User department not found'
            ]);
        }

        // Get document
        $document = $this->documentModel->find($id);
        if (!$document) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document not found'
            ]);
        }

        // Check if document has been received by this department
        $hasReceived = $this->hasOfficeReceivedDocument($id, $userDepartment);
        if (!$hasReceived) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Receive the document first',
                'needs_receive' => true
            ]);
        }

        // Check if already approved
        $hasApproved = $this->hasOfficeApprovedDocument($id, $userDepartment);
        if ($hasApproved) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document already approved by your department'
            ]);
        }

        // Prepare comments for history
        // Always include "Document approved" in comments for approval detection
        $historyComments = 'Document approved';
        if (!empty($comments)) {
            $historyComments .= ' - ' . $comments;
        }
        
        // Log approval in history
        $this->documentHistoryModel->logAction($id, 'approved', [
            'from_office' => $userDepartment,
            'to_office' => $userDepartment,
            'performed_by' => $userId,
            'performed_by_name' => $this->session->get('first_name') . ' ' . $this->session->get('last_name'),
            'comments' => $historyComments
        ]);

        // Log system activity
        $this->systemLogModel->logActivity('document_approved', 
            'Document manually approved: ' . $document['title'], 
            $userId, 
            $id
        );

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Document approved successfully'
        ]);
    }

    /**
     * Manual reject document from inbox
     */
    public function manualReject($id = null)
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        if (!$id) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document ID is required'
            ]);
        }

        $userId = $this->session->get('user_id');
        $comments = $this->request->getPost('comments');

        // Get user's department
        $userInfo = $this->accountModel->getAccountWithDepartment($userId);
        $userDepartment = $userInfo['office_name'] ?? null;

        if (!$userDepartment) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User department not found'
            ]);
        }

        // Get document
        $document = $this->documentModel->find($id);
        if (!$document) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document not found'
            ]);
        }

        // Check if document has been received by this department
        $hasReceived = $this->hasOfficeReceivedDocument($id, $userDepartment);
        if (!$hasReceived) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Receive the document first',
                'needs_receive' => true
            ]);
        }

        // Update document status to rejected
        $this->documentModel->update($id, [
            'status' => 'rejected',
            'current_office' => 'rejected'
        ]);

        // Log rejection in history
        $this->documentHistoryModel->logAction($id, 'rejected', [
            'from_office' => $userDepartment,
            'to_office' => 'rejected',
            'performed_by' => $userId,
            'performed_by_name' => $this->session->get('first_name') . ' ' . $this->session->get('last_name'),
            'comments' => $comments
        ]);

        // Log system activity
        $this->systemLogModel->logActivity('document_rejected', 
            'Document manually rejected: ' . $document['title'], 
            $userId, 
            $id
        );

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Document rejected successfully'
        ]);
    }

    /**
     * Check if an office has received the document
     */
    private function hasOfficeReceivedDocument($documentId, $officeName)
    {
        if (empty($officeName)) {
            return false;
        }
        
        try {
            $history = $this->documentHistoryModel->getDocumentHistory($documentId);
            
            foreach ($history as $entry) {
                if (strtolower($entry['action']) === 'received' && 
                    !empty($entry['to_office']) &&
                    strcasecmp($entry['to_office'], $officeName) === 0) {
                    return true;
                }
            }
        } catch (\Exception $e) {
            log_message('error', 'Failed to check if office received document: ' . $e->getMessage());
        }
        
        return false;
    }

    /**
     * Check if an office has approved the document
     */
    private function hasOfficeApprovedDocument($documentId, $officeName)
    {
        if (empty($officeName)) {
            return false;
        }
        
        try {
            $history = $this->documentHistoryModel->getDocumentHistory($documentId);
            
            foreach ($history as $entry) {
                // Check if this office has approved the document
                // Check both by action='approved' OR by comments containing 'Document approved'
                $isApprovalAction = strtolower(trim($entry['action'])) === 'approved';
                $isApprovalComment = !empty($entry['comments']) && strpos($entry['comments'], 'Document approved') !== false;
                
                // More flexible approval detection - check if this office performed the approval
                // Either from_office matches OR to_office matches (for cases where approval might be logged differently)
                $fromOfficeMatch = !empty($entry['from_office']) && strcasecmp(trim($entry['from_office']), $officeName) === 0;
                $toOfficeMatch = !empty($entry['to_office']) && strcasecmp(trim($entry['to_office']), $officeName) === 0;
                
                // If action is 'approved' and either office matches, it's an approval
                if ($isApprovalAction && ($fromOfficeMatch || $toOfficeMatch)) {
                    return true;
                }
                
                // Check by comments containing 'Document approved'
                if ($isApprovalComment && ($fromOfficeMatch || $toOfficeMatch)) {
                    return true;
                }
            }
        } catch (\Exception $e) {
            log_message('error', 'Failed to check if office approved document: ' . $e->getMessage());
        }
        
        return false;
    }

    /**
     * Check if current department has received the document
     * API endpoint for AJAX validation
     */
    public function checkReceived($id = null)
    {
        if (!$this->session->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated'
            ]);
        }

        if (!$id) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document ID is required'
            ]);
        }

        $userId = $this->session->get('user_id');
        $userInfo = $this->accountModel->getAccountWithDepartment($userId);
        $userDepartment = $userInfo['office_name'] ?? null;

        if (!$userDepartment) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'User department not found'
            ]);
        }

        // Check if document exists
        $document = $this->documentModel->find($id);
        if (!$document) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document not found'
            ]);
        }

        // Check if document has been received
        $hasReceived = $this->hasOfficeReceivedDocument($id, $userDepartment);
        
        // Check if document has been approved
        $hasApproved = $this->hasOfficeApprovedDocument($id, $userDepartment);

        return $this->response->setJSON([
            'success' => true,
            'has_received' => $hasReceived,
            'has_approved' => $hasApproved,
            'department' => $userDepartment
        ]);
    }
}
