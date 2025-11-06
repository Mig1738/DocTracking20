<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="modern-status-page">
    <!-- Main Content -->
    <div class="container-fluid mt-4">
        <div style="display: flex; gap: 1rem; align-items: flex-start;">
            <!-- Left Side - Document Details -->
            <div style="flex: 1; min-width: 0;">
                <div class="modern-card">
                    <div class="card-content">
                        <div class="info-grid">
                            <div class="info-item">
                                <label>Document Title</label>
                                <p class="info-value"><?= esc($document['title'] ?? 'N/A') ?></p>
                            </div>
                            <div class="info-item">
                                <label>Document Type</label>
                                <p class="info-value">
                                    <span class="type-badge">
                                        </i>
                                        <?= ucfirst(esc($document['document_type'] ?? 'Unknown')) ?>
                                    </span>
                                </p>
                            </div>
                            <div class="info-item">
                                <label>Current Location</label>
                                <p class="info-value" id="currentOffice">
                                    <?php if ($document['status'] === 'completed'): ?>
                                        <span class="status-badge completed">
                                            <i class="bi bi-check-circle-fill"></i> Completed
                                        </span>
                                    <?php else: ?>
                                        <span class="status-badge active">
                                           </i> <?= esc($document['current_office'] ?? 'Not Assigned') ?>
                                        </span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div class="info-item">
                                <label>Created Date</label>
                                <p class="info-value">
                                   </i>
                                    <?= isset($document['dt_created']) ? date('M d, Y g:i A', strtotime($document['dt_created'])) : 'N/A' ?>
                                </p>
                            </div>
                            <?php if (!empty($document['information'])): ?>
                            <div class="info-item full-width">
                                <label>REMARKS</label>
                                <p class="info-value"><?= esc($document['information']) ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Actions Container -->
            <?php if ($employee && !empty($employee['office_name']) && $isReadyForCurrentOffice): ?>
            <div style="width: 350px; flex-shrink: 0;">
                <div class="modern-card action-card">
                    <div class="card-content">
                        <div class="action-buttons-vertical">
                            <?php if (!isset($isCreator) || !$isCreator): ?>
                            <button type="button" class="action-btn primary" onclick="performOfficeAction('receive')" id="receiveBtn">
                                <i class="bi bi-inbox"></i>
                                <span>Receive - For Checking</span>
                            </button>
                            <?php endif; ?>
                            
                            <?php if (!$isLastInWorkflow): ?>
                            <button type="button" class="action-btn secondary" onclick="performOfficeAction('forward')">
                                <span>Forward</span>
                            </button>
                            <?php endif; ?>
                            
                            <?php if ($isLastInWorkflow): ?>
                            <button type="button" class="action-btn success" onclick="performOfficeAction('complete')">
                                <i class="bi bi-check-circle"></i>
                                <span>Complete Document</span>
                            </button>
                            <?php endif; ?>
                        </div>
                        
                        <?php if (isset($document['created_by_name']) || isset($document['employee_id'])): ?>
                        <div class="creator-info">
                            <div class="creator-item">
                                <label>Created by</label>
                                <p><?= esc($document['created_by_name'] ?? 'N/A') ?></p>
                            </div>
                            <div class="creator-item">
                                <label>Employee ID</label>
                                <p><?= esc($document['employee_id'] ?? 'N/A') ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Unified Document Status & Activity History -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="modern-card">
                    <div class="card-title-section">
                        <h3></i> Document Status</h3>
                    </div>
                    <div class="card-content">
                        <?php if (!empty($workflowDepartments)): ?>
                        <div class="workflow-tracker">
                            <?php foreach ($workflowDepartments as $index => $dept): ?>
                            <?php
                                // Determine CSS class based on status
                                $stepClass = 'pending';
                                if ($dept['status'] === 'received' || $dept['status'] === 'approved') {
                                    $stepClass = 'current';
                                } elseif ($dept['status'] === 'forwarded' || $dept['status'] === 'completed') {
                                    $stepClass = 'active';
                                } elseif ($dept['status'] === 'rejected') {
                                    $stepClass = 'rejected';
                                }
                                
                                // Filter history for this department
                                // Show actions that were performed FROM this office or TO this office (for received/created actions)
                                $deptHistory = array_filter($documentHistory, function($h) use ($dept) {
                                    // Show "received" and "created" actions for the TO office
                                    if (in_array(strtolower($h['action']), ['received', 'created'])) {
                                        return $h['to_office'] === $dept['name'];
                                    }
                                    // Show "forwarded", "completed", "approved", and "rejected" actions for the FROM office
                                    return $h['from_office'] === $dept['name'];
                                });
                            ?>
                            <div class="workflow-step-modern <?= $stepClass ?>" data-step-index="<?= $index ?>">
                                <div class="step-indicator">
                                    <div class="step-number">
                                        <?php if ($dept['status'] === 'rejected'): ?>
                                            <i class="bi bi-x-lg"></i>
                                        <?php elseif ($dept['status'] === 'completed' || $dept['status'] === 'forwarded' || $dept['status'] === 'approved'): ?>
                                            <i class="bi bi-check-lg"></i>
                                        <?php elseif ($dept['status'] === 'received'): ?>
                                            <i class="bi bi-inbox-fill"></i>
                                        <?php else: ?>
                                            <?= $index + 1 ?>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($index < count($workflowDepartments) - 1): ?>
                                    <div class="step-line"></div>
                                    <?php endif; ?>
                                </div>
                                <div class="step-details">
                                    <div>
                                        <h4><?= esc($dept['name']) ?></h4>
                                        <span class="step-badge <?= $dept['status'] ?>">
                                            <?php if ($dept['status'] === 'rejected'): ?>
                                                <i class="bi bi-x-circle-fill"></i> Rejected
                                            <?php elseif ($dept['status'] === 'completed'): ?>
                                                <i class="bi bi-check-circle-fill"></i> Completed
                                            <?php elseif ($dept['status'] === 'approved'): ?>
                                                <i class="bi bi-check-circle"></i> Approved
                                            <?php elseif ($dept['status'] === 'forwarded'): ?>
                                                <i class="bi bi-arrow-right-circle-fill"></i> Forwarded
                                            <?php elseif ($dept['status'] === 'received'): ?>
                                                <i class="bi bi-inbox-fill"></i> Receive - For Checking
                                            <?php else: ?>
                                                <i class="bi bi-clock"></i> Pending
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                    
                                    <!-- Always Visible History Section -->
                                    <?php if (!empty($deptHistory)): ?>
                                    <div class="step-history" style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #e0e0e0;">
                                        <div class="history-timeline-compact">
                                            <?php foreach (array_reverse($deptHistory) as $history): ?>
                                            <div class="history-item-compact">
                                                <div class="history-icon-small <?= getActionColor($history['action']) ?>">
                                                    <i class="bi bi-<?= getActionIcon($history['action']) ?>"></i>
                                                </div>
                                                <div class="history-content-compact">
                                                    <div class="history-header-compact">
                                                        <strong>
                                                            <?php 
                                                            // Change "Created" to "Created from"
                                                            if (strtolower($history['action']) === 'created') {
                                                                echo 'Created from';
                                                            } else {
                                                                echo ucfirst(esc($history['action']));
                                                            }
                                                            ?>
                                                        </strong>
                                                        <?php 
                                                        // For forwarded actions, show the next department in workflow
                                                        if (strtolower($history['action']) === 'forwarded') {
                                                            // Find next department after current one
                                                            $nextDept = null;
                                                            foreach ($workflowDepartments as $idx => $wDept) {
                                                                if ($wDept['name'] === $dept['name'] && isset($workflowDepartments[$idx + 1])) {
                                                                    $nextDept = $workflowDepartments[$idx + 1]['name'];
                                                                    break;
                                                                }
                                                            }
                                                            if ($nextDept) {
                                                                echo '<span class="text-muted">to ' . esc($nextDept) . '</span>';
                                                            }
                                                        }
                                                        // For received/created actions, show the office name
                                                        elseif ($history['to_office'] && in_array(strtolower($history['action']), ['received', 'created'])) {
                                                            echo '<span class="text-muted">' . esc($history['to_office']) . '</span>';
                                                        }
                                                        ?>
                                                        <span class="history-time-compact"><?= date('M d, Y g:i A', strtotime($history['action_date'])) ?></span>
                                                    </div>
                                                    <div class="history-details-compact">
                                                        <i class="bi bi-person-circle"></i> <strong><?= !empty($history['action']) ? ucfirst(esc($history['action'])) . ' by' : 'Approve by' ?></strong> <?= esc($history['performed_by_name'] ?? 'System') ?>
                                                    </div>
                                                    <?php 
                                                    // Only show comments if they exist and are not automatic barcode scan messages
                                                    if ($history['comments'] && 
                                                        !in_array($history['comments'], [
                                                            'Document forwarded via barcode scan',
                                                            'Document received via barcode scan',
                                                            'Document workflow completed via barcode scan',
                                                            'Document approved'
                                                        ])
                                                    ): 
                                                    ?>
                                                    <div class="history-comment-compact">
                                                        <i class="bi bi-chat-left-text"></i> <?= esc($history['comments']) ?>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php else: ?>
                        <div class="empty-state">
                            <i class="bi bi-diagram-3"></i>
                            <p>No workflow configured</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Document Details Modal -->
