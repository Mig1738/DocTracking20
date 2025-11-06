<?php

namespace App\Controllers;

use App\Models\DocumentModel;
use App\Models\SystemLogModel;
use App\Models\AccountModel;
use App\Models\SignatoryModel;
use App\Models\PresetModel;
use App\Models\DocumentHistoryModel;
use App\Models\ArchivedDocumentModel;
use CodeIgniter\Controller;

class DocumentStatus extends Controller
{
    protected $documentModel;
    protected $systemLogModel;
    protected $accountModel;
    protected $signatoryModel;
    protected $presetModel;
    protected $documentHistoryModel;
    protected $archivedDocumentModel;
    protected $session;

    public function __construct()
    {
        $this->documentModel = new DocumentModel();
        $this->systemLogModel = new SystemLogModel();
        $this->accountModel = new AccountModel();
        $this->signatoryModel = new SignatoryModel();
        $this->presetModel = new PresetModel();
        $this->documentHistoryModel = new DocumentHistoryModel();
        $this->archivedDocumentModel = new ArchivedDocumentModel();
        $this->session = \Config\Services::session();
    }

    /**
     * Display document status page by barcode
     */
    public function byBarcode($barcode)
    {
        if (!$this->session->get('user_id')) {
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

        // If not found in main documents table, check archived_documents table
        $isArchived = false;
        if (!$document) {
            $document = $this->archivedDocumentModel->where('UPPER(barcode_number)', strtoupper($barcode))->first();
            if (!$document) {
                $document = $this->archivedDocumentModel->where('barcode_number', $barcode)->first();
            }
            if ($document) {
                $isArchived = true;
            }
        }

        if (!$document) {
            return redirect()->to('/scan')->with('error', 'Document not found with barcode: ' . $barcode);
        }

        // Get employee information from session and database
        $userId = $this->session->get('user_id');
        $userRole = $this->session->get('role');
        $employeeInfo = null;
        if ($userId) {
            $employeeInfo = $this->accountModel->getAccountWithDepartment($userId);

            // For archived documents, only dev and admin can access
            if ($isArchived && $userRole !== 'admin' && $userRole !== 'dev') {
                return redirect()->to('/scan')->with('error', 'Access denied. Archived documents can only be viewed by administrators.');
            }

            // For active documents, only the creator can access (admin and dev users have full access)
            if (!$isArchived && $userRole !== 'admin' && $userRole !== 'dev' && !$this->documentModel->isDocumentCreator($document['id'], $userId)) {
                return redirect()->to('/scan')->with('error', 'Access denied.');
            }
        }

        // Get workflow data
        $workflowSteps = [];
        $presetInfo = null;
        if (!empty($document['presets_id'])) {
            $workflowSteps = $this->signatoryModel->getSignatoriesByPreset($document['presets_id']);
            $presetInfo = $this->presetModel->find($document['presets_id']);
        }

        // Get document history (use document_id for archived documents)
        $documentId = $isArchived ? $document['document_id'] : $document['id'];
        $documentHistory = $this->documentHistoryModel->getDocumentHistory($documentId);

        // Get workflow departments with their status
        $workflowDepartments = $this->getWorkflowDepartmentsWithStatus($document);

        // Check if document is ready for current office
        $isReadyForCurrentOffice = false;
        $officeMessage = '';
        if ($employeeInfo && $employeeInfo['office_name']) {
            if ($document['status'] === 'completed') {
                $officeMessage = 'Document has been completed';
            } elseif ($document['current_office'] !== $employeeInfo['office_name']) {
                $officeMessage = 'Document is currently at: ' . $document['current_office'];
            } else {
                // Check if this office has already forwarded the document
                $hasForwarded = $this->hasOfficeForwardedDocument($document['id'], $employeeInfo['office_name']);
                if ($hasForwarded) {
                    $isReadyForCurrentOffice = false;
                    $officeMessage = 'You have already forwarded this document';
                } else {
                    $isReadyForCurrentOffice = true;
                    $officeMessage = 'Document is ready for your office';
                }
            }
        }

        // Get user department for workflow validation
        $userDepartment = null;
        if ($employeeInfo && isset($employeeInfo['office_name'])) {
            $userDepartment = $employeeInfo['office_name'];
        }

        // Get selected departments for forwarding with sequential workflow
        $departments = $this->getSelectedDepartmentsForForwarding($document, $userDepartment);

        // Check if current office is the last in workflow sequence
        $isLastInWorkflow = $this->isLastInWorkflowSequence($document['current_office'], $document);

        // Check if user is the document creator
        $isCreator = $this->documentModel->isDocumentCreator($document['id'], $userId);

        $data = [
            'title' => 'Document Details',
            'document' => $document,
            'barcode' => $barcode,
            'employee' => $employeeInfo,
            'workflowSteps' => $workflowSteps,
            'presetInfo' => $presetInfo,
            'documentHistory' => $documentHistory,
            'workflowDepartments' => $workflowDepartments,
            'isReadyForCurrentOffice' => $isReadyForCurrentOffice,
            'officeMessage' => $officeMessage,
            'departments' => $departments,
            'isLastInWorkflow' => $isLastInWorkflow,
            'isCreator' => $isCreator,
            'isArchived' => $isArchived
        ];

        return view('Employee/documents/status_new', $data);
    }

    /**
     * Display document status page by ID
     */
    public function byId($id)
    {
        if (!$this->session->get('user_id')) {
            return redirect()->to('/auth');
        }

        $document = $this->documentModel->find($id);

        if (!$document) {
            return redirect()->to('/scan')->with('error', 'Document not found');
        }

        // Get employee information from session and database
        $userId = $this->session->get('user_id');
        $employeeInfo = null;
        if ($userId) {
            $employeeInfo = $this->accountModel->getAccountWithDepartment($userId);
        }

        // Get workflow data
        $workflowSteps = [];
        $presetInfo = null;
        if (!empty($document['presets_id'])) {
            $workflowSteps = $this->signatoryModel->getSignatoriesByPreset($document['presets_id']);
            $presetInfo = $this->presetModel->find($document['presets_id']);
        }

        // Get workflow departments with their status
        $workflowDepartments = $this->getWorkflowDepartmentsWithStatus($document);

        // Get user department for workflow validation
        $userDepartment = null;
        if ($employeeInfo && isset($employeeInfo['office_name'])) {
            $userDepartment = $employeeInfo['office_name'];
        }

        // Get selected departments for forwarding with sequential workflow
        $departments = $this->getSelectedDepartmentsForForwarding($document, $userDepartment);

        // Check if current office is the last in workflow sequence
        $isLastInWorkflow = $this->isLastInWorkflowSequence($document['current_office'], $document);

        // Check if user is the document creator
        $isCreator = $this->documentModel->isDocumentCreator($document['id'], $userId);

        // Check if document is ready for current office
        $isReadyForCurrentOffice = false;
        $officeMessage = '';
        if ($employeeInfo && $employeeInfo['office_name']) {
            if ($document['status'] === 'completed') {
                $officeMessage = 'Document has been completed';
            } elseif ($document['current_office'] !== $employeeInfo['office_name']) {
                $officeMessage = 'Not yet your turn. Document is currently at: ' . $document['current_office'];
            } else {
                // Check if this office has already forwarded the document
                $hasForwarded = $this->hasOfficeForwardedDocument($document['id'], $employeeInfo['office_name']);
                if ($hasForwarded) {
                    $isReadyForCurrentOffice = false;
                    $officeMessage = 'You have already forwarded this document';
                } else {
                    $isReadyForCurrentOffice = true;
                    $officeMessage = 'Document is ready for your office';
                }
            }
        }

        // Get document history
        $documentHistory = $this->documentHistoryModel->getDocumentHistory($document['id']);

        $data = [
            'title' => 'Document Details - ' . $document['title'],
            'document' => $document,
            'barcode' => $document['barcode_number'],
            'employee' => $employeeInfo,
            'workflowSteps' => $workflowSteps,
            'presetInfo' => $presetInfo,
            'documentHistory' => $documentHistory,
            'workflowDepartments' => $workflowDepartments,
            'isReadyForCurrentOffice' => $isReadyForCurrentOffice,
            'officeMessage' => $officeMessage,
            'departments' => $departments,
            'isLastInWorkflow' => $isLastInWorkflow,
            'isCreator' => $isCreator
        ];

        return view('Employee/documents/status_new', $data);
    }

    /**
     * Update document status
     */
    public function updateStatus($id)
    {
        // Allow status updates without authentication for document tracking
        $action = $this->request->getPost('action');
        $currentOffice = $this->request->getPost('current_office');
        $handoverOffice = $this->request->getPost('handover_office');
        $notes = $this->request->getPost('notes');

        log_message('debug', "DocumentStatus::updateStatus called with ID: $id");
        log_message('debug', "Action: $action, CurrentOffice: $currentOffice, HandoverOffice: $handoverOffice, Notes: $notes");

        $validActions = ['received', 'processing', 'reviewed', 'approved', 'rejected', 'handover', 'completed', 'signed', 'forward'];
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
        $workflowUpdate = $this->getWorkflowProgression($document, $action, $currentOffice, $handoverOffice);

        // Apply workflow updates
        $updateData = array_merge($updateData, $workflowUpdate);

        // For forward action, determine the next department
        $nextDepartment = null;
        if ($action === 'forward' || $action === 'forwarded') {
            $nextDepartments = $this->getNextWorkflowDepartmentsFromDocument($document, $document['current_office']);
            if (!empty($nextDepartments)) {
                $nextDepartment = $nextDepartments[0];
            }
        }

        // Update information field with notes
        if ($notes) {
            $currentInfo = $document['information'] ?? '';
            $newInfo = $currentInfo . "\n\n[" . date('Y-m-d H:i:s') . "] " . ucfirst($action) . ": " . $notes;
            $updateData['information'] = $newInfo;
        }

        log_message('debug', "Updating document $id with data: " . json_encode($updateData));

        // Use direct database update to avoid validation issues
        $db = \Config\Database::connect();

        // Build the SET clause for the update
        $setClause = [];
        $values = [];
        foreach ($updateData as $field => $value) {
            $setClause[] = "$field = ?";
            $values[] = $value;
        }
        $values[] = $id;

        $sql = "UPDATE documents SET " . implode(', ', $setClause) . " WHERE id = ?";
        log_message('debug', "Direct SQL update: $sql with values: " . json_encode($values));

        $query = $db->query($sql, $values);

        if ($query) {
            // Create log message
            $logMessage = "Document action: {$action}";
            if ($currentOffice) {
                $logMessage .= " at {$currentOffice}";
            }
            if ($action === 'handover' && $handoverOffice) {
                $logMessage .= " - handed over to {$handoverOffice}";
            }
            if (($action === 'forward' || $action === 'forwarded') && $nextDepartment) {
                $logMessage .= " - forwarded to {$nextDepartment}";
            }
            if ($notes) {
                $logMessage .= " - Notes: {$notes}";
            }

            log_message('debug', "Document $id updated successfully. Log message: $logMessage");

            // Log the activity safely
            try {
                $this->systemLogModel->insert([
                    'activity_type' => 'document_workflow_updated',
                    'activity_description' => $logMessage,
                    'activity_date' => date('Y-m-d H:i:s'),
                    'status' => 'success',
                    'ip_address' => $this->request->getIPAddress(),
                    'account_id' => $this->session->get('user_id') ?: null,
                    'documents_id' => $id
                ]);
            } catch (Exception $e) {
                log_message('error', 'Failed to log document activity: ' . $e->getMessage());
            }

            // Create document history entry
            try {
                $userId = $this->session->get('user_id');
                $userInfo = null;
                if ($userId) {
                    $userInfo = $this->accountModel->getAccountWithDepartment($userId);
                }

                // For forward action, use the next department as to_office
                $toOffice = $document['current_office']; // Default to current office
                if ($action === 'forward' || $action === 'forwarded') {
                    $toOffice = $nextDepartment ?? $document['current_office'];
                } else {
                    $toOffice = $updateData['current_office'] ?? $document['current_office'];
                }

                $historyData = [
                    'from_office' => $document['current_office'],
                    'to_office' => $toOffice,
                    'performed_by' => $userId,
                    'performed_by_name' => $userInfo ? ($userInfo['first_name'] . ' ' . $userInfo['last_name']) : 'System',
                    'comments' => $notes,
                    'action_date' => date('Y-m-d H:i:s')
                ];

                // Use 'forwarded' as the action name for consistency
                $historyAction = ($action === 'forward') ? 'forwarded' : $action;
                $this->documentHistoryModel->logAction($id, $historyAction, $historyData);
            } catch (Exception $e) {
                log_message('error', 'Failed to create document history: ' . $e->getMessage());
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Document status updated successfully',
                'data' => [
                    'status' => $updateData['status'],
                    'current_office' => $updateData['current_office'] ?? $document['current_office'],
                    'next_office' => $forwardToOfficeName ?? null
                ]
            ]);
        } else {
            log_message('error', "Document $id direct database update failed");
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document update failed'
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
        $workflowSteps = $signatoryModel->getSignatoriesByPreset($document['presets_id']);

        if (empty($workflowSteps)) {
            // No preset workflow defined, check for manual workflow
            $authorizedDepartments = [];
            if ($document && !empty($document['authorized_departments'])) {
                $authorizedDepartments = json_decode($document['authorized_departments'], true);
                if (!is_array($authorizedDepartments)) {
                    $authorizedDepartments = [];
                }
            }

            if (!empty($authorizedDepartments)) {
                // Manual workflow is configured
                $currentOfficeName = $document['current_office'] ?? '';
                
                // Get departments that have already processed this document
                $processedDepartments = $this->getProcessedDepartments($document['id']);
                
                // Find current step in manual workflow
                $currentStepIndex = -1;
                
                // Check if current office is the creator's department (first step)
                $creatorDepartment = '';
                if ($document && isset($document['account_id'])) {
                    $accountModel = new \App\Models\AccountModel();
                    $creatorInfo = $accountModel->getAccountWithDepartment($document['account_id']);
                    if ($creatorInfo && !empty($creatorInfo['office_name'])) {
                        $creatorDepartment = $creatorInfo['office_name'];
                    }
                }

                // If current office is the creator's department, we're at step 0
                if (strtolower($currentOfficeName) === strtolower($creatorDepartment)) {
                    $currentStepIndex = -1;
                } else {
                    // Find current step in manual workflow
                    foreach ($authorizedDepartments as $index => $dept) {
                        if (strtolower($dept) === strtolower($currentOfficeName)) {
                            $currentStepIndex = $index;
                            break;
                        }
                    }
                }

                log_message('debug', "Manual Workflow Debug - Current Office: $currentOfficeName, Creator: $creatorDepartment, Current Step Index: $currentStepIndex");
                log_message('debug', "Manual Workflow Steps: " . json_encode($authorizedDepartments));
                log_message('debug', "Processed Departments: " . json_encode($processedDepartments));

                if ($action === 'forward' || $action === 'forwarded') {
                    // DO NOT update current_office here - it should only change when next department receives/scans
                    // Just update the status to indicate document is being forwarded
                    $updateData['status'] = 'processing';
                    log_message('debug', "Manual workflow - Document forwarded, current_office will remain at: " . $document['current_office'] . " until next department receives it");
                    return $updateData;
                }
            }

            // No workflow defined, use simple status mapping
            $statusMap = [
                'received' => 'processing',
                'processing' => 'processing',
                'reviewed' => 'review',
                'approved' => 'approved',
                'rejected' => 'rejected',
                'handover' => 'processing',
                'completed' => 'completed',
                'signed' => 'processing',
                'forward' => 'processing',
                'forwarded' => 'processing'
            ];

            $updateData['status'] = $statusMap[$action] ?? 'processing';

            // Set current office
            if ($currentOffice) {
                $updateData['current_office'] = $currentOffice;
            } else {
                $userId = $this->session->get('user_id');
                if ($userId) {
                    $employeeInfo = $this->accountModel->getAccountWithDepartment($userId);
                    if ($employeeInfo && !empty($employeeInfo['office_name'])) {
                        $updateData['current_office'] = $employeeInfo['office_name'];
                    }
                }
            }

            return $updateData;
        }

        // Sort workflow steps by order
        usort($workflowSteps, function($a, $b) {
            return $a['order'] - $b['order'];
        });

        $currentOfficeName = $document['current_office'] ?? '';
        
        // Get departments that have already processed this document
        $processedDepartments = $this->getProcessedDepartments($document['id']);
        
        // Find current step in workflow
        $currentStepIndex = -1;
        foreach ($workflowSteps as $index => $step) {
            if (strtolower($step['office_name']) === strtolower($currentOfficeName)) {
                $currentStepIndex = $index;
                break;
            }
        }

        log_message('debug', "Workflow Debug - Current Office: $currentOfficeName, Current Step Index: $currentStepIndex");
        log_message('debug', "Workflow Steps: " . json_encode(array_column($workflowSteps, 'office_name')));
        log_message('debug', "Processed Departments: " . json_encode($processedDepartments));

        // Special handling for forward action - check if current office is the creator's department
        if (($action === 'forward' || $action === 'forwarded') && $currentStepIndex === -1) {
            // Check if current office is the creator's department
            $creatorDepartment = '';
            if ($document && isset($document['account_id'])) {
                $accountModel = new \App\Models\AccountModel();
                $creatorInfo = $accountModel->getAccountWithDepartment($document['account_id']);
                if ($creatorInfo && !empty($creatorInfo['office_name'])) {
                    $creatorDepartment = $creatorInfo['office_name'];
                }
            }

            if (strtolower($currentOfficeName) === strtolower($creatorDepartment)) {
                $currentStepIndex = -1;
                log_message('debug', "Current office is creator's department, starting workflow at step 0");
            } else {
                // Check if current office matches any step (case insensitive)
                $foundIndex = -1;
                foreach ($workflowSteps as $index => $step) {
                    if (strtolower($step['office_name']) === strtolower($currentOfficeName)) {
                        $foundIndex = $index;
                        break;
                    }
                }

                if ($foundIndex !== -1) {
                    $currentStepIndex = $foundIndex;
                    log_message('debug', "Found current office at index: $currentStepIndex");
                } else {
                    $currentStepIndex = 0;
                    log_message('debug', "Current office not in workflow, assuming first step");
                }
            }
        }

        // If no current office is set, start at first step (after creation)
        if ($currentStepIndex === -1 && $action !== 'forward' && $action !== 'forwarded') {
            $currentStepIndex = 0;
        }

        // Handle different actions
        switch ($action) {
            case 'received':
                $updateData['status'] = 'processing';
                if ($currentOffice) {
                    $updateData['current_office'] = $currentOffice;
                } else {
                    $userId = $this->session->get('user_id');
                    if ($userId) {
                        $employeeInfo = $this->accountModel->getAccountWithDepartment($userId);
                        if ($employeeInfo && !empty($employeeInfo['office_name'])) {
                            $updateData['current_office'] = $employeeInfo['office_name'];
                        }
                    }
                }
                break;

            case 'processing':
                $updateData['status'] = 'processing';
                break;

            case 'reviewed':
                $updateData['status'] = 'review';
                $nextStep = $this->getNextWorkflowStep($workflowSteps, $currentStepIndex, $processedDepartments);
                if ($nextStep) {
                    $updateData['current_office'] = $nextStep['office_name'];
                }
                break;

            case 'approved':
                $nextStep = $this->getNextWorkflowStep($workflowSteps, $currentStepIndex, $processedDepartments);
                if ($nextStep) {
                    $updateData['status'] = 'processing';
                    $updateData['current_office'] = $nextStep['office_name'];
                } else {
                    $updateData['status'] = 'processing';
                    $updateData['current_office'] = $document['current_office'];
                }
                break;

            case 'rejected':
                $updateData['status'] = 'rejected';
                $updateData['current_office'] = 'rejected';
                break;

            case 'forward':
            case 'forwarded':
                // DO NOT update current_office here - it should only change when next department receives/scans
                // Just update the status to indicate document is being forwarded
                $updateData['status'] = 'processing';
                log_message('debug', "Document forwarded - current_office will remain at: " . $document['current_office'] . " until next department receives it");
                break;

            case 'handover':
                if ($handoverOffice) {
                    $updateData['status'] = 'processing';
                    $updateData['current_office'] = $handoverOffice;
                } else {
                    $nextStep = $this->getNextWorkflowStep($workflowSteps, $currentStepIndex, $processedDepartments);
                    if ($nextStep) {
                        $updateData['status'] = 'processing';
                        $updateData['current_office'] = $nextStep['office_name'];
                    } else {
                        $updateData['status'] = 'processing';
                        $updateData['current_office'] = $document['current_office'];
                    }
                }
                break;

            case 'completed':
                $updateData['status'] = 'completed';
                $updateData['current_office'] = 'completed';
                break;

            case 'signed':
                $updateData['status'] = 'processing';
                break;

            default:
                $updateData['status'] = 'processing';
                break;
        }

        return $updateData;
    }

    /**
     * Get list of departments that have already processed this document
     */
    private function getProcessedDepartments($documentId)
    {
        $processedDepts = [];
        
        try {
            $history = $this->documentHistoryModel->getDocumentHistory($documentId);
            
            foreach ($history as $entry) {
                // Add from_office to processed list (department that performed an action)
                if (!empty($entry['from_office']) && 
                    $entry['from_office'] !== 'System' && 
                    $entry['from_office'] !== 'completed') {
                    $processedDepts[] = $entry['from_office'];
                }
                
                // Add to_office to processed list if action is 'received' or 'forwarded'
                if (!empty($entry['to_office']) && 
                    $entry['to_office'] !== 'completed' &&
                    (strtolower($entry['action']) === 'received' || 
                     strtolower($entry['action']) === 'forwarded')) {
                    $processedDepts[] = $entry['to_office'];
                }
            }
            
            // Remove duplicates and return
            $processedDepts = array_unique($processedDepts);
            
        } catch (Exception $e) {
            log_message('error', 'Failed to get processed departments: ' . $e->getMessage());
        }
        
        return $processedDepts;
    }

    /**
     * Get next step in workflow (skipping already processed departments)
     */
    private function getNextWorkflowStep($workflowSteps, $currentStepIndex, $processedDepartments = [])
    {
        // If current step is -1 (creator's department), move to first workflow step (index 0)
        if ($currentStepIndex === -1) {
            $nextIndex = 0;
        } else {
            $nextIndex = $currentStepIndex + 1;
        }
        
        // Find next unprocessed department
        while ($nextIndex < count($workflowSteps)) {
            $nextStep = $workflowSteps[$nextIndex];
            
            // Check if this department has already processed the document
            if (!in_array(strtolower($nextStep['office_name']), array_map('strtolower', $processedDepartments))) {
                return $nextStep;
            }
            
            $nextIndex++;
        }
        
        return null;
    }

    /**
     * Get workflow departments with their current status
     */
    private function getWorkflowDepartmentsWithStatus($document)
    {
        $workflowDepartments = [];
        
        // First, try to get workflow from preset-based signatories
        if (!empty($document['presets_id'])) {
            $workflowSteps = $this->signatoryModel->getSignatoriesByPreset($document['presets_id']);
            
            if (!empty($workflowSteps)) {
                // Sort by order
                usort($workflowSteps, function($a, $b) {
                    return $a['order'] - $b['order'];
                });
                
                // Get departments that have actually received the document
                $receivedDepartments = $this->getReceivedDepartments($document['id']);
                $forwardedDepartments = $this->getForwardedDepartments($document['id']);
                $completedDepartments = $this->getCompletedDepartments($document['id']);
                $approvedDepartments = $this->getApprovedDepartments($document['id']);
                $rejectedDepartments = $this->getRejectedDepartments($document['id']);
                
                // Get the creator's department
                $creatorDepartment = $this->getCreatorDepartment($document);
                
                $orderCounter = 1;
                
                // FIRST: Add creator's department
                if ($creatorDepartment) {
                    // For the first occurrence, it should NEVER show "completed"
                    // If they forwarded the document, show "forwarded"
                    // Otherwise show "received" or "pending"
                    $status = 'pending';
                    
                    if (in_array(strtolower($creatorDepartment), array_map('strtolower', $forwardedDepartments))) {
                        // They forwarded the document, so first occurrence shows "forwarded"
                        $status = 'forwarded';
                    } elseif (in_array(strtolower($creatorDepartment), array_map('strtolower', $receivedDepartments))) {
                        // They received but haven't forwarded yet
                        $status = 'received';
                    }
                    
                    $workflowDepartments[] = [
                        'name' => $creatorDepartment,
                        'status' => $status,
                        'order' => $orderCounter++
                    ];
                }
                
                // MIDDLE: Add preset workflow steps
                foreach ($workflowSteps as $step) {
                    $status = 'pending';
                    $officeName = $step['office_name'];
                    
                    // Check status priority: rejected > completed > forwarded > approved > received > pending
                    if (in_array(strtolower($officeName), array_map('strtolower', $rejectedDepartments))) {
                        $status = 'rejected';
                    } elseif (in_array(strtolower($officeName), array_map('strtolower', $completedDepartments))) {
                        $status = 'completed';
                    } elseif (in_array(strtolower($officeName), array_map('strtolower', $forwardedDepartments))) {
                        $status = 'forwarded';
                    } elseif (in_array(strtolower($officeName), array_map('strtolower', $approvedDepartments))) {
                        $status = 'approved';
                    } elseif (in_array(strtolower($officeName), array_map('strtolower', $receivedDepartments))) {
                        $status = 'received';
                    }
                    
                    $workflowDepartments[] = [
                        'name' => $officeName,
                        'status' => $status,
                        'order' => $orderCounter++
                    ];
                }
                
                // REMOVED: Creator's department is NO LONGER added at the end
                // The document will not return to the creator after workflow completion
            }
        }
        
        // If no preset workflow found, check for manual workflow (authorized_departments)
        if (empty($workflowDepartments) && !empty($document['authorized_departments'])) {
            $authorizedDepartments = json_decode($document['authorized_departments'], true);
            
            if (is_array($authorizedDepartments) && !empty($authorizedDepartments)) {
                // Get departments that have actually received, forwarded, or completed the document
                $receivedDepartments = $this->getReceivedDepartments($document['id']);
                $forwardedDepartments = $this->getForwardedDepartments($document['id']);
                $completedDepartments = $this->getCompletedDepartments($document['id']);
                $approvedDepartments = $this->getApprovedDepartments($document['id']);
                $rejectedDepartments = $this->getRejectedDepartments($document['id']);
                
                // Get the creator's department
                $creatorDepartment = $this->getCreatorDepartment($document);
                
                // Create a combined list - use authorized_departments directly
                // The authorized_departments already includes creator at the start (from Documents::store)
                // We should NOT add creator at the end anymore
                $allDepartments = $authorizedDepartments;
                
                // IMPORTANT: Remove duplicate creator departments for backwards compatibility
                // Old documents may have creator at both start and end - we only want it at the start
                if ($creatorDepartment && count($allDepartments) > 1) {
                    // Keep only the first occurrence of creator's department
                    $seen = [];
                    $filteredDepartments = [];
                    foreach ($allDepartments as $dept) {
                        $deptLower = strtolower($dept);
                        if ($deptLower === strtolower($creatorDepartment)) {
                            // Only add creator's department once (the first time we see it)
                            if (!isset($seen[$deptLower])) {
                                $filteredDepartments[] = $dept;
                                $seen[$deptLower] = true;
                            }
                        } else {
                            $filteredDepartments[] = $dept;
                        }
                    }
                    $allDepartments = $filteredDepartments;
                }
                
                // Build workflow departments with proper ordering
                foreach ($allDepartments as $index => $officeName) {
                    $status = 'pending';
                    
                    // Check status priority: rejected > completed > forwarded > approved > received > pending
                    if (in_array(strtolower($officeName), array_map('strtolower', $rejectedDepartments))) {
                        $status = 'rejected';
                    } elseif (in_array(strtolower($officeName), array_map('strtolower', $completedDepartments))) {
                        $status = 'completed';
                    } elseif (in_array(strtolower($officeName), array_map('strtolower', $forwardedDepartments))) {
                        $status = 'forwarded';
                    } elseif (in_array(strtolower($officeName), array_map('strtolower', $approvedDepartments))) {
                        $status = 'approved';
                    } elseif (in_array(strtolower($officeName), array_map('strtolower', $receivedDepartments))) {
                        $status = 'received';
                    }
                    
                    $workflowDepartments[] = [
                        'name' => $officeName,
                        'status' => $status,
                        'order' => $index + 1
                    ];
                }
            }
        }
        
        return $workflowDepartments;
    }

    /**
     * Get the status of a department's first occurrence in the workflow
     * This looks at the chronological history to find their first action
     */
    private function getFirstOccurrenceStatus($documentId, $departmentName)
    {
        try {
            $history = $this->documentHistoryModel->getDocumentHistory($documentId);
            
            // Sort history by date (oldest first) to get chronological order
            usort($history, function($a, $b) {
                return strtotime($a['action_date']) - strtotime($b['action_date']);
            });
            
            // Track if we found a forwarded action (which means they completed their first turn)
            $foundForwarded = false;
            
            // Find the first action by this department
            foreach ($history as $entry) {
                $fromOffice = strtolower($entry['from_office'] ?? '');
                $action = strtolower($entry['action'] ?? '');
                
                if ($fromOffice === strtolower($departmentName)) {
                    // Found the first action by this department
                    if ($action === 'forwarded') {
                        // They forwarded the document, so first occurrence should show "forwarded"
                        return 'forwarded';
                    } elseif ($action === 'received') {
                        // They received it, but we need to check if they forwarded it later
                        // Continue checking to see if there's a forwarded action
                        $foundForwarded = false;
                        
                        // Look ahead to see if they forwarded it
                        foreach ($history as $futureEntry) {
                            if (strtotime($futureEntry['action_date']) > strtotime($entry['action_date']) &&
                                strtolower($futureEntry['from_office'] ?? '') === strtolower($departmentName) &&
                                strtolower($futureEntry['action'] ?? '') === 'forwarded') {
                                return 'forwarded';
                            }
                        }
                        
                        // They received but never forwarded (yet)
                        return 'received';
                    } elseif ($action === 'completed') {
                        // This is a completed action - but is it their first turn or second turn?
                        // If this is the ONLY action by this department, it's their first turn
                        // Otherwise, it's likely their second turn (at the end)
                        // Count how many times this department appears in history before this point
                        $actionCount = 0;
                        foreach ($history as $checkEntry) {
                            if (strtotime($checkEntry['action_date']) < strtotime($entry['action_date']) &&
                                strtolower($checkEntry['from_office'] ?? '') === strtolower($departmentName)) {
                                $actionCount++;
                            }
                        }
                        
                        // If there are previous actions by this department, this completed is for the second occurrence
                        // So the first occurrence should be "forwarded"
                        if ($actionCount > 0) {
                            return 'forwarded';
                        }
                        
                        // Otherwise, this is their first and only action
                        return 'completed';
                    }
                }
            }
            
            // No action found, return pending
            return 'pending';
            
        } catch (Exception $e) {
            log_message('error', 'Failed to get first occurrence status: ' . $e->getMessage());
            return 'pending';
        }
    }

    /**
     * Get departments that have actually received the document (not just mentioned in workflow)
     */
    private function getReceivedDepartments($documentId)
    {
        $receivedDepts = [];
        
        try {
            $history = $this->documentHistoryModel->getDocumentHistory($documentId);
            
            foreach ($history as $entry) {
                // Only count departments that have actually received the document
                if (strtolower($entry['action']) === 'received' && 
                    !empty($entry['to_office']) && 
                    $entry['to_office'] !== 'completed') {
                    $receivedDepts[] = $entry['to_office'];
                }
            }
            
            // Remove duplicates and return
            $receivedDepts = array_unique($receivedDepts);
            
        } catch (Exception $e) {
            log_message('error', 'Failed to get received departments: ' . $e->getMessage());
        }
        
        return $receivedDepts;
    }

    /**
     * Get departments that have forwarded the document
     */
    private function getForwardedDepartments($documentId)
    {
        $forwardedDepts = [];
        
        try {
            $history = $this->documentHistoryModel->getDocumentHistory($documentId);
            
            foreach ($history as $entry) {
                // Count departments that have forwarded the document
                if (strtolower($entry['action']) === 'forwarded' && 
                    !empty($entry['from_office']) && 
                    $entry['from_office'] !== 'completed') {
                    $forwardedDepts[] = $entry['from_office'];
                }
            }
            
            // Remove duplicates and return
            $forwardedDepts = array_unique($forwardedDepts);
            
        } catch (Exception $e) {
            log_message('error', 'Failed to get forwarded departments: ' . $e->getMessage());
        }
        
        return $forwardedDepts;
    }

    /**
     * Get departments that have completed the document
     */
    private function getCompletedDepartments($documentId)
    {
        $completedDepts = [];
        
        try {
            $history = $this->documentHistoryModel->getDocumentHistory($documentId);
            
            foreach ($history as $entry) {
                // Count departments that have completed the document
                if (strtolower($entry['action']) === 'completed' && 
                    !empty($entry['from_office'])) {
                    $completedDepts[] = $entry['from_office'];
                }
            }
            
            // Remove duplicates and return
            $completedDepts = array_unique($completedDepts);
            
        } catch (Exception $e) {
            log_message('error', 'Failed to get completed departments: ' . $e->getMessage());
        }
        
        return $completedDepts;
    }

    /**
     * Get the creator's department for the document
     */
    private function getCreatorDepartment($document)
    {
        try {
            // Get the creator's account information
            $creatorInfo = $this->accountModel->getAccountWithDepartment($document['account_id']);
            
            if ($creatorInfo && !empty($creatorInfo['office_name'])) {
                return $creatorInfo['office_name'];
            }
        } catch (Exception $e) {
            log_message('error', 'Failed to get creator department: ' . $e->getMessage());
        }
        
        return null;
    }

    /**
     * Get selected departments for forwarding
     */
    private function getSelectedDepartmentsForForwarding($document, $userDepartment)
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
            if (in_array($dept['office_name'], $authorizedDepartments) && 
                $dept['office_name'] !== ($document['current_office'] ?? '')) {
                $filteredDepartments[] = $dept;
            }
        }

