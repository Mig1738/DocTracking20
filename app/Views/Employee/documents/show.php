<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-file-check text-success"></i> Document Ttttracking</h2>
            <div>
                <a href="<?= base_url('/documents') ?>" class="btn btn-outline-secondary me-2">
                    <i class="bi bi-arrow-left"></i> Back to Documents
                </a>
                <a href="<?= base_url('/scan') ?>" class="btn btn-outline-primary">
                    <i class="bi bi-qr-code-scan"></i> Scan Another
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Document Information -->
    <div class="col-12 col-lg-8">
        <div class="card bg-white mb-4">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0 text-dark">
                    <i class="bi bi-file-text text-success"></i> Document Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-dark fw-bold">Document Title:</label>
                        <p class="text-dark"><?= esc($document['title']) ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-dark fw-bold">Barcode Number:</label>
                        <p class="text-dark font-monospace"><?= esc($document['barcode_number']) ?></p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-dark fw-bold">Document Type:</label>
                        <p class="text-dark">
                            <span class="badge bg-secondary"><?= ucfirst(esc($document['document_type'])) ?></span>
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-dark fw-bold">Current Status:</label>
                        <p class="text-dark">
                            <span class="badge bg-<?= getStatusColor($document['status']) ?>">
                                <?= ucfirst(esc($document['status'])) ?>
                            </span>
                        </p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-dark fw-bold">Created Date:</label>
                        <p class="text-dark"><?= date('M d, Y H:i A', strtotime($document['dt_created'])) ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-dark fw-bold">Last Updated:</label>
                        <p class="text-dark"><?= date('M d, Y H:i A', strtotime($document['dt_updated'])) ?></p>
                    </div>
                </div>
                
                <?php if (!empty($document['description'])): ?>
                <div class="mb-3">
                    <label class="form-label text-dark fw-bold">Description:</label>
                    <p class="text-dark"><?= esc($document['description']) ?></p>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($document['notes'])): ?>
                <div class="mb-3">
                    <label class="form-label text-dark fw-bold">Notes:</label>
                    <p class="text-dark"><?= esc($document['notes']) ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Status Update Panel -->
    <div class="col-12 col-lg-4">
        <div class="card bg-white mb-4">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0 text-dark">
                    <i class="bi bi-arrow-repeat text-primary"></i> Update Status
                </h5>
            </div>
            <div class="card-body">
                <form id="statusUpdateForm">
                    <div class="mb-3">
                        <label for="currentOffice" class="form-label text-dark fw-bold">Current Office:</label>
                        <select class="form-select bg-white text-dark" id="currentOffice" name="current_office">
                            <option value="">Select Current Office</option>
                            <option value="mayor" <?= ($document['current_office'] ?? '') == 'mayor' ? 'selected' : '' ?>>Mayor's Office</option>
                            <option value="treasurer" <?= ($document['current_office'] ?? '') == 'treasurer' ? 'selected' : '' ?>>Treasurer's Office</option>
                            <option value="budget" <?= ($document['current_office'] ?? '') == 'budget' ? 'selected' : '' ?>>Budget Office</option>
                            <option value="legal" <?= ($document['current_office'] ?? '') == 'legal' ? 'selected' : '' ?>>Legal Office</option>
                            <option value="planning" <?= ($document['current_office'] ?? '') == 'planning' ? 'selected' : '' ?>>Planning Office</option>
                            <option value="engineering" <?= ($document['current_office'] ?? '') == 'engineering' ? 'selected' : '' ?>>Engineering Office</option>
                            <option value="health" <?= ($document['current_office'] ?? '') == 'health' ? 'selected' : '' ?>>Health Office</option>
                            <option value="education" <?= ($document['current_office'] ?? '') == 'education' ? 'selected' : '' ?>>Education Office</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="action" class="form-label text-dark fw-bold">Action:</label>
                        <select class="form-select bg-white text-dark" id="action" name="action" required>
                            <option value="">Select Action</option>
                            <option value="received">Received Document</option>
                            <option value="processing">Processing Document</option>
                            <option value="reviewed">Reviewed Document</option>
                            <option value="approved">Approved Document</option>
                            <option value="rejected">Rejected Document</option>
                            <option value="handover">Hand Over to Next Office</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    
                    <div class="mb-3" id="handoverOfficeDiv" style="display: none;">
                        <label for="handoverOffice" class="form-label text-dark fw-bold">Hand Over To:</label>
                        <select class="form-select bg-white text-dark" id="handoverOffice" name="handover_office">
                            <option value="">Select Office to Hand Over</option>
                            <option value="mayor">Mayor's Office</option>
                            <option value="treasurer">Treasurer's Office</option>
                            <option value="budget">Budget Office</option>
                            <option value="legal">Legal Office</option>
                            <option value="planning">Planning Office</option>
                            <option value="engineering">Engineering Office</option>
                            <option value="health">Health Office</option>
                            <option value="education">Education Office</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="statusNotes" class="form-label text-dark fw-bold">Notes:</label>
                        <textarea class="form-control bg-white text-dark" id="statusNotes" name="notes" rows="3" placeholder="Add any notes about this status update..."></textarea>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Update Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="card bg-white">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0 text-dark">
                    <i class="bi bi-lightning text-warning"></i> Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary" onclick="quickAction('received')">
                        <i class="bi bi-inbox"></i> Mark as Received
                    </button>
                    <button class="btn btn-outline-warning" onclick="quickAction('processing')">
                        <i class="bi bi-gear"></i> Mark as Processing
                    </button>
                    <button class="btn btn-outline-success" onclick="quickAction('approved')">
                        <i class="bi bi-check-circle"></i> Mark as Approved
                    </button>
                    <button class="btn btn-outline-danger" onclick="quickAction('rejected')">
                        <i class="bi bi-x-circle"></i> Mark as Rejected
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Document Workflow Timeline -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card bg-white">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0 text-dark">
                    <i class="bi bi-diagram-3 text-info"></i> Document Workflow
                </h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <?php 
                    // Get authorized departments from document
                    $workflowSteps = [];
                    if (!empty($document['authorized_departments'])) {
                        $authorizedDepartments = json_decode($document['authorized_departments'], true);
                        if (is_array($authorizedDepartments)) {
                            $currentOffice = $document['current_office'] ?? '';
                            $currentIndex = array_search($currentOffice, $authorizedDepartments);
                            
                            // Build workflow steps with status
                            foreach ($authorizedDepartments as $index => $office) {
                                $status = 'pending';
                                $date = null;
                                
                                if ($currentIndex !== false) {
                                    if ($index < $currentIndex) {
                                        $status = 'completed'; // Forwarded/Completed
                                    } elseif ($index === $currentIndex) {
                                        $status = 'current'; // Current office
                                        $date = $document['dt_updated'] ?? null;
                                    }
                                }
                                
                                $workflowSteps[] = [
                                    'office' => $office,
                                    'status' => $status,
                                    'date' => $date
                                ];
                            }
                        }
                    }
                    ?>
                    
                    <?php if (!empty($workflowSteps)): ?>
                    <?php foreach ($workflowSteps as $index => $step): ?>
                    <?php
                        // Set colors based on status
                        if ($step['status'] == 'completed') {
                            $markerBg = '#4caf50';
                            $markerBorder = '#388e3c';
                        } elseif ($step['status'] == 'current') {
                            $markerBg = '#ffd54f';
                            $markerBorder = '#fbc02d';
                        } else {
                            $markerBg = '#e0e0e0';
                            $markerBorder = '#bdbdbd';
                        }
                    ?>
                    <div class="timeline-item">
                        <div class="timeline-marker" style="background-color: <?= $markerBg ?> !important; border: 2px solid <?= $markerBorder ?> !important;">
                            <?php if ($step['status'] == 'completed'): ?>
                                <i class="bi bi-check-circle-fill" style="color: #000;"></i>
                            <?php elseif ($step['status'] == 'current'): ?>
                                <i class="bi bi-clock-fill" style="color: #000;"></i>
                            <?php else: ?>
                                <i class="bi bi-circle" style="color: #666;"></i>
                            <?php endif; ?>
                        </div>
                        <div class="timeline-content">
                            <h6 class="text-dark"><?= esc($step['office']) ?></h6>
                            <p class="text-muted mb-1">
                                <?php if ($step['status'] == 'completed'): ?>
                                    <span class="badge" style="background-color: #4caf50; color: #000;">Forwarded</span>
                                <?php elseif ($step['status'] == 'current'): ?>
                                    <span class="badge" style="background-color: #ffd54f; color: #000;">Received</span>
                                <?php else: ?>
                                    <span class="badge" style="background-color: #e0e0e0; color: #000;">Pending</span>
                                <?php endif; ?>
                            </p>
                            <?php if ($step['date']): ?>
                                <small class="text-muted"><?= date('M d, Y H:i', strtotime($step['date'])) ?></small>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Status Update Messages -->