<div class="modal fade" id="documentDetailsModal" tabindex="-1" aria-labelledby="documentDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="documentDetailsModalLabel">
                    Document Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- Document Information -->
                    <div class="col-md-6">
                        <h6 class="mb-3"><strong>Document Information</strong></h6>
                        <div class="border rounded p-3 mb-3" style="background-color: #f8f9fa;">
                            <div class="row mb-2">
                                <div class="col-4"><strong>Title:</strong></div>
                                <div class="col-8"><?= esc($document['title'] ?? 'N/A') ?></div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-4"><strong>Type:</strong></div>
                                <div class="col-8"><?= ucfirst(esc($document['document_type'] ?? 'Unknown')) ?></div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-4"><strong>Status:</strong></div>
                                <div class="col-8">
                                    <span class="badge bg-<?= $document['status'] === 'completed' ? 'success' : 'warning' ?>">
                                        <?= ucfirst(esc($document['status'] ?? 'N/A')) ?>
                                    </span>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-4"><strong>Current Office:</strong></div>
                                <div class="col-8"><?= esc($document['current_office'] ?? 'Not Assigned') ?></div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-4"><strong>Created:</strong></div>
                                <div class="col-8"><?= isset($document['dt_created']) ? date('M d, Y, g:i A', strtotime($document['dt_created'])) : 'N/A' ?></div>
                            </div>
                            <div class="row mb-0">
                                <div class="col-4"><strong>Updated:</strong></div>
                                <div class="col-8"><?= isset($document['dt_updated']) ? date('M d, Y, g:i A', strtotime($document['dt_updated'])) : 'N/A' ?></div>
                            </div>
                        </div>
                        
                        <?php if (!empty($document['information'])): ?>
                        <h6 class="mb-2"><strong>REMARKS</strong></h6>
                        <div class="border rounded p-3 mb-3" style="background-color: #f8f9fa;">
                            <?= esc($document['information']) ?>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (isset($document['created_by_name'])): ?>
                        <h6 class="mb-2"><strong>Created By</strong></h6>
                        <div class="border rounded p-3" style="background-color: #f8f9fa;">
                            <?= esc($document['created_by_name']) ?> (<?= esc($document['employee_id'] ?? '') ?>)
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Barcode -->
                    <div class="col-md-6">
                        <h6 class="mb-3"><strong>Barcode</strong></h6>
                        <div class="border rounded p-4 text-center" style="background-color: #f8f9fa;">
                            <div id="modalBarcodeImageContainer" class="mb-3">
                                <!-- Barcode will be generated here -->
                            </div>
                            <p class="mb-3"><strong>Barcode Number:</strong><br><?= esc($document['barcode_number'] ?? 'N/A') ?></p>
                            <button type="button" class="btn btn-success" onclick="downloadBarcode()">
                                Download Barcode
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Status Messages -->
<div id="statusMessages"></div>

<!-- Error Modal -->
<div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="errorModalLabel">
                    Action Required
                </h5>
                <button type="button" class="btn-close btn-close-white" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex align-items-center">
                    <div>
                        <p class="mb-0 fs-5" id="errorModalMessage"></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="understoodBtn" data-dismiss="modal">
                    Understood
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Forward Confirmation Modal -->
<div class="modal fade" id="forwardConfirmModal" tabindex="-1" aria-labelledby="forwardConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary">
                <h5 class="modal-title f-color-white" id="forwardConfirmModalLabel">
                    Confirm Forward
                </h5>
                <button type="button" class="btn-close btn-close-white" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <h6 class="mb-3">Are you sure you want to forward this document?</h6>
                    <p class="text-muted mb-0">The document will be forwarded to the next department.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="cancelForwardBtn" data-dismiss="modal">
                    Cancel
                </button>
                <button type="button" class="btn btn-primary" id="confirmForwardBtn">
                    Yes, Forward Document
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Complete Confirmation Modal -->
<div class="modal fade" id="completeConfirmModal" tabindex="-1" aria-labelledby="completeConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="completeConfirmModalLabel">
                    Confirm Complete
                </h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <h6 class="mb-3">Are you sure you want to complete this document?</h6>
                    <div class="alert alert-warning">
                        <strong>This document will be released</strong>
                    </div>
                    <p class="text-muted mb-0">Once completed, this document will be marked as finished and released from the workflow.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="cancelCompleteBtn" data-dismiss="modal">
                    Cancel
                </button>
                <button type="button" class="btn btn-warning" id="confirmCompleteBtn">
                    Yes, Complete Document
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Track if an action is currently in progress
let actionInProgress = false;

