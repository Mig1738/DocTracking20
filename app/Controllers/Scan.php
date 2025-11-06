<?php

namespace App\Controllers;

use App\Models\DocumentModel;
use App\Models\SystemLogModel;
use App\Models\DocumentHistoryModel;
use CodeIgniter\HTTP\ResponseInterface;

class Scan extends BaseController
{
    protected $documentModel;
    protected $systemLogModel;
    protected $documentHistoryModel;

    public function __construct()
    {
        $this->documentModel = new DocumentModel();
        $this->systemLogModel = new SystemLogModel();
        $this->documentHistoryModel = new DocumentHistoryModel();
    }

    /**
     * Display the scan document page
     */
    public function scanner()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth');
        }

        $data = [
            'title' => 'Scan Document',
            'user' => session()->get('user')
        ];

        return view('Employee/scan/document_scanner', $data);
    }

    /**
     * Preview the action that will be taken for a scanned barcode (without executing it)
     */
    public function previewScan()
    {
        if (!session()->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated',
                'redirect' => base_url('/auth')
            ]);
        }

        $barcode = $this->request->getPost('barcode');
        
        if (empty($barcode)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Barcode is required'
            ]);
        }

        // Trim whitespace and normalize barcode
        $barcode = trim($barcode);

        // Find document by barcode (case insensitive)
        $document = $this->documentModel->where('UPPER(barcode_number)', strtoupper($barcode))->first();

        if (!$document) {
            // Try exact match as fallback
            $document = $this->documentModel->where('barcode_number', $barcode)->first();
        }

        if (!$document) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document not found with barcode: ' . $barcode
            ]);
        }

        // Get user ID safely
        $userId = session()->get('user_id') ?? session()->get('user')['id'] ?? 1;
        
        // Check if user's department is authorized to access this document
        $accountModel = new \App\Models\AccountModel();
        $userInfo = $accountModel->getAccountWithDepartment($userId);
        $userDepartment = $userInfo['office_name'] ?? null;
        
        if ($userDepartment && !$this->documentModel->isDepartmentAuthorized($document['id'], $userDepartment)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Access denied.'
            ]);
        }
        
        // Determine what action would be taken (without executing it)
        $actionPreview = $this->previewAutoAction($document, $userDepartment, $userId);

        return $this->response->setJSON($actionPreview);
    }

    /**
     * Process the scanned barcode with automatic receive/forward
     */
    public function processScan()
    {
        if (!session()->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated',
                'redirect' => base_url('/auth')
            ]);
        }

        $barcode = $this->request->getPost('barcode');
        $confirmed = $this->request->getPost('confirmed') === 'true' || $this->request->getPost('confirmed') === true;
        $approvalAction = $this->request->getPost('approval_action'); // 'approve' or 'reject'
        $comments = $this->request->getPost('comments'); // User comments from textarea
        
        if (empty($barcode)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Barcode is required'
            ]);
        }

        // Trim whitespace and normalize barcode
        $barcode = trim($barcode);

        // Find document by barcode (case insensitive)
        $document = $this->documentModel->where('UPPER(barcode_number)', strtoupper($barcode))->first();

        if (!$document) {
            // Try exact match as fallback
            $document = $this->documentModel->where('barcode_number', $barcode)->first();
        }

        if (!$document) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document not found with barcode: ' . $barcode
            ]);
        }

        // Get user ID safely
        $userId = session()->get('user_id') ?? session()->get('user')['id'] ?? 1;
        
        // Check if user's department is authorized to access this document
        $accountModel = new \App\Models\AccountModel();
        $userInfo = $accountModel->getAccountWithDepartment($userId);
        $userDepartment = $userInfo['office_name'] ?? null;
        
        if ($userDepartment && !$this->documentModel->isDepartmentAuthorized($document['id'], $userDepartment)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Access denied.'
            ]);
        }
        
        // If not confirmed, check if we need approval first or just confirmation
        if (!$confirmed && empty($approvalAction)) {
            // Check if approval is needed before showing confirmation
            $hasReceived = $this->hasOfficeReceivedDocument($document['id'], $userDepartment);
            $hasApproved = $this->hasOfficeApprovedDocument($document['id'], $userDepartment);
            $isCreator = $this->documentModel->isDocumentCreator($document['id'], $userId);
            
            // Debug logging
            log_message('debug', "Scan check - Doc ID: {$document['id']}, Dept: {$userDepartment}, hasReceived: " . ($hasReceived ? 'true' : 'false') . ", hasApproved: " . ($hasApproved ? 'true' : 'false') . ", isCreator: " . ($isCreator ? 'true' : 'false'));
            
            // If document is received but not approved, don't show confirmation - execute the action to get approval modal
            if ($hasReceived && !$hasApproved && !$isCreator) {
                log_message('debug', "Proceeding to approval step");
                // Let it proceed to executeAutoAction which will return needs_approval
                // Don't return preview here
            } else {
                log_message('debug', "Showing confirmation modal");
                // For other cases (forward, complete), show confirmation
                $actionPreview = $this->previewAutoAction($document, $userDepartment, $userId);
                $actionPreview['needs_confirmation'] = true;
                return $this->response->setJSON($actionPreview);
            }
        }
        
        // Log the scan activity (with error handling)
        try {
            $this->systemLogModel->insert([
                'user_id' => $userId,
                'action' => 'scan_document',
                'description' => 'Scanned document with barcode: ' . $barcode,
                'document_id' => $document['id'],
                'ip_address' => $this->request->getIPAddress(),
                'user_agent' => $this->request->getUserAgent()
            ]);
        } catch (Exception $e) {
            // Log error but don't fail the request
            log_message('error', 'Failed to log scan activity: ' . $e->getMessage());
        }

        // Determine and execute automatic action (receive, approve/reject, or forward)
        $actionResult = $this->executeAutoAction($document, $userDepartment, $userId, $approvalAction, $comments);

        return $this->response->setJSON($actionResult);
    }

    /**
     * Preview what action would be taken without executing it
     */
    private function previewAutoAction($document, $userDepartment, $userId)
    {
        // Check if document is already completed
        if (($document['status'] ?? '') === 'completed') {
            return [
                'success' => false,
                'message' => 'Document is already completed',
                'data' => [
                    'action' => 'none',
                    'document_id' => $document['id'],
                    'barcode' => $document['barcode_number'],
                    'document_title' => $document['title'] ?? $document['information'] ?? 'Untitled Document',
                    'current_office' => $document['current_office'],
                    'status' => $document['status'],
                    'information' => $document['information'] ?? null
                ]
            ];
        }

        // Check if user's department is the current office OR the next department in workflow
        $isCurrentOffice = $userDepartment && strcasecmp((string) $document['current_office'], (string) $userDepartment) === 0;
        
        // Also check if user's department is the next department in the workflow
        $isNextDepartment = false;
        if (!$isCurrentOffice) {
            $nextDepartments = $this->getNextWorkflowDepartmentsFromDocument($document, $document['current_office']);
            if (!empty($nextDepartments)) {
                foreach ($nextDepartments as $nextDept) {
                    if (strcasecmp((string) $nextDept, (string) $userDepartment) === 0) {
                        $isNextDepartment = true;
                        break;
                    }
                }
            }
        }
        
        // Check if user is the document creator
        $isCreator = $this->documentModel->isDocumentCreator($document['id'], $userId);
        
        // Check if document has been forwarded to this office
        $hasBeenForwardedToOffice = $this->hasDocumentBeenForwardedToOffice($document['id'], $userDepartment);
        
        // Allow scanning if:
        // 1. User is at current office, OR
        // 2. User is the next department in workflow AND document has been forwarded to them, OR
        // 3. User is the creator (can always process their own documents)
        if (!$isCurrentOffice && !$isNextDepartment) {
            return [
                'success' => false,
                'message' => 'Document is currently at: ' . ($document['current_office'] ?? 'another office'),
                'data' => [
                    'action' => 'none',
                    'document_id' => $document['id'],
                    'barcode' => $document['barcode_number'],
                    'document_title' => $document['title'] ?? $document['information'] ?? 'Untitled Document',
                    'current_office' => $document['current_office'],
                    'user_department' => $userDepartment,
                    'information' => $document['information'] ?? null
                ]
            ];
        }
        
        // Additional validation: If user is next department but document hasn't been forwarded to them yet
        if ($isNextDepartment && !$isCreator) {
            // Check if the current office has forwarded the document at all
            $currentOfficeHasForwarded = $this->hasCurrentOfficeForwardedDocument($document['id'], $document['current_office']);
            
            if (!$currentOfficeHasForwarded) {
                return [
                    'success' => false,
                    'message' => 'Access denied.',
                    'data' => [
                        'action' => 'none',
                        'document_id' => $document['id'],
                        'barcode' => $document['barcode_number'],
                        'document_title' => $document['title'] ?? $document['information'] ?? 'Untitled Document',
                        'current_office' => $document['current_office'],
                        'user_department' => $userDepartment,
                        'information' => $document['information'] ?? null
                    ]
                ];
            }
        }

        // Check if current office has already received the document
        $hasReceived = $this->hasOfficeReceivedDocument($document['id'], $userDepartment);
        
        // Check if current office has already forwarded the document
        $hasForwarded = $this->hasCurrentOfficeForwardedDocument($document['id'], $userDepartment);
        
        // If already forwarded, prevent duplicate forward
        if ($hasForwarded) {
            $forwardedTo = $this->getForwardedToOffice($document['id'], $userDepartment);
            $message = 'You already forwarded this document to ' . ($forwardedTo ?? 'another office') . '.';
            
            return [
                'success' => false,
                'message' => $message,
                'data' => [
                    'action' => 'none',
                    'document_id' => $document['id'],
                    'barcode' => $document['barcode_number'],
                    'document_title' => $document['title'] ?? $document['information'] ?? 'Untitled Document',
                    'current_office' => $document['current_office'],
                    'user_department' => $userDepartment,
                    'forwarded_to' => $forwardedTo,
                    'information' => $document['information'] ?? null
                ]
            ];
        }
        
        // Get next department for forward action
        $nextDepartments = $this->getNextWorkflowDepartmentsFromDocument($document, $userDepartment);
        $nextDepartment = !empty($nextDepartments) ? $nextDepartments[0] : null;
        
        // Determine which action will be taken
        if ($isCreator && !$hasReceived) {
            // ACTION: FORWARD (creator doesn't need to receive)
            if (empty($nextDepartment)) {
                return [
                    'success' => true,
                    'message' => 'This will complete the document workflow',
                    'data' => [
                        'action' => 'complete',
                        'action_label' => 'Complete',
                        'document_id' => $document['id'],
                        'barcode' => $document['barcode_number'],
                        'document_title' => $document['title'] ?? $document['information'] ?? 'Untitled Document',
                        'current_office' => $userDepartment,
                        'information' => $document['information'] ?? null
                    ]
                ];
            }
            return [
                'success' => true,
                'message' => 'This will forward the document to ' . $nextDepartment,
                'data' => [
                    'action' => 'forward',
                    'action_label' => 'Forward',
                    'document_id' => $document['id'],
                    'barcode' => $document['barcode_number'],
                    'document_title' => $document['title'] ?? $document['information'] ?? 'Untitled Document',
                    'from_office' => $userDepartment,
                    'to_office' => $nextDepartment,
                    'information' => $document['information'] ?? null
                ]
            ];
        } elseif (!$hasReceived) {
            // ACTION: RECEIVE (non-creator needs to receive first)
            return [
                'success' => true,
                'message' => 'This will receive the document at ' . $userDepartment,
                'data' => [
                    'action' => 'receive',
                    'action_label' => 'Receive',
                    'document_id' => $document['id'],
                    'barcode' => $document['barcode_number'],
                    'document_title' => $document['title'] ?? $document['information'] ?? 'Untitled Document',
                    'current_office' => $userDepartment,
                    'information' => $document['information'] ?? null
                ]
            ];
        } else {
            // ACTION: FORWARD (already received, now forward)
            if (empty($nextDepartment)) {
                return [
                    'success' => true,
                    'message' => 'This will complete the document workflow',
                    'data' => [
                        'action' => 'complete',
                        'action_label' => 'Complete',
                        'document_id' => $document['id'],
                        'barcode' => $document['barcode_number'],
                        'document_title' => $document['title'] ?? $document['information'] ?? 'Untitled Document',
                        'current_office' => $userDepartment,
                        'information' => $document['information'] ?? null
                    ]
                ];
            }
            return [
                'success' => true,
                'message' => 'This will forward the document to ' . $nextDepartment,
                'data' => [
                    'action' => 'forward',
                    'action_label' => 'Forward',
                    'document_id' => $document['id'],
                    'barcode' => $document['barcode_number'],
                    'document_title' => $document['title'] ?? $document['information'] ?? 'Untitled Document',
                    'from_office' => $userDepartment,
                    'to_office' => $nextDepartment,
                    'information' => $document['information'] ?? null
                ]
            ];
        }
    }

    /**
     * Determine and execute automatic action based on document state
     */
    private function executeAutoAction($document, $userDepartment, $userId, $approvalAction = null, $comments = null)
    {
        // Check if document is already completed
        if (($document['status'] ?? '') === 'completed') {
            return [
                'success' => false,
                'message' => 'Document is already completed',
                'data' => [
                    'action' => 'none',
                    'document_id' => $document['id'],
                    'barcode' => $document['barcode_number'],
                    'current_office' => $document['current_office'],
                    'status' => $document['status'],
                    'information' => $document['information'] ?? null
                ]
            ];
        }
        
        // Check if document is rejected
        if (($document['status'] ?? '') === 'rejected') {
            return [
                'success' => false,
                'message' => 'Document has been rejected and cannot be processed further',
                'data' => [
                    'action' => 'none',
                    'document_id' => $document['id'],
                    'barcode' => $document['barcode_number'],
                    'current_office' => $document['current_office'],
                    'status' => $document['status'],
                    'information' => $document['information'] ?? null
                ]
            ];
        }

        // Check if user's department is the current office OR the next department in workflow
        $isCurrentOffice = $userDepartment && strcasecmp((string) $document['current_office'], (string) $userDepartment) === 0;
        
        // Also check if user's department is the next department in the workflow
        $isNextDepartment = false;
        if (!$isCurrentOffice) {
            $nextDepartments = $this->getNextWorkflowDepartmentsFromDocument($document, $document['current_office']);
            if (!empty($nextDepartments)) {
                foreach ($nextDepartments as $nextDept) {
                    if (strcasecmp((string) $nextDept, (string) $userDepartment) === 0) {
                        $isNextDepartment = true;
                        break;
                    }
                }
            }
        }
        
        // Check if user is the document creator
        $isCreator = $this->documentModel->isDocumentCreator($document['id'], $userId);
        
        // Check if document has been forwarded to this office (or if user is creator at current office)
        $hasBeenForwardedToOffice = $this->hasDocumentBeenForwardedToOffice($document['id'], $userDepartment);
        
        // Debug logging
        log_message('debug', "Scanner validation - User Dept: {$userDepartment}, Current Office: {$document['current_office']}, isCurrentOffice: " . ($isCurrentOffice ? 'true' : 'false') . ", isNextDepartment: " . ($isNextDepartment ? 'true' : 'false') . ", hasBeenForwardedToOffice: " . ($hasBeenForwardedToOffice ? 'true' : 'false'));
        
        // Allow scanning if:
        // 1. User is at current office, OR
        // 2. User is the next department in workflow AND document has been forwarded to them, OR
        // 3. User is the creator (can always process their own documents)
        if (!$isCurrentOffice && !$isNextDepartment) {
            return [
                'success' => false,
                'message' => 'Document is currently at: ' . ($document['current_office'] ?? 'another office'),
                'data' => [
                    'action' => 'none',
                    'document_id' => $document['id'],
                    'barcode' => $document['barcode_number'],
                    'current_office' => $document['current_office'],
                    'user_department' => $userDepartment,
                    'information' => $document['information'] ?? null
                ]
            ];
        }
        
        // Additional validation: If user is next department but document hasn't been forwarded to them yet
        // IMPORTANT: We need to check if there's ANY forward action from the current office
        // not just if it was forwarded to this specific office
        if ($isNextDepartment && !$isCreator) {
            // Check if the current office has forwarded the document at all
            $currentOfficeHasForwarded = $this->hasCurrentOfficeForwardedDocument($document['id'], $document['current_office']);
            
            if (!$currentOfficeHasForwarded) {
                return [
                    'success' => false,
                    'message' => 'Access denied.',
                    'data' => [
                        'action' => 'none',
                        'document_id' => $document['id'],
                        'barcode' => $document['barcode_number'],
                        'current_office' => $document['current_office'],
                        'user_department' => $userDepartment,
                        'information' => $document['information'] ?? null
                    ]
                ];
            }
        }

        // Check if current office has already received the document
        $hasReceived = $this->hasOfficeReceivedDocument($document['id'], $userDepartment);
        
        // Check if current office has approved the document
        $hasApproved = $this->hasOfficeApprovedDocument($document['id'], $userDepartment);
        
        // Debug logging for approval status
        log_message('debug', "Approval check - Doc ID: {$document['id']}, Dept: {$userDepartment}, hasApproved: " . ($hasApproved ? 'true' : 'false') . ", approvalAction: " . ($approvalAction ?? 'null') . ", hasReceived: " . ($hasReceived ? 'true' : 'false'));
        
        // Check if current office has already forwarded the document
        $hasForwarded = $this->hasCurrentOfficeForwardedDocument($document['id'], $userDepartment);
        
        // If already forwarded, prevent duplicate forward
        if ($hasForwarded) {
            $forwardedTo = $this->getForwardedToOffice($document['id'], $userDepartment);
            $message = 'You already forwarded this document to ' . ($forwardedTo ?? 'another office') . '.';
            
            return [
                'success' => false,
                'message' => $message,
                'data' => [
                    'action' => 'none',
                    'document_id' => $document['id'],
                    'barcode' => $document['barcode_number'],
                    'current_office' => $document['current_office'],
                    'user_department' => $userDepartment,
                    'forwarded_to' => $forwardedTo,
                    'information' => $document['information'] ?? null
                ]
            ];
        }
        
        // 3-STEP WORKFLOW:
        // Step 1: RECEIVE (1st scan)
        // Step 2: APPROVE/REJECT (2nd scan - show modal)
        // Step 3: FORWARD (3rd scan - only if approved)
        
        if ($isCreator && !$hasReceived) {
            // ACTION: FORWARD (creator doesn't need to receive or approve)
            return $this->executeForwardAction($document, $userDepartment, $userId);
        } elseif (!$hasReceived) {
            // STEP 1: RECEIVE (1st scan - non-creator needs to receive first)
            return $this->executeReceiveAction($document, $userDepartment, $userId);
        } elseif ($approvalAction === 'reject') {
            // STEP 2: REJECT (user chose to reject)
            return $this->executeRejectAction($document, $userDepartment, $userId, $comments);
        } elseif ($approvalAction === 'approve') {
            // STEP 2: APPROVE (user chose to approve)
            log_message('debug', "Processing approval action for Doc ID: {$document['id']}, Dept: {$userDepartment}");
            return $this->executeApproveAction($document, $userDepartment, $userId, $comments);
        } elseif (!$hasApproved && $approvalAction === null) {
            // STEP 2: SHOW APPROVAL MODAL (2nd scan - need to approve or reject)
            return [
                'success' => true,
                'needs_approval' => true,
                'message' => 'Document received. Please approve or reject.',
                'data' => [
                    'action' => 'approval_required',
                    'document_id' => $document['id'],
                    'barcode' => $document['barcode_number'],
                    'document_title' => $document['title'] ?? $document['information'] ?? 'Untitled Document',
                    'current_office' => $userDepartment,
                    'information' => $document['information'] ?? null
                ]
            ];
        } elseif ($hasApproved) {
            // STEP 3: FORWARD or COMPLETE (3rd scan - already received and approved)
            // Check if there's a next department
            $nextDepartments = $this->getNextWorkflowDepartmentsFromDocument($document, $userDepartment);
            
            if (empty($nextDepartments)) {
                // No next department - complete the workflow
                return $this->executeCompleteAction($document, $userDepartment, $userId);
            } else {
                // Forward to next department
                return $this->executeForwardAction($document, $userDepartment, $userId);
            }
        } else {
            // Fallback - should not reach here
            return [
                'success' => false,
                'message' => 'Invalid workflow state',
                'data' => ['action' => 'error']
            ];
        }
    }

    /**
     * Execute receive action
     */
    private function executeReceiveAction($document, $userDepartment, $userId)
    {
        // Get user info for logging
        $accountModel = new \App\Models\AccountModel();
        $userInfo = $accountModel->getAccountWithDepartment($userId);
        $userName = $userInfo ? (($userInfo['first_name'] ?? '') . ' ' . ($userInfo['last_name'] ?? '')) : 'System';

        // Update document status
        $updateData = [
            'status' => 'processing',
            'current_office' => $userDepartment,
            'dt_updated' => date('Y-m-d H:i:s')
        ];

        // Update using direct database query
        $db = \Config\Database::connect();
        $setClause = [];
        $values = [];
        
        foreach ($updateData as $field => $value) {
            $setClause[] = "`$field` = ?";
            $values[] = $value;
        }
        
        $values[] = $document['id'];
        $sql = "UPDATE documents SET " . implode(', ', $setClause) . " WHERE id = ?";
        $query = $db->query($sql, $values);

        if ($query) {
            // Log document history
            try {
                $historyData = [
                    'from_office' => $document['current_office'],
                    'to_office' => $userDepartment,
                    'performed_by' => $userId,
                    'performed_by_name' => $userName,
                    'comments' => null,
                    'action_date' => date('Y-m-d H:i:s')
                ];
                $this->documentHistoryModel->logAction($document['id'], 'received', $historyData);
            } catch (Exception $e) {
                log_message('error', 'Failed to log receive action: ' . $e->getMessage());
            }

            // Log system activity
            try {
                $this->systemLogModel->insert([
                    'activity_type' => 'document_received',
                    'activity_description' => "Document received at {$userDepartment}",
                    'activity_date' => date('Y-m-d H:i:s'),
                    'status' => 'success',
                    'ip_address' => $this->request->getIPAddress(),
                    'user_agent' => $this->request->getUserAgent(),
                    'documents_id' => $document['id']
                ]);
            } catch (Exception $e) {
                log_message('error', 'Failed to log system activity: ' . $e->getMessage());
            }

            return [
                'success' => true,
                'message' => 'Document by ' . $userDepartment,
                'data' => [
                    'action' => 'received',
                    'document_id' => $document['id'],
                    'barcode' => $document['barcode_number'],
                    'current_office' => $userDepartment,
                    'status' => 'processing',
                    'information' => $document['information'] ?? null,
                    'next_action' => 'Scan again to FORWARD to next office'
                ]
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Failed to update document status',
                'data' => ['action' => 'error']
            ];
        }
    }

    /**
     * Execute approve action
     */
    private function executeApproveAction($document, $userDepartment, $userId, $comments = null)
    {
        // Get user info for logging
        $accountModel = new \App\Models\AccountModel();
        $userInfo = $accountModel->getAccountWithDepartment($userId);
        $userName = $userInfo ? (($userInfo['first_name'] ?? '') . ' ' . ($userInfo['last_name'] ?? '')) : 'System';

        log_message('debug', "Executing approve action - Doc ID: {$document['id']}, Dept: {$userDepartment}, User: {$userName}");

        // Document remains in processing status after approval
        // No need to update document status, just log the approval

        // Prepare comments for history
        // Always include "Document approved" in comments for approval detection
        $historyComments = 'Document approved';
        if (!empty($comments)) {
            $historyComments .= ' - ' . $comments;
        }

        // Log document history
        try {
            $historyData = [
                'from_office' => $userDepartment,
                'to_office' => $userDepartment,
                'performed_by' => $userId,
                'performed_by_name' => $userName,
                'comments' => $historyComments,
                'action_date' => date('Y-m-d H:i:s')
            ];
            
            log_message('debug', "Logging approval with data: " . json_encode($historyData));
            
            $result = $this->documentHistoryModel->logAction($document['id'], 'approved', $historyData);
            
            if ($result) {
                log_message('debug', "Approval logged successfully with ID: " . $result);
                
                // Immediately verify the approval was saved
                $verifyApproval = $this->hasOfficeApprovedDocument($document['id'], $userDepartment);
                log_message('debug', "Verification - hasOfficeApprovedDocument returned: " . ($verifyApproval ? 'true' : 'false'));
            } else {
                log_message('error', "Failed to log approval - logAction returned false");
            }
        } catch (Exception $e) {
            log_message('error', 'Failed to log approve action: ' . $e->getMessage());
        }

        // Log system activity
        try {
            $this->systemLogModel->insert([
                'activity_type' => 'document_approved',
                'activity_description' => "Document approved at {$userDepartment}",
                'activity_date' => date('Y-m-d H:i:s'),
                'status' => 'success',
                'ip_address' => $this->request->getIPAddress(),
                'user_agent' => $this->request->getUserAgent(),
                'documents_id' => $document['id']
            ]);
        } catch (Exception $e) {
            log_message('error', 'Failed to log system activity: ' . $e->getMessage());
        }

        // Add a small delay to ensure database operations are committed
        usleep(100000); // 0.1 second delay
        
        return [
            'success' => true,
            'message' => 'Document approved by ' . $userDepartment,
            'data' => [
                'action' => 'approved',
                'document_id' => $document['id'],
                'barcode' => $document['barcode_number'],
                'current_office' => $userDepartment,
                'status' => 'processing',
                'information' => $document['information'] ?? null,
                'next_action' => 'Scan again to FORWARD to next office'
            ]
        ];
    }

    /**
     * Execute reject action
     */
    private function executeRejectAction($document, $userDepartment, $userId, $comments = null)
    {
        // Get user info for logging
        $accountModel = new \App\Models\AccountModel();
        $userInfo = $accountModel->getAccountWithDepartment($userId);
        $userName = $userInfo ? (($userInfo['first_name'] ?? '') . ' ' . ($userInfo['last_name'] ?? '')) : 'System';

        // Update document status to rejected
        $updateData = [
            'status' => 'rejected',
            'dt_updated' => date('Y-m-d H:i:s')
        ];

        // Update using direct database query
        $db = \Config\Database::connect();
        $setClause = [];
        $values = [];
        
        foreach ($updateData as $field => $value) {
            $setClause[] = "`$field` = ?";
            $values[] = $value;
        }
        
        $values[] = $document['id'];
        $sql = "UPDATE documents SET " . implode(', ', $setClause) . " WHERE id = ?";
        $query = $db->query($sql, $values);

        if ($query) {
            // Prepare comments for history
            $historyComments = $comments;
            
            // Log document history
            try {
                $historyData = [
                    'from_office' => $userDepartment,
                    'to_office' => 'rejected',
                    'performed_by' => $userId,
                    'performed_by_name' => $userName,
                    'comments' => $historyComments,
                    'action_date' => date('Y-m-d H:i:s')
                ];
                $this->documentHistoryModel->logAction($document['id'], 'rejected', $historyData);
            } catch (Exception $e) {
                log_message('error', 'Failed to log reject action: ' . $e->getMessage());
            }

            // Log system activity
            try {
                $this->systemLogModel->insert([
                    'activity_type' => 'document_rejected',
                    'activity_description' => "Document rejected at {$userDepartment} ",
                    'activity_date' => date('Y-m-d H:i:s'),
                    'status' => 'success',
                    'ip_address' => $this->request->getIPAddress(),
                    'user_agent' => $this->request->getUserAgent(),
                    'documents_id' => $document['id']
                ]);
            } catch (Exception $e) {
                log_message('error', 'Failed to log system activity: ' . $e->getMessage());
            }

            return [
                'success' => true,
                'message' => 'Document rejected by ' . $userDepartment . '',
                'data' => [
                    'action' => 'rejected',
                    'document_id' => $document['id'],
                    'current_office' => $userDepartment,
                    'barcode' => $document['barcode_number'],
                    'status' => 'rejected',
                    'information' => $document['information'] ?? null,
                    'next_action' => 'Document cannot be forwarded - workflow cancelled'
                ]
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Failed to reject document',
                'data' => ['action' => 'error']
            ];
        }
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
            
            log_message('debug', "Checking approval for Doc ID: {$documentId}, Office: {$officeName}");
            log_message('debug', "History entries: " . count($history));
            
            foreach ($history as $entry) {
                log_message('debug', "History entry - Action: {$entry['action']}, From: {$entry['from_office']}, To: {$entry['to_office']}, Comments: " . ($entry['comments'] ?? 'none'));
                
                // Check if this office has approved the document
                // Check both by action='approved' OR by comments containing 'Document approved'
                $isApprovalAction = strtolower(trim($entry['action'])) === 'approved';
                $isApprovalComment = !empty($entry['comments']) && strpos($entry['comments'], 'Document approved') !== false;
                
                // More flexible approval detection - check if this office performed the approval
                // Either from_office matches OR to_office matches (for cases where approval might be logged differently)
                $fromOfficeMatch = !empty($entry['from_office']) && strcasecmp(trim($entry['from_office']), $officeName) === 0;
                $toOfficeMatch = !empty($entry['to_office']) && strcasecmp(trim($entry['to_office']), $officeName) === 0;
                
                // Additional check: if action is 'approved' and either office matches, it's an approval
                if ($isApprovalAction && ($fromOfficeMatch || $toOfficeMatch)) {
                    log_message('debug', "Found approval by action from {$officeName} - Action: {$entry['action']}, From: {$entry['from_office']}, To: {$entry['to_office']}");
                    return true;
                }
                
                // Check by comments containing 'Document approved'
                if ($isApprovalComment && ($fromOfficeMatch || $toOfficeMatch)) {
                    log_message('debug', "Found approval by comment from {$officeName} - Action: {$entry['action']}, From: {$entry['from_office']}, To: {$entry['to_office']}, Comments: {$entry['comments']}");
                    return true;
                }
            }
        } catch (Exception $e) {
            log_message('error', 'Failed to check if office approved document: ' . $e->getMessage());
        }
        
        // Fallback: Direct database query to check for approvals
        try {
            $db = \Config\Database::connect();
            $query = $db->table('document_history')
                ->where('document_id', $documentId)
                ->where('action', 'approved')
                ->where('from_office', $officeName)
                ->where('to_office', $officeName)
                ->get();
            
            $result = $query->getRow();
            if ($result) {
                log_message('debug', "Found approval via direct database query for {$officeName}");
                return true;
            }
        } catch (Exception $e) {
            log_message('error', 'Failed to check approval via direct query: ' . $e->getMessage());
        }
        
        return false;
    }

    /**
     * Execute forward action
     */
    private function executeForwardAction($document, $userDepartment, $userId)
    {
        // Get next department in workflow
        $nextDepartments = $this->getNextWorkflowDepartmentsFromDocument($document, $userDepartment);
        
        if (empty($nextDepartments)) {
            // No next department, mark as completed
            return $this->executeCompleteAction($document, $userDepartment, $userId);
        }

        $nextDepartment = $nextDepartments[0];

        // Get user info for logging
        $accountModel = new \App\Models\AccountModel();
        $userInfo = $accountModel->getAccountWithDepartment($userId);
        $userName = $userInfo ? (($userInfo['first_name'] ?? '') . ' ' . ($userInfo['last_name'] ?? '')) : 'System';

        // Update document status only - current_office will change when next department scans/receives it
        $updateData = [
            'status' => 'processing',
            'dt_updated' => date('Y-m-d H:i:s')
        ];

        // Update using direct database query
        $db = \Config\Database::connect();
        $setClause = [];
        $values = [];
        
        foreach ($updateData as $field => $value) {
            $setClause[] = "`$field` = ?";
            $values[] = $value;
        }
        
        $values[] = $document['id'];
        $sql = "UPDATE documents SET " . implode(', ', $setClause) . " WHERE id = ?";
        $query = $db->query($sql, $values);

        if ($query) {
            // Log document history
            try {
                $historyData = [
                    'from_office' => $userDepartment,
                    'to_office' => $nextDepartment,
                    'performed_by' => $userId,
                    'performed_by_name' => $userName,
                    'comments' => null,
                    'action_date' => date('Y-m-d H:i:s')
                ];
                $this->documentHistoryModel->logAction($document['id'], 'forwarded', $historyData);
            } catch (Exception $e) {
                log_message('error', 'Failed to log forward action: ' . $e->getMessage());
            }

            // Log system activity
            try {
                $this->systemLogModel->insert([
                    'activity_type' => 'document_forwarded',
                    'activity_description' => "Document forwarded from {$userDepartment} to {$nextDepartment}",
                    'activity_date' => date('Y-m-d H:i:s'),
                    'status' => 'success',
                    'ip_address' => $this->request->getIPAddress(),
                    'user_agent' => $this->request->getUserAgent(),
                    'documents_id' => $document['id']
                ]);
            } catch (Exception $e) {
                log_message('error', 'Failed to log system activity: ' . $e->getMessage());
            }

            return [
                'success' => true,
                'message' => 'Document forwarded from ' . $userDepartment . ' to ' . $nextDepartment ,
                'data' => [
                    'action' => 'forwarded',
                    'document_id' => $document['id'],
                    'barcode' => $document['barcode_number'],
                    'from_office' => $userDepartment,
                    'to_office' => $nextDepartment,
                    'current_office' => $userDepartment,
                    'status' => 'processing',
                    'information' => $document['information'] ?? null,
                    'next_action' => 'Waiting for ' . $nextDepartment . ' to receive'
                ]
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Failed to forward document',
                'data' => ['action' => 'error']
            ];
        }
    }

    /**
     * Execute complete action when workflow is finished
     */
    private function executeCompleteAction($document, $userDepartment, $userId)
    {
        // Get user info for logging
        $accountModel = new \App\Models\AccountModel();
        $userInfo = $accountModel->getAccountWithDepartment($userId);
        $userName = $userInfo ? (($userInfo['first_name'] ?? '') . ' ' . ($userInfo['last_name'] ?? '')) : 'System';

        // Update document status
        $updateData = [
            'status' => 'completed',
            'current_office' => 'completed',
            'dt_updated' => date('Y-m-d H:i:s')
        ];

        // Update using direct database query
        $db = \Config\Database::connect();
        $setClause = [];
        $values = [];
        
        foreach ($updateData as $field => $value) {
            $setClause[] = "`$field` = ?";
            $values[] = $value;
        }
        
        $values[] = $document['id'];
        $sql = "UPDATE documents SET " . implode(', ', $setClause) . " WHERE id = ?";
        $query = $db->query($sql, $values);

        if ($query) {
            // Log document history
            try {
                $historyData = [
                    'from_office' => $userDepartment,
                    'to_office' => 'completed',
                    'performed_by' => $userId,
                    'performed_by_name' => $userName,
                    'comments' => null,
                    'action_date' => date('Y-m-d H:i:s')
                ];
                $this->documentHistoryModel->logAction($document['id'], 'completed', $historyData);
            } catch (Exception $e) {
                log_message('error', 'Failed to log complete action: ' . $e->getMessage());
            }

            // Log system activity
            try {
                $this->systemLogModel->insert([
                    'activity_type' => 'document_completed',
                    'activity_description' => "Document workflow completed at {$userDepartment}",
                    'activity_date' => date('Y-m-d H:i:s'),
                    'status' => 'success',
                    'ip_address' => $this->request->getIPAddress(),
                    'user_agent' => $this->request->getUserAgent(),
                    'documents_id' => $document['id']
                ]);
            } catch (Exception $e) {
                log_message('error', 'Failed to log system activity: ' . $e->getMessage());
            }

            return [
                'success' => true,
                'message' => '✓ Document COMPLETED!',
                'data' => [
                    'action' => 'completed',
                    'document_id' => $document['id'],
                    'barcode' => $document['barcode_number'],
                    'current_office' => 'completed',
                    'status' => 'completed',
                    'next_action' => 'Document is complete'
                ]
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Failed to complete document',
                'data' => ['action' => 'error']
            ];
        }
    }

    /**
     * Display document status page for office updates
     */
    public function documentStatus($barcode)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/auth');
        }

        // Trim whitespace and normalize barcode
        $barcode = trim($barcode);

        // Find document by barcode (case insensitive)
        $document = $this->documentModel->where('UPPER(barcode_number)', strtoupper($barcode))->first();

        if (!$document) {
            // Try exact match as fallback
            $document = $this->documentModel->where('barcode_number', $barcode)->first();
        }

        if (!$document) {
            return redirect()->to('/scan')->with('error', 'Document not found with barcode: ' . $barcode);
        }

        // Get user information and department context
        $userId = session()->get('user_id');
        $userRole = session()->get('role');
        $userInfo = null;
        $userDepartment = null;
        
        if ($userId) {
            $accountModel = new \App\Models\AccountModel();
            $userInfo = $accountModel->getAccountWithDepartment($userId);
            $userDepartment = $userInfo['office_name'] ?? null;
            
            // Check if user's department is authorized to access this document (admin and dev users have full access)
            if ($userRole !== 'admin' && $userRole !== 'dev' && $userDepartment && !$this->documentModel->isDepartmentAuthorized($document['id'], $userDepartment)) {
                return redirect()->to('/scan')->with('error', 'Access denied.');
            }
        }

        // Get document workflow information with real data
        $workflow = $this->getDocumentWorkflow($document['id']);

        // Get selected offices for forwarding
        $availableOffices = $this->getSelectedDepartmentsForForwarding($document, $userDepartment);

        $nextDepartments = $this->getNextWorkflowDepartmentsFromDocument($document, $userDepartment);
        $nextDepartment = $nextDepartments[0] ?? null;

        $isCurrentOffice = $userDepartment && strcasecmp((string) $document['current_office'], (string) $userDepartment) === 0;
        $isCompleted = ($document['status'] ?? '') === 'completed';
        
        // Check if user is the document creator
        $isCreator = $this->documentModel->isDocumentCreator($document['id'], $userId);
        
        // Check if current office has actually received the document by checking history
        $hasCurrentOfficeReceived = $this->hasOfficeReceivedDocument($document['id'], $userDepartment);
        
        // Can receive if: at current office, not completed, hasn't been received by current office yet, AND user is NOT the creator
        $canReceive = $isCurrentOffice && !$isCompleted && !$hasCurrentOfficeReceived && !$isCreator;
        
        // Can forward if: at current office, not completed, and either (has been received OR is creator), and next department exists
        $canForward = $isCurrentOffice && !$isCompleted && ($hasCurrentOfficeReceived || $isCreator) && !empty($nextDepartment);

        $data = [
            'title' => 'Document Status - ' . $barcode,
            'user' => session()->get('user'),
            'userInfo' => $userInfo,
            'userDepartment' => $userDepartment,
            'document' => $document,
            'workflow' => $workflow,
            'availableOffices' => $availableOffices,
            'barcode' => $barcode,
            'nextDepartment' => $nextDepartment,
            'isCurrentOffice' => $isCurrentOffice,
            'canReceive' => $canReceive,
            'canForward' => $canForward,
            'isCompleted' => $isCompleted
        ];

        return view('Employee/scan/document_status', $data);
    }

    /**
     * Update document status with workflow progression
     */
    public function updateDocumentStatus($barcode)
    {
        if (!session()->get('user_id')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Not authenticated',
                'redirect' => base_url('/auth')
            ]);
        }

        $action = $this->request->getPost('action');
        $status = $this->request->getPost('status');
        $notes = $this->request->getPost('notes');
        $office = $this->request->getPost('office');
        $forwardTo = $this->request->getPost('forward_to');

        if (empty($action)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Action is required'
            ]);
        }

        // Trim whitespace and normalize barcode
        $barcode = trim($barcode);

        // Find document by barcode (case insensitive)
        $document = $this->documentModel->where('UPPER(barcode_number)', strtoupper($barcode))->first();

        if (!$document) {
            // Try exact match as fallback
            $document = $this->documentModel->where('barcode_number', $barcode)->first();
        }

        if (!$document) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document not found'
            ]);
        }

        // Get workflow progression logic
        $workflowUpdate = $this->getWorkflowProgression($document, $action, $office, $forwardTo);
        
        // Prepare update data
        $updateData = [
            'dt_updated' => date('Y-m-d H:i:s')
        ];
        
        // Apply workflow updates
        $updateData = array_merge($updateData, $workflowUpdate);

        // Override with manual values if provided (but not for forwarded action)
        if ($status) {
            $updateData['status'] = $status;
        }
        // Only override current_office if not forwarding (forwarding uses workflow logic)
        if ($office && $action !== 'forwarded') {
            $updateData['current_office'] = $office;
        }

        // Update notes
        if ($notes) {
            $updateData['notes'] = $notes;
        }

        // Use direct database update for reliability
        $db = \Config\Database::connect();
        
        // Build the SET clause for the update
        $setClause = [];
        $values = [];
        
        foreach ($updateData as $field => $value) {
            $setClause[] = "`$field` = ?";
            $values[] = $value;
        }
        
        $values[] = $document['id']; // Add ID for WHERE clause
        
        $sql = "UPDATE documents SET " . implode(', ', $setClause) . " WHERE id = ?";
        
        $query = $db->query($sql, $values);

        if ($query) {
            // Get user ID and info
            $userId = session()->get('user_id') ?? session()->get('user')['id'] ?? 1;
            $accountModel = new \App\Models\AccountModel();
            $userInfo = $accountModel->getAccountWithDepartment($userId);

            // Create log message
            $logMessage = "Document action: {$action}";
            if ($office) {
                $logMessage .= " at {$office}";
            }
            if ($forwardTo) {
                $logMessage .= " - forwarded to {$forwardTo}";
            }
            if ($notes) {
                $logMessage .= " - Notes: {$notes}";
            }
            
            // Log the activity safely
            try {
                $this->systemLogModel->insert([
                    'activity_type' => 'document_workflow_updated',
                    'activity_description' => $logMessage,
                    'activity_date' => date('Y-m-d H:i:s'),
                    'status' => 'success',
                    'ip_address' => $this->request->getIPAddress(),
                    'user_agent' => $this->request->getUserAgent(),
                    'documents_id' => $document['id']
                ]);
            } catch (Exception $e) {
                // Log error but don't fail the request
                log_message('error', 'Failed to log document activity: ' . $e->getMessage());
            }

            // Log document history entry
            try {
                $historyData = [
                    'from_office' => $document['current_office'],
                    'to_office' => $updateData['current_office'] ?? $document['current_office'],
                    'performed_by' => $userId,
                    'performed_by_name' => $userInfo ? (($userInfo['first_name'] ?? '') . ' ' . ($userInfo['last_name'] ?? '')) : 'System',
                    'comments' => $notes,
                    'action_date' => date('Y-m-d H:i:s')
                ];

                $this->documentHistoryModel->logAction($document['id'], $action, $historyData);
            } catch (Exception $e) {
                log_message('error', 'Failed to record document history: ' . $e->getMessage());
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Document status updated successfully',
                'data' => [
                    'status' => $updateData['status'],
                    'current_office' => $updateData['current_office']
                ]
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document update failed'
            ]);
        }
    }

    /**
     * Get document workflow information
     */
    private function getDocumentWorkflow($documentId)
    {
        $document = $this->documentModel->find($documentId);
        
        if (!$document || !$document['presets_id']) {
            return [
                'current_step' => 1,
                'total_steps' => 1,
                'steps' => [
                    ['office' => 'Document Created', 'status' => 'completed']
                ]
            ];
        }

        // Get real workflow data from signatories table
        $signatoryModel = new \App\Models\SignatoryModel();
        $workflowSteps = $signatoryModel->getSignatoriesByPreset($document['presets_id']);
        
        if (empty($workflowSteps)) {
            return [
                'current_step' => 1,
                'total_steps' => 1,
                'steps' => [
                    ['office' => 'Document Created', 'status' => 'completed']
                ]
            ];
        }

        // Sort workflow steps by order
        usort($workflowSteps, function($a, $b) {
            return $a['order'] - $b['order'];
        });

        $currentOffice = $document['current_office'] ?? '';
        $documentStatus = $document['status'] ?? 'pending';
        
        $steps = [];
        $currentStepIndex = 0;
        
        // Add creation step
        $steps[] = [
            'office' => 'Document Created',
            'status' => $documentStatus === 'pending' ? 'current' : 'completed',
            'order' => 0
        ];
        
        // Add workflow steps
        foreach ($workflowSteps as $index => $step) {
            $stepStatus = 'pending';
            
            if ($documentStatus === 'pending') {
                $stepStatus = 'pending';
            } else if (strtolower($step['office_name']) === strtolower($currentOffice)) {
                $stepStatus = 'current';
                $currentStepIndex = $index + 1;
            } else if ($index < array_search($currentOffice, array_column($workflowSteps, 'office_name'))) {
                $stepStatus = 'completed';
            }
            
            $steps[] = [
                'office' => $step['office_name'],
                'status' => $stepStatus,
                'order' => $step['order']
            ];
        }
        
        return [
            'current_step' => $currentStepIndex + 1,
            'total_steps' => count($steps),
            'steps' => $steps
        ];
    }

    /**
     * Get workflow progression based on action and current state
     */
    private function getWorkflowProgression($document, $action, $currentOffice, $forwardTo)
    {
        $updateData = [];
        
        // Get the document's workflow steps
        $signatoryModel = new \App\Models\SignatoryModel();
        $workflowSteps = $signatoryModel->getSignatoriesByPreset($document['presets_id']);
        
        if (empty($workflowSteps)) {
            // No preset workflow, check for manual workflow
            $authorizedDepartments = [];
            if ($document && !empty($document['authorized_departments'])) {
                $authorizedDepartments = json_decode($document['authorized_departments'], true);
                if (!is_array($authorizedDepartments)) {
                    $authorizedDepartments = [];
                }
            }
            
            if (empty($authorizedDepartments)) {
                // No workflow defined at all, use simple status mapping
                $statusMap = [
                    'received' => 'processing',
                    'processing' => 'processing',
                    'reviewed' => 'review',
                    'approved' => 'approved',
                    'rejected' => 'rejected',
                    'forwarded' => 'processing',
                    'completed' => 'completed'
                ];
                
                $updateData['status'] = $statusMap[$action] ?? 'processing';
                
                // Set current office
                if ($currentOffice) {
                    $updateData['current_office'] = $currentOffice;
                }
                
                return $updateData;
            }
            
            // Handle manual workflow
            if ($action === 'forwarded') {
                // DO NOT update current_office here - it should only change when next department receives/scans
                // Just update the status to indicate document is being forwarded
                $updateData['status'] = 'processing';
                log_message('debug', "Manual workflow - Document forwarded, current_office will remain at: " . $document['current_office'] . " until next department receives it");
                return $updateData;
            } elseif ($action === 'received') {
                $updateData['status'] = 'processing';
                if ($currentOffice) {
                    $updateData['current_office'] = $currentOffice;
                }
                return $updateData;
            }
            
            // Other actions for manual workflow
            $statusMap = [
                'processing' => 'processing',
                'reviewed' => 'review',
                'approved' => 'approved',
                'rejected' => 'rejected',
                'completed' => 'completed'
            ];
            
            $updateData['status'] = $statusMap[$action] ?? 'processing';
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
        
        // If no current office is set, start at first step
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
                
            case 'forwarded':
                // DO NOT update current_office here - it should only change when next department receives/scans
                // Just update the status to indicate document is being forwarded
                $updateData['status'] = 'processing';
                log_message('debug', "Document forwarded - current_office will remain at: " . $document['current_office'] . " until next department receives it");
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
     * Get selected departments for forwarding
     * Returns only authorized departments for this document, excluding current office
     */
    private function getSelectedDepartmentsForForwarding($document = null, $userDepartment = null)
    {
        $departmentModel = new \App\Models\DepartmentModel();
        
        // Get authorized departments from the document
        $authorizedDepartments = [];
        if ($document && !empty($document['authorized_departments'])) {
            $authorizedDepartments = json_decode($document['authorized_departments'], true);
            if (!is_array($authorizedDepartments)) {
                $authorizedDepartments = [];
            }
        }
        
        // If no authorized departments are set, return all departments except current office
        if (empty($authorizedDepartments)) {
            if ($document && isset($document['current_office'])) {
                $departments = $departmentModel->where('office_name !=', $document['current_office'])->findAll();
            } else {
                $departments = $departmentModel->findAll();
            }
            return $departments;
        }
        
        // Filter departments to only include authorized ones, excluding current office
        $filteredDepartments = [];
        $allDepartments = $departmentModel->findAll();
        
        foreach ($allDepartments as $dept) {
            // Include department if it's authorized and not the current office
            if (in_array($dept['office_name'], $authorizedDepartments) && 
                $dept['office_name'] !== ($document['current_office'] ?? '')) {
                $filteredDepartments[] = $dept;
            }
        }
        
        return $filteredDepartments;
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
                // Check if this office has received the document (check to_office, not from_office)
                if (strtolower($entry['action']) === 'received' && 
                    !empty($entry['to_office']) &&
                    strcasecmp($entry['to_office'], $officeName) === 0) {
                    return true;
                }
            }
        } catch (Exception $e) {
            log_message('error', 'Failed to check if office received document: ' . $e->getMessage());
        }
        
        return false;
    }

    /**
     * Check if a document has been forwarded to an office
     * This validates that the office is authorized to receive/process the document
     */
    private function hasDocumentBeenForwardedToOffice($documentId, $officeName)
    {
        if (empty($officeName)) {
            return false;
        }
        
        try {
            $history = $this->documentHistoryModel->getDocumentHistory($documentId);
            
            // Debug: Log all forward actions
            log_message('debug', "Checking if document {$documentId} was forwarded to {$officeName}");
            foreach ($history as $entry) {
                $action = strtolower($entry['action']);
                if ($action === 'forwarded' || $action === 'forward') {
                    log_message('debug', "Found forward action: from '{$entry['from_office']}' to '{$entry['to_office']}'");
                }
            }
            
            foreach ($history as $entry) {
                // Check if document was forwarded to this office
                // Check both 'forwarded' and 'forward' since validation allows both
                $action = strtolower(trim($entry['action'] ?? ''));
                $toOffice = trim($entry['to_office'] ?? '');
                
                if (($action === 'forwarded' || $action === 'forward') && 
                    !empty($toOffice) &&
                    strcasecmp($toOffice, $officeName) === 0) {
                    log_message('debug', "Match found! Document was forwarded to {$officeName}");
                    return true;
                }
            }
            log_message('debug', "No forward action found for {$officeName}");
        } catch (Exception $e) {
            log_message('error', 'Failed to check if document forwarded to office: ' . $e->getMessage());
        }
        
        return false;
    }

    /**
     * Check if the current office has forwarded the document (to any office)
     * This is used to validate that the next department can receive the document
     */
    private function hasCurrentOfficeForwardedDocument($documentId, $currentOffice)
    {
        if (empty($currentOffice)) {
            return false;
        }
        
        try {
            $history = $this->documentHistoryModel->getDocumentHistory($documentId);
            
            log_message('debug', "Checking if {$currentOffice} has forwarded document {$documentId}");
            
            foreach ($history as $entry) {
                // Check if current office has forwarded the document
                $action = strtolower(trim($entry['action'] ?? ''));
                $fromOffice = trim($entry['from_office'] ?? '');
                
                if (($action === 'forwarded' || $action === 'forward') && 
                    !empty($fromOffice) &&
                    strcasecmp($fromOffice, $currentOffice) === 0) {
                    log_message('debug', "Match found! {$currentOffice} has forwarded the document to {$entry['to_office']}");
                    return true;
                }
            }
            
            log_message('debug', "No forward action found from {$currentOffice}");
        } catch (Exception $e) {
            log_message('error', 'Failed to check if current office forwarded document: ' . $e->getMessage());
        }
        
        return false;
    }

    /**
     * Get the office name that the current office forwarded the document to
     * Returns the office name or null if not forwarded
     */
    private function getForwardedToOffice($documentId, $currentOffice)
    {
        if (empty($currentOffice)) {
            return null;
        }
        
        try {
            $history = $this->documentHistoryModel->getDocumentHistory($documentId);
            
            foreach ($history as $entry) {
                // Check if current office has forwarded the document
                $action = strtolower(trim($entry['action'] ?? ''));
                $fromOffice = trim($entry['from_office'] ?? '');
                
                if (($action === 'forwarded' || $action === 'forward') && 
                    !empty($fromOffice) &&
                    strcasecmp($fromOffice, $currentOffice) === 0) {
                    return $entry['to_office'] ?? null;
                }
            }
        } catch (Exception $e) {
            log_message('error', 'Failed to get forwarded office: ' . $e->getMessage());
        }
        
        return null;
    }

    /**
     * Get next departments in workflow sequence from document workflow
     * Workflow: Creator → Dept 1 → Dept 2 → ... → Last Dept (completes)
     * The document NO LONGER loops back to the creator
     */
    private function getNextWorkflowDepartmentsFromDocument($document, $userDepartment)
    {
        // Get creator's department
        $creatorDepartment = null;
        if ($document && isset($document['account_id'])) {
            $accountModel = new \App\Models\AccountModel();
            $creatorInfo = $accountModel->getAccountWithDepartment($document['account_id']);
            if ($creatorInfo && !empty($creatorInfo['office_name'])) {
                $creatorDepartment = $creatorInfo['office_name'];
            }
        }
        
        // Try to get workflow steps from document's preset first
        $signatoryModel = new \App\Models\SignatoryModel();
        $workflowSteps = $signatoryModel->getSignatoriesByPreset($document['presets_id']);
        
        // If no preset workflow, check for manual workflow (authorized_departments)
        if (empty($workflowSteps)) {
            $authorizedDepartments = [];
            if ($document && !empty($document['authorized_departments'])) {
                $authorizedDepartments = json_decode($document['authorized_departments'], true);
                if (!is_array($authorizedDepartments)) {
                    $authorizedDepartments = [];
                }
            }
            
            if (empty($authorizedDepartments)) {
                // No workflow defined at all
                return [];
            }
            
            // Build workflow: Use authorized_departments directly (already includes creator at start)
            // The document will NOT return to creator at the end
            $workflowSequence = $authorizedDepartments;
            
            // IMPORTANT: Remove duplicate creator departments for backwards compatibility
            // Old documents may have creator at both start and end - we only want it at the start
            if ($creatorDepartment && count($workflowSequence) > 1) {
                $seen = [];
                $filteredSequence = [];
                foreach ($workflowSequence as $dept) {
                    $deptLower = strtolower($dept);
                    if ($deptLower === strtolower($creatorDepartment)) {
                        // Only add creator's department once (the first time we see it)
                        if (!isset($seen[$deptLower])) {
                            $filteredSequence[] = $dept;
                            $seen[$deptLower] = true;
                        }
                    } else {
                        $filteredSequence[] = $dept;
                    }
                }
                $workflowSequence = $filteredSequence;
            }
            
            // Find current position in manual workflow
            $currentOffice = $document['current_office'] ?? '';
            $currentPosition = -1;
            
            foreach ($workflowSequence as $index => $dept) {
                if (strcasecmp($dept, $currentOffice) === 0) {
                    $currentPosition = $index;
                    break;
                }
            }
            
            if ($currentPosition === -1) {
                // Current office not in workflow
                return [];
            }
            
            // Get next office in sequence
            $nextPosition = $currentPosition + 1;
            if ($nextPosition < count($workflowSequence)) {
                return [$workflowSequence[$nextPosition]];
            }
            
            // End of workflow
            return [];
        }
        
        // Preset-based workflow
        // Sort workflow steps by order to ensure correct sequence
        usort($workflowSteps, function($a, $b) {
            return ($a['order'] ?? 0) - ($b['order'] ?? 0);
        });
        
        $currentOffice = $document['current_office'] ?? '';
        
        // Check if current office is the creator's department
        if ($creatorDepartment && strcasecmp($currentOffice, $creatorDepartment) === 0) {
            // Creator is forwarding to first workflow department
            if (!empty($workflowSteps)) {
                return [$workflowSteps[0]['office_name']];
            }
            return [];
        }
        
        // Find current position in workflow
        $currentPosition = -1;
        foreach ($workflowSteps as $index => $step) {
            if (strcasecmp($step['office_name'], $currentOffice) === 0) {
                $currentPosition = $index;
                break;
            }
        }
        
        if ($currentPosition === -1) {
            // Current office not in workflow, return empty
            return [];
        }
        
        // Get next office in sequence
        $nextPosition = $currentPosition + 1;
        if ($nextPosition < count($workflowSteps)) {
            // Move to next workflow department
            $nextOffice = $workflowSteps[$nextPosition]['office_name'];
            return [$nextOffice];
        }
        
        // REMOVED: Document NO LONGER loops back to creator's department
        // At end of workflow, the last department will complete the document
        // Return empty array to signal workflow completion
        
        // End of workflow - no next department
        return [];
    }

}