<div id="statusMessages"></div>

<!-- All CSS moved to consolidated.css - DOCUMENT SHOW PAGE STYLES section -->

<script>
$(document).ready(function() {
    // Show/hide handover office field based on action selection
    $('#action').change(function() {
        if ($(this).val() === 'handover') {
            $('#handoverOfficeDiv').show();
            $('#handoverOffice').prop('required', true);
        } else {
            $('#handoverOfficeDiv').hide();
            $('#handoverOffice').prop('required', false);
        }
    });
    
    // Status update form submission
    $('#statusUpdateForm').submit(function(e) {
        e.preventDefault();
        
        const formData = {
            action: $('#action').val(),
            current_office: $('#currentOffice').val(),
            handover_office: $('#handoverOffice').val(),
            notes: $('#statusNotes').val()
        };
        
        if (!formData.action) {
            showMessage('error', 'Please select an action');
            return;
        }
        
        // Update status display immediately when form is submitted
        updateStatusDisplay();
        
        console.log('Sending AJAX request with data:', formData);
        console.log('AJAX URL:', '<?= base_url('/document-status/update/' . $document['id']) ?>');
        
        $.ajax({
            url: '<?= base_url('/document-status/update/' . $document['id']) ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                console.log('Response received:', response);
                if (response.success) {
                    showMessage('success', response.message);
                    // Reload page after 1 second to show updated status
                    setTimeout(function() {
                        window.location.reload();
                    }, 1000);
                } else {
                    showMessage('error', response.message);
                }
            },
            error: function() {
                showMessage('error', 'An error occurred while updating the status');
            }
        });
    });
});