// Store the original current office for restoration on cancel/error
const originalCurrentOffice = '<?= esc($document['current_office'] ?? 'Not Assigned') ?>';
const documentStatus = '<?= $document['status'] ?? '' ?>';

// Helper function to restore the original current office display
function restoreCurrentOfficeDisplay() {
    if (documentStatus === 'completed') {
        $('#currentOffice').html('<span class="status-badge completed"><i class="bi bi-check-circle-fill"></i> Completed</span>');
    } else {
        $('#currentOffice').html('<span class="status-badge active"></i> ' + originalCurrentOffice + '</span>');
    }
    $('#currentOffice').removeClass('status-updating');
}

// Office Action Functions
function performOfficeAction(action) {
    // Prevent multiple simultaneous actions
    if (actionInProgress) {
        console.log('Action already in progress, ignoring duplicate request');
        return;
    }
    
    const documentId = <?= $document['id'] ?? 0 ?>;
    const comments = $('#officeComments').val();
    
    // Mark action as in progress
    actionInProgress = true;
    
    // Show loading state with appropriate text based on action
    let loadingText = action === 'forward' ? 'Routing...' : 'Loading...';
    $('#currentOffice').addClass('status-updating').html('<span class="status-badge active"><i class="bi bi-hourglass-split"></i> ' + loadingText + '</span>');
    
    // Disable the action button to prevent multiple clicks
    if (action === 'receive') {
        $('#receiveBtn').prop('disabled', true).html('<i class="bi bi-hourglass-split"></i><span>Receiving...</span>');
    } else if (action === 'forward') {
        $('button[onclick="performOfficeAction(\'forward\')"]').prop('disabled', true).html('<span>Forwarding...</span>');
    }
    
    // For forward action, show confirmation modal first
    if (action === 'forward') {
        showForwardConfirmationModal(documentId, comments);
        return;
    }
    
    // For complete action, check if document was received first
    if (action === 'complete') {
        checkReceiveBeforeComplete(documentId, comments);
        return;
    }
    
    const formData = {
        action: action,
        comments: comments
    };
    
    // Debug: Log the form data to console
    console.log('Sending office action:', formData);
    
    $.ajax({
        url: '<?= base_url('/employee/document-status/office-action/' . ($document['id'] ?? 0)) ?>',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            // Remove loading state
            $('#currentOffice').removeClass('status-updating');
            
            if (response.success) {
                let message = response.message;
                
                // Add automatic forwarding information to the message
                if (action === 'forward' && response.data && response.data.current_office) {
                    message += ' Document automatically forwarded to ' + response.data.current_office + '.';
                }
                
                showMessage('success', message);
                
                // Update current office immediately with proper HTML structure
                if (response.data && response.data.current_office) {
                    $('#currentOffice').html('<span class="status-badge active"></i> ' + response.data.current_office + '</span>');
                }
                
                // Keep button disabled on success (page will reload)
                // Reload page after 2 seconds to show all updates
                setTimeout(function() {
                    window.location.reload();
                }, 2000);
            } else {
                // Reset action flag on error
                actionInProgress = false;
                
                showMessage('error', response.message);
                // Re-enable the buttons if action failed
                if (action === 'receive') {
                    $('#receiveBtn').prop('disabled', false).html('<i class="bi bi-inbox"></i><span>Receive - For Checking</span>');
                } else if (action === 'forward') {
                    $('button[onclick="performOfficeAction(\'forward\')"]').prop('disabled', false).html('<span>Forward</span>');
                }
            }
        },
        error: function(xhr, status, error) {
            // Reset action flag on error
            actionInProgress = false;
            
            // Restore original office display
            restoreCurrentOfficeDisplay();
            console.error('AJAX Error:', {xhr: xhr, status: status, error: error});
            showMessage('error', 'An error occurred while performing the action');
            
            // Re-enable the buttons if action failed
            if (action === 'receive') {
                $('#receiveBtn').prop('disabled', false).html('<i class="bi bi-inbox"></i><span>Receive Document</span>');
            } else if (action === 'forward') {
                $('button[onclick="performOfficeAction(\'forward\')"]').prop('disabled', false).html('<span>Forward</span>');
            }
        }
    });
}