        return $filteredDepartments;
    }

    /**
     * Get next departments in workflow sequence from document workflow
     */
    private function getNextWorkflowDepartmentsFromDocument($document, $userDepartment)
    {
        // Get workflow steps from document's preset
        $signatoryModel = new \App\Models\SignatoryModel();
        $workflowSteps = $signatoryModel->getSignatoriesByPreset($document['presets_id']);

        if (empty($workflowSteps)) {
            // No preset workflow, check for manual workflow (authorized_departments)
            $authorizedDepartments = [];
            if ($document && !empty($document['authorized_departments'])) {
                $authorizedDepartments = json_decode($document['authorized_departments'], true);
                if (!is_array($authorizedDepartments)) {
                    $authorizedDepartments = [];
                }
            }
            
            if (empty($authorizedDepartments)) {
                return [];
            }
            
            // Find current position in manual workflow
            $currentOffice = $document['current_office'] ?? '';
            $currentPosition = -1;
            
            foreach ($authorizedDepartments as $index => $dept) {
                if (strcasecmp($dept, $currentOffice) === 0) {
                    $currentPosition = $index;
                    break;
                }
            }
            
            // If not found, check if current office is creator's department
            if ($currentPosition === -1 && isset($document['account_id'])) {
                $accountModel = new \App\Models\AccountModel();
                $creatorInfo = $accountModel->getAccountWithDepartment($document['account_id']);
                if ($creatorInfo && !empty($creatorInfo['office_name'])) {
                    $creatorDepartment = $creatorInfo['office_name'];
                    if (strcasecmp($currentOffice, $creatorDepartment) === 0) {
                        // Creator is forwarding to first department in workflow
                        if (!empty($authorizedDepartments)) {
                            return [$authorizedDepartments[0]];
                        }
                    }
                }
                return [];
            }
            
            // Get next office in manual workflow sequence
            $nextPosition = $currentPosition + 1;
            if ($nextPosition < count($authorizedDepartments)) {
                return [$authorizedDepartments[$nextPosition]];
            }
            
            return [];
        }

        // Preset-based workflow
        // Find current position in workflow
        $currentPosition = -1;
        foreach ($workflowSteps as $index => $step) {
            if ($step['office_name'] === $document['current_office']) {
                $currentPosition = $index;
                break;
            }
        }

        if ($currentPosition === -1) {
            return [];
        }

        // Get next office in sequence
        $nextPosition = $currentPosition + 1;
        if ($nextPosition < count($workflowSteps)) {
            $nextOffice = $workflowSteps[$nextPosition]['office_name'];
            return [$nextOffice];
        }

        return [];
    }

    /**
     * Check if current office is the last in workflow sequence
     */
    private function isLastInWorkflowSequence($currentOffice, $document)
    {
        // First check for preset-based workflow
        $signatoryModel = new \App\Models\SignatoryModel();
        $workflowSteps = $signatoryModel->getSignatoriesByPreset($document['presets_id']);

        if (!empty($workflowSteps)) {
            // Handle preset-based workflow
            // Sort workflow steps by order to ensure correct sequence
            usort($workflowSteps, function($a, $b) {
                return $a['order'] - $b['order'];
            });

            // Get processed departments to check if there are any unprocessed departments ahead
            $processedDepartments = $this->getProcessedDepartments($document['id']);

            // Find current position in workflow
            $currentPosition = -1;
            foreach ($workflowSteps as $index => $step) {
                if (strtolower($step['office_name']) === strtolower($currentOffice)) {
                    $currentPosition = $index;
                    break;
                }
            }

            if ($currentPosition === -1) {
                return false;
            }

            // Check if there are any unprocessed departments after current position
            for ($i = $currentPosition + 1; $i < count($workflowSteps); $i++) {
                $nextDept = $workflowSteps[$i]['office_name'];
                if (!in_array(strtolower($nextDept), array_map('strtolower', $processedDepartments))) {
                    return false; // There's still an unprocessed department ahead
                }
            }

            // All departments after current position have been processed
            return true;
        }

        // Check for manual workflow (authorized departments)
        $authorizedDepartments = [];
        if ($document && !empty($document['authorized_departments'])) {
            $authorizedDepartments = json_decode($document['authorized_departments'], true);
            if (!is_array($authorizedDepartments)) {
                $authorizedDepartments = [];
            }
        }

        if (!empty($authorizedDepartments)) {
            // Handle manual workflow
            $currentOfficeName = $currentOffice ?? '';
            
            // Get departments that have already processed this document
            $processedDepartments = $this->getProcessedDepartments($document['id']);
            
            // Find current step in manual workflow
            $currentStepIndex = -1;
            
            // Check if current office is the creator's department (first step)
            $creatorDepartment = '';
            if ($document && isset($document['account_id'])) {
                $accountModel = new \App\Models\AccountModel();
                $creatorInfo = $accountModel->getAccountWithDepartment($document['account_id']);
                if ($creatorInfo && !empty($creatorInfo['office_name'])) {
                    $creatorDepartment = $creatorInfo['office_name'];
                }
            }

            // If current office is the creator's department, we're at step 0
            if (strtolower($currentOfficeName) === strtolower($creatorDepartment)) {
                $currentStepIndex = -1;
            } else {
                // Find current step in manual workflow
                foreach ($authorizedDepartments as $index => $dept) {
                    if (strtolower($dept) === strtolower($currentOfficeName)) {
                        $currentStepIndex = $index;
                        break;
                    }
                }
            }

            // Check if there are any unprocessed departments after current position
            for ($i = $currentStepIndex + 1; $i < count($authorizedDepartments); $i++) {
                $nextDept = $authorizedDepartments[$i];
                if (!in_array(strtolower($nextDept), array_map('strtolower', $processedDepartments))) {
                    return false; // There's still an unprocessed department ahead
                }
            }

            // All departments after current position have been processed
            return true;
        }

        // No workflow defined
        return false;
    }

    /**
     * Check if an office has received the document at its current position
     * This checks if the office has received the document since it last arrived there
     */
    private function hasOfficeReceivedDocument($documentId, $officeName)
    {
        try {
            $history = $this->documentHistoryModel->getDocumentHistory($documentId);
            
            // Sort history by date (most recent first)
            usort($history, function($a, $b) {
                return strtotime($b['action_date']) - strtotime($a['action_date']);
            });
            
            // Look through history from most recent to oldest
            foreach ($history as $entry) {
                // If we find a 'received' action by this office, they have received it
                // Check to_office because that's where the document was received
                if (strtolower($entry['action']) === 'received' && 
                    strtolower($entry['to_office']) === strtolower($officeName)) {
                    return true;
                }
                
                // If we find a 'forwarded' action FROM this office, the document left and may have returned
                // So we should allow them to receive it again
                if (strtolower($entry['action']) === 'forwarded' && 
                    strtolower($entry['from_office']) === strtolower($officeName)) {
                    return false;
                }
            }
            
            return false;
        } catch (Exception $e) {
            log_message('error', 'Failed to check if office received document: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if an office has received the document at its current position (for workflow display)
     * This is specifically for showing the "Received" badge in the workflow progress
     */
    private function hasOfficeReceivedDocumentAtCurrentPosition($documentId, $officeName)
    {
        try {
            $history = $this->documentHistoryModel->getDocumentHistory($documentId);
            
            // Sort history by date (most recent first)
            usort($history, function($a, $b) {
                return strtotime($b['action_date']) - strtotime($a['action_date']);
            });
            
            // Look through history from most recent to oldest
            foreach ($history as $entry) {
                // If we find a 'received' action by this office, they have received it at current position
                // Check to_office because that's where the document was received
                if (strtolower($entry['action']) === 'received' && 
                    strtolower($entry['to_office']) === strtolower($officeName)) {
                    return true;
                }
                
                // If we find a 'forwarded' action FROM this office, stop looking
                // (they haven't received it at the current position yet)
                if (strtolower($entry['action']) === 'forwarded' && 
                    strtolower($entry['from_office']) === strtolower($officeName)) {
                    return false;
                }
            }
            
            return false;
        } catch (Exception $e) {
            log_message('error', 'Failed to check if office received document at current position: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if an office has already forwarded the document at its current position
     * This prevents double forwarding
     */
    private function hasOfficeForwardedDocument($documentId, $officeName)
    {
        try {
            $history = $this->documentHistoryModel->getDocumentHistory($documentId);
            
            // Sort history by date (most recent first)
            usort($history, function($a, $b) {
                return strtotime($b['action_date']) - strtotime($a['action_date']);
            });
            
            // Look through history from most recent to oldest
            foreach ($history as $entry) {
                // If we find a 'forwarded' action FROM this office, they have already forwarded it
                if (strtolower($entry['action']) === 'forwarded' && 
                    strtolower($entry['from_office']) === strtolower($officeName)) {
                    return true;
                }
                
                // If we find a 'received' action by this office, the document arrived and hasn't been forwarded yet
                // Check to_office because that's where the document was received
                if (strtolower($entry['action']) === 'received' && 
                    strtolower($entry['to_office']) === strtolower($officeName)) {
                    return false;
                }
            }
            
            return false;
        } catch (Exception $e) {
            log_message('error', 'Failed to check if office forwarded document: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if document was received by current office
     */
    public function checkReceived($id)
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

        // Get current user's office
        $userId = $this->session->get('user_id');
        $employeeInfo = $this->accountModel->getAccountWithDepartment($userId);
        $currentOffice = $employeeInfo ? $employeeInfo['office_name'] : null;

        // Check if current office has received the document
        $hasReceived = $this->hasOfficeReceivedDocument($id, $currentOffice);

        return $this->response->setJSON([
            'success' => true,
            'hasReceived' => $hasReceived
        ]);
    }

    /**
     * Get next department in workflow
     */
    public function getNextDepartment($id)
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

        // Get current user's office
        $userId = $this->session->get('user_id');
        $employeeInfo = $this->accountModel->getAccountWithDepartment($userId);
        $currentOffice = $employeeInfo ? $employeeInfo['office_name'] : null;

        // Get next department using workflow logic
        $nextDepartment = $this->getNextDepartmentInWorkflow($document, $currentOffice);
        
        // If we still get fallback, try to simulate the workflow progression
        if ($nextDepartment === 'Next Department') {
            $workflowUpdate = $this->getWorkflowProgression($document, 'forward', $currentOffice, null);
            if (!empty($workflowUpdate['current_office']) && $workflowUpdate['current_office'] !== 'completed') {
                $nextDepartment = $workflowUpdate['current_office'];
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'nextDepartment' => $nextDepartment
        ]);
    }

    /**
     * Get next department in workflow sequence
     */
    private function getNextDepartmentInWorkflow($document, $currentOffice)
    {
        log_message('debug', "getNextDepartmentInWorkflow - Current Office: $currentOffice");
        log_message('debug', "getNextDepartmentInWorkflow - Document ID: " . $document['id']);
        
        // Check for preset-based workflow first
        $signatoryModel = new \App\Models\SignatoryModel();
        $workflowSteps = $signatoryModel->getSignatoriesByPreset($document['presets_id']);

        if (!empty($workflowSteps)) {
            log_message('debug', "Using preset-based workflow with " . count($workflowSteps) . " steps");
            // Handle preset-based workflow
            usort($workflowSteps, function($a, $b) {
                return $a['order'] - $b['order'];
            });

            $processedDepartments = $this->getProcessedDepartments($document['id']);
            $currentPosition = -1;

            foreach ($workflowSteps as $index => $step) {
                if (strtolower($step['office_name']) === strtolower($currentOffice)) {
                    $currentPosition = $index;
                    break;
                }
            }

            log_message('debug', "Current position in preset workflow: $currentPosition");

            // Find next unprocessed department
            for ($i = $currentPosition + 1; $i < count($workflowSteps); $i++) {
                $nextStep = $workflowSteps[$i];
                if (!in_array(strtolower($nextStep['office_name']), array_map('strtolower', $processedDepartments))) {
                    log_message('debug', "Found next department in preset workflow: " . $nextStep['office_name']);
                    return $nextStep['office_name'];
                }
            }
        } else {
            // Check for manual workflow (authorized departments)
            $authorizedDepartments = [];
            if ($document && !empty($document['authorized_departments'])) {
                $authorizedDepartments = json_decode($document['authorized_departments'], true);
                if (!is_array($authorizedDepartments)) {
                    $authorizedDepartments = [];
                }
            }

            log_message('debug', "Authorized departments: " . json_encode($authorizedDepartments));

            if (!empty($authorizedDepartments)) {
                $processedDepartments = $this->getProcessedDepartments($document['id']);
                $currentStepIndex = -1;

                // Find current step in manual workflow
                foreach ($authorizedDepartments as $index => $dept) {
                    if (strtolower($dept) === strtolower($currentOffice)) {
                        $currentStepIndex = $index;
                        break;
                    }
                }

                log_message('debug', "Current step index in manual workflow: $currentStepIndex");

                // Find next unprocessed department
                for ($i = $currentStepIndex + 1; $i < count($authorizedDepartments); $i++) {
                    $nextDept = $authorizedDepartments[$i];
                    if (!in_array(strtolower($nextDept), array_map('strtolower', $processedDepartments))) {
                        log_message('debug', "Found next department in manual workflow: " . $nextDept);
                        return $nextDept;
                    }
                }
            }
        }

        // If no workflow found, try to get next department from document's current_office
        if (!empty($document['current_office']) && $document['current_office'] !== 'completed') {
            log_message('debug', "No workflow found, using document current_office: " . $document['current_office']);
            return $document['current_office'];
        }
        
        log_message('debug', "No next department found, returning fallback");
        return 'Next Department';
    }

    /**
     * Handle office actions (receive, forward, complete, signed)
     */
    public function officeAction($id)
    {
        if (!$this->session->get('user_id')) {
            return redirect()->to('/auth');
        }

        $action = $this->request->getPost('action');
        $comments = $this->request->getPost('comments');
        $forwardToOffice = $this->request->getPost('forward_to_office');

        log_message('debug', "DocumentStatus::officeAction called with ID: $id");
        log_message('debug', "Action: $action, Comments: $comments, ForwardToOffice: $forwardToOffice");

        $validActions = ['receive', 'forward', 'complete', 'signed'];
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

        // Get current user's office
        $userId = $this->session->get('user_id');
        $employeeInfo = $this->accountModel->getAccountWithDepartment($userId);
        $currentOffice = $employeeInfo ? $employeeInfo['office_name'] : null;

        // Check if this department has already received the document
        if ($action === 'receive') {
            // Check if user is the creator - creators cannot receive, only forward
            $isCreator = $this->documentModel->isDocumentCreator($id, $userId);
            if ($isCreator) {
                log_message('debug', "User $userId is the creator and cannot receive the document");
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'As the document creator, you do not need to receive the document. You can directly forward it.'
                ]);
            }
            
            // Only check for duplicate receive if the document is currently at this office
            // This allows departments to receive documents multiple times if it returns to them in the workflow
            if ($document['current_office'] === $currentOffice) {
                $hasReceived = $this->hasOfficeReceivedDocument($id, $currentOffice);
                
                // If the current office has already received this document AND it's currently at their office, prevent duplicate receive
                if ($hasReceived) {
                    log_message('debug', "Department $currentOffice has already received this document at current location");
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'This document has already been received by your office. You cannot receive it again.'
                    ]);
                }
            } else {
                // Document is not at this office, they shouldn't be able to receive it
                log_message('debug', "Department $currentOffice cannot receive document - it's currently at {$document['current_office']}");
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'This document is not currently at your office. Current location: ' . $document['current_office']
                ]);
            }
        }

        // Validation: Office must receive document before they can forward it (unless they are the creator)
        if ($action === 'forward') {
            $isCreator = $this->documentModel->isDocumentCreator($id, $userId);
            $hasReceived = $this->hasOfficeReceivedDocument($id, $currentOffice);
            
            // Allow forward if user is creator OR if office has received the document
            if (!$hasReceived && !$isCreator) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'You must first receive the document before you can forward it. Please click "Document Receive" first.'
                ]);
            }
            
            // Check if office has already forwarded the document (prevent double forwarding)
            $hasForwarded = $this->hasOfficeForwardedDocument($id, $currentOffice);
            if ($hasForwarded) {
                log_message('debug', "Department $currentOffice has already forwarded this document");
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'This document has already been forwarded by your office. You cannot forward it again.'
                ]);
            }
        }

        // Do not allow forwarding from the final workflow step
        if ($action === 'forward' && $this->isLastInWorkflowSequence($document['current_office'] ?? '', $document)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'This is the last department in the workflow. Please complete the document instead of forwarding.'
            ]);
        }

        // Map frontend actions to backend actions
        $backendAction = $action;
        if ($action === 'receive') {
            $backendAction = 'received';
        } elseif ($action === 'forward') {
            $backendAction = 'forwarded';
        } elseif ($action === 'complete') {
            $backendAction = 'completed';
        } elseif ($action === 'signed') {
            $backendAction = 'signed';
        }

        // Prepare update data
        $updateData = [
            'dt_updated' => date('Y-m-d H:i:s')
        ];

        // Get workflow progression logic
        $workflowUpdate = $this->getWorkflowProgression($document, $backendAction, $currentOffice, $forwardToOffice);

        // Apply workflow updates
        $updateData = array_merge($updateData, $workflowUpdate);
        
        // For forward action, get the next department for logging purposes (but don't update current_office)
        $forwardToOfficeName = null;
        if ($action === 'forward') {
            $nextDepartments = $this->getNextWorkflowDepartmentsFromDocument($document, $currentOffice);
            $forwardToOfficeName = !empty($nextDepartments) ? $nextDepartments[0] : null;
        }

        // Update information field with comments
        if ($comments) {
            $currentInfo = $document['information'] ?? '';
            $newInfo = $currentInfo . "\n\n[" . date('Y-m-d H:i:s') . "] " . ucfirst($action) . ": " . $comments;
            $updateData['information'] = $newInfo;
        }

        log_message('debug', "Updating document $id with data: " . json_encode($updateData));

        // Use direct database update to avoid validation issues
        $db = \Config\Database::connect();

        // Build the SET clause for the update
        $setClause = [];
        $values = [];
        foreach ($updateData as $field => $value) {
            $setClause[] = "$field = ?";
            $values[] = $value;
        }
        $values[] = $id;

        $sql = "UPDATE documents SET " . implode(', ', $setClause) . " WHERE id = ?";
        log_message('debug', "Direct SQL update: $sql with values: " . json_encode($values));

        $query = $db->query($sql, $values);

        if ($query) {
            // Create log message
            $logMessage = "Document action: {$action}";
            if ($currentOffice) {
                $logMessage .= " at {$currentOffice}";
            }
            if ($action === 'forward' && $forwardToOfficeName) {
                $logMessage .= " - forwarded to {$forwardToOfficeName}";
            }
            if ($comments) {
                $logMessage .= " - Notes: {$comments}";
            }

            log_message('debug', "Document $id updated successfully. Log message: $logMessage");

            // Log the activity safely
            try {
                $this->systemLogModel->insert([
                    'activity_type' => 'document_workflow_updated',
                    'activity_description' => $logMessage,
                    'activity_date' => date('Y-m-d H:i:s'),
                    'status' => 'success',
                    'ip_address' => $this->request->getIPAddress(),
                    'account_id' => $userId,
                    'documents_id' => $id
                ]);
            } catch (Exception $e) {
                log_message('error', 'Failed to log document activity: ' . $e->getMessage());
            }

            // Create document history entry
            try {
                $userInfo = $this->accountModel->getAccountWithDepartment($userId);

                // For forward action, use the next department as to_office (even though current_office doesn't change)
                $toOffice = $document['current_office'];
                if ($action === 'forward' && $forwardToOfficeName) {
                    $toOffice = $forwardToOfficeName;
                } elseif (isset($updateData['current_office'])) {
                    $toOffice = $updateData['current_office'];
                }

                $historyData = [
                    'from_office' => $document['current_office'],
                    'to_office' => $toOffice,
                    'performed_by' => $userId,
                    'performed_by_name' => $userInfo ? ($userInfo['first_name'] . ' ' . $userInfo['last_name']) : 'System',
                    'comments' => $comments,
                    'action_date' => date('Y-m-d H:i:s')
                ];

                $result = $this->documentHistoryModel->logAction($id, $backendAction, $historyData);

                if ($result) {
                    log_message('debug', "Document history logged successfully for action: $backendAction");
                } else {
                    log_message('error', "Failed to log document history for action: $backendAction");
                }
            } catch (Exception $e) {
                log_message('error', 'Failed to create document history: ' . $e->getMessage());
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Document status updated successfully',
                'data' => [
                    'status' => $updateData['status'],
                    'current_office' => $updateData['current_office'] ?? $document['current_office'],
                    'next_office' => $forwardToOfficeName ?? null
                ]
            ]);
        } else {
            log_message('error', "Document $id direct database update failed");
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Document update failed'
            ]);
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
                
                foreach ($history as $entry) {
                    // Check if this office has approved the document
                    $isApprovalAction = strtolower(trim($entry['action'])) === 'approved';
                    $isApprovalComment = !empty($entry['comments']) && strpos($entry['comments'], 'Document approved') !== false;
                    
                    // Check if this office performed the approval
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
            } catch (Exception $e) {
                log_message('error', 'Failed to check if office approved document: ' . $e->getMessage());
            }
            
            return false;
        }

        /**
         * Check if an office has rejected the document
         */
        private function hasOfficeRejectedDocument($documentId, $officeName)
        {
            if (empty($officeName)) {
                return false;
            }
            
            try {
                $history = $this->documentHistoryModel->getDocumentHistory($documentId);
                
                foreach ($history as $entry) {
                    // Check if this office has rejected the document
                    $isRejectionAction = strtolower(trim($entry['action'])) === 'rejected';
                    
                    // Check if this office performed the rejection
                    $fromOfficeMatch = !empty($entry['from_office']) && strcasecmp(trim($entry['from_office']), $officeName) === 0;
                    
                    // If action is 'rejected' and office matches, it's a rejection
                    if ($isRejectionAction && $fromOfficeMatch) {
                        return true;
                    }
                }
            } catch (Exception $e) {
                log_message('error', 'Failed to check if office rejected document: ' . $e->getMessage());
            }
            
            return false;
        }

        /**
         * Get list of departments that have approved the document
         */
        private function getApprovedDepartments($documentId)
        {
            $approvedDepts = [];
            
            try {
                $history = $this->documentHistoryModel->getDocumentHistory($documentId);
                
                foreach ($history as $entry) {
                    // Check for approval action or approval comment
                    $isApprovalAction = strtolower(trim($entry['action'])) === 'approved';
                    $isApprovalComment = !empty($entry['comments']) && strpos($entry['comments'], 'Document approved') !== false;
                    
                    if ($isApprovalAction || $isApprovalComment) {
                        // Add from_office to approved list
                        if (!empty($entry['from_office']) && $entry['from_office'] !== 'System') {
                            $approvedDepts[] = $entry['from_office'];
                        }
                    }
                }
                
                // Remove duplicates
                $approvedDepts = array_unique($approvedDepts);
                
            } catch (Exception $e) {
                log_message('error', 'Failed to get approved departments: ' . $e->getMessage());
            }
            
            return $approvedDepts;
        }

        /**
         * Get list of departments that have rejected the document
         */
        private function getRejectedDepartments($documentId)
        {
            $rejectedDepts = [];
            
            try {
                $history = $this->documentHistoryModel->getDocumentHistory($documentId);
                
                foreach ($history as $entry) {
                    // Check for rejection action
                    if (strtolower(trim($entry['action'])) === 'rejected') {
                        // Add from_office to rejected list
                        if (!empty($entry['from_office']) && $entry['from_office'] !== 'System') {
                            $rejectedDepts[] = $entry['from_office'];
                        }
                    }
                }
                
                // Remove duplicates
                $rejectedDepts = array_unique($rejectedDepts);
                
            } catch (Exception $e) {
                log_message('error', 'Failed to get rejected departments: ' . $e->getMessage());
            }
            
            return $rejectedDepts;
        }
    }