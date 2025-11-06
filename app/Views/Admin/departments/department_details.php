<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
    </div>
</div>

<!-- Department Statistics and Information -->
<div class="row mb-4">
    <!-- Statistics Card -->
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="card bg-warning text-white h-100">
            <div class="card-body">
                <!-- Department Header inside card -->
                <div class="mb-3">
                    <h2 class="mb-1">
                        <?= esc($department['office_name']) ?>
                        <?php if (!empty($department['acronym'])): ?>
                            <span class="badge badge-info ml-2"><?= esc($department['acronym']) ?></span>
                        <?php endif; ?>
                    </h2>
                    <p class="text-muted mb-0">Department Overview</p>
                </div>
                <!-- Statistics -->
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="mb-1 font-weight-bold">Pending</p>
                        <h4 class="mb-0"><?= $stats['pending_documents'] ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Department Information -->
    <div class="col-lg-8 col-md-6 mb-3">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"> Department Information</h5>
                <div class="dropdown">
                    <button class="btn btn-success dropdown-toggle" type="button" id="departmentActionsDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Actions
                    </button>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="departmentActionsDropdown">
                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#editDepartmentModal">
                            Edit Department
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-danger" href="#" onclick="deleteDepartment(<?= $department['id'] ?>); return false;">
                            Delete Department
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <strong>Department ID:</strong><br>
                        <span class="text-muted"><?= $department['id'] ?></span>
                    </div>
                    <div class="col-6">
                        <strong>Acronym:</strong><br>
                        <span class="text-muted"><?= !empty($department['acronym']) ? esc($department['acronym']) : 'N/A' ?></span>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-6">
                        <strong>Created:</strong><br>
                        <span class="text-muted"><?= date('M d, Y', strtotime($department['dt_created'])) ?></span>
                    </div>
                    <div class="col-6">
                        <strong>Last Updated:</strong><br>
                        <span class="text-muted"><?= date('M d, Y', strtotime($department['dt_updated'])) ?></span>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-12">
                        <strong>Status:</strong><br>
                        <span class="badge badge-success">Active</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Documents in Department -->
<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"> Documents Received</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($documents)): ?>
                <!-- Desktop Table View -->
                <div class="table-responsive desktop-table-view">
                    <table class="table table-hover" id="documentsTable">
                        <thead>
                            <tr>
                                <th>Barcode</th>
                                <th>Document Title</th>
                                <th>Type</th>
                                <th>Date Received</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($documents as $document): ?>
                            <tr>
                                <td>
                                    <span class="badge bg-secondary"><?= esc($document['barcode_number']) ?></span>
                                </td>
                                <td>
                                    <strong><?= esc($document['title']) ?></strong>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?= ucfirst(esc($document['document_type'])) ?></span>
                                </td>
                                <td>
                                    <small class="text-muted"><?= date('M d, Y h:i A', strtotime($document['dt_created'])) ?></small>
                                </td>
                                <td>
                                    <a href="<?= base_url('/document-status/barcode/' . $document['barcode_number']) ?>" class="btn btn-sm btn-outline-primary" title="View Document Tracking">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Mobile Card View -->
                <div class="mobile-card-view">
                    <?php foreach ($documents as $document): ?>
                    <div class="mobile-document-card">
                        <div class="mobile-card-header">
                            <h3 class="mobile-card-title"><?= esc($document['title']) ?></h3>
                            <span class="badge bg-info"><?= ucfirst(esc($document['document_type'])) ?></span>
                        </div>
                        <div class="mobile-card-body">
                            <div class="mobile-card-row">
                                <span class="mobile-card-label">Barcode</span>
                                <span class="mobile-card-value"><code><?= esc($document['barcode_number']) ?></code></span>
                            </div>
                            <div class="mobile-card-row">
                                <span class="mobile-card-label">Date Received</span>
                                <span class="mobile-card-value"><?= date('M d, Y h:i A', strtotime($document['dt_created'])) ?></span>
                            </div>
                        </div>
                        <div class="mobile-card-actions">
                            <div class="btn-group" role="group">
                                <a href="<?= base_url('/document-status/barcode/' . $document['barcode_number']) ?>" class="btn btn-sm btn-info">
                                    <i class="fas fa-info-circle"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h6 class="text-muted">No Documents Found</h6>
                    <p class="text-muted">This department currently has no documents.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Edit Department Modal -->