// Check if document was received before completing
function checkReceiveBeforeComplete(documentId, comments) {
    // Check if current office has received the document
    $.ajax({
        url: '<?= base_url('/employee/document-status/check-received/' . ($document['id'] ?? 0)) ?>',
        type: 'GET',
        success: function(response) {
            if (response.success && response.hasReceived) {
                // Document was received, show confirmation modal
                showCompleteConfirmationModal(documentId, comments);
            } else {
                // Document was not received, show error modal
                showCompleteValidationError();
            }
        },
        error: function() {
            // If error checking, show validation error to be safe
            showCompleteValidationError();
        }
    });
}

// Show complete confirmation modal
function showCompleteConfirmationModal(documentId, comments) {
    $('#completeConfirmModal').modal('show');
    
    // Handle confirm button click
    $('#confirmCompleteBtn').off('click').on('click', function() {
        // Mark as confirmed to prevent cancel action
        $('#confirmCompleteBtn').data('confirmed', true);
        $('#completeConfirmModal').modal('hide');
        executeCompleteAction(documentId, comments);
    });
    
    // Handle cancel button
    $('#cancelCompleteBtn').off('click').on('click', function() {
        $('#completeConfirmModal').modal('hide');
        cancelCompleteAction();
    });
    
    // Handle modal dismissal (clicking outside, ESC key, etc.)
    $('#completeConfirmModal').off('hidden.bs.modal').on('hidden.bs.modal', function() {
        // Check if the modal was dismissed without clicking confirm
        if (!$('#confirmCompleteBtn').data('confirmed')) {
            cancelCompleteAction();
        }
        // Reset the confirmed flag
        $('#confirmCompleteBtn').removeData('confirmed');
    });
}

// Cancel complete action
function cancelCompleteAction() {
    // Reset action flag
    actionInProgress = false;
    
    // Restore original office display
    restoreCurrentOfficeDisplay();
    
    // Re-enable the complete button
    $('button[onclick="performOfficeAction(\'complete\')"]').prop('disabled', false).html('<i class="bi bi-check-circle"></i><span>Complete Document</span>');
    
    // Show info message
    showMessage('info', 'Complete action cancelled');
}

// Show complete validation error modal
function showCompleteValidationError() {
    $('#errorModalMessage').text('You must first receive the document before you can complete it. Please click "Document Receive" first.');
    $('#errorModal').modal('show');
    
    // Handle understood button click
    $('#understoodBtn').off('click').on('click', function() {
        // Mark as understood to prevent duplicate action
        $('#understoodBtn').data('understood', true);
        $('#errorModal').modal('hide');
        handleCompleteValidationUnderstood();
    });
    
    // Handle modal dismissal (clicking outside, ESC key, etc.)
    $('#errorModal').off('hidden.bs.modal').on('hidden.bs.modal', function() {
        // Check if the modal was dismissed without clicking understood
        if (!$('#understoodBtn').data('understood')) {
            handleCompleteValidationUnderstood();
        }
        // Reset the understood flag
        $('#understoodBtn').removeData('understood');
    });
}

