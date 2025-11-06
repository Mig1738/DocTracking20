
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
    <!-- Presets Table Card -->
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
                <button class="btn btn-success mt-2 text-nowrap mt-md-0" data-toggle="modal" data-target="#createPresetModal">
                     Create Preset
                </button>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body">
            <!-- Desktop Table View -->
            <div class="table-responsive desktop-table-view">
                <table id="presetsTable" class="table table-hover" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>Preset Name</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data will be loaded via AJAX -->
                    </tbody>
                </table>
            </div>
            
            <!-- Mobile Card View -->
            <div class="mobile-card-view" id="mobilePresetsView" style="display: none;">
                <!-- Cards will be dynamically generated -->
            </div>
        </div>
    </div>
</div>

<!-- View Preset Details Modal -->
<div class="modal fade" id="presetDetailsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="presetDetailsModalLabel">
                    Preset Details
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="presetDetailsBody">
                <div class="text-center py-4">
                    <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                    <p class="mt-2">Loading preset details...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Create Preset Modal -->
<?php if (session()->get('role') === 'admin' || session()->get('role') === 'dev'): ?>
<div class="modal fade" id="createPresetModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="createPresetModalLabel">
                    Create Custom Preset
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="createPresetForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="preset_name">Preset Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="preset_name" name="preset_name" required placeholder="Enter preset name">
                    </div>
                    
                    <div class="form-group">
                        <label for="preset_description">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="preset_description" name="preset_description" rows="3" maxlength="250" required placeholder="Enter preset description"></textarea>
                        <small class="form-text text-muted">Maximum 250 characters</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Office Signatories <span class="text-danger">*</span></label>
                        <small class="form-text text-muted mb-2">Select departments in the order they should process documents.</small>
                        
                        <div id="departmentWorkflow">
                            <div class="workflow-step">
                                <div class="input-group">
                                    <div class="input-group-prepend mb-lg-2">
                                        <span class="input-group-text">1</span>
                                    </div>
                                    <div class="input-group-append mb-lg-2">
                                        <button type="button" class="btn btn-danger remove-step" disabled>
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                    <select class="form-control department-select" name="departments[]" required>
                                        <option value="">Select Department</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-primary mt-2" id="addWorkflowStep">
                             Add Department
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="submitPresetBtn">
                        <span class="spinner-border spinner-border-sm d-none" id="submitPresetSpinner"></span>
                        Create Preset
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Preset Modal -->
<div class="modal fade" id="editPresetModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="editPresetModalLabel">
                    Edit Preset
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="editPresetForm">
                <input type="hidden" name="preset_id" id="edit_preset_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="edit_preset_name">Preset Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_preset_name" name="preset_name" required placeholder="Enter preset name">
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_preset_description">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="edit_preset_description" name="preset_description" rows="3" maxlength="250" required placeholder="Enter preset description"></textarea>
                        <small class="form-text text-muted">Maximum 250 characters</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Office Signatories <span class="text-danger">*</span></label>
                        <small class="form-text text-muted mb-2">Select departments in the order they should process documents.</small>
                        
                        <div id="editDepartmentWorkflow">
                            <!-- Workflow steps will be loaded here -->
                        </div>
                        
                        <button type="button" class="btn btn-sm btn-primary mt-2" id="addEditWorkflowStep">
                            <i class="fas fa-plus"></i> Add Department
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success" id="updatePresetBtn">
                        <span class="spinner-border spinner-border-sm d-none" id="updatePresetSpinner"></span>
                        Update Preset
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="confirmModalTitle">Confirm Action</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="confirmModalMessage">Are you sure you want to proceed?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmModalBtn">Delete</button>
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
<!-- Select2 CSS -->
<link href="<?= base_url('assets/css/select2.min.css') ?>" rel="stylesheet" />
<link href="<?= base_url('assets/css/select2-bootstrap-5-theme.min.css') ?>" rel="stylesheet" />

<!-- Select2 JS -->
<script src="<?= base_url('assets/js/select2.min.js') ?>"></script>

<!-- All CSS moved to consolidated.css - MOBILE CARD VIEW STYLES section -->

