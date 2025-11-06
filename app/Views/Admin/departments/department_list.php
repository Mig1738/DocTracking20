
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- All CSS moved to consolidated.css - DEPARTMENT LIST STYLES section -->

<div class="container-fluid">
<div class="row">
    <div class="col-12">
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
                    <button class="btn btn-success mt-2 text-nowrap mt-md-0" data-toggle="modal" data-target="#addDepartmentModal">
                        Add Department
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body bg-white" style="padding-top: 0.5rem;">
                <!-- Show Entries Dropdown -->
                <div class="mb-3">
                    <label for="entriesLimit" class="d-block mb-1" style="font-size: 14px;">Show entries</label>
                    <select id="entriesLimit" class="form-control" style="width: 200px;">
                        <option value="10">10</option>
                        <option value="25" selected>25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>
                
                <!-- Desktop Table View -->
                <div class="table-responsive desktop-table-view">
                    <table class="table table-hover" id="departmentsTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Department Name</th>
                                <th class="text-center">Documents</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data will be loaded via AJAX -->
                        </tbody>
                    </table>
                </div>
                
                <!-- Mobile Card View -->
                <div class="mobile-card-view" id="mobileCardView" style="display: none;">
                    <!-- Cards will be dynamically generated -->
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Department Details Modal -->
<div class="modal fade" id="departmentDetailsModal" tabindex="-1" aria-labelledby="departmentDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary">
                <h5 class="modal-title f-color-white" id="departmentDetailsModalLabel">
                    Department Details
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="departmentDetailsBody">
                <div class="text-center py-4">
                    <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                    <p class="mt-2">Loading department details...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Add Department Modal -->