// Handle understood click for complete validation
function handleCompleteValidationUnderstood() {
    // Reset action flag
    actionInProgress = false;
    
    // Restore original office display
    restoreCurrentOfficeDisplay();
    
    // Re-enable the complete button
    $('button[onclick="performOfficeAction(\'complete\')"]').prop('disabled', false).html('<i class="bi bi-check-circle"></i><span>Complete Document</span>');
    
    // Show info message
    showMessage('info', 'Please receive the document first before completing');
}

// Execute complete action
function executeCompleteAction(documentId, comments) {
    const formData = {
        action: 'complete',
        comments: comments
    };
    
    $.ajax({
        url: '<?= base_url('/employee/document-status/office-action/' . ($document['id'] ?? 0)) ?>',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            $('#currentOffice').removeClass('status-updating');
            
            if (response.success) {
                let message = response.message;
                showMessage('success', message);
                
                // Reload page after 2 seconds to show all updates
                setTimeout(function() {
                    window.location.reload();
                }, 2000);
            } else {
                showMessage('error', response.message);
                // Re-enable the complete button if action failed
                $('button[onclick="performOfficeAction(\'complete\')"]').prop('disabled', false).html('<i class="bi bi-check-circle"></i><span>Complete Document</span>');
            }
        },
        error: function(xhr, status, error) {
            // Restore original office display
            restoreCurrentOfficeDisplay();
            console.error('AJAX Error:', {xhr: xhr, status: status, error: error});
            showMessage('error', 'An error occurred while performing the action');
            
            // Re-enable the complete button if action failed
            $('button[onclick="performOfficeAction(\'complete\')"]').prop('disabled', false).html('<i class="bi bi-check-circle"></i><span>Complete Document</span>');
        }
    });
}

// Show forward confirmation modal
function showForwardConfirmationModal(documentId, comments) {
    // Get next department information
    $.ajax({
        url: '<?= base_url('/employee/document-status/get-next-department/' . ($document['id'] ?? 0)) ?>',
        type: 'GET',
        success: function(response) {
            if (response.success) {
                $('#nextDepartmentName').text(response.nextDepartment || 'Next Department');
                $('#forwardConfirmModal').modal('show');
                
                // Store the action data for when user confirms
                $('#confirmForwardBtn').off('click').on('click', function() {
                    // Mark as confirmed to prevent cancel action
                    $('#confirmForwardBtn').data('confirmed', true);
                    $('#forwardConfirmModal').modal('hide');
                    executeForwardAction(documentId, comments);
                });
                
                // Handle cancel button
                $('#cancelForwardBtn').off('click').on('click', function() {
                    $('#forwardConfirmModal').modal('hide');
                    cancelForwardAction();
                });
                
                // Handle modal dismissal (clicking outside, ESC key, etc.)
                $('#forwardConfirmModal').off('hidden.bs.modal').on('hidden.bs.modal', function() {
                    // Check if the modal was dismissed without clicking confirm
                    if (!$('#confirmForwardBtn').data('confirmed')) {
                        cancelForwardAction();
                    }
                    // Reset the confirmed flag
                    $('#confirmForwardBtn').removeData('confirmed');
                });
            } else {
                // If we can't get next department, proceed with forward anyway
                executeForwardAction(documentId, comments);
            }
        },
        error: function() {
            // If error getting next department, proceed with forward anyway
            executeForwardAction(documentId, comments);
        }
    });
}

// Execute the actual forward action
function executeForwardAction(documentId, comments) {
    const formData = {
        action: 'forward',
        comments: comments
    };
    
    $.ajax({
        url: '<?= base_url('/employee/document-status/office-action/' . ($document['id'] ?? 0)) ?>',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            $('#currentOffice').removeClass('status-updating');
            
            if (response.success) {
                let message = response.message;
                
                showMessage('success', message);
                
                // Restore the original office display (keep showing current department)
                restoreCurrentOfficeDisplay();
                
                // Hide the entire Actions card after forwarding
                $('.action-card').fadeOut(500);
                
                // Reload page after 2 seconds to show all updates
                setTimeout(function() {
                    window.location.reload();
                }, 2000);
            } else {
                showMessage('error', response.message);
                // Re-enable the forward button if action failed
                $('button[onclick="performOfficeAction(\'forward\')"]').prop('disabled', false).html('<span>Forward</span>');
            }
        },
        error: function(xhr, status, error) {
            // Restore original office display
            restoreCurrentOfficeDisplay();
            console.error('AJAX Error:', {xhr: xhr, status: status, error: error});
            showMessage('error', 'An error occurred while performing the action');
            
            // Re-enable the forward button if action failed
            $('button[onclick="performOfficeAction(\'forward\')"]').prop('disabled', false).html('<span>Forward</span>');
        }
    });
}