<div class="modal fade" id="editDepartmentModal" tabindex="-1" aria-labelledby="editDepartmentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title f-color-white" id="editDepartmentModalLabel"> Edit Department</h5>
                <button type="button" class="close btn-primary" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editDepartmentForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_office_name" class="form-label">Department Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_office_name" name="office_name" required 
                               value="<?= esc($department['office_name']) ?>" placeholder="Enter department name">
                        <div class="invalid-feedback" id="edit_office_name-error"></div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_acronym" class="form-label">Acronym</label>
                        <input type="text" class="form-control" id="edit_acronym" name="acronym" 
                               value="<?= esc($department['acronym'] ?? '') ?>" placeholder="Enter Acronym" maxlength="20">
                        <small class="form-text text-muted">Optional: Enter the department acronym (max 20 characters)</small>
                        <div class="invalid-feedback" id="edit_acronym-error"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary m" id="editSubmitBtn">
                        <span class="spinner-border spinner-border-sm d-none" id="editSubmitSpinner"></span>
                         Update Department
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!--Delete Department Modal-->
<div class="modal fade" id="deleteDeptModal" tabindex="-1" aria-labelledby="deleteDeptModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title f-color-white" id="deleteDeptModalLabel"> Delete Department
                </h5>
                <button type="button" class="close text-black" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <p>Are you sure you want to delete this department??</p>
                <input type="hidden" id="deleteDeptId">
            </div>

            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="deleteDeptBtn">Delete</button>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- All CSS moved to consolidated.css - MOBILE CARD VIEW STYLES section -->

<script>
$(document).ready(function() {
    // Reset errors when modal is closed
    $('#editDepartmentModal').on('hidden.bs.modal', function () {
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');
    });

    // Edit department form submission
    $('#editDepartmentForm').submit(function(e) {
        e.preventDefault();
        
        const submitBtn = $('#editSubmitBtn');
        const spinner = $('#editSubmitSpinner');
        
        // Show loading state
        submitBtn.prop('disabled', true);
        spinner.removeClass('d-none');
        
        // Clear previous errors
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');
        
        const formData = $(this).serialize();
        
        $.ajax({
            url: '<?= base_url('/departments/update/' . $department['id']) ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    $('#editDepartmentModal').modal('hide');
                    // Reload page to show updated name
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    showAlert('danger', response.message);
                    
                    // Show field errors if any
                    if (response.errors) {
                        Object.keys(response.errors).forEach(function(field) {
                            $('#edit_' + field).addClass('is-invalid');
                            $('#edit_' + field + '-error').text(response.errors[field]);
                        });
                    }
                }
            },
            error: function() {
                showAlert('danger', 'An error occurred. Please try again.');
            },
            complete: function() {
                // Hide loading state
                submitBtn.prop('disabled', false);
                spinner.addClass('d-none');
            }
        });
    });
});

function deleteDepartment(id) {
    $('#deleteDeptId').val(id);
    $('#deleteDeptModal').modal('show');
}
$('#deleteDeptBtn').click(function() {
    const documentId = $('#deleteDeptId').val();

    $.ajax({
        url: `<?= base_url('/departments/delete') ?>/${documentId}`,
        type: 'POST', // safer than DELETE for CI4 unless you enabled method spoofing
        data: { _method: 'DELETE' }, // CI4 needs this for DELETE
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showAlert('success', response.message);
                $('#deleteDeptsModal').modal('hide');
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                showAlert('danger', response.message);
            }
        },
        error: function(xhr, status, error) {
            console.error(error);
            showAlert('danger', 'An error occurred. Please try again.');

        }
    });
});

//function archiveDepartment(departmentId) {
//    if (confirm('Are you sure you want to archive this department? This action cannot be undone.')) {
//        $.ajax({
//            url: '<?php //= base_url('/departments/archive/') ?>//' + departmentId,
//            type: 'POST',
//            dataType: 'json',
//            success: function(response) {
//                if (response.success) {
//                    showAlert('success', response.message);
//                    // Redirect to departments list after 2 seconds
//                    setTimeout(() => {
//                        window.location.href = '<?php //= base_url('/departments') ?>//';
//                    }, 2000);
//                } else {
//                    showAlert('danger', response.message);
//                }
//            },
//            error: function() {
//                showAlert('danger', 'An error occurred. Please try again.');
//            }
//        });
//    }
//}

function showAlert(type, message) {
    const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i> ${message}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    `;
    
    $('.alert').remove();
    $('.container-fluid').prepend(alertHtml);
}
</script>

<!-- All CSS moved to consolidated.css - DEPARTMENT DETAILS PAGE STYLES section -->

<?= $this->endSection() ?>