<script>
$(document).ready(function() {
    let presetsTable;
    let departments = [];

    // Load departments for dropdown
    function loadDepartments() {
        $.ajax({
            url: '<?= base_url('api/departments') ?>',
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    departments = response.data;
                    updateDepartmentSelects();
                }
            },
            error: function() {
                console.error('Failed to load departments');
            }
        });
    }

    // Update all department select dropdowns
    function updateDepartmentSelects() {
        $('.department-select').each(function() {
            const currentValue = $(this).val();
            const $select = $(this);
            
            // Destroy Select2 if already initialized
            if ($select.hasClass('select2-hidden-accessible')) {
                $select.select2('destroy');
            }
            
            $select.empty();
            $select.append('<option value="">Select Department</option>');
            
            departments.forEach(function(dept) {
                $select.append(`<option value="${dept.id}">${dept.office_name}</option>`);
            });
            
            if (currentValue) {
                $select.val(currentValue);
            }
            
            // Initialize Select2
            $select.select2({
                theme: 'bootstrap-5',
                placeholder: 'Select Department',
                allowClear: false,
                width: '100%',
                dropdownParent: $('#createPresetModal')
            });
        });
    }

    // Initialize DataTable
    presetsTable = $('#presetsTable').DataTable({
        ajax: {
            url: '<?= base_url('presets/data') ?>',
            type: 'GET',
            data: function(d) {
                return {
                    search: $('#advancedSearchInput').val()
                };
            },
            dataSrc: function(json) {
                if (json.success) {
                    updateMobilePresetsView(json.data);
                    return json.data;
                }
                return [];
            }
        },
        columns: [
            { 
                data: 'name',
                render: function(data) {
                    return `<strong style="white-space: normal; word-wrap: break-word;">${data}</strong>`;
                }
            },
            { 
                data: 'description',
                render: function(data) {
                    return `<span style="white-space: normal; word-wrap: break-word;">${data || 'No description'}</span>`;
                }
            },
            {
                data: null,
                orderable: false,
                render: function(data, type, row) {
                    return `
                        <div class="btn-group" role="group">
                            <button class="btn btn-sm btn-edit f-color-white edit-preset" 
                                    data-id="${row.id}" 
                                    data-name="${row.name}"
                                    title="Edit Preset">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger delete-preset" 
                                    data-id="${row.id}" 
                                    data-name="${row.name}"
                                    title="Delete Preset">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `;
                }
            }
        ],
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
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]]
    });

    // Mobile view update function
    function updateMobilePresetsView(data) {
        const mobileView = $('#mobilePresetsView');
        mobileView.empty();
        
        if (data.length === 0) {
            mobileView.html('<div class="text-center py-5"><i class="fas fa-inbox fa-3x text-muted mb-3"></i><p class="text-muted">No presets found</p></div>');
            return;
        }
        
        data.forEach(function(row) {
            const card = `
                <div class="mobile-preset-card">
                    <div class="mobile-preset-card-header">
                        <h3 class="mobile-preset-card-title">${row.name}</h3>
                        <p class="text-muted small mb-0">${row.description || 'No description'}</p>
                    </div>
                    <div class="mobile-preset-card-actions">
                        <button class="btn btn-sm btn-info edit-preset" data-id="${row.id}" data-name="${row.name}">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="btn btn-sm btn-danger delete-preset" data-id="${row.id}" data-name="${row.name}">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>
            `;
            mobileView.append(card);
        });
    }
    
    // Filter mobile view based on search
    function filterMobilePresetsView(searchTerm) {
        const cards = $('.mobile-preset-card');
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
    
    // Custom search (DataTable search)
    $('#searchInput').on('keyup', function() {
        const searchValue = this.value;
        presetsTable.search(searchValue).draw();
        
        // Also filter mobile view
        if (window.innerWidth <= 768) {
            filterMobilePresetsView(searchValue);
        }
    });
    
    // Advanced search functionality
    let searchTimeout;
    $('#advancedSearchInput').on('keyup', function() {
        const searchTerm = $(this).val();
        
        // Clear previous timeout
        clearTimeout(searchTimeout);
        
        // Wait 500ms after user stops typing
        searchTimeout = setTimeout(function() {
            if (searchTerm.length >= 2 || searchTerm.length === 0) {
                // Reload DataTable with search parameter
                presetsTable.ajax.reload();
            }
        }, 500);
    });

    // View preset details
    $(document).on('click', '.view-preset', function() {
        const presetId = $(this).data('id');
        
        $('#presetDetailsModal').modal('show');
        $('#presetDetailsBody').html(`
            <div class="text-center py-4">
                <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                <p class="mt-2">Loading preset details...</p>
            </div>
        `);
        
        $.ajax({
            url: `<?= base_url('api/presets/') ?>${presetId}`,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    const preset = response.data;
                    let workflowHtml = '<ol class="list-group list-group-numbered">';
                    
                    if (preset.workflow && preset.workflow.length > 0) {
                        preset.workflow.forEach(function(step) {
                            workflowHtml += `
                                <li class="list-group-item d-flex justify-content-between align-items-start">
                                    <div class="ms-2 me-auto">
                                        <div class="fw-bold">${step.department_name}</div>
                                    </div>
                                    <span class="badge bg-primary rounded-pill">Step ${step.order}</span>
                                </li>
                            `;
                        });
                    } else {
                        workflowHtml += '<li class="list-group-item">No workflow steps defined</li>';
                    }
                    
                    workflowHtml += '</ol>';
                    
                    $('#presetDetailsBody').html(`
                        <div class="mb-3">
                            <h6 class="font-weight-bold">Preset Name:</h6>
                            <p>${preset.name}</p>
                        </div>
                        <div class="mb-3">
                            <h6 class="font-weight-bold">Workflow Steps:</h6>
                            ${workflowHtml}
                        </div>
                        <div class="mb-3">
                            <h6 class="font-weight-bold">Created:</h6>
                            <p>${new Date(preset.dt_created).toLocaleString()}</p>
                        </div>
                    `);
                } else {
                    $('#presetDetailsModal').modal('hide');
                    $('#errorModalMessage').text(response.message || 'Failed to load preset details');
                    $('#errorModal').modal('show');
                }
            },
            error: function() {
                $('#presetDetailsModal').modal('hide');
                $('#errorModalMessage').text('Error loading preset details. Please try again.');
                $('#errorModal').modal('show');
            }
        });
    });

    // Add workflow step
    $('#addWorkflowStep').on('click', function() {
        const stepCount = $('#departmentWorkflow .workflow-step').length + 1;
        const newStep = `
            <div class="workflow-step mt-2 mb-lg-2">
                <div class="input-group">
                    <div class="input-group-prepend mb-lg-2">
                        <span class="input-group-text">${stepCount}</span>
                    </div>
                    <div class="input-group-append mb-lg-2">
                        <button type="button" class="btn btn-danger remove-step">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <select class="form-control department-select" name="departments[]" required>
                        <option value="">Select Department</option>
                    </select>
                </div>
            </div>

        `;
        
        $('#departmentWorkflow').append(newStep);
        updateDepartmentSelects();
        updateRemoveButtons();
    });

    // Remove workflow step
    $(document).on('click', '.remove-step', function() {
        $(this).closest('.workflow-step').remove();
        updateStepNumbers();
        updateRemoveButtons();
    });

    // Update step numbers
    function updateStepNumbers() {
        $('#departmentWorkflow .workflow-step').each(function(index) {
            $(this).find('.input-group-text').text(index + 1);
        });
    }

    // Update remove buttons (disable if only one step)
    function updateRemoveButtons() {
        const stepCount = $('#departmentWorkflow .workflow-step').length;
        $('.remove-step').prop('disabled', stepCount <= 1);
    }

    // Reset create preset form
    $('#createPresetModal').on('hidden.bs.modal', function() {
        $('#createPresetForm')[0].reset();
        $('#departmentWorkflow').html(`
            <div class="workflow-step mb-lg-2">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">1</span>
                    </div>
                    <select class="form-control department-select" name="departments[]" required>
                        <option value="">Select Department</option>
                    </select>
                    <div class="input-group-append mt-2">
                        <button type="button" class="btn btn-danger remove-step" disabled>
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        `);
        updateDepartmentSelects();
    });

    // Submit create preset form
    $('#createPresetForm').on('submit', function(e) {
        e.preventDefault();
        
        const presetName = $('#preset_name').val();
        const presetDescription = $('#preset_description').val();
        const workflowDepartments = [];
        
        $('.department-select').each(function(index) {
            const deptId = $(this).val();
            if (deptId) {
                workflowDepartments.push(deptId);
            }
        });
        
        if (workflowDepartments.length === 0) {
            $('#errorModalMessage').text('Please select at least one department for the workflow');
            $('#errorModal').modal('show');
            return;
        }
        
        $('#submitPresetBtn').prop('disabled', true);
        $('#submitPresetSpinner').removeClass('d-none');
        
        $.ajax({
            url: '<?= base_url('departments/create-preset') ?>',
            type: 'POST',
            data: {
                preset_name: presetName,
                preset_description: presetDescription,
                workflow_departments: workflowDepartments
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#createPresetModal').modal('hide');
                    $('#successModalMessage').text(response.message || 'Preset created successfully!');
                    $('#successModal').modal('show');
                    $('#successModal').on('hidden.bs.modal', function() {
                        presetsTable.ajax.reload();
                    });
                } else {
                    $('#errorModalMessage').text('Error: ' + (response.message || 'Failed to create preset'));
                    $('#errorModal').modal('show');
                }
            },
            error: function() {
                $('#errorModalMessage').text('An error occurred. Please try again.');
                $('#errorModal').modal('show');
            },
            complete: function() {
                $('#submitPresetBtn').prop('disabled', false);
                $('#submitPresetSpinner').addClass('d-none');
            }
        });
    });

    // Edit preset button click handler
    $(document).on('click', '.edit-preset', function() {
        const presetId = $(this).data('id');
        const presetName = $(this).data('name');
        
        $('#edit_preset_id').val(presetId);
        $('#edit_preset_name').val(presetName);
        
        // Load preset workflow
        $.ajax({
            url: `<?= base_url('api/presets/') ?>${presetId}`,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    const preset = response.data;
                    
                    // Set description field
                    $('#edit_preset_description').val(preset.description || '');
                    
                    // Clear existing workflow
                    $('#editDepartmentWorkflow').empty();
                    
                    // Add workflow steps
                    if (preset.workflow && preset.workflow.length > 0) {
                        preset.workflow.forEach(function(step, index) {
                            const stepHtml = `
                                <div class="workflow-step mb-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">${index + 1}</span>
                                        </div>
                                        <select class="form-control edit-department-select" name="departments[]" required>
                                            <option value="">Select Department</option>
                                        </select>
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-danger remove-edit-step" ${preset.workflow.length <= 1 ? 'disabled' : ''}>
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            `;
                            $('#editDepartmentWorkflow').append(stepHtml);
                            
                            // Set the selected department
                            const $lastSelect = $('#editDepartmentWorkflow .edit-department-select').last();
                            departments.forEach(function(dept) {
                                $lastSelect.append(`<option value="${dept.id}">${dept.office_name}</option>`);
                            });
                            $lastSelect.val(step.department_id);
                            
                            // Initialize Select2 on the new select
                            $lastSelect.select2({
                                theme: 'bootstrap-5',
                                placeholder: 'Select Department',
                                allowClear: false,
                                width: '100%',
                                dropdownParent: $('#editPresetModal')
                            });
                        });
                    } else {
                        // Add one empty step if no workflow
                        const stepHtml = `
                            <div class="workflow-step mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">1</span>
                                    </div>
                                    <select class="form-control edit-department-select" name="departments[]" required>
                                        <option value="">Select Department</option>
                                    </select>
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-danger remove-edit-step" disabled>
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        `;
                        $('#editDepartmentWorkflow').append(stepHtml);
                        updateEditDepartmentSelects();
                    }
                    
                    $('#editPresetModal').modal('show');
                } else {
                    $('#errorModalMessage').text(response.message || 'Failed to load preset details');
                    $('#errorModal').modal('show');
                }
            },
            error: function() {
                $('#errorModalMessage').text('Error loading preset details. Please try again.');
                $('#errorModal').modal('show');
            }
        });
    });

    // Update edit department selects
    function updateEditDepartmentSelects() {
        $('.edit-department-select').each(function() {
            const currentValue = $(this).val();
            const $select = $(this);
            
            // Destroy Select2 if already initialized
            if ($select.hasClass('select2-hidden-accessible')) {
                $select.select2('destroy');
            }
            
            $select.empty();
            $select.append('<option value="">Select Department</option>');
            
            departments.forEach(function(dept) {
                $select.append(`<option value="${dept.id}">${dept.office_name}</option>`);
            });
            
            if (currentValue) {
                $select.val(currentValue);
            }
            
            // Initialize Select2
            $select.select2({
                theme: 'bootstrap-5',
                placeholder: 'Select Department',
                allowClear: false,
                width: '100%',
                dropdownParent: $('#editPresetModal')
            });
        });
    }

    // Add workflow step in edit modal
    $('#addEditWorkflowStep').on('click', function() {
        const stepCount = $('#editDepartmentWorkflow .workflow-step').length + 1;
        const newStep = `
            <div class="workflow-step mb-2">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">${stepCount}</span>
                    </div>
                    <select class="form-control edit-department-select" name="departments[]" required>
                        <option value="">Select Department</option>
                    </select>
                    <div class="input-group-append">
                        <button type="button" class="btn btn-danger remove-edit-step">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        $('#editDepartmentWorkflow').append(newStep);
        updateEditDepartmentSelects();
        updateEditRemoveButtons();
    });

    // Remove workflow step in edit modal
    $(document).on('click', '.remove-edit-step', function() {
        $(this).closest('.workflow-step').remove();
        updateEditStepNumbers();
        updateEditRemoveButtons();
    });

    // Update step numbers in edit modal
    function updateEditStepNumbers() {
        $('#editDepartmentWorkflow .workflow-step').each(function(index) {
            $(this).find('.input-group-text').text(index + 1);
        });
    }

    // Update remove buttons in edit modal
    function updateEditRemoveButtons() {
        const stepCount = $('#editDepartmentWorkflow .workflow-step').length;
        $('.remove-edit-step').prop('disabled', stepCount <= 1);
    }

    // Submit edit preset form
    $('#editPresetForm').on('submit', function(e) {
        e.preventDefault();
        
        const presetId = $('#edit_preset_id').val();
        const presetName = $('#edit_preset_name').val();
        const presetDescription = $('#edit_preset_description').val();
        const workflowDepartments = [];
        
        $('#editDepartmentWorkflow .edit-department-select').each(function(index) {
            const deptId = $(this).val();
            if (deptId) {
                workflowDepartments.push(deptId);
            }
        });
        
        if (workflowDepartments.length === 0) {
            $('#errorModalMessage').text('Please select at least one department for the workflow');
            $('#errorModal').modal('show');
            return;
        }
        
        $('#updatePresetBtn').prop('disabled', true);
        $('#updatePresetSpinner').removeClass('d-none');
        
        $.ajax({
            url: '<?= base_url('departments/update-preset') ?>',
            type: 'POST',
            data: {
                preset_id: presetId,
                preset_name: presetName,
                preset_description: presetDescription,
                workflow_departments: workflowDepartments
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#editPresetModal').modal('hide');
                    $('#successModalMessage').text(response.message || 'Preset updated successfully!');
                    $('#successModal').modal('show');
                    $('#successModal').on('hidden.bs.modal', function() {
                        presetsTable.ajax.reload();
                    });
                } else {
                    $('#errorModalMessage').text('Error: ' + (response.message || 'Failed to update preset'));
                    $('#errorModal').modal('show');
                }
            },
            error: function() {
                $('#errorModalMessage').text('An error occurred. Please try again.');
                $('#errorModal').modal('show');
            },
            complete: function() {
                $('#updatePresetBtn').prop('disabled', false);
                $('#updatePresetSpinner').addClass('d-none');
            }
        });
    });

    // Delete preset button click handler
    $(document).on('click', '.delete-preset', function() {
        const presetId = $(this).data('id');
        const presetName = $(this).data('name');
        
        $('#confirmModalMessage').html(`Are you sure you want to delete the preset <strong>"${presetName}"</strong>?<br><small class="text-muted">This action cannot be undone.</small>`);
        $('#confirmModal').modal('show');
        
        // Handle confirmation
        $('#confirmModalBtn').off('click').on('click', function() {
            $('#confirmModal').modal('hide');
            
            $.ajax({
                url: '<?= base_url('presets/delete/') ?>' + presetId,
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#successModalMessage').text(response.message || 'Preset deleted successfully!');
                        $('#successModal').modal('show');
                        $('#successModal').on('hidden.bs.modal', function() {
                            presetsTable.ajax.reload();
                        });
                    } else {
                        $('#errorModalMessage').text('Error: ' + (response.message || 'Failed to delete preset'));
                        $('#errorModal').modal('show');
                    }
                },
                error: function() {
                    $('#errorModalMessage').text('An error occurred while deleting the preset. Please try again.');
                    $('#errorModal').modal('show');
                }
            });
        });
    });

    // Load departments on page load
    loadDepartments();
});
</script>
<?= $this->endSection() ?>
