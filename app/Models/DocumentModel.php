<?php

namespace App\Models;

use CodeIgniter\Model;

class DocumentModel extends Model
{
    protected $table = 'documents';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'barcode_number', 'title', 'information', 'status', 'current_office', 'notes', 'document_type',
        'presets_id', 'account_id', 'authorized_departments'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'dt_created';
    protected $updatedField = 'dt_updated';

    // Validation
    protected $validationRules = [
        'barcode_number' => 'required|max_length[100]|is_unique[documents.barcode_number]',
        'title' => 'required|max_length[250]',
        'information' => 'permit_empty|max_length[1000]',
        'status' => 'required|max_length[100]',
        'current_office' => 'permit_empty|max_length[100]',
        'notes' => 'permit_empty|max_length[1000]',
        'document_type' => 'required|max_length[100]',
        'presets_id' => 'permit_empty|integer',
        'account_id' => 'required|integer'
    ];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = ['generateBarcode'];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $afterDelete = [];

    /**
     * Generate barcode if not provided
     */
    protected function generateBarcode(array $data)
    {
        log_message('debug', 'DocumentModel generateBarcode callback - barcode_number: ' . ($data['data']['barcode_number'] ?? 'empty'));
        
        if (empty($data['data']['barcode_number'])) {
            $generatedBarcode = 'DOC' . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);
            $data['data']['barcode_number'] = $generatedBarcode;
            log_message('debug', 'DocumentModel generated barcode: ' . $generatedBarcode);
        } else {
            log_message('debug', 'DocumentModel using provided barcode: ' . $data['data']['barcode_number']);
        }
        return $data;
    }

    /**
     * Get document by barcode
     */
    public function getByBarcode($barcode)
    {
        return $this->where('barcode_number', $barcode)->first();
    }

    /**
     * Check if user's department is authorized to access document
     */
    public function isDepartmentAuthorized($documentId, $userDepartment)
    {
        $document = $this->find($documentId);
        
        if (!$document) {
            return false;
        }
        
        // If no authorized departments are set, allow access (backward compatibility)
        if (empty($document['authorized_departments'])) {
            return true;
        }
        
        // Decode the JSON array of authorized departments
        $authorizedDepartments = json_decode($document['authorized_departments'], true);
        
        if (!is_array($authorizedDepartments)) {
            return true; // If JSON is invalid, allow access for backward compatibility
        }
        
        // Check if user's department is in the authorized list
        return in_array($userDepartment, $authorizedDepartments);
    }

    /**
     * Get authorized departments for a document
     */
    public function getAuthorizedDepartments($documentId)
    {
        $document = $this->find($documentId);
        
        if (!$document || empty($document['authorized_departments'])) {
            return [];
        }
        
        $authorizedDepartments = json_decode($document['authorized_departments'], true);
        
        return is_array($authorizedDepartments) ? $authorizedDepartments : [];
    }

    /**
     * Check if user is the creator of the document
     */
    public function isDocumentCreator($documentId, $userId)
    {
        $document = $this->find($documentId);
        
        if (!$document) {
            return false;
        }
        
        return (int)$document['account_id'] === (int)$userId;
    }

    /**
     * Get document with full details
     */
    public function getDocumentWithDetails($id)
    {
        return $this->select('documents.*, presets.name as preset_name, account.first_name, account.last_name, department.office_name')
            ->join('presets', 'documents.presets_id = presets.id', 'left')
            ->join('account', 'documents.account_id = account.id')
            ->join('department', 'account.department_id = department.id', 'left')
            ->where('documents.id', $id)
            ->first();
    }

    /**
     * Get all documents with details
     */
    public function getDocumentsWithDetails($limit = null)
    {
        $builder = $this->select('documents.*, presets.name as preset_name, account.first_name, account.last_name, department.office_name')
            ->join('presets', 'documents.presets_id = presets.id', 'left')
            ->join('account', 'documents.account_id = account.id')
            ->join('department', 'account.department_id = department.id', 'left')
            ->orderBy('documents.dt_created', 'DESC');
        
        if ($limit !== null) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }

    /**
     * Get documents by status
     */
    public function getDocumentsByStatus($status, $limit = null)
    {
        $builder = $this->select('documents.*, presets.name as preset_name, account.first_name, account.last_name')
            ->join('presets', 'documents.presets_id = presets.id', 'left')
            ->join('account', 'documents.account_id = account.id')
            ->where('documents.status', $status)
            ->orderBy('documents.dt_created', 'DESC');
        
        if ($limit !== null) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }

    /**
     * Get documents by account
     */
    public function getDocumentsByAccount($accountId)
    {
        return $this->select('documents.*, presets.name as preset_name')
            ->join('presets', 'documents.presets_id = presets.id', 'left')
            ->where('documents.account_id', $accountId)
            ->orderBy('documents.dt_created', 'DESC')
            ->findAll();
    }

    /**
     * Get documents for a specific department (documents currently in that department)
     */
    public function getDocumentsByDepartment($departmentName)
    {
        return $this->select('documents.*, presets.name as preset_name, account.first_name, account.last_name')
            ->join('presets', 'documents.presets_id = presets.id', 'left')
            ->join('account', 'documents.account_id = account.id', 'left')
            ->where('documents.current_office', $departmentName)
            ->where('documents.status !=', 'completed')
            ->where('documents.status !=', 'rejected')
            ->orderBy('documents.dt_created', 'DESC')
            ->findAll();
    }

    /**
     * Get documents for a department with filters
     * Shows documents that are either currently in the department OR authorized for the department
     * EXCLUDES documents created by the same department
     * EXCLUDES completed documents
     */
    public function getDocumentsByDepartmentWithFilters($departmentName, $filters = [])
    {
        $query = $this->select('documents.*, presets.name as preset_name, account.first_name, account.last_name, department.office_name as creator_department')
            ->join('presets', 'documents.presets_id = presets.id', 'left')
            ->join('account', 'documents.account_id = account.id', 'left')
            ->join('department', 'account.department_id = department.id', 'left')
            ->groupStart()
                // Documents currently in this department
                ->where('documents.current_office', $departmentName)
                // OR documents authorized for this department (even if not currently here)
                ->orGroupStart()
                    ->where('documents.authorized_departments IS NOT NULL')
                    ->where('documents.authorized_departments !=', '')
                    ->like('documents.authorized_departments', '"' . $this->escapeLikeString($departmentName) . '"')
                ->groupEnd()
            ->groupEnd()
            // EXCLUDE documents created by the same department
            ->where('department.office_name !=', $departmentName)
            // EXCLUDE completed documents
            ->where('documents.status !=', 'completed')
            // EXCLUDE rejected documents
            ->where('documents.status !=', 'rejected');

        // Apply filters
        if (isset($filters['status']) && !empty($filters['status'])) {
            $query->where('documents.status', $filters['status']);
        }

        if (isset($filters['type']) && !empty($filters['type'])) {
            $query->where('documents.document_type', $filters['type']);
        }

        if (isset($filters['search']) && !empty($filters['search'])) {
            $searchTerm = $filters['search'];
            $query->groupStart()
                ->like('documents.title', $searchTerm)
                ->orLike('documents.barcode_number', $searchTerm)
                ->orLike('documents.information', $searchTerm)
                ->groupEnd();
        }

        return $query->orderBy('documents.dt_created', 'DESC')->findAll();
    }

    /**
     * Search documents within a department
     * Shows documents that are either currently in the department OR authorized for the department
     * EXCLUDES documents created by the same department
     * EXCLUDES completed documents
     */
    public function searchDocumentsInDepartment($departmentName, $searchTerm)
    {
        return $this->select('documents.*, presets.name as preset_name, account.first_name, account.last_name, department.office_name as creator_department')
            ->join('presets', 'documents.presets_id = presets.id', 'left')
            ->join('account', 'documents.account_id = account.id', 'left')
            ->join('department', 'account.department_id = department.id', 'left')
            ->groupStart()
                // Documents currently in this department
                ->where('documents.current_office', $departmentName)
                // OR documents authorized for this department (even if not currently here)
                ->orGroupStart()
                    ->where('documents.authorized_departments IS NOT NULL')
                    ->where('documents.authorized_departments !=', '')
                    ->like('documents.authorized_departments', '"' . $this->escapeLikeString($departmentName) . '"')
                ->groupEnd()
            ->groupEnd()
            // EXCLUDE documents created by the same department
            ->where('department.office_name !=', $departmentName)
            // EXCLUDE completed documents
            ->where('documents.status !=', 'completed')
            // EXCLUDE rejected documents
            ->where('documents.status !=', 'rejected')
            ->groupStart()
                ->like('documents.title', $searchTerm)
                ->orLike('documents.barcode_number', $searchTerm)
                ->orLike('documents.information', $searchTerm)
                ->groupEnd()
            ->orderBy('documents.dt_created', 'DESC')
            ->findAll();
    }

    /**
     * Get documents by preset
     */
    public function getDocumentsByPreset($presetId)
    {
        return $this->select('documents.*, account.first_name, account.last_name, department.office_name')
            ->join('account', 'documents.account_id = account.id')
            ->join('department', 'account.department_id = department.id', 'left')
            ->where('documents.presets_id', $presetId)
            ->orderBy('documents.dt_created', 'DESC')
            ->findAll();
    }

    /**
     * Get documents by type
     */
    public function getDocumentsByType($documentType, $limit = null)
    {
        $builder = $this->select('documents.*, presets.name as preset_name, account.first_name, account.last_name')
            ->join('presets', 'documents.presets_id = presets.id', 'left')
            ->join('account', 'documents.account_id = account.id')
            ->where('documents.document_type', $documentType)
            ->orderBy('documents.dt_created', 'DESC');
        
        if ($limit !== null) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }

    /**
     * Search documents
     */
    public function searchDocuments($searchTerm, $limit = null)
    {
        $builder = $this->select('documents.*, presets.name as preset_name, account.first_name, account.last_name')
            ->join('presets', 'documents.presets_id = presets.id', 'left')
            ->join('account', 'documents.account_id = account.id')
            ->groupStart()
                ->like('documents.title', $searchTerm)
                ->orLike('documents.barcode_number', $searchTerm)
                ->orLike('documents.information', $searchTerm)
                ->orLike('account.first_name', $searchTerm)
                ->orLike('account.last_name', $searchTerm)
            ->groupEnd()
            ->orderBy('documents.dt_created', 'DESC');
        
        if ($limit !== null) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }

    /**
     * Get document statistics
     */
    public function getDocumentStats()
    {
        $stats = [];
        
        // Total documents
        $stats['total'] = $this->countAllResults();
        
        // Documents by status
        $statusCounts = $this->select('status, COUNT(*) as count')
            ->groupBy('status')
            ->findAll();
        
        foreach ($statusCounts as $status) {
            $stats['by_status'][$status['status']] = $status['count'];
        }
        
        // Calculate pending as all non-completed documents (same as employee view)
        $completedCount = $this->where('status', 'completed')
            ->countAllResults();
        $stats['by_status']['pending'] = $stats['total'] - $completedCount;
        
        // Documents by type
        $typeCounts = $this->select('document_type, COUNT(*) as count')
            ->groupBy('document_type')
            ->findAll();
        
        foreach ($typeCounts as $type) {
            $stats['by_type'][$type['document_type']] = $type['count'];
        }
        
        return $stats;
    }

    /**
     * Get document statistics by account (user-specific)
     */
    public function getDocumentStatsByAccount($accountId)
    {
        $stats = [];
        
        // Total documents for this account
        $stats['total'] = $this->where('account_id', $accountId)->countAllResults();
        
        // Documents by status for this account
        $statusCounts = $this->select('status, COUNT(*) as count')
            ->where('account_id', $accountId)
            ->groupBy('status')
            ->findAll();
        
        foreach ($statusCounts as $status) {
            $stats['by_status'][$status['status']] = $status['count'];
        }
        
        // Calculate pending as all non-completed documents
        $completedCount = $this->where('account_id', $accountId)
            ->where('status', 'completed')
            ->countAllResults();
        $stats['by_status']['pending'] = $stats['total'] - $completedCount;
        
        // Documents by type for this account
        $typeCounts = $this->select('document_type, COUNT(*) as count')
            ->where('account_id', $accountId)
            ->groupBy('document_type')
            ->findAll();
        
        foreach ($typeCounts as $type) {
            $stats['by_type'][$type['document_type']] = $type['count'];
        }
        
        return $stats;
    }

    /**
     * Update document status
     */
    public function updateStatus($id, $status)
    {
        return $this->update($id, ['status' => $status]);
    }

    /**
     * Escape special characters for LIKE queries
     * This prevents SQL injection when using LIKE with user input
     */
    private function escapeLikeString($string)
    {
        $db = \Config\Database::connect();
        return $db->escapeLikeString($string);
    }

    /**
     * Get documents created by a specific user with filters
     */
    public function getDocumentsByCreatorWithFilters($userId, $filters = [])
    {
        $query = $this->select('documents.*, presets.name as preset_name, account.first_name, account.last_name')
            ->join('presets', 'documents.presets_id = presets.id', 'left')
            ->join('account', 'documents.account_id = account.id', 'left')
            ->where('documents.account_id', $userId);

        // Apply filters
        if (isset($filters['status']) && !empty($filters['status'])) {
            $query->where('documents.status', $filters['status']);
        }

        if (isset($filters['type']) && !empty($filters['type'])) {
            $query->where('documents.document_type', $filters['type']);
        }

        return $query->orderBy('documents.dt_created', 'DESC')->get()->getResultArray();
    }

    /**
     * Search documents created by a specific user
     */
    public function searchDocumentsByCreator($userId, $searchTerm)
    {
        return $this->select('documents.*, presets.name as preset_name, account.first_name, account.last_name')
            ->join('presets', 'documents.presets_id = presets.id', 'left')
            ->join('account', 'documents.account_id = account.id', 'left')
            ->where('documents.account_id', $userId)
            ->groupStart()
                ->like('documents.title', $searchTerm)
                ->orLike('documents.barcode_number', $searchTerm)
                ->orLike('documents.information', $searchTerm)
                ->groupEnd()
            ->orderBy('documents.dt_created', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Get document type statistics
     */
    public function getDocumentTypeStats()
    {
        return $this->select('document_type, COUNT(*) as count')
            ->groupBy('document_type')
            ->orderBy('count', 'DESC')
            ->findAll();
    }

    /**
     * Get department statistics
     */
    public function getDepartmentStats()
    {
        return $this->select('current_office, COUNT(*) as count')
            ->where('current_office IS NOT NULL')
            ->where('current_office !=', '')
            ->groupBy('current_office')
            ->orderBy('count', 'DESC')
            ->findAll();
    }

    /**
     * Get trends data for charts
     */
    public function getTrendsData($days = 30)
    {
        $startDate = date('Y-m-d', strtotime("-{$days} days"));
        
        return $this->select('DATE(dt_created) as date, COUNT(*) as count')
            ->where('dt_created >=', $startDate)
            ->groupBy('DATE(dt_created)')
            ->orderBy('date', 'ASC')
            ->findAll();
    }

    /**
     * Get pending approvals for a user
     */
    public function getPendingApprovals($userId, $userRole)
    {
        if ($userRole === 'admin') {
            // Admin can see all pending documents
            return $this->select('documents.*, presets.name as preset_name, account.first_name, account.last_name, department.office_name')
                ->join('presets', 'documents.presets_id = presets.id', 'left')
                ->join('account', 'documents.account_id = account.id', 'left')
                ->join('department', 'account.department_id = department.id', 'left')
                ->where('documents.status', 'pending')
                ->orderBy('documents.dt_created', 'DESC')
                ->limit(10)
                ->findAll();
        } else {
            // Regular users see documents in their department or assigned to them
            $accountModel = new \App\Models\AccountModel();
            $user = $accountModel->getAccountWithDepartment($userId);
            $userDepartment = $user['office_name'] ?? '';
            
            return $this->select('documents.*, presets.name as preset_name, account.first_name, account.last_name, department.office_name')
                ->join('presets', 'documents.presets_id = presets.id', 'left')
                ->join('account', 'documents.account_id = account.id', 'left')
                ->join('department', 'account.department_id = department.id', 'left')
                ->where('documents.status', 'pending')
                ->where('documents.current_office', $userDepartment)
                ->orderBy('documents.dt_created', 'DESC')
                ->limit(10)
                ->findAll();
        }
    }

    /**
     * Check if a document has been forwarded to a specific department
     * This verifies that the previous department has completed and forwarded the document
     */
    public function hasBeenForwardedToDepartment($documentId, $departmentName)
    {
        if (empty($departmentName)) {
            return false;
        }

        try {
            $db = \Config\Database::connect();
            
            // Check document_history table for forward action to this department
            $query = $db->table('document_history')
                ->where('document_id', $documentId)
                ->groupStart()
                    ->where('action', 'forwarded')
                    ->orWhere('action', 'forward')
                ->groupEnd()
                ->where('to_office', $departmentName)
                ->get();
            
            $result = $query->getRow();
            
            return $result !== null;
        } catch (\Exception $e) {
            log_message('error', 'Failed to check if document forwarded to department: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get documents that have been forwarded to a specific department
     * Only shows documents where the previous department has completed and forwarded them
     * EXCLUDES documents that this department has already forwarded
     * EXCLUDES completed documents
     */
    public function getForwardedDocumentsByDepartment($departmentName, $filters = [])
    {
        if (empty($departmentName)) {
            return [];
        }

        try {
            $db = \Config\Database::connect();
            
            // Get document IDs that have been forwarded TO this department
            $forwardedToDocIds = $db->table('document_history')
                ->select('document_id')
                ->groupStart()
                    ->where('action', 'forwarded')
                    ->orWhere('action', 'forward')
                ->groupEnd()
                ->where('to_office', $departmentName)
                ->get()
                ->getResultArray();
            
            if (empty($forwardedToDocIds)) {
                return [];
            }
            
            // Get document IDs that have been forwarded BY this department (already processed)
            $forwardedByDocIds = $db->table('document_history')
                ->select('document_id')
                ->groupStart()
                    ->where('action', 'forwarded')
                    ->orWhere('action', 'forward')
                ->groupEnd()
                ->where('from_office', $departmentName)
                ->get()
                ->getResultArray();
            
            // Extract document IDs
            $docIdsTo = array_column($forwardedToDocIds, 'document_id');
            $docIdsBy = array_column($forwardedByDocIds, 'document_id');
            
            // Get documents forwarded TO this department but NOT yet forwarded BY this department
            $pendingDocIds = array_diff($docIdsTo, $docIdsBy);
            
            if (empty($pendingDocIds)) {
                return [];
            }
            
            // Build query to get document details with forwarded date
            // First, get the forwarded dates for each document
            $forwardedDates = [];
            foreach ($pendingDocIds as $docId) {
                $historyRecord = $db->table('document_history')
                    ->select('action_date')
                    ->where('document_id', $docId)
                    ->groupStart()
                        ->where('action', 'forwarded')
                        ->orWhere('action', 'forward')
                    ->groupEnd()
                    ->where('to_office', $departmentName)
                    ->orderBy('action_date', 'DESC')
                    ->get()
                    ->getRowArray();
                
                if ($historyRecord) {
                    $forwardedDates[$docId] = $historyRecord['action_date'];
                }
            }
            
            $query = $this->select('documents.*, presets.name as preset_name, account.first_name, account.last_name, department.office_name as creator_department')
                ->join('presets', 'documents.presets_id = presets.id', 'left')
                ->join('account', 'documents.account_id = account.id', 'left')
                ->join('department', 'account.department_id = department.id', 'left')
                ->whereIn('documents.id', $pendingDocIds);
                // Keep completed and rejected documents visible in inbox

            // Apply filters
            if (isset($filters['status']) && !empty($filters['status'])) {
                $query->where('documents.status', $filters['status']);
            }

            if (isset($filters['type']) && !empty($filters['type'])) {
                $query->where('documents.document_type', $filters['type']);
            }

            if (isset($filters['search']) && !empty($filters['search'])) {
                $searchTerm = $filters['search'];
                $query->groupStart()
                    ->like('documents.title', $searchTerm)
                    ->orLike('documents.barcode_number', $searchTerm)
                    ->orLike('documents.information', $searchTerm)
                    ->groupEnd();
            }

            $documents = $query->orderBy('documents.dt_created', 'DESC')->findAll();
            
            // Add forwarded_date to each document
            foreach ($documents as &$doc) {
                $doc['forwarded_date'] = $forwardedDates[$doc['id']] ?? $doc['dt_created'];
            }
            
            return $documents;
        } catch (\Exception $e) {
            log_message('error', 'Failed to get forwarded documents: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Search forwarded documents within a department
     * Only shows documents that have been forwarded to this department
     * EXCLUDES documents that this department has already forwarded
     * EXCLUDES completed documents
     */
    public function searchForwardedDocumentsInDepartment($departmentName, $searchTerm)
    {
        if (empty($departmentName)) {
            return [];
        }

        try {
            $db = \Config\Database::connect();
            
            // Get document IDs that have been forwarded TO this department
            $forwardedToDocIds = $db->table('document_history')
                ->select('document_id')
                ->groupStart()
                    ->where('action', 'forwarded')
                    ->orWhere('action', 'forward')
                ->groupEnd()
                ->where('to_office', $departmentName)
                ->get()
                ->getResultArray();
            
            if (empty($forwardedToDocIds)) {
                return [];
            }
            
            // Get document IDs that have been forwarded BY this department (already processed)
            $forwardedByDocIds = $db->table('document_history')
                ->select('document_id')
                ->groupStart()
                    ->where('action', 'forwarded')
                    ->orWhere('action', 'forward')
                ->groupEnd()
                ->where('from_office', $departmentName)
                ->get()
                ->getResultArray();
            
            // Extract document IDs
            $docIdsTo = array_column($forwardedToDocIds, 'document_id');
            $docIdsBy = array_column($forwardedByDocIds, 'document_id');
            
            // Get documents forwarded TO this department but NOT yet forwarded BY this department
            $pendingDocIds = array_diff($docIdsTo, $docIdsBy);
            
            if (empty($pendingDocIds)) {
                return [];
            }
            
            // Get the forwarded dates for each document
            $forwardedDates = [];
            foreach ($pendingDocIds as $docId) {
                $historyRecord = $db->table('document_history')
                    ->select('action_date')
                    ->where('document_id', $docId)
                    ->groupStart()
                        ->where('action', 'forwarded')
                        ->orWhere('action', 'forward')
                    ->groupEnd()
                    ->where('to_office', $departmentName)
                    ->orderBy('action_date', 'DESC')
                    ->get()
                    ->getRowArray();
                
                if ($historyRecord) {
                    $forwardedDates[$docId] = $historyRecord['action_date'];
                }
            }
            
            $documents = $this->select('documents.*, presets.name as preset_name, account.first_name, account.last_name, department.office_name as creator_department')
                ->join('presets', 'documents.presets_id = presets.id', 'left')
                ->join('account', 'documents.account_id = account.id', 'left')
                ->join('department', 'account.department_id = department.id', 'left')
                ->whereIn('documents.id', $pendingDocIds)
                // Keep completed and rejected documents visible in inbox
                ->groupStart()
                    ->like('documents.title', $searchTerm)
                    ->orLike('documents.barcode_number', $searchTerm)
                    ->orLike('documents.information', $searchTerm)
                ->groupEnd()
                ->orderBy('documents.dt_created', 'DESC')
                ->findAll();
            
            // Add forwarded_date to each document
            foreach ($documents as &$doc) {
                $doc['forwarded_date'] = $forwardedDates[$doc['id']] ?? $doc['dt_created'];
            }
            
            return $documents;
        } catch (\Exception $e) {
            log_message('error', 'Failed to search forwarded documents: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get documents that have been forwarded BY this department
     * Shows documents that the department has already processed and forwarded
     */
    public function getDocumentsForwardedByDepartment($departmentName, $limit = 100)
    {
        if (empty($departmentName)) {
            return [];
        }

        try {
            $db = \Config\Database::connect();
            
            // Get document IDs that have been forwarded BY this department
            $forwardedByDocIds = $db->table('document_history')
                ->select('document_id, action_date')
                ->groupStart()
                    ->where('action', 'forwarded')
                    ->orWhere('action', 'forward')
                ->groupEnd()
                ->where('from_office', $departmentName)
                ->orderBy('action_date', 'DESC')
                ->limit($limit)
                ->get()
                ->getResultArray();
            
            if (empty($forwardedByDocIds)) {
                return [];
            }
            
            // Extract document IDs and forwarded dates
            $docIds = array_column($forwardedByDocIds, 'document_id');
            $forwardedDates = [];
            foreach ($forwardedByDocIds as $record) {
                // Keep the most recent forward date for each document
                if (!isset($forwardedDates[$record['document_id']])) {
                    $forwardedDates[$record['document_id']] = $record['action_date'];
                }
            }
            
            // Get document details (exclude completed and rejected)
            $documents = $this->select('documents.*, presets.name as preset_name, account.first_name, account.last_name, department.office_name as creator_department')
                ->join('presets', 'documents.presets_id = presets.id', 'left')
                ->join('account', 'documents.account_id = account.id', 'left')
                ->join('department', 'account.department_id = department.id', 'left')
                ->whereIn('documents.id', $docIds)
                ->whereNotIn('documents.status', ['completed', 'rejected'])
                ->orderBy('documents.dt_updated', 'DESC')
                ->findAll();
            
            // Add forwarded_date to each document
            foreach ($documents as &$doc) {
                $doc['forwarded_date'] = $forwardedDates[$doc['id']] ?? $doc['dt_updated'];
            }
            
            return $documents;
        } catch (\Exception $e) {
            log_message('error', 'Failed to get documents forwarded by department: ' . $e->getMessage());
            return [];
        }
    }
}