// Cancel forward action
function cancelForwardAction() {
    // Reset action flag
    actionInProgress = false;
    
    // Restore original office display
    restoreCurrentOfficeDisplay();
    
    // Re-enable the forward button
    $('button[onclick="performOfficeAction(\'forward\')"]').prop('disabled', false).html('<span>Forward</span>');
    
    // Show info message
    showMessage('info', 'Forward action cancelled');
}

// Handle understood button click
function handleUnderstoodClick() {
    // Reset action flag
    actionInProgress = false;
    
    // Restore original office display
    restoreCurrentOfficeDisplay();
    
    // Re-enable the forward button
    $('button[onclick="performOfficeAction(\'forward\')"]').prop('disabled', false).html('<span>Forward</span>');
    
    // Show info message
    showMessage('info', 'Please receive the document first before forwarding');
}

function showMessage(type, message) {
    let alertClass, icon, bgColor;
    
    if (type === 'success') {
        alertClass = 'alert-success';
        icon = 'check-circle-fill';
        bgColor = 'linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%)';
    } else if (type === 'error') {
        alertClass = 'alert-danger';
        icon = 'exclamation-triangle-fill';
        bgColor = 'linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%)';
    } else if (type === 'info') {
        alertClass = 'alert-info';
        icon = 'info-circle-fill';
        bgColor = 'linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%)';
    } else {
        alertClass = 'alert-secondary';
        icon = 'info-circle-fill';
        bgColor = '#f5f5f5';
    }
    
    // Check if this is the receive validation error for modal display
    const isReceiveValidationError = message.includes('You must first receive the document');
    
    if (isReceiveValidationError) {
        // Show modal for receive validation error
        $('#errorModalMessage').text(message);
        $('#errorModal').modal('show');
        
        // Handle understood button click
        $('#understoodBtn').off('click').on('click', function() {
            // Mark as understood to prevent duplicate action
            $('#understoodBtn').data('understood', true);
            $('#errorModal').modal('hide');
            handleUnderstoodClick();
        });
        
        // Handle modal dismissal (clicking outside, ESC key, etc.)
        $('#errorModal').off('hidden.bs.modal').on('hidden.bs.modal', function() {
            // Check if the modal was dismissed without clicking understood
            if (!$('#understoodBtn').data('understood')) {
                handleUnderstoodClick();
            }
            // Reset the understood flag
            $('#understoodBtn').removeData('understood');
        });
    } else {
        // Show regular alert for other messages with modern styling
        const messageHtml = `
            <div class="modern-alert ${alertClass}" style="background: ${bgColor}; position: fixed; top: 100px; right: 20px; z-index: 9999; min-width: 300px; max-width: 500px; padding: 1rem 1.5rem; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.15); display: flex; align-items: center; gap: 0.75rem; animation: slideInRight 0.3s ease;">
                <i class="bi bi-${icon}" style="font-size: 1.5rem;"></i>
                <span style="flex: 1; font-weight: 500;">${message}</span>
                <button type="button" class="btn-close" onclick="this.parentElement.remove()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; opacity: 0.6;">&times;</button>
            </div>
        `;
        
        $('#statusMessages').html(messageHtml);
        
        // Auto-dismiss after 5 seconds
        setTimeout(function() {
            $('.modern-alert').fadeOut(300, function() { $(this).remove(); });
        }, 5000);
    }
}

// Add animation keyframes
if (!document.getElementById('modern-alert-styles')) {
    const style = document.createElement('style');
    style.id = 'modern-alert-styles';
    style.textContent = `
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    `;
    document.head.appendChild(style);
}

// Show document details modal
function showDocumentDetailsModal() {
    $('#documentDetailsModal').modal('show');
    
    // Generate barcode when modal is shown
    const barcodeNumber = '<?= esc($document['barcode_number'] ?? '') ?>';
    if (barcodeNumber) {
        generateModalBarcode(barcodeNumber);
    }
}

// Generate barcode in modal
function generateModalBarcode(barcodeNumber) {
    console.log('Generating barcode for modal:', barcodeNumber);
    
    // Check if JsBarcode is available
    if (typeof JsBarcode === 'undefined') {
        console.error('JsBarcode library not loaded');
        $('#modalBarcodeImageContainer').html('<p class="text-danger">Barcode library not loaded</p>');
        return;
    }
    
    try {
        // Clear previous barcode
        $('#modalBarcodeImageContainer').empty();
        
        // Create canvas element
        const canvas = document.createElement('canvas');
        $('#modalBarcodeImageContainer').append(canvas);
        
        // Generate barcode
        JsBarcode(canvas, barcodeNumber, {
            format: "CODE128",
            width: 2,
            height: 80,
            displayValue: false,
            margin: 10
        });
        
        console.log('Barcode generated successfully');
    } catch (error) {
        console.error('Error generating barcode:', error);
        $('#modalBarcodeImageContainer').html('<p class="text-danger">Error generating barcode</p>');
    }
}

// Download barcode
function downloadBarcode() {
    const canvas = document.querySelector('#modalBarcodeImageContainer canvas');
    if (!canvas) {
        showMessage('error', 'No barcode to download');
        return;
    }
    
    try {
        const barcodeNumber = '<?= esc($document['barcode_number'] ?? '') ?>';
        
        // Create a new canvas with extra space for the text
        const newCanvas = document.createElement('canvas');
        const ctx = newCanvas.getContext('2d');
        
        // Set canvas size (original barcode + space for text)
        const padding = 20;
        const textHeight = 40;
        newCanvas.width = canvas.width + (padding * 2);
        newCanvas.height = canvas.height + textHeight + (padding * 2);
        
        // Fill white background
        ctx.fillStyle = 'white';
        ctx.fillRect(0, 0, newCanvas.width, newCanvas.height);
        
        // Draw the barcode
        ctx.drawImage(canvas, padding, padding);
        
        // Add barcode number text below
        ctx.fillStyle = 'black';
        ctx.font = 'bold 20px Arial';
        ctx.textAlign = 'center';
        ctx.fillText(barcodeNumber, newCanvas.width / 2, canvas.height + padding + 30);
        
        // Convert to blob and download
        newCanvas.toBlob(function(blob) {
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'barcode_' + barcodeNumber + '.png';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        });
    } catch (error) {
        console.error('Error downloading barcode:', error);
        showMessage('error', 'Error downloading barcode');
    }
}

// Toggle step history visibility
function toggleStepHistory(stepIndex) {
    const historyDiv = document.getElementById('step-history-' + stepIndex);
    const toggleBtn = document.querySelector('[data-step-index="' + stepIndex + '"] .toggle-history-btn i');
    
    if (historyDiv) {
        if (historyDiv.style.display === 'none') {
            // Show history with slide down animation
            $(historyDiv).slideDown(300);
            if (toggleBtn) {
                toggleBtn.classList.remove('bi-chevron-down');
                toggleBtn.classList.add('bi-chevron-up');
            }
        } else {
            // Hide history with slide up animation
            $(historyDiv).slideUp(300);
            if (toggleBtn) {
                toggleBtn.classList.remove('bi-chevron-up');
                toggleBtn.classList.add('bi-chevron-down');
            }
        }
    }
}

$(document).ready(function() {
    console.log('New Document Status Page Loaded');
    
    // Hide the default page heading since we have our own modern header
    $('.container-fluid > .d-sm-flex.align-items-center.justify-content-between.mb-4').hide();
});
</script>

<?php
// Helper function for action colors
function getActionColor($action) {
    switch (strtolower($action)) {
        case 'created':
            return 'info';
        case 'received':
            return 'success';
        case 'forwarded':
            return 'primary';
        case 'completed':
            return 'success';
        case 'rejected':
            return 'danger';
        default:
            return 'secondary';
    }
}

// Helper function for action icons
function getActionIcon($action) {
    switch (strtolower($action)) {
        case 'created':
            return 'file-earmark-text-fill';
        case 'received':
            return 'inbox-fill';
        case 'forwarded':
            return 'send-fill';
        case 'completed':
            return 'check-circle-fill';
        case 'rejected':
            return 'x-circle-fill';
        default:
            return 'circle-fill';
    }
}
?>
<?= $this->endSection() ?>