<?php if (session()->get('role') === 'admin' || session()->get('role') === 'dev'): ?>
<div class="modal fade" id="addDepartmentModal" tabindex="-1" aria-labelledby="addDepartmentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary">
                <h5 class="modal-title f-color-white" id="addDepartmentModalLabel">
                    Add New Department
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addDepartmentForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="office_name" class="form-label">Department Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="office_name" name="office_name" required placeholder="Enter department name">
                        <div class="invalid-feedback" id="office_name-error"></div>
                    </div>
                    <div class="mb-3">
                        <label for="acronym" class="form-label">Acronym</label>
                        <input type="text" class="form-control" id="acronym" name="acronym" placeholder="e.g., ICTO" maxlength="20">
                        <small class="form-text text-muted">Optional: Enter the department acronym (max 20 characters)</small>
                        <div class="invalid-feedback" id="acronym-error"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="submitBtn">
                        <span class="spinner-border spinner-border-sm d-none" id="submitSpinner"></span>
                         Add Department
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Create Custom Presets Modal -->
<div class="modal fade" id="createPresetModal" tabindex="-1" aria-labelledby="createPresetModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title" id="createPresetModalLabel">
                    Create Custom Preset
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createPresetForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="preset_name" class="form-label">Preset Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="preset_name" name="preset_name" required placeholder="Enter preset name (e.g., Budget Approval, HR Review)">
                        <div class="invalid-feedback" id="preset_name-error"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Department Workflow <span class="text-danger">*</span></label>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <strong>Instructions:</strong> Select departments in the order they should process documents. Drag to reorder if needed.
                            <?php if (isset($currentUserDepartment)): ?>
                                <br><small><i class="fas fa-user"></i> <strong>Note:</strong> Your department (<?= esc($currentUserDepartment) ?>) is automatically the first step in the workflow and cannot be selected here.</small>
                            <?php endif; ?>
                        </div>
                        
                        <div id="departmentWorkflow">
                            <div class="workflow-step mb-2">
                                <div class="input-group">
                                    <span class="input-group-text bg-primary text-white">1</span>
                                    <select class="form-select workflow-department" name="workflow_departments[]" data-step="1" required>
                                        <option value="">Select Department</option>
                                        <?php foreach ($departments as $dept): ?>
                                            <option value="<?= esc($dept['id']) ?>"><?= esc($dept['office_name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="button" class="btn btn-outline-danger remove-workflow-step" style="display: none;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2 mt-2">
                            <button type="button" class="btn btn-outline-primary btn-sm" id="addWorkflowStep">
                                <i class="fas fa-plus"></i> Add Department
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="clearWorkflow">
                                <i class="fas fa-times"></i> Clear All
                            </button>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="fas fa-lightbulb"></i> 
                            <strong>Tip:</strong> Documents using this preset will follow the exact sequence you define above.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="createPresetBtn">
                        <span class="spinner-border spinner-border-sm d-none" id="createPresetSpinner"></span>
                         Create Preset
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Presets Modal -->
<div class="modal fade" id="editPresetsModal" tabindex="-1" aria-labelledby="editPresetsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title f-color-white" id="editPresetsModalLabel">
                    Edit Presets
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="presetSelect" class="form-label">Select Preset to Edit</label>
                    <select class="form-control" id="presetSelect">
                        <option value="">Choose a preset...</option>
                    </select>
                </div>
                
                <div id="presetEditForm" style="display: none;">
                    <form id="editPresetForm">
                        <input type="hidden" id="editPresetId" name="preset_id">
                        <div class="mb-3">
                            <label for="editPresetName" class="form-label">Preset Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="editPresetName" name="preset_name" required>
                            <div class="invalid-feedback" id="editPresetName-error"></div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Workflow Departments</label>
                            <div id="editDepartmentWorkflow">
                                <!-- Workflow steps will be loaded here -->
                            </div>
                            
                            <div class="d-flex gap-2 mt-2">
                                <button type="button" class="btn btn-outline-primary btn-sm" id="addEditWorkflowStep">
                                    <i class="fas fa-plus"></i> Add Department
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="clearEditWorkflow">
                                    <i class="fas fa-times"></i> Clear All
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                
                <div id="presetList" class="mt-4">
                    <h6>All Presets</h6>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Preset Name</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="presetsTableBody">
                                <!-- Presets will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="savePresetChanges" style="display: none;">
                    <span class="spinner-border spinner-border-sm d-none" id="savePresetSpinner"></span>
                    Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Single Preset Modal -->
<div class="modal fade" id="editSinglePresetModal" tabindex="-1" aria-labelledby="editSinglePresetModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title" id="editSinglePresetModalLabel">
                    <i class="fas fa-edit"></i> Edit Preset: <span id="editingPresetName"></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editSinglePresetForm">
                    <input type="hidden" id="singleEditPresetId" name="preset_id">
                    
                    <div class="mb-3">
                        <label for="singleEditPresetName" class="form-label">Preset Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="singleEditPresetName" name="preset_name" required>
                        <div class="invalid-feedback" id="singleEditPresetName-error"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Workflow Departments</label>
                        <div id="singleEditDepartmentWorkflow">
                            <!-- Workflow steps will be loaded here -->
                        </div>
                        
                        <div class="d-flex gap-2 mt-2">
                            <button type="button" class="btn btn-outline-primary btn-sm" id="addSingleEditWorkflowStep">
                                <i class="fas fa-plus"></i> Add Department
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="clearSingleEditWorkflow">
                                <i class="fas fa-times"></i> Clear All
                            </button>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="fas fa-lightbulb"></i> 
                            <strong>Tip:</strong> Documents using this preset will follow the exact sequence you define above.
                        </small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveSinglePresetChanges">
                    <span class="spinner-border spinner-border-sm d-none" id="saveSinglePresetSpinner"></span>
                    Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Manage Document Types Modal -->
<div class="modal fade" id="manageDocumentTypesModal" tabindex="-1" aria-labelledby="manageDocumentTypesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title" id="manageDocumentTypesModalLabel">
                    <i class="fas fa-file-alt"></i> Manage Document Types
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Add New Document Type Form -->
                <div class="card mb-3">
                    <div class="card-header bg-light">
                        <h6 class="mb-0"><i class="fas fa-plus-circle"></i> Add New Document Type</h6>
                    </div>
                    <div class="card-body">
                        <form id="addDocumentTypeForm">
                            <div class="mb-3">
                                <label for="newDocumentType" class="form-label">Document Type Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="newDocumentType" name="document_type" placeholder="Enter document type name" required>
                                <div class="invalid-feedback" id="newDocumentType-error"></div>
                            </div>
                            <div class="mb-3">
                                <label for="newDocumentTypePreset" class="form-label">Default Preset (Optional)</label>
                                <select class="form-select" id="newDocumentTypePreset" name="preset_id">
                                    <option value="">No default preset</option>
                                    <?php if (isset($presets) && !empty($presets)): ?>
                                        <?php foreach ($presets as $preset): ?>
                                            <option value="<?= esc($preset['id']) ?>"><?= esc($preset['name']) ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle"></i> When selected, this preset workflow will auto-populate when creating documents of this type.
                                </small>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    Add Document Type
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Document Types List -->
                <div class="card">
                    <div class="card-header bg-light">
                        <h6 class="mb-0"><i class="fas fa-list"></i> Current Document Types</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th width="35%">Document Type</th>
                                        <th width="35%">Default Preset</th>
                                        <th width="30%" class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="documentTypesTableBody">
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">
                                            <i class="fas fa-spinner fa-spin"></i> Loading...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Document Type Modal -->
<div class="modal fade" id="editDocumentTypeModal" tabindex="-1" aria-labelledby="editDocumentTypeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title" id="editDocumentTypeModalLabel">
                    <i class="fas fa-edit"></i> Edit Document Type
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editDocumentTypeForm">
                <div class="modal-body">
                    <input type="hidden" id="editDocumentTypeId" name="id">
                    <div class="mb-3">
                        <label for="editDocumentTypeName" class="form-label">Document Type Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="editDocumentTypeName" name="document_type" required>
                        <div class="invalid-feedback" id="editDocumentTypeName-error"></div>
                    </div>
                    <div class="mb-3">
                        <label for="editDocumentTypePreset" class="form-label">Default Preset (Optional)</label>
                        <select class="form-select" id="editDocumentTypePreset" name="preset_id">
                            <option value="">No default preset</option>
                            <?php if (isset($presets) && !empty($presets)): ?>
                                <?php foreach ($presets as $preset): ?>
                                    <option value="<?= esc($preset['id']) ?>"><?= esc($preset['name']) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i> When selected, this preset workflow will auto-populate when creating documents of this type.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <span class="spinner-border spinner-border-sm d-none" id="editDocumentTypeSpinner"></span>
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- All CSS moved to consolidated.css - MOBILE CARD VIEW STYLES section -->

<script>
$(document).ready(function() {
    // Initialize DataTable with AJAX
    const table = $('#departmentsTable').DataTable({
        "processing": true,
        "serverSide": false,
        "order": [[0, "asc"]], // Sort by department name
        "pageLength": 25,
        "responsive": true,
        "searching": true,
        "dom": 'rtip', // Remove default search box and length menu
        "ajax": {
            "url": '<?= base_url('/departments/data') ?>',
            "type": 'GET',
            "data": function(d) {
                return {
                    limit: $('#entriesLimit').val() || 1, // Use custom dropdown value
                    search: $('#advancedSearchInput').val()
                };
            },
            "dataSrc": function(json) {
                // Update mobile view when data loads
                updateMobileView(json.data);
                return json.data;
            }
        },
        "columns": [
            { 
                "data": 'office_name',
                "render": function(data, type, row) {
                    let acronymLabel = (row.acronym && row.acronym !== null && row.acronym !== '') ? `<small class="text-muted">${row.acronym}</small>` : '<small class="text-muted">N/A</small>';
                    return `<div class="fw-bold" style="white-space: normal; word-wrap: break-word;">${data}</div>${acronymLabel}`;
                }
            },
            { 
                "data": 'document_count',
                "className": 'text-center',
                "render": function(data) {
                    return `<span class="badge bg-info">${data || 0}</span>`;
                }
            },
            { 
                "data": null,
                "className": 'text-center',
                "orderable": false,
                "render": function(data, type, row) {
                    return `<div class="btn-group" role="group">
                                <button class="btn btn-sm btn-info" onclick="viewDepartmentModal(${row.id}, '${row.office_name.replace(/'/g, "\\'")}', ${row.document_count || 0})" title="View Details">
                                    <i class="fas fa-info-circle"></i>
                                </button>
                            </div>`;
                }
            }
        ],
        "language": {
            "emptyTable": "No departments found",
            "lengthMenu": "Show entries _MENU_",
            "info": "Showing _START_ to _END_ of _TOTAL_ departments",
            "infoEmpty": "No departments available",
            "infoFiltered": "(filtered from _MAX_ total departments)",
            "paginate": {
                "first": "First",
                "last": "Last",
                "next": "Next",
                "previous": "Previous"
            },
            "processing": "Loading departments..."
        },
        "lengthMenu": [[10, 25, 50], [10, 25, 50]]
    });
    
    // Handle custom entries limit dropdown change
    $('#entriesLimit').on('change', function() {
        table.ajax.reload();
    });
    
    // Mobile view update function
    function updateMobileView(data) {
        const mobileView = $('#mobileCardView');
        mobileView.empty();
        
        if (data.length === 0) {
            mobileView.html('<div class="text-center py-5"><i class="fas fa-inbox fa-3x text-muted mb-3"></i><p class="text-muted">No departments found</p></div>');
            return;
        }
        
        data.forEach(function(row) {
            let acronymLabel = (row.acronym && row.acronym !== null && row.acronym !== '') ? row.acronym : 'N/A';
            const card = `
                <div class="mobile-department-card">
                    <div class="mobile-card-header">
                        <h3 class="mobile-card-title">${row.office_name}</h3>
                        <small class="text-muted">${acronymLabel}</small>
                    </div>
                    <div class="mobile-card-body">
                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Documents</span>
                            <span class="mobile-card-value"><span class="badge bg-info">${row.document_count || 0}</span></span>
                        </div>
                    </div>
                    <div class="mobile-card-actions">
                        <button class="btn btn-sm btn-info" onclick="viewDepartmentModal(${row.id}, '${row.office_name.replace(/'/g, "\\'")}', ${row.document_count || 0})">
                            <i class="fas fa-info-circle"></i> View Details
                        </button>
                    </div>
                </div>
            `;
            mobileView.append(card);
        });
    }
    
    // Custom search (DataTable search)
    $('#searchInput').on('keyup', function() {
        const searchValue = this.value;
        table.search(searchValue).draw();
        
        // Also filter mobile view
        if (window.innerWidth <= 768) {
            filterMobileView(searchValue);
        }
    });
    
    // Filter mobile view based on search
    function filterMobileView(searchTerm) {
        const cards = $('.mobile-department-card');
        if (!searchTerm) {
            cards.show();
            return;
        }
        
        cards.each(function() {
            const text = $(this).text().toLowerCase();
            if (text.indexOf(searchTerm.toLowerCase()) > -1) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    }
    
    // Advanced search (Database search)
    let searchTimeout;
    $('#advancedSearchInput').on('keyup', function() {
        const searchTerm = $(this).val();
        
        // Clear previous timeout
        clearTimeout(searchTimeout);
        
        // Wait 500ms after user stops typing
        searchTimeout = setTimeout(function() {
            // Reload the DataTable with new search parameter
            table.ajax.reload();
        }, 500);
    });
    
    // Set search value from URL parameter
    const urlParams = new URLSearchParams(window.location.search);
    const searchParam = urlParams.get('search');
    if (searchParam) {
        $('#advancedSearchInput').val(searchParam);
    }

    // Reset form when modal is closed
    $('#addDepartmentModal').on('hidden.bs.modal', function () {
        $('#addDepartmentForm')[0].reset();
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');
    });

    // Add department form submission
    $('#addDepartmentForm').submit(function(e) {
        e.preventDefault();
        
        const submitBtn = $('#submitBtn');
        const spinner = $('#submitSpinner');
        
        // Show loading state
        submitBtn.prop('disabled', true);
        spinner.removeClass('d-none');
        
        // Clear previous errors
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');
        
        const formData = $(this).serialize();
        
        $.ajax({
            url: '<?= base_url('/departments/store') ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    $('#addDepartmentModal').modal('hide');
                    location.reload();
                } else {
                    showAlert('danger', response.message);
                    
                    // Show field errors if any
                    if (response.errors) {
                        Object.keys(response.errors).forEach(function(field) {
                            $('#' + field).addClass('is-invalid');
                            $('#' + field + '-error').text(response.errors[field]);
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
    
    // Custom Presets functionality
    let workflowStepCount = 1;
    
    // Add workflow step
    $('#addWorkflowStep').click(function() {
        workflowStepCount++;
        const stepHtml = `
            <div class="workflow-step mb-2">
                <div class="input-group">
                    <span class="input-group-text bg-primary text-white">${workflowStepCount}</span>
                    <select class="form-select workflow-department" name="workflow_departments[]" data-step="${workflowStepCount}" required>
                        <option value="">Select Department</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= esc($dept['id']) ?>"><?= esc($dept['office_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="button" class="btn btn-outline-danger ml-2 remove-workflow-step">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        $('#departmentWorkflow').append(stepHtml);
        updateWorkflowRemoveButtons();
    });
    
    // Remove workflow step
    $(document).on('click', '.remove-workflow-step', function() {
        $(this).closest('.workflow-step').remove();
        updateWorkflowStepNumbers();
        updateWorkflowRemoveButtons();
    });
    
    // Clear workflow
    $('#clearWorkflow').click(function() {
        $('#departmentWorkflow').html(`
            <div class="workflow-step mb-2">
                <div class="input-group">
                    <span class="input-group-text bg-primary text-white">1</span>
                    <select class="form-select workflow-department" name="workflow_departments[]" data-step="1" required>
                        <option value="">Select Department</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= esc($dept['id']) ?>"><?= esc($dept['office_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="button" class="btn btn-outline-danger remove-workflow-step" style="display: none;">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `);
        workflowStepCount = 1;
        updateWorkflowRemoveButtons();
    });
    
    // Update workflow step numbers
    function updateWorkflowStepNumbers() {
        $('.workflow-step').each(function(index) {
            $(this).find('.input-group-text').text(index + 1);
            $(this).find('.workflow-department').attr('data-step', index + 1);
        });
    }
    
    // Update workflow remove button visibility
    function updateWorkflowRemoveButtons() {
        const stepCount = $('.workflow-step').length;
        $('.remove-workflow-step').each(function() {
            if (stepCount > 1) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    }
    
    // Initialize workflow remove button visibility
    updateWorkflowRemoveButtons();
    
    // Create preset form submission
    $('#createPresetForm').submit(function(e) {
        e.preventDefault();
        
        const submitBtn = $('#createPresetBtn');
        const spinner = $('#createPresetSpinner');
        
        // Show loading state
        submitBtn.prop('disabled', true);
        spinner.removeClass('d-none');
        
        // Clear previous errors
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');
        
        // Collect workflow departments
        const workflowDepartments = [];
        $('.workflow-department').each(function() {
            if ($(this).val()) {
                workflowDepartments.push($(this).val());
            }
        });
        
        const formData = {
            preset_name: $('#preset_name').val(),
            workflow_departments: workflowDepartments
        };
        
        $.ajax({
            url: '<?= base_url('/departments/create-preset') ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    $('#createPresetModal').modal('hide');
                    // Reset form
                    $('#createPresetForm')[0].reset();
                    $('#departmentWorkflow').html(`
                        <div class="workflow-step mb-2">
                            <div class="input-group">
                                <span class="input-group-text bg-primary text-white">1</span>
                                <select class="form-select workflow-department" name="workflow_departments[]" data-step="1" required>
                                    <option value="">Select Department</option>
                                    <?php foreach ($departments as $dept): ?>
                                        <option value="<?= esc($dept['id']) ?>"><?= esc($dept['office_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="button" class="btn btn-outline-danger remove-workflow-step" style="display: none;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    `);
                    workflowStepCount = 1;
                    updateWorkflowRemoveButtons();
                } else {
                    showAlert('danger', response.message);
                    
                    // Show field errors if any
                    if (response.errors) {
                        Object.keys(response.errors).forEach(function(field) {
                            $('#' + field).addClass('is-invalid');
                            $('#' + field + '-error').text(response.errors[field]);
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

function viewDepartment(departmentId) {
    window.location.href = '<?= base_url('/departments/') ?>' + departmentId;
}

function viewDepartmentModal(departmentId, departmentName, documentCount) {
    // Get current date
    const currentDate = new Date().toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'short', 
        day: '2-digit' 
    });

    // Set modal title to department name
    $('#departmentDetailsModalLabel').text(departmentName);
    
    // Build modal content to match the department details page
    let modalContent = `
        <!-- Statistics and Department Information in One Row -->
        <div class="row mb-4">
            <!-- Statistics Card -->
            <div class="col-md-4 mb-3">
                <div class="card text-white h-100" style="background-color: #ffc107; border: none;">
                    <div class="card-body d-flex flex-column justify-content-center text-center">
                        <h2 class="mb-0">${documentCount}</h2>
                        <p class="mb-0">Pending</p>
                    </div>
                </div>
            </div>
            
            <!-- Department Information -->
            <div class="col-md-8 mb-3">
                <div class="card h-100">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">Department Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-6">
                                <strong>Department ID:</strong>
                            </div>
                            <div class="col-6">
                                ${departmentId}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <strong>Created:</strong>
                            </div>
                            <div class="col-6">
                                ${currentDate}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <strong>Last Updated:</strong>
                            </div>
                            <div class="col-6">
                                ${currentDate}
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <strong>Status:</strong>
                            </div>
                            <div class="col-6">
                                <span class="badge bg-success">Active</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="row mt-3">
            <div class="col-12 text-center">
                <a href="<?= base_url('/departments/') ?>${departmentId}" class="btn btn-primary">
                    <i class="fas fa-external-link-alt"></i> View Full Details
                </a>
            </div>
        </div>
    `;
    
    // Set modal content and show
    $('#departmentDetailsBody').html(modalContent);
    $('#departmentDetailsModal').modal('show');
}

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

// Edit Presets functionality
let editWorkflowStepCount = 1;
let singleEditWorkflowStepCount = 1;

// Load presets when modal opens
$('#editPresetsModal').on('show.bs.modal', function() {
    loadPresets();
});

// Load presets for editing
function loadPresets() {
    $.ajax({
        url: '<?= base_url('/api/presets') ?>',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                populatePresetSelect(response.data);
                populatePresetsTable(response.data);
            } else {
                showAlert('danger', 'Failed to load presets');
            }
        },
        error: function() {
            showAlert('danger', 'Error loading presets');
        }
    });
}

// Populate preset select dropdown
function populatePresetSelect(presets) {
    const select = $('#presetSelect');
    select.empty().append('<option value="">Choose a preset...</option>');
    
    presets.forEach(preset => {
        select.append(`<option value="${preset.id}">${preset.name}</option>`);
    });
}

// Populate presets table
function populatePresetsTable(presets) {
    const tbody = $('#presetsTableBody');
    tbody.empty();
    
    presets.forEach(preset => {
        tbody.append(`
            <tr>
                <td>${preset.name}</td>
                <td>
                    <button class="btn btn-sm btn-outline-primary" onclick="editPreset(${preset.id})"> Edit </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deletePreset(${preset.id}, '${preset.name.replace(/'/g, "\\'")}')"> Delete </button>
                </td>
            </tr>
        `);
    });
}

// Handle preset selection
$('#presetSelect').change(function() {
    const presetId = $(this).val();
    if (presetId) {
        loadPresetForEdit(presetId);
    } else {
        $('#presetEditForm').hide();
        $('#savePresetChanges').hide();
    }
});

// Load preset for editing
function loadPresetForEdit(presetId) {
    $.ajax({
        url: `<?= base_url('/api/presets/') ?>${presetId}`,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                populateEditForm(response.data);
                $('#presetEditForm').show();
                $('#savePresetChanges').show();
            } else {
                showAlert('danger', 'Failed to load preset details');
            }
        },
        error: function() {
            showAlert('danger', 'Error loading preset details');
        }
    });
}

// Populate edit form
function populateEditForm(preset) {
    $('#editPresetId').val(preset.id);
    $('#editPresetName').val(preset.name);
    
    // Clear and populate workflow
    const workflowContainer = $('#editDepartmentWorkflow');
    workflowContainer.empty();
    editWorkflowStepCount = 1;
    
    if (preset.workflow && preset.workflow.length > 0) {
        preset.workflow.forEach((step, index) => {
            addEditWorkflowStep(step.department_id, step.department_name, step.order);
        });
    } else {
        addEditWorkflowStep();
    }
}

// Add workflow step for editing
function addEditWorkflowStep(departmentId = '', departmentName = '', order = null) {
    const stepNumber = order || editWorkflowStepCount;
    const workflowContainer = $('#editDepartmentWorkflow');
    
    const stepHtml = `
        <div class="workflow-step mb-2" data-step="${stepNumber}">
            <div class="input-group">
                <span class="input-group-text bg-warning text-white">${stepNumber}</span>
                <select class="form-select edit-workflow-department" name="edit_workflow_departments[]" data-step="${stepNumber}" required>
                    <option value="">Select Department</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= esc($dept['id']) ?>" ${departmentId == '<?= $dept['id'] ?>' ? 'selected' : ''}>
                            <?= esc($dept['office_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="button" class="btn btn-outline-danger remove-edit-workflow-step" style="display: none;">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    
    workflowContainer.append(stepHtml);
    editWorkflowStepCount++;
    updateEditWorkflowRemoveButtons();
}

// Add workflow step button
$('#addEditWorkflowStep').click(function() {
    addEditWorkflowStep();
});

// Clear workflow button
$('#clearEditWorkflow').click(function() {
    $('#editDepartmentWorkflow').html('');
    editWorkflowStepCount = 1;
    addEditWorkflowStep();
});

// Update remove buttons for edit workflow
function updateEditWorkflowRemoveButtons() {
    const steps = $('#editDepartmentWorkflow .workflow-step');
    steps.each(function(index) {
        const removeBtn = $(this).find('.remove-edit-workflow-step');
        if (steps.length > 1) {
            removeBtn.show();
        } else {
            removeBtn.hide();
        }
    });
}

// Remove workflow step for editing
$(document).on('click', '.remove-edit-workflow-step', function() {
    $(this).closest('.workflow-step').remove();
    updateEditWorkflowRemoveButtons();
});

// Save preset changes
$('#savePresetChanges').click(function() {
    const formData = {
        preset_id: $('#editPresetId').val(),
        preset_name: $('#editPresetName').val(),
        workflow_departments: []
    };
    
    // Collect workflow departments
    $('#editDepartmentWorkflow .edit-workflow-department').each(function() {
        const departmentId = $(this).val();
        if (departmentId) {
            formData.workflow_departments.push(departmentId);
        }
    });
    
    if (formData.workflow_departments.length === 0) {
        showAlert('danger', 'Please add at least one department to the workflow');
        return;
    }
    
    $('#savePresetSpinner').removeClass('d-none');
    $(this).prop('disabled', true);
    
    $.ajax({
        url: '<?= base_url('/departments/update-preset') ?>',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showAlert('success', response.message);
                loadPresets(); // Reload presets
                $('#presetSelect').val('');
                $('#presetEditForm').hide();
                $('#savePresetChanges').hide();
            } else {
                showAlert('danger', response.message);
            }
        },
        error: function() {
            showAlert('danger', 'Error updating preset');
        },
        complete: function() {
            $('#savePresetSpinner').addClass('d-none');
            $('#savePresetChanges').prop('disabled', false);
        }
    });
});

// Edit preset function - opens single preset edit modal
window.editPreset = function(presetId) {
    loadSinglePresetForEdit(presetId);
    $('#editSinglePresetModal').modal('show');
};

// Load single preset for editing
function loadSinglePresetForEdit(presetId) {
    $.ajax({
        url: `<?= base_url('/api/presets/') ?>${presetId}`,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                populateSingleEditForm(response.data);
            } else {
                showAlert('danger', 'Failed to load preset details');
            }
        },
        error: function() {
            showAlert('danger', 'Error loading preset details');
        }
    });
}

// Populate single edit form
function populateSingleEditForm(preset) {
    $('#singleEditPresetId').val(preset.id);
    $('#singleEditPresetName').val(preset.name);
    $('#editingPresetName').text(preset.name);
    
    // Clear and populate workflow
    const workflowContainer = $('#singleEditDepartmentWorkflow');
    workflowContainer.empty();
    singleEditWorkflowStepCount = 1;
    
    if (preset.workflow && preset.workflow.length > 0) {
        preset.workflow.forEach((step, index) => {
            addSingleEditWorkflowStep(step.department_id, step.department_name, step.order);
        });
    } else {
        addSingleEditWorkflowStep();
    }
}

// Add workflow step for single edit
function addSingleEditWorkflowStep(departmentId = '', departmentName = '', order = null) {
    const stepNumber = order || singleEditWorkflowStepCount;
    const workflowContainer = $('#singleEditDepartmentWorkflow');
    
    const stepHtml = `
        <div class="workflow-step mb-2" data-step="${stepNumber}">
            <div class="input-group">
                <span class="input-group-text bg-info text-white">${stepNumber}</span>
                <select class="form-select single-edit-workflow-department" name="single_edit_workflow_departments[]" data-step="${stepNumber}" required>
                    <option value="">Select Department</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= esc($dept['id']) ?>" ${departmentId == '<?= $dept['id'] ?>' ? 'selected' : ''}>
                            <?= esc($dept['office_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="button" class="btn btn-outline-danger remove-single-edit-workflow-step" style="display: none;">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    
    workflowContainer.append(stepHtml);
    singleEditWorkflowStepCount++;
    updateSingleEditWorkflowRemoveButtons();
}

// Add workflow step button for single edit
$('#addSingleEditWorkflowStep').click(function() {
    addSingleEditWorkflowStep();
});

// Clear workflow button for single edit
$('#clearSingleEditWorkflow').click(function() {
    $('#singleEditDepartmentWorkflow').html('');
    singleEditWorkflowStepCount = 1;
    addSingleEditWorkflowStep();
});

// Update remove buttons for single edit workflow
function updateSingleEditWorkflowRemoveButtons() {
    const steps = $('#singleEditDepartmentWorkflow .workflow-step');
    steps.each(function(index) {
        const removeBtn = $(this).find('.remove-single-edit-workflow-step');
        if (steps.length > 1) {
            removeBtn.show();
        } else {
            removeBtn.hide();
        }
    });
}

// Remove workflow step for single edit
$(document).on('click', '.remove-single-edit-workflow-step', function() {
    $(this).closest('.workflow-step').remove();
    updateSingleEditWorkflowRemoveButtons();
});

// Save single preset changes
$('#saveSinglePresetChanges').click(function() {
    const formData = {
        preset_id: $('#singleEditPresetId').val(),
        preset_name: $('#singleEditPresetName').val(),
        workflow_departments: []
    };
    
    // Collect workflow departments
    $('#singleEditDepartmentWorkflow .single-edit-workflow-department').each(function() {
        const departmentId = $(this).val();
        if (departmentId) {
            formData.workflow_departments.push(departmentId);
        }
    });
    
    if (formData.workflow_departments.length === 0) {
        showAlert('danger', 'Please add at least one department to the workflow');
        return;
    }
    
    $('#saveSinglePresetSpinner').removeClass('d-none');
    $(this).prop('disabled', true);
    
    $.ajax({
        url: '<?= base_url('/departments/update-preset') ?>',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showAlert('success', response.message);
                $('#editSinglePresetModal').modal('hide');
                loadPresets(); // Reload presets in the main modal
            } else {
                showAlert('danger', response.message);
            }
        },
        error: function() {
            showAlert('danger', 'Error updating preset');
        },
        complete: function() {
            $('#saveSinglePresetSpinner').addClass('d-none');
            $('#saveSinglePresetChanges').prop('disabled', false);
        }
    });
});

// Delete preset function
window.deletePreset = function(presetId, presetName) {
    if (confirm(`Are you sure you want to delete the preset "${presetName}"? This action cannot be undone.`)) {
        $.ajax({
            url: '<?= base_url('/departments/delete-preset') ?>',
            type: 'POST',
            data: { preset_id: presetId },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    loadPresets(); // Reload presets
                } else {
                    showAlert('danger', response.message);
                }
            },
            error: function() {
                showAlert('danger', 'Error deleting preset');
            }
        });
    }
};

// ============================================
// Document Types Management
// ============================================

// Load document types when modal opens
$('#manageDocumentTypesModal').on('show.bs.modal', function() {
    loadDocumentTypes();
});

// Load all document types
function loadDocumentTypes() {
    $.ajax({
        url: '<?= base_url('/api/document-types') ?>',
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                populateDocumentTypesTable(response.data);
            } else {
                $('#documentTypesTableBody').html(`
                    <tr>
                        <td colspan="2" class="text-center text-danger">
                            <i class="fas fa-exclamation-triangle"></i> Failed to load document types
                        </td>
                    </tr>
                `);
            }
        },
        error: function() {
            $('#documentTypesTableBody').html(`
                <tr>
                    <td colspan="2" class="text-center text-danger">
                        <i class="fas fa-exclamation-triangle"></i> Error loading document types
                    </td>
                </tr>
            `);
        }
    });
}

// Populate document types table
function populateDocumentTypesTable(documentTypes) {
    const tbody = $('#documentTypesTableBody');
    tbody.empty();
    
    if (documentTypes.length === 0) {
        tbody.html(`
            <tr>
                <td colspan="3" class="text-center text-muted">
                    <i class="fas fa-info-circle"></i> No document types found. Add one above.
                </td>
            </tr>
        `);
        return;
    }
    
    documentTypes.forEach(type => {
        const presetDisplay = type.preset_name ? 
            `<span class="badge bg-primary">${type.preset_name}</span>` : 
            `<span class="text-muted"><i>No default preset</i></span>`;
        
        tbody.append(`
            <tr>
                <td>${type.name}</td>
                <td>${presetDisplay}</td>
                <td class="text-end">
                    <button class="btn btn-sm btn-outline-primary" onclick="editDocumentType(${type.id}, '${type.name.replace(/'/g, "\\'")}', ${type.preset_id || 'null'})">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteDocumentType(${type.id}, '${type.name.replace(/'/g, "\\'")}')">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </td>
            </tr>
        `);
    });
}

// Add new document type
$('#addDocumentTypeForm').submit(function(e) {
    e.preventDefault();
    
    const documentType = $('#newDocumentType').val().trim();
    const presetId = $('#newDocumentTypePreset').val();
    
    if (!documentType) {
        $('#newDocumentType').addClass('is-invalid');
        $('#newDocumentType-error').text('Please enter a document type name');
        return;
    }
    
    $('#newDocumentType').removeClass('is-invalid');
    $('#newDocumentType-error').text('');
    
    $.ajax({
        url: '<?= base_url('/api/document-types/store') ?>',
        type: 'POST',
        data: { 
            document_type: documentType,
            preset_id: presetId
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showAlert('success', response.message);
                $('#newDocumentType').val('');
                $('#newDocumentTypePreset').val('');
                loadDocumentTypes();
            } else {
                $('#newDocumentType').addClass('is-invalid');
                $('#newDocumentType-error').text(response.message);
            }
        },
        error: function() {
            $('#newDocumentType').addClass('is-invalid');
            $('#newDocumentType-error').text('Error adding document type');
        }
    });
});

// Edit document type
window.editDocumentType = function(id, name, presetId) {
    $('#editDocumentTypeId').val(id);
    $('#editDocumentTypeName').val(name);
    $('#editDocumentTypePreset').val(presetId || '');
    $('#editDocumentTypeModal').modal('show');
};

// Update document type
$('#editDocumentTypeForm').submit(function(e) {
    e.preventDefault();
    
    const id = $('#editDocumentTypeId').val();
    const documentType = $('#editDocumentTypeName').val().trim();
    const presetId = $('#editDocumentTypePreset').val();
    
    if (!documentType) {
        $('#editDocumentTypeName').addClass('is-invalid');
        $('#editDocumentTypeName-error').text('Please enter a document type name');
        return;
    }
    
    $('#editDocumentTypeName').removeClass('is-invalid');
    $('#editDocumentTypeName-error').text('');
    $('#editDocumentTypeSpinner').removeClass('d-none');
    
    $.ajax({
        url: '<?= base_url('/api/document-types/update') ?>',
        type: 'POST',
        data: { 
            id: id, 
            document_type: documentType,
            preset_id: presetId
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                showAlert('success', response.message);
                $('#editDocumentTypeModal').modal('hide');
                loadDocumentTypes();
            } else {
                $('#editDocumentTypeName').addClass('is-invalid');
                $('#editDocumentTypeName-error').text(response.message);
            }
        },
        error: function() {
            $('#editDocumentTypeName').addClass('is-invalid');
            $('#editDocumentTypeName-error').text('Error updating document type');
        },
        complete: function() {
            $('#editDocumentTypeSpinner').addClass('d-none');
        }
    });
});

// Delete document type
window.deleteDocumentType = function(id, name) {
    if (confirm(`Are you sure you want to delete "${name}"? This action cannot be undone.`)) {
        $.ajax({
            url: '<?= base_url('/api/document-types/delete') ?>',
            type: 'POST',
            data: { id: id },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    loadDocumentTypes();
                } else {
                    showAlert('danger', response.message);
                }
            },
            error: function() {
                showAlert('danger', 'Error deleting document type');
            }
        });
    }
};
</script>

<!-- All CSS moved to consolidated.css - DEPARTMENT LIST PAGE STYLES section -->

<?= $this->endSection() ?>
