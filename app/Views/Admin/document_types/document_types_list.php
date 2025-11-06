
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .input-group-text {
        color: #000 !important;
    }
    
    /* Mobile Header Fix */
    @media (max-width: 768px) {
        .card-header .d-flex {
            flex-direction: column !important;
            width: 100% !important;
        }
        
        .card-header .d-flex.align-items-center {
            width: 100% !important;
            margin-bottom: 0.75rem !important;
        }
        
        .card-header label {
            display: block;
            width: 100%;
            margin-bottom: 0.25rem;
            text-align: left;
        }
        
        .card-header input {
            width: 100% !important;
        }
        
        .card-header .btn {
            width: 100%;
            margin-top: 0.5rem !important;
        }
    }
</style>

<div class="container-fluid">
    <!-- Document Types Table Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center flex-column flex-md-row">
            <div class="d-flex align-items-center w-50 mb-2 mb-md-0">
                <label for="advancedSearchInput" class="mb-0 text-nowrap mr-2">Advanced Search:</label>
                <input type="text" id="advancedSearchInput" class="form-control form-control-sm w-100" placeholder="Advance Search">
            </div>
            <div class="d-flex align-items-center w-100 w-md-auto">
                <label for="searchInput" class="mb-0 mr-2">Search:</label>
                <input type="text" id="searchInput" class="form-control form-control-sm mr-2 w-100" placeholder="Search table...">
                <?php if (session()->get('role') === 'admin' || session()->get('role') === 'dev'): ?>
                <button class="btn btn-success mt-2 text-nowrap mt-md-0" data-toggle="modal" data-target="#createDocumentTypeModal">
                     Add Document Type
                </button>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body">
            <!-- Desktop Table View -->
            <div class="table-responsive desktop-table-view">
                <table id="documentTypesTable" class="table table-hover" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>Document Type Name</th>
                            <th>Associated Preset</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($documentTypes as $docType): ?>
                        <tr>
                            <td>
                                <strong style="white-space: normal; word-wrap: break-word;">
                                    <?= esc($docType['name']) ?>
                                </strong>
                            </td>
                            <td>
                                <?php if (!empty($docType['preset_name'])): ?>
                                    <span class="badge badge-light"><?= esc($docType['preset_name']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">No Preset</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button class="btn btn-sm btn-edit f-color-white edit-doc-type" 
                                            data-id="<?= $docType['id'] ?>" 
                                            data-name="<?= esc($docType['name']) ?>"
                                            data-preset-id="<?= $docType['preset_id'] ?? '' ?>"
                                            title="Edit Document Type">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger delete-doc-type" 
                                            data-id="<?= $docType['id'] ?>" 
                                            data-name="<?= esc($docType['name']) ?>"
                                            title="Delete Document Type">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Mobile Card View -->
            <div class="mobile-card-view" id="mobileDocTypesView" style="display: none;">
                <?php foreach ($documentTypes as $docType): ?>
                <div class="mobile-doctype-card" data-search-text="<?= strtolower(esc($docType['name']) . ' ' . ($docType['preset_name'] ?? '')) ?>">
                    <div class="mobile-doctype-card-header">
                        <h3 class="mobile-doctype-card-title"><?= esc($docType['name']) ?></h3>
                    </div>
                    <div class="mobile-doctype-card-body">
                        <div class="mobile-doctype-card-row">
                            <span class="mobile-doctype-card-label">Associated Preset</span>
                            <span class="mobile-doctype-card-value">
                                <?php if (!empty($docType['preset_name'])): ?>
                                    <span class="badge badge-info"><?= esc($docType['preset_name']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">No Preset</span>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                    <div class="mobile-doctype-card-actions">
                        <button class="btn btn-sm btn-info edit-doc-type" 
                                data-id="<?= $docType['id'] ?>" 
                                data-name="<?= esc($docType['name']) ?>"
                                data-preset-id="<?= $docType['preset_id'] ?? '' ?>">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="btn btn-sm btn-danger delete-doc-type" 
                                data-id="<?= $docType['id'] ?>" 
                                data-name="<?= esc($docType['name']) ?>">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Create Document Type Modal -->
<?php if (session()->get('role') === 'admin' || session()->get('role') === 'dev'): ?>
<div class="modal fade" id="createDocumentTypeModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Add New Document Type</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="createDocumentTypeForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="document_type_name">Document Type Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="document_type_name" name="document_type" required placeholder="Enter document type name">
                    </div>
                    
                    <div class="form-group">
                        <label for="preset_id">Associated Preset (Optional)</label>
                        <select class="form-control" id="preset_id" name="preset_id">
                            <option value="">No Preset</option>
                            <?php foreach ($presets as $preset): ?>
                                <option value="<?= esc($preset['id']) ?>"><?= esc($preset['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="form-text text-muted">Select a preset workflow for this document type</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="submitDocTypeBtn">
                        <span class="spinner-border spinner-border-sm d-none" id="submitDocTypeSpinner"></span>
                        Add Document Type
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Document Type Modal -->
<div class="modal fade" id="editDocumentTypeModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Edit Document Type</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="editDocumentTypeForm">
                <input type="hidden" name="id" id="edit_document_type_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="edit_document_type_name">Document Type Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_document_type_name" name="document_type" required placeholder="Enter document type name">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_preset_id">Associated Preset (Optional)</label>
                        <select class="form-control" id="edit_preset_id" name="preset_id">
                            <option value="">No Preset</option>
                            <?php foreach ($presets as $preset): ?>
                                <option value="<?= esc($preset['id']) ?>"><?= esc($preset['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="form-text text-muted">Select a preset workflow for this document type</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="updateDocTypeBtn">
                        <span class="spinner-border spinner-border-sm d-none" id="updateDocTypeSpinner"></span>
                        Update Document Type
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteDocumentTypeModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this document type?</p>
                <p class="font-weight-bold" id="deleteDocTypeName"></p>
                <input type="hidden" id="delete_document_type_id">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <span class="spinner-border spinner-border-sm d-none" id="deleteDocTypeSpinner"></span>
                    Delete
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Success</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="successModalMessage">Operation completed successfully!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Error Modal -->
<div class="modal fade" id="errorModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Error</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="errorModalMessage">An error occurred. Please try again.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- All CSS moved to consolidated.css - MOBILE CARD VIEW STYLES section -->

<script>
$(document).ready(function() {
    // Initialize DataTable
    const table = $('#documentTypesTable').DataTable({
        responsive: true,
        pageLength: 10,
        order: [[0, 'asc']],
        searching: true,
        dom: 'lrtip',
        language: {
            lengthMenu: "Show entries _MENU_",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            infoEmpty: "No entries found",
            infoFiltered: "(filtered from _MAX_ total entries)",
            paginate: {
                first: "First",
                last: "Last",
                next: "Next",
                previous: "Previous"
            }
        },
        lengthMenu: [[10, 25, 50], [10, 25, 50]]
    });
    
    // Filter mobile cards
    function filterMobileDocTypes(searchTerm) {
        const cards = $('.mobile-doctype-card');
        if (!searchTerm) {
            cards.show();
            return;
        }
        
        cards.each(function() {
            const searchText = $(this).data('search-text');
            if (searchText.indexOf(searchTerm.toLowerCase()) > -1) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    }
    
    // Custom search (DataTable search)
    $('#searchInput').on('keyup', function() {
        const searchValue = this.value;
        table.search(searchValue).draw();
        
        // Also filter mobile view
        if (window.innerWidth <= 768) {
            filterMobileDocTypes(searchValue);
        }
    });
    
    // Advanced search (Database search)
    let searchTimeout;
    $('#advancedSearchInput').on('keyup', function() {
        const searchTerm = $(this).val();
        
        // Clear previous timeout
        clearTimeout(searchTimeout);
        
        // Wait 500ms after user stops typing
        searchTimeout = setTimeout(function() {
            if (searchTerm.length >= 2 || searchTerm.length === 0) {
                // Reload page with search parameter
                const url = new URL(window.location.href);
                if (searchTerm) {
                    url.searchParams.set('search', searchTerm);
                } else {
                    url.searchParams.delete('search');
                }
                window.location.href = url.toString();
            }
        }, 500);
    });
    
    // Set search value from URL parameter
    const urlParams = new URLSearchParams(window.location.search);
    const searchParam = urlParams.get('search');
    if (searchParam) {
        $('#advancedSearchInput').val(searchParam);
    }

    // Reset create form
    $('#createDocumentTypeModal').on('hidden.bs.modal', function() {
        $('#createDocumentTypeForm')[0].reset();
    });

    // Submit create document type form
    $('#createDocumentTypeForm').on('submit', function(e) {
        e.preventDefault();
        
        const documentType = $('#document_type_name').val();
        const presetId = $('#preset_id').val();
        
        $('#submitDocTypeBtn').prop('disabled', true);
        $('#submitDocTypeSpinner').removeClass('d-none');
        
        $.ajax({
            url: '<?= base_url('api/document-types/store') ?>',
            type: 'POST',
            data: {
                document_type: documentType,
                preset_id: presetId
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#createDocumentTypeModal').modal('hide');
                    $('#successModalMessage').text(response.message || 'Document type added successfully!');
                    $('#successModal').modal('show');
                    $('#successModal').on('hidden.bs.modal', function() {
                        location.reload();
                    });
                } else {
                    $('#errorModalMessage').text('Error: ' + (response.message || 'Failed to add document type'));
                    $('#errorModal').modal('show');
                }
            },
            error: function() {
                $('#errorModalMessage').text('An error occurred. Please try again.');
                $('#errorModal').modal('show');
            },
            complete: function() {
                $('#submitDocTypeBtn').prop('disabled', false);
                $('#submitDocTypeSpinner').addClass('d-none');
            }
        });
    });

    // Edit document type button click handler
    $('#documentTypesTable tbody').on('click', '.edit-doc-type', function() {
        const docTypeId = $(this).data('id');
        const docTypeName = $(this).data('name');
        const presetId = $(this).data('preset-id');
        
        $('#edit_document_type_id').val(docTypeId);
        $('#edit_document_type_name').val(docTypeName);
        $('#edit_preset_id').val(presetId || '');
        
        $('#editDocumentTypeModal').modal('show');
    });

    // Submit edit document type form
    $('#editDocumentTypeForm').on('submit', function(e) {
        e.preventDefault();
        
        const docTypeId = $('#edit_document_type_id').val();
        const documentType = $('#edit_document_type_name').val();
        const presetId = $('#edit_preset_id').val();
        
        $('#updateDocTypeBtn').prop('disabled', true);
        $('#updateDocTypeSpinner').removeClass('d-none');
        
        $.ajax({
            url: '<?= base_url('api/document-types/update') ?>',
            type: 'POST',
            data: {
                id: docTypeId,
                document_type: documentType,
                preset_id: presetId
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#editDocumentTypeModal').modal('hide');
                    $('#successModalMessage').text(response.message || 'Document type updated successfully!');
                    $('#successModal').modal('show');
                    $('#successModal').on('hidden.bs.modal', function() {
                        location.reload();
                    });
                } else {
                    $('#errorModalMessage').text('Error: ' + (response.message || 'Failed to update document type'));
                    $('#errorModal').modal('show');
                }
            },
            error: function() {
                $('#errorModalMessage').text('An error occurred. Please try again.');
                $('#errorModal').modal('show');
            },
            complete: function() {
                $('#updateDocTypeBtn').prop('disabled', false);
                $('#updateDocTypeSpinner').addClass('d-none');
            }
        });
    });

    // Delete document type button click handler
    $('#documentTypesTable tbody').on('click', '.delete-doc-type', function() {
        const docTypeId = $(this).data('id');
        const docTypeName = $(this).data('name');
        
        $('#delete_document_type_id').val(docTypeId);
        $('#deleteDocTypeName').text(docTypeName);
        
        $('#deleteDocumentTypeModal').modal('show');
    });

    // Confirm delete
    $('#confirmDeleteBtn').on('click', function() {
        const docTypeId = $('#delete_document_type_id').val();
        
        $('#confirmDeleteBtn').prop('disabled', true);
        $('#deleteDocTypeSpinner').removeClass('d-none');
        
        $.ajax({
            url: '<?= base_url('api/document-types/delete') ?>',
            type: 'POST',
            data: {
                id: docTypeId
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#deleteDocumentTypeModal').modal('hide');
                    $('#successModalMessage').text(response.message || 'Document type deleted successfully!');
                    $('#successModal').modal('show');
                    $('#successModal').on('hidden.bs.modal', function() {
                        location.reload();
                    });
                } else {
                    $('#deleteDocumentTypeModal').modal('hide');
                    $('#errorModalMessage').text('Error: ' + (response.message || 'Failed to delete document type'));
                    $('#errorModal').modal('show');
                }
            },
            error: function() {
                $('#deleteDocumentTypeModal').modal('hide');
                $('#errorModalMessage').text('An error occurred. Please try again.');
                $('#errorModal').modal('show');
            },
            complete: function() {
                $('#confirmDeleteBtn').prop('disabled', false);
                $('#deleteDocTypeSpinner').addClass('d-none');
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