function quickAction(action) {
    $('#action').val(action);
    
    if (action === 'handover') {
        $('#handoverOfficeDiv').show();
        $('#handoverOffice').prop('required', true);
    } else {
        $('#handoverOfficeDiv').hide();
        $('#handoverOffice').prop('required', false);
    }
    
    // Focus on notes field for quick input
    $('#statusNotes').focus();
}

function updateStatusDisplay() {
    const action = $('#action').val();
    
    if (action) {
        // Map action to status display
        const statusMap = {
            'received': 'Processing',
            'processing': 'Processing', 
            'reviewed': 'Under Review',
            'approved': 'Approved',
            'rejected': 'Rejected',
            'handover': 'Processing',
            'completed': 'Completed',
            'pending': 'Pending'
        };
        
        const newStatus = statusMap[action] || 'Processing';
        const statusColor = getStatusColorClass(action);
        
        // Update the status badge in document information
        $('.badge.bg-warning, .badge.bg-info, .badge.bg-primary, .badge.bg-success, .badge.bg-danger, .badge.bg-secondary').removeClass().addClass('badge ' + statusColor).text(newStatus);
        
        // Show immediate feedback
        showMessage('info', `Status updated to: ${newStatus}`);
    }
}

function getStatusColorClass(action) {
    const colorMap = {
        'received': 'bg-primary',
        'processing': 'bg-warning', 
        'reviewed': 'bg-info',
        'approved': 'bg-success',
        'rejected': 'bg-danger',
        'handover': 'bg-warning',
        'completed': 'bg-success',
        'pending': 'bg-warning'
    };
    
    return colorMap[action] || 'bg-secondary';
}

function showMessage(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const icon = type === 'success' ? 'check-circle' : 'exclamation-triangle';
    
    const messageHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            <i class="bi bi-${icon}"></i> ${message}

        </div>
    `;
    
    $('#statusMessages').html(messageHtml);
    
    // Auto-dismiss after 5 seconds
    setTimeout(function() {
        $('.alert').alert('close');
    }, 5000);
}
</script>

<?php
// Helper function for status colors
function getStatusColor($status) {
    switch (strtolower($status)) {
        case 'pending':
            return 'warning';
        case 'processing':
            return 'info';
        case 'review':
            return 'primary';
        case 'approved':
            return 'success';
        case 'rejected':
            return 'danger';
        case 'completed':
            return 'success';
        case 'archived':
            return 'secondary';
        default:
            return 'secondary';
    }
}
?>
<?= $this->endSection() ?>