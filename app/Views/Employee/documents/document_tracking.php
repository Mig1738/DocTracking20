<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<link href="<?= base_url('assets/css/select2.min.css') ?>" rel="stylesheet" />
<link href="<?= base_url('assets/css/select2-bootstrap-5-theme.min.css') ?>" rel="stylesheet" />

<!-- All CSS moved to consolidated.css - MOBILE CARD VIEW STYLES section and DOCUMENT TRACKING PAGE STYLES section -->

<!-- Summary Cards -->
<div class="row mb-2">
    <div class="col-xl-3 col-md-6 mb-2">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Pending</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="pendingCount">0</div>
                    </div>
                    <div class="col-sm-1 mr-3">
                        <i class="fas fa-clock fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-2">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Completed</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="completedCount">0</div>
                    </div>
                    <div class="col-sm-1 mr-3">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-2">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            Rejected</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="rejectedCount">0</div>
                    </div>
                    <div class="col-sm-1 mr-3">
                        <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-2">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Documents</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalDocuments">0</div>
                    </div>
                    <div class="col-sm-1 mr-3">
                        <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Documents Table -->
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
                    <button type="button" class="btn btn-success mt-2 text-nowrap mt-md-0" data-toggle="modal" data-target="#createDocumentModal" style="color: white;">
                         Create Document
                    </button>
                </div>
            </div>

            <!-- Filter Dropdown -->
            <div class="card-body pb-2">
                <div class="form-inline mb-3">
                    <label for="statusFilterDropdown" class="mr-2">Filter by Status:</label>
                    <select id="statusFilterDropdown" class="form-control form-control-sm mr-3">
                        <option value="all">All</option>
                        <option value="pending">Pending</option>
                       
                        <option value="completed">Completed</option>
                        <option value="rejected">Rejected</option>
                    </select>
                    
                    <label for="entriesDropdown" class="mr-2">Show Entries:</label>
                    <select id="entriesDropdown" class="form-control form-control-sm" style="width:140px;">
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                          <option value="100">100</option>
                    </select>
                </div>
            </div>

            <!-- Status Legend -->
            <div class="status-legend-horizontal">
                        <div class="legend-items">
                            <div class="legend-item">
                                <span class="legend-color green"></span>
                                <span class="legend-text">Green = Forwarded/Completed</span>
                            </div>
                            <div class="legend-item">
                                <span class="legend-color yellow"></span>
                                <span class="legend-text">Yellow = Current Office</span>
                            </div>
                            <div class="legend-item">
                                <span class="legend-color red"></span>
                                <span class="legend-text">Red = Rejected</span>
                            </div>
                        </div>
                <!-- Desktop Table View -->
                <div class="table-responsive desktop-table-view">
                    <table class="table table-hover" id="documentsTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th class="text-center">
                                    Date &<br>Time 
                                    <i class="fas fa-sort-down ml-1" style="cursor: pointer; color: #4e73df;" id="dateFilterIcon" title="Sort by Date"></i>
                                </th>
                                <th class="text-center">
                                    Title 
                                    <i class="fas fa-sort-up ml-1" style="cursor: pointer; color: #4e73df;" id="titleFilterIcon" title="Sort by Title"></i>
                                </th>
                                <th class="text-center">
                                    Reference No. 
                                    <i class="fas fa-sort-up ml-1" style="cursor: pointer; color: #4e73df;" id="refFilterIcon" title="Sort by Reference No."></i>
                                </th>
                                <th class="text-center">
                                    Type 
                                    <i class="fas fa-sort-up ml-1" style="cursor: pointer; color: #4e73df;" id="typeFilterIcon" title="Sort by Type"></i>
                                </th>
                                <th class="text-center">
                                    Status 
                                    <i class="fas fa-sort-up ml-1" style="cursor: pointer; color: #4e73df;" id="statusFilterIcon" title="Sort by Status"></i>
                                </th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data will be loaded via AJAX -->
                        </tbody>
                    </table>
                </div>
                
                <!-- Mobile Card View -->
                <div class="mobile-card-view" id="mobileDocumentsView" style="display: none;">
                    <!-- Cards will be dynamically generated -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Document Details Modal -->
<div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary">
                <h5 class="modal-title f-color-white">Information</h5>
                <button type="button" class="close text-black" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="detailsModalBody">
                <!-- Content will be loaded via AJAX -->
            </div>
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary">
                <h5 class="modal-title f-color-white">Update Document Status</h5>
                <button type="button" class="close text-black-50" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="statusForm">
                    <input type="hidden" id="statusDocumentId">
                    <div class="mb-3">
                        <label for="newStatus" class="form-label">New Status</label>
                        <select class="form-select" id="newStatus" required>
                            <option value="">Select Status</option>
                            <option value="pending">Pending</option>
                            <option value="review">Review</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                            <option value="archived">Archived</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="updateStatusBtn">Update Status</button>
            </div>
        </div>
    </div>
</div>

<!-- Archive Confirmation Modal -->
<div class="modal fade" id="archiveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary">
                <h5 class="modal-title f-color-white">
                     Delete Document
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the following document?</p>
                        <strong>Document Title:</strong>
                        <p id="archiveDocumentTitle" class="mb-0"></p>
                    </div>
                <input type="hidden" id="archiveDocumentId">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmArchiveBtn">
                    Delete Document
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Create Document Modal -->
<div class="modal fade" id="createDocumentModal" tabindex="-1" aria-labelledby="createDocumentModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title f-color-white"> Create Document
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 0;">
                <form id="createDocumentForm" novalidate>
                    <!-- Fixed Top Section (Desktop Only) -->
                    <div id="modalFixedSection" style="padding: 1rem;">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="modal_title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" style="text-transform: uppercase;" class="form-control" id="modal_title" name="title" required maxlength="250">
                                <small class="text-muted" id="title-char-counter">0 / 250 characters</small>
                                <div class="invalid-feedback" id="modal_title-error"></div>
                            </div>

                            <!-- Script for forcing the input value to be uppercase and updating character counter -->
                            <script>
                                document.getElementById('modal_title').addEventListener('input', function() {
                                        this.value = this.value.toUpperCase();
                                        // Update character counter
                                        const currentLength = this.value.length;
                                        const maxLength = 250;
                                        document.getElementById('title-char-counter').textContent = currentLength + ' / ' + maxLength + ' characters';
                                    });
                                </script>

                            <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="modal_document_type" class="form-label">Document Type <span class="text-danger">*</span></label>
                                <select class="form-control" id="modal_document_type" name="document_type" required>
                                    <option value="">Select Document Type</option>
                                    <?php if (!empty($documentTypes)): ?>
                                        <?php foreach ($documentTypes as $type): ?>
                                            <option value="<?= esc($type['name']) ?>" data-preset-id="<?= esc($type['preset_id'] ?? '') ?>"><?= esc($type['name']) ?></option>
                                        <?php endforeach; ?>
                                        <option value="Others">Others</option>
                                    <?php else: ?>
                                        <option value="Memorandum">Memorandum</option>
                                        <option value="Letter">Letter</option>
                                        <option value="Report">Report</option>
                                        <option value="Contract">Contract</option>
                                        <option value="Purchase Order">Purchase Order</option>
                                        <option value="Invoice">Invoice</option>
                                        <option value="Budget Document">Budget Document</option>
                                        <option value="Policy Document">Policy Document</option>
                                        <option value="Legal Document">Legal Document</option>
                                        <option value="Resolution">Resolution</option>
                                        <option value="Ordinance">Ordinance</option>
                                        <option value="Certificate">Certificate</option>
                                        <option value="Permit">Permit</option>
                                        <option value="Application">Application</option>
                                        <option value="Other">Other</option>
                                    <?php endif; ?>
                                </select>
                                <div class="invalid-feedback" id="modal_document_type-error"></div>
                            </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md mb-3 ml-2 mr-2">
                                <label for="modal_information" class="form-label">Remarks (Optional)</label>
                                <textarea class="form-control" id="modal_information" name="information" rows="4" style="resize: none;"></textarea>
                                <div class="invalid-feedback" id="modal_information-error"></div>
                            </div>
                        </div>
                        <script>
    let counter = 1; // Starting counter

    document.getElementById('modal_information').addEventListener('input', function() {
        // Get the current value of the textarea
        let currentValue = this.value.trim();

        // If the value is empty, reset the counter
        if (currentValue === '') {
            counter = 1;
            return;
        }

        // Add the auto-increment number at the start of the text if it's the first line
        let lines = currentValue.split('\n');
        if (lines.length === 1) {
            lines[0] = `${counter}. ${lines[0]}`;
        }

        // Update the counter and the textarea value
        this.value = lines.join('\n');
        if (currentValue === this.value) {
            counter++;
        }
    });
</script>

                        <!-- Preset Selection (toggled by Others button) -->
                        <div class="row" id="modalPresetSection" style="display: none;">
                            <div class="form-group col-md-6 mb-2">
                                <label for="modal_presets_id" class="form-label">Preset (Optional)</label>
                                <select class="form-control" id="modal_presets_id" name="presets_id">
                                    <option value="">No Preset</option>
                                    <?php if (isset($presets) && !empty($presets)): ?>
                                        <?php foreach ($presets as $preset): ?>
                                            <option value="<?= $preset['id'] ?>"><?= esc($preset['name']) ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <small class="text-muted">Select a preset to auto-populate offices</small>
                                <div class="invalid-feedback" id="modal_presets_id-error"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Scrollable Office Lineup Section (Desktop Only) -->
                    <div id="modalScrollableSection" style="padding: 0 1rem 1rem 1rem;">
                        <div class="ml-4 mb-4 mr-4 mt-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0">
                                    <i class="text-success"></i> Office Signatories
                                </h6>
                                <div class="ms-auto">
                                    <button type="button" class="btn btn-outline-danger btn-sm me-2" id="modalClearAllBtn" style="display: none;">
                                        Clear All
                                    </button>
                                    <button type="button" class="btn btn-outline-success btn-sm" id="modalAddOfficeBtn" style="display: none;">
                                        Add Office
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Inline error for Office Lineup (shown when no offices are selected) -->
                            <div class="alert alert-danger d-none" id="modalOfficeError" role="alert"></div>
                            
                            <div id="modalOfficeWorkflowContainer">
                                <!-- Office workflow steps will be dynamically added here -->
                                <div class="text-center text-muted py-3" id="modalNoOfficesMessage">
                                    <p class="mt-2 mb-0" id="noOfficesText">Select document type</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="modalSubmitBtn">
                    <span class="spinner-border spinner-border-sm d-none" id="modalSubmitSpinner"></span>
                    <i class=""></i> Create Document
                </button>
            </div>
        </div>
    </div>


<!-- Barcode Display Modal (shown after document creation) -->
<div class="modal fade" id="modalBarcodeModal" tabindex="-1" aria-labelledby="modalBarcodeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title" id="modalBarcodeModalLabel">
                    Document Created Successfully
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <div class="barcode-display bg-white border rounded p-4 mb-3">
                    <h6 class="mb-3">Generated Barcode</h6>
                    <div id="modalBarcodeImage" class="mb-3"></div>
                    <div class="barcode-number fw-bold mb-3" id="modalBarcodeNumberDisplay"></div>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-success" id="modalDownloadBarcodeBtn">
                            Download Barcode
                        </button>
                        <button type="button" class="btn btn-outline-primary ml-2" id="modalPrintBarcodeBtn">
                            Print
                        </button>
                    </div>
                </div>
                
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-primary" data-dismiss="modal" onclick="$('#documentsTable').DataTable().ajax.reload();">
                        View Documents
                    </button>
                    <button type="button" class="btn btn-outline-secondary ml-2" onclick="resetCreateDocumentModal();">
                        Create Another
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>


<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- Select2 CSS -->
<link href="<?= base_url('assets/css/select2.min.css') ?>" rel="stylesheet" />
<link href="<?= base_url('assets/css/select2-bootstrap-5-theme.min.css') ?>" rel="stylesheet" />

<!-- Select2 JS -->
<script src="<?= base_url('assets/js/select2.min.js') ?>"></script>

<!-- All CSS moved to consolidated.css - MOBILE CARD VIEW STYLES section -->


<script>
const documentStatusBaseUrl = '<?= base_url('/document-status/barcode/') ?>';
// Department acronym mapping from PHP
const departmentAcronyms = <?= json_encode($departmentAcronyms ?? []) ?>;

$(document).ready(function() {
    // Current status filter
    let currentStatusFilter = 'all';
    // Current entries limit
    let currentEntriesLimit = 10;
    
    // Load summary cards data separately (all documents)
    function loadSummaryCards() {
        $.ajax({
            url: '<?= base_url('/documents/summary') ?>',
            type: 'GET',
            data: {
                search: $('#advancedSearchInput').val()
            },
            success: function(response) {
                if (response.success) {
                    updateSummaryCards(response.data);
                }
            }
        });
    }
    
    // Load summary cards on page load
    loadSummaryCards();
    
    // Initialize DataTable
    const table = $('#documentsTable').DataTable({
        processing: true,
        serverSide: false,
        responsive: true,
        scrollX: false,
        autoWidth: false,
        scrollCollapse: true,
        searching: true,
        ordering: true,
        dom: 'rtip',
        language: {
            emptyTable: "you dont have a document",
            zeroRecords: "you dont have a document"
            
        },
        "ajax": {
            "url": '<?= base_url('/documents/data') ?>',
            "type": 'GET',
            "data": function(d) {
                // Advanced search searches the database
                d.search = $('#advancedSearchInput').val();
                // Add status filter
                d.statusFilter = currentStatusFilter;
                // Add entries limit
                d.entriesLimit = currentEntriesLimit;
            },
            "dataSrc": function(json) {
                // Reload summary cards with all documents
                loadSummaryCards();
                // Update mobile view
                updateMobileDocumentsView(json.data);
                return json.data;
            }
        },
        columns: [
            { 
                data: 'dt_created',
                className: 'text-nowrap text-center',
                responsivePriority: 5,
                type: 'date',
                render: function(data, type, row) {
                    // For sorting, return the raw date value
                    if (type === 'sort' || type === 'type') {
                        return data;
                    }
                    // For display, return formatted date with time on separate line
                    const date = new Date(data);
                    const dateStr = date.toLocaleDateString('en-US', { 
                        month: 'short', 
                        day: 'numeric',
                        year: 'numeric'
                    });
                    const timeStr = date.toLocaleTimeString('en-US', { 
                        hour: 'numeric', 
                        minute: '2-digit',
                        hour12: true
                    });
                    return `<div style="line-height: 1.4; text-align: center;">${dateStr}<br><span style="color: #6c757d; font-size: 0.9em;">${timeStr}</span></div>`;
                }
            },
            { 
                data: 'title',
                className: 'text-center',
                responsivePriority: 1,
                render: function(data, type, row) {
                    return `<div style="display: flex; flex-direction: column; align-items: center; justify-content: center;"><div class="fw-bold" style="white-space: normal; min-width:250px; max-width: 250px; word-wrap: break-word; text-align: center;" title="${data}">${data}</div><small class="text-muted" style="display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 250px; text-align: center;" title="${row.information || ''}">${row.information || ''}</small></div>`;
                }
            },
            { 
                data: 'barcode_number',
                className: 'text-nowrap text-center',
                responsivePriority: 3
            },
            { 
                data: 'document_type',
                className: 'text-nowrap text-center',
                responsivePriority: 4,
                render: function(data) { return `<span>${data}</span>`;
                }
            },
            { 
                data: 'status',
                className: 'status-column text-center',
                responsivePriority: 2,
                render: function(data, type, row) {
                    // Show "Completed" only for completed documents
                    if (data === 'completed') {
                        return '<span class="status-completed" style="background-color: #28a745 !important; background: #28a745 !important; color: #FFFFFF !important; padding: 6px 12px; border: 2px solid #28a745; border-radius: 4px; display: inline-block;">Completed</span>';
                    }
                    if (data === 'rejected') {
                        return '<span class="status-rejected" style="background-color: #dc3545 !important; background: #dc3545 !important; color: #FFFFFF !important; padding: 6px 12px; border: 2px solid #dc3545; border-radius: 4px; display: inline-block;">Rejected</span>';
                    }
                    
                    // For processing/pending documents, show all authorized departments vertically
                    if (row.authorized_departments) {
                        try {
                            const departments = JSON.parse(row.authorized_departments);
                            if (Array.isArray(departments) && departments.length > 0) {
                                const currentOffice = row.current_office || '';
                                
                                // Find the index of the current office
                                const currentIndex = departments.findIndex(dept => dept === currentOffice);
                                
                                // Calculate days in current office
                                const updatedDate = new Date(row.dt_updated);
                                const currentDate = new Date();
                                const daysDiff = Math.floor((currentDate - updatedDate) / (1000 * 60 * 60 * 24));
                                
                                // Display departments vertically with color coding
                                const deptList = departments.map((dept, index) => {
                                    let bgColor, borderColor, textColor;
                                    // Use acronym if available, otherwise use full name
                                    let displayName = departmentAcronyms[dept] || dept;
                                    
                                    if (currentIndex === -1) {
                                        // If current office not found, mark all as pending (gray)
                                        bgColor = '#e0e0e0';
                                        borderColor = '#bdbdbd';
                                        textColor = '#000000';
                                    } else if (index < currentIndex) {
                                        // Forwarded/Completed departments (before current) - GREEN
                                        bgColor = '#4caf50';
                                        borderColor = '#388e3c';
                                        textColor = '#000000';
                                    } else if (index === currentIndex) {
                                        // Current department (received/in progress) - YELLOW
                                        bgColor = '#ffd54f';
                                        borderColor = '#fbc02d';
                                        textColor = '#000000';
                                        
                                        // Add day counter starting from 1 day
                                        if (daysDiff >= 1) {
                                            displayName = `${displayName} (${daysDiff})`;
                                        }
                                    } else {
                                        // Pending departments (after current) - GRAY
                                        bgColor = '#e0e0e0';
                                        borderColor = '#bdbdbd';
                                        textColor = '#000000';
                                    }
                                    
                                    return `<div style="padding: 6px 12px; margin: 2px 0; border: 1px solid ${borderColor}; border-radius: 4px; background-color: ${bgColor} !important; color: ${textColor} !important; font-weight: ${index === currentIndex ? '600' : '400'};">${displayName}</div>`;
                                }).join('');
                                
                                return `<div style="min-width: 150px; max-width:450px">${deptList}</div>`;
                            }
                        } catch (e) {
                            console.error('Error parsing authorized_departments:', e);
                        }
                    }
                    
                    // Fallback to current office if no authorized departments
                    return row.current_office || 'N/A';
                }
            },
            {
                data: 'id',
                orderable: false,
                className: 'text-center',
                responsivePriority: 1,
                render: function(data, type, row) {
                    return `
                        <div class="btn-group" role="group">
                            <button class="btn btn-sm btn-info" onclick="viewDocument(${data})" title="View Document">
                                <i class="fas fa-info-circle"></i>
                            </button>
                            <button class="btn btn-sm btn-edit f-color-white" onclick="editDocument(${data})" title="Edit Document">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="showArchiveModal(${data}, '${row.title}')" title="Archive Document">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `;
                }
            }
        ],
        order: [[0, 'desc']], // Order by Created Date column (index 0) in descending order - latest first
        pageLength: 25,
        columnDefs: [
            { width: '12%', targets: 0, className: 'text-nowrap' },
            { width: '18%', targets: 1, className: 'text-nowrap' },
            { width: '15%', targets: 2, className: 'text-nowrap' },
            { width: '12%', targets: 3, className: 'text-nowrap' },
            { width: '25%', targets: 4, className: 'text-nowrap' },
            { width: '18%', targets: 5, className: 'text-nowrap' }
        ],
        drawCallback: function() {
            // Ensure header alignment after each draw
            $(this.api().table().header()).css('width', '100%');
        }
    });

    // Status filter dropdown change handler
    $('#statusFilterDropdown').on('change', function() {
        // Update current filter
        currentStatusFilter = $(this).val();
        
        // Reload DataTable with new filter
        table.ajax.reload();
    });

    // Entries dropdown change handler
    $('#entriesDropdown').on('change', function() {
        // Update current entries limit
        currentEntriesLimit = parseInt($(this).val());
        
        // Reload DataTable with new limit
        table.ajax.reload();
    });

    // Mobile view update function
    function updateMobileDocumentsView(data) {
        const mobileView = $('#mobileDocumentsView');
        mobileView.empty();
        
        if (data.length === 0) {
            mobileView.html('<div class="text-center py-5"><i class="fas fa-inbox fa-3x text-muted mb-3"></i><p class="text-muted">You don\'t have a document</p></div>');
            return;
        }
        
        data.forEach(function(row) {
            const createdDate = new Date(row.dt_created).toLocaleString('en-US', { 
                year: 'numeric', 
                month: '2-digit', 
                day: '2-digit', 
                hour: '2-digit', 
                minute: '2-digit' 
            });
            let statusHtml = '';
            
            if (row.status === 'completed') {
                statusHtml = '<div class="mobile-status-item" style="background-color: #28a745; color: #000;">Completed</div>';
            } else if (row.status === 'rejected') {
                statusHtml = '<div class="mobile-status-item" style="background-color: #dc3545; color: #000;">Rejected</div>';
            } else if (row.authorized_departments) {
                try {
                    const departments = JSON.parse(row.authorized_departments);
                    if (Array.isArray(departments) && departments.length > 0) {
                        const currentOffice = row.current_office || '';
                        const currentIndex = departments.findIndex(dept => dept === currentOffice);
                        
                        // Calculate days in current office for mobile view
                        const updatedDate = new Date(row.dt_updated);
                        const currentDate = new Date();
                        const daysDiff = Math.floor((currentDate - updatedDate) / (1000 * 60 * 60 * 24));
                        
                        statusHtml = departments.map((dept, index) => {
                            let bgColor, textColor;
                            // Use acronym if available, otherwise use full name
                            let displayName = departmentAcronyms[dept] || dept;
                            
                            if (currentIndex === -1) {
                                bgColor = '#e0e0e0'; textColor = '#000';
                            } else if (index < currentIndex) {
                                bgColor = '#4caf50'; textColor = '#000';
                            } else if (index === currentIndex) {
                                bgColor = '#ffd54f'; textColor = '#000';
                                // Add day counter starting from 1 day
                                if (daysDiff >= 1) {
                                    displayName = `${displayName} (${daysDiff})`;
                                }
                            } else {
                                bgColor = '#e0e0e0'; textColor = '#000';
                            }
                            return `<div class="mobile-status-item" style="background-color: ${bgColor}; color: ${textColor};">${displayName}</div>`;
                        }).join('');
                    }
                } catch (e) {}
            }
            
            const card = `
                <div class="mobile-document-card">
                    <div class="mobile-doc-card-header">
                        <h3 class="mobile-doc-card-title">${row.title}</h3>
                    </div>
                    <div class="mobile-doc-card-body">
                        <div class="mobile-doc-card-row">
                            <span class="mobile-doc-card-label">Reference No.</span>
                            <span class="mobile-doc-card-value"><code>${row.barcode_number}</code></span>
                        </div>
                        <div class="mobile-doc-card-row">
                            <span class="mobile-doc-card-label">Type</span>
                            <span class="mobile-doc-card-value">${row.document_type}</span>
                        </div>
                        <div class="mobile-doc-card-row">
                            <span class="mobile-doc-card-label">Created</span>
                            <span class="mobile-doc-card-value">${createdDate}</span>
                        </div>
                    </div>
                    <div class="mobile-doc-card-status">
                        <div class="mobile-doc-card-status-title">Status:</div>
                        ${statusHtml}
                    </div>
                    <div class="mobile-doc-card-actions">
                        <button class="btn btn-sm btn-info" onclick="viewDocument(${row.id})">
                            <i class="fas fa-info-circle"></i> View
                        </button>
                        <button class="btn btn-sm btn-warning" onclick="editDocument(${row.id})">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="showArchiveModal(${row.id}, '${row.title}')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>
            `;
            mobileView.append(card);
        });
    }
    
    // Filter mobile view
    function filterMobileDocumentsView(searchTerm) {
        const cards = $('.mobile-document-card');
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
    
    // Regular search (DataTable client-side search)
    $('#searchInput').on('keyup', function() {
        const searchValue = this.value;
        table.search(searchValue).draw();
        
        // Also filter mobile view
        if (window.innerWidth <= 768) {
            filterMobileDocumentsView(searchValue);
        }
    });
    
    // Advanced search (Database search - searches entire database)
    let searchTimeout;
    $('#advancedSearchInput').on('keyup', function() {
        const searchTerm = $(this).val();
        
        // Clear previous timeout
        clearTimeout(searchTimeout);
        
        // Wait 500ms after user stops typing
        searchTimeout = setTimeout(function() {
            // Reload DataTable data from server with search parameter
            table.ajax.reload();
        }, 500);
    });

    $('#clearFilters').click(function() {
        $('#searchInput').val('');
        table.ajax.reload();
    });
    
    // Filter icon click handlers for all columns
    let sortOrders = {
        date: 'desc',
        title: 'asc',
        ref: 'asc',
        type: 'asc',
        status: 'asc'
    };
    
    // Function to handle sort and icon update
    function handleSort(columnIndex, sortKey, iconId) {
        sortOrders[sortKey] = sortOrders[sortKey] === 'desc' ? 'asc' : (sortOrders[sortKey] === 'asc' ? 'desc' : 'asc');
        table.order([columnIndex, sortOrders[sortKey]]).draw();
        
        const icon = $(iconId);
        icon.removeClass('fa-sort-up fa-sort-down')
            .addClass(sortOrders[sortKey] === 'desc' ? 'fa-sort-down' : 'fa-sort-up');
        
        icon.css('color', '#1cc88a');
        setTimeout(() => { icon.css('color', '#4e73df'); }, 2000);
    }
    
    // Intercept header clicks and trigger filter icon behavior
    $('#documentsTable thead th').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const columnIndex = $(this).index();
        
        // Trigger the appropriate filter based on column
        switch(columnIndex) {
            case 0: // Date & Time
                handleSort(0, 'date', '#dateFilterIcon');
                break;
            case 1: // Title
                handleSort(1, 'title', '#titleFilterIcon');
                break;
            case 2: // Reference No.
                handleSort(2, 'ref', '#refFilterIcon');
                break;
            case 3: // Type
                handleSort(3, 'type', '#typeFilterIcon');
                break;
            case 4: // Status
                handleSort(4, 'status', '#statusFilterIcon');
                break;
            // Column 5 (Actions) - do nothing
        }
    });


    // Status update
    $('#updateStatusBtn').click(function() {
        const documentId = $('#statusDocumentId').val();
        const newStatus = $('#newStatus').val();
        
        if (!newStatus) {
            showAlert('warning', 'Please select a status');
            return;
        }
        
        $.ajax({
            url: `<?= base_url('/documents/update-status') ?>/${documentId}`,
            type: 'POST',
            data: { status: newStatus },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    $('#statusModal').modal('hide');
                    table.ajax.reload();
                } else {
                    showAlert('danger', response.message);
                }
            },
            error: function() {
                showAlert('danger', 'An error occurred. Please try again.');
            }
        });
    });

    // Real-time status updates
    let lastUpdateTime = new Date().getTime();
    let statusUpdateInterval;
    
    function startStatusPolling() {
        // Poll every 5 seconds for status updates
        statusUpdateInterval = setInterval(function() {
            checkForStatusUpdates();
        }, 5000);
    }
    
    function stopStatusPolling() {
        if (statusUpdateInterval) {
            clearInterval(statusUpdateInterval);
        }
    }
    
    function checkForStatusUpdates() {
        $.ajax({
            url: '<?= base_url('/documents/check-updates') ?>',
            type: 'GET',
            data: { 
                lastUpdate: lastUpdateTime,
                search: $('#searchInput').val()
            },
            dataType: 'json',
            success: function(response) {
                if (response.success && response.hasUpdates) {
                    // Show notification if there are updates
                    if (response.updateCount > 0) {
                        showStatusUpdateNotification(response.updateCount);
                    }
                    
                    // Reload the table with new data
                    table.ajax.reload(null, false); // false = keep current page
                    
                    // Update the last update time
                    lastUpdateTime = new Date().getTime();
                }
            },
            error: function() {
                // Silently handle errors to avoid spam
                console.log('Status check failed');
            }
        });
    }


    function showStatusUpdateNotification(count) {
        const notificationHtml = `
            <div class="alert alert-info alert-dismissible fade show" role="alert" id="statusUpdateNotification">
                <strong>Status Update:</strong> ${count} document(s) have been updated by departments.

            </div>
        `;
        
        // Remove any existing notification
        $('#statusUpdateNotification').remove();
        
        // Add new notification
        $('.container-fluid').prepend(notificationHtml);
        
        // Auto-dismiss after 5 seconds
        setTimeout(function() {
            $('#statusUpdateNotification').fadeOut();
        }, 5000);
    }
    
    // Start polling when page loads
    startStatusPolling();
    
    // Stop polling when user navigates away
    $(window).on('beforeunload', function() {
        stopStatusPolling();
    });
    
    // Pause polling when tab is not visible (optional)
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            stopStatusPolling();
        } else {
            startStatusPolling();
        }
    });
});

function updateSummaryCards(documents) {
    const total = documents.length;
    const completed = documents.filter(d => d.status === 'completed').length;
    const rejected = documents.filter(d => d.status === 'rejected').length;
    const pending = documents.filter(d => d.status !== 'completed' && d.status !== 'rejected').length; // Count all non-completed and non-rejected documents as pending
    
    $('#totalDocuments').text(total);
    $('#pendingCount').text(pending);
    $('#completedCount').text(completed);
    $('#rejectedCount').text(rejected);
}

function getStatusClass(status) {
    const statusClasses = {
        'approved': 'success',
        'pending': 'warning',
        'review': 'info',
        'rejected': 'danger',
        'archived': 'secondary'
    };
    return statusClasses[status] || 'secondary';
}

function viewDocument(id) {
    // Load document details via AJAX
    $.ajax({
        url: `<?= base_url('/documents/get-details') ?>/${id}`,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                const doc = response.data.document;
                const creator = response.data.creator;
                const preset = response.data.preset;
                const statusPageUrl = `${documentStatusBaseUrl}${encodeURIComponent(doc.barcode_number)}`;
                
                // Build modal content with mobile-responsive layout
                let modalContent = `
                    <div style="display: flex; flex-wrap: nowrap; gap: 20px;">
                        <div style="flex: 1; min-width: 50%;">
                            <div style="margin-bottom: 0.75rem;">
                                <strong style="display: inline-block; min-width: 120px;">Title:</strong>
                                <span class="text-break">${doc.title}</span>
                            </div>
                            <div style="margin-bottom: 0.75rem;">
                                <strong style="display: inline-block; min-width: 120px;">Type:</strong>
                                <span>${doc.document_type}</span>
                            </div>
                            <div style="margin-bottom: 0.75rem;">
                                <strong style="display: inline-block; min-width: 120px;">Current Office:</strong>
                                <span class="text-break">${doc.current_office || 'N/A'}</span>
                            </div>
                            <div style="margin-bottom: 0.75rem;">
                                <strong style="display: inline-block; min-width: 120px;">Created:</strong>
                                <span class="small">${new Date(doc.dt_created).toLocaleString('en-US', { 
                                    year: 'numeric', 
                                    month: 'short', 
                                    day: 'numeric', 
                                    hour: 'numeric', 
                                    minute: '2-digit',
                                    hour12: true 
                                })}</span>
                            </div>
                            <div style="margin-bottom: 0.75rem;">
                                <strong style="display: inline-block; min-width: 120px;">Updated:</strong>
                                <span class="small">${new Date(doc.dt_updated).toLocaleString('en-US', { 
                                    year: 'numeric', 
                                    month: 'short', 
                                    day: 'numeric', 
                                    hour: 'numeric', 
                                    minute: '2-digit',
                                    hour12: true 
                                })}</span>
                            </div>
                        </div>
                        <div style="flex: 1; min-width: 40%; text-align: center;">
                            <div id="barcodeImage" class="mb-3"></div>
                            <p class="mb-2"><strong>Barcode Number:</strong></p>
                            <p class="text-break font-monospace small" style="word-break: break-all;">${doc.barcode_number}</p>
                            <div class="mt-3 d-flex justify-content-center gap-2">
                                <button class="btn btn-sm btn-outline-primary" onclick="downloadBarcode('${doc.barcode_number}')" title="Download Barcode">
                                   </i> Download Barcode
                                </button>
                                <button class="btn btn-sm btn-outline-secondary" onclick="printBarcode('${doc.barcode_number}')" title="Print Barcode">
                                    <i class="fas fa-printer"></i> Print
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                
                if (doc.information) {
                    modalContent += `
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6 class="fw-bold">Information</h6>
                                <p>${doc.information}</p>
                            </div>
                        </div>
                    `;
                }
                
                if (preset) {
                    modalContent += `
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6 class="fw-bold">Workflow Preset</h6>
                                <p>${preset.name}</p>
                            </div>
                        </div>
                    `;
                }

                modalContent += `
                    <div class="row mt-4">
                        <div class="col-12 text-center">
                            <a href="${statusPageUrl}" class="btn btn-primary" target="_blank" rel="noopener">
                                View Full Document
                            </a>
                        </div>
                    </div>
                `;

                $('#detailsModalBody').html(modalContent);
                
                // Store document data for barcode download/print
                window.currentDocumentData = {
                    barcode_number: doc.barcode_number,
                    title: doc.title,
                    document_type: doc.document_type,
                    dt_created: doc.dt_created,
                    information: doc.information || ''
                };
                
                // Generate barcode image
                generateBarcodeImage(doc.barcode_number);
                
                $('#detailsModal').modal('show');
            } else {
                showAlert('danger', response.message);
            }
        },
        error: function() {
            showAlert('danger', 'An error occurred while loading document details.');
        }
    });
}

// Edit document - open modal with existing data
function editDocument(id) {
    // Load document details via AJAX
    $.ajax({
        url: `<?= base_url('/documents/get-for-edit') ?>/${id}`,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                const doc = response.data.document;
                const authorizedDepartments = response.data.authorized_departments || [];
                
                // Reset modal to original state first
                resetCreateDocumentModalToOriginal();
                
                // Change modal title to Edit
                $('#createDocumentModalLabel').html('<i class="fas fa-edit"></i> Edit Document');
                
                // Change submit button text
                $('#modalSubmitBtn').html('<span class="spinner-border spinner-border-sm d-none" id="modalSubmitSpinner"></span><i class=""></i> Update Document');
                
                // Store document ID for update
                $('#createDocumentForm').data('document-id', id);
                
                // Populate form fields
                $('#modal_title').val(doc.title);
                $('#modal_document_type').val(doc.document_type);
                $('#modal_information').val(doc.information || '');
                
                // Show preset section for "Others" document type
                if (doc.document_type === 'Others' || doc.document_type === 'Other') {
                    if (!$('#modalPresetSection').is(':visible')) {
                        togglePresetSection();
                    }
                }
                
                // Populate office workflow if authorized departments exist
                if (authorizedDepartments && authorizedDepartments.length > 0) {
                    // Clear existing workflow
                    modalClearOfficeWorkflow();
                    
                    // Skip the first department (creator's department) when populating the edit form
                    const departmentsToShow = authorizedDepartments.slice(1);
                    
                    if (departmentsToShow.length > 0) {
                        departmentsToShow.forEach(function(deptName) {
                            modalAddOfficeStep();
                            
                            // Find the matching office key from modalAvailableOffices
                            let officeKey = '';
                            for (const [key, value] of Object.entries(modalAvailableOffices)) {
                                if (value === deptName) {
                                    officeKey = key;
                                    break;
                                }
                            }
                            
                            if (officeKey) {
                                $(`.modal-office-select[data-step="${modalOfficeCounter}"]`).val(officeKey).trigger('change');
                            }
                        });
                    }
                }
                
                // Show the modal
                $('#createDocumentModal').modal('show');
            } else {
                showAlert('danger', response.message);
            }
        },
        error: function() {
            showAlert('danger', 'An error occurred while loading document details.');
        }
    });
}

// Show document details modal for newly created document
function showDocumentDetailsModal(data) {
    const doc = data.document;
    const creator = data.creator;
    const preset = data.preset;
    const statusPageUrl = `${documentStatusBaseUrl}${encodeURIComponent(doc.barcode_number)}`;
    
    // Build modal content with mobile-responsive layout
    let modalContent = `
        <div class="row" style="display: flex; flex-wrap: wrap;">
            <div class="col-12 col-md-6 mb-3" style="flex: 0 0 50%; max-width: 50%;">
                <div class="row mb-2">
                    <div class="col-4"><strong>Title:</strong></div>
                    <div class="col-8 text-break">${doc.title}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-4"><strong>Type:</strong></div>
                    <div class="col-8"><span class="fw-bold">${doc.document_type}</span></div>
                </div>
                <div class="row mb-2">
                    <div class="col-4"><strong>Status:</strong></div>
                    <div class="col-8"><span class="badge bg-${getStatusClass(doc.status)}">${doc.status}</span></div>
                </div>
                <div class="row mb-2">
                    <div class="col-4"><strong>Current Office:</strong></div>
                    <div class="col-8 text-break">${doc.current_office || 'N/A'}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-4"><strong>Created:</strong></div>
                    <div class="col-8 text-break small">${new Date(doc.dt_created).toLocaleString('en-US', { 
                        year: 'numeric', 
                        month: 'short', 
                        day: 'numeric', 
                        hour: 'numeric', 
                        minute: '2-digit',
                        hour12: true 
                    })}</div>
                </div>
                <div class="row">
                    <div class="col-4"><strong>Updated:</strong></div>
                    <div class="col-8 text-break small">${new Date(doc.dt_updated).toLocaleString('en-US', { 
                        year: 'numeric', 
                        month: 'short', 
                        day: 'numeric', 
                        hour: 'numeric', 
                        minute: '2-digit',
                        hour12: true 
                    })}</div>
                </div>
            </div>
            <div class="col-12 col-md-6 mb-3 text-center" style="flex: 0 0 50%; max-width: 50%;">
                <div id="barcodeImage" class="mb-3"></div>
                <p class="mb-2"><strong>Barcode Number:</strong></p>
                <p class="text-break font-monospace small" style="word-break: break-all;">${doc.barcode_number}</p>
                <div class="mt-3">
                    <button class="btn btn-sm btn-outline-primary" onclick="downloadBarcode('${doc.barcode_number}')" title="Download Barcode">
                  ></i> Download Barcode
                    </button>
                </div>
            </div>
        </div>
    `;
    
    if (doc.information) {
        modalContent += `
            <div class="row mt-3">
                <div class="col-12">
                    <h6 class="fw-bold">Information</h6>
                    <p>${doc.information}</p>
                </div>
            </div>
        `;
    }
    
    if (preset) {
        modalContent += `
            <div class="row mt-3">
                <div class="col-12">
                    <h6 class="fw-bold">Workflow Preset</h6>
                    <p>${preset.name}</p>
                </div>
            </div>
        `;
    }
    
    if (creator) {
        modalContent += `
            <div class="row mt-3">
                <div class="col-12">
                    <h6 class="fw-bold">Created By</h6>
                    <p>${creator.first_name} ${creator.last_name} (${creator.employee_number || 'N/A'})</p>
                </div>
            </div>
        `;
    }

    modalContent += `
        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="${statusPageUrl}" class="btn btn-info" target="_blank" rel="noopener">
                    <i class="fas fa-info-circle"></i>
                </a>
            </div>
        </div>
    `;

    $('#detailsModalBody').html(modalContent);
    
    // Generate barcode image
    generateBarcodeImage(doc.barcode_number);
    
    // Show success message
    showAlert('success', 'Document created successfully!');
    
    $('#detailsModal').modal('show');
}

function generateBarcodeImage(barcodeNumber) {
    console.log('Generating barcode image for:', barcodeNumber);
    
    // Check if JsBarcode is available
    if (typeof JsBarcode === 'undefined') {
        console.error('JsBarcode library not loaded');
        showAlert('danger', 'Barcode library not loaded. Please refresh the page.');
        return;
    }
    
    try {
        // Clear previous barcode
        $('#barcodeImage').empty();
        
        // Create canvas element for barcode
        const canvas = document.createElement('canvas');
        $('#barcodeImage').append(canvas);
        
        console.log('Canvas created, generating barcode...');
        
        // Generate barcode using JsBarcode
        JsBarcode(canvas, barcodeNumber, {
            format: "CODE128",
            width: 2,
            height: 80,
            displayValue: true,
            fontSize: 14,
            margin: 10,
            background: "#ffffff",
            lineColor: "#000000",
            textAlign: "center",
            textPosition: "bottom",
            textMargin: 5
        });
        
        // Store canvas reference for download
        window.currentBarcodeCanvas = canvas;
        window.currentBarcodeNumber = barcodeNumber;
        
        console.log('Barcode generated successfully');
        
    } catch (error) {
        console.error('Error generating barcode:', error);
        showAlert('danger', 'Error generating barcode image. Please try again.');
    }
}

function downloadBarcode(barcodeNumber) {
    console.log('Downloading barcode:', barcodeNumber);
    
    try {
        const barcodeCanvas = window.currentBarcodeCanvas;
        if (!barcodeCanvas) {
            showAlert('danger', 'Barcode not found. Please try viewing the document again.');
            return;
        }
        
        const docData = window.currentDocumentData || {};
        
        // Initialize jsPDF with letter size
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF({
            orientation: 'portrait',
            unit: 'mm',
            format: 'letter' // US Letter size (8.5" x 11")
        });
        
        // Set font
        pdf.setFont('helvetica', 'bold');
        pdf.setFontSize(8); // Even smaller font
        
        let yPos = 8; // Start closer to top
        const leftMargin = 8; // Smaller margin for smaller paper
        const lineHeight = 4; // Reduced line height
        
        // Add document details
        if (docData.title) {
            pdf.text('Title: ' + docData.title, leftMargin, yPos);
            yPos += lineHeight;
        }
        
        pdf.setFont('helvetica', 'bold');
        if (docData.document_type) {
            pdf.text('Type: ' + docData.document_type, leftMargin, yPos);
            yPos += lineHeight;
        }
        
        if (docData.dt_created) {
            const createdDate = new Date(docData.dt_created).toLocaleString('en-US', { 
                year: 'numeric', 
                month: '2-digit', 
                day: '2-digit', 
                hour: '2-digit', 
                minute: '2-digit' 
            });
            pdf.text('Created: ' + createdDate, leftMargin, yPos);
            yPos += lineHeight;
        }
        
        if (docData.information) {
            pdf.setFont('helvetica', 'normal');
            pdf.setFontSize(7);
            // Truncate long remarks to fit
            const maxLength = 40;
            const remarks = docData.information.length > maxLength ? 
                docData.information.substring(0, maxLength) + '...' : docData.information;
            pdf.text('Remarks: ' + remarks, leftMargin, yPos);
            yPos += lineHeight;
        }
        
        yPos += 3; // Extra spacing before barcode
        
        // Add barcode image to PDF (scaled to fit 1/4 paper)
        const barcodeImgData = barcodeCanvas.toDataURL('image/png');
        const imgWidth = 45; // Even smaller width in mm
        const imgHeight = (barcodeCanvas.height * imgWidth) / barcodeCanvas.width;
        
        pdf.addImage(barcodeImgData, 'PNG', leftMargin, yPos, imgWidth, imgHeight);
        
        // Save PDF
        pdf.save(`barcode_${barcodeNumber}.pdf`);
        
        showAlert('success', 'Barcode PDF downloaded successfully!');
        
    } catch (error) {
        console.error('Error downloading barcode:', error);
        showAlert('danger', 'Error downloading barcode. Please try again.');
    }
}

function printBarcode(barcodeNumber) {
    console.log('Printing barcode:', barcodeNumber);
    
    try {
        const barcodeCanvas = window.currentBarcodeCanvas;
        if (!barcodeCanvas) {
            showAlert('danger', 'Barcode not found. Please try viewing the document again.');
            return;
        }
        
        const docData = window.currentDocumentData || {};
        
        // Create a canvas for letter size paper
        const finalCanvas = document.createElement('canvas');
        const ctx = finalCanvas.getContext('2d');
        
        // Set canvas dimensions for letter size (much bigger)
        const padding = 40;
        const lineHeight = 28;
        const headerHeight = 140;
        finalCanvas.width = 850;
        finalCanvas.height = barcodeCanvas.height * 0.85 + headerHeight + (padding * 2);
        
        // Fill white background
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, finalCanvas.width, finalCanvas.height);
        
        // Add document details (much bigger text)
        ctx.fillStyle = '#000000';
        ctx.font = 'bold 24px Arial';
        let yPos = padding;
        
        if (docData.title) {
            ctx.fillText('Title: ' + docData.title, padding, yPos);
            yPos += lineHeight;
        }
        
        if (docData.document_type) {
            ctx.fillText('Type: ' + docData.document_type, padding, yPos);
            yPos += lineHeight;
        }
        
        if (docData.dt_created) {
            const createdDate = new Date(docData.dt_created).toLocaleString('en-US', { 
                year: 'numeric', 
                month: '2-digit', 
                day: '2-digit', 
                hour: '2-digit', 
                minute: '2-digit' 
            });
            ctx.fillText('Created: ' + createdDate, padding, yPos);
            yPos += lineHeight;
        }
        
        if (docData.information) {
            ctx.font = '20px Arial';
            const maxLength = 80;
            const remarks = docData.information.length > maxLength ? 
                docData.information.substring(0, maxLength) + '...' : docData.information;
            ctx.fillText('Remarks: ' + remarks, padding, yPos);
            yPos += lineHeight;
        }
        
        yPos += 20;
        
        // Draw the barcode (much bigger)
        const barcodeWidth = 320;
        const barcodeHeight = (barcodeCanvas.height * barcodeWidth) / barcodeCanvas.width;
        ctx.drawImage(barcodeCanvas, padding, yPos, barcodeWidth, barcodeHeight);
        
        // Open print window
        const printWindow = window.open('', '_blank');
        printWindow.document.write('<html><head><title>Print Barcode</title>');
        printWindow.document.write('<style>@page { size: letter; margin: 0; } body { margin: 0; padding: 0; background: white; } img { display: block; max-width: 100%; height: auto; }</style>');
        printWindow.document.write('</head><body>');
        printWindow.document.write('<img src="' + finalCanvas.toDataURL('image/png') + '">');
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        
        // Wait for content to load before printing
        setTimeout(function() {
            printWindow.print();
        }, 500);
        
    } catch (error) {
        console.error('Error printing barcode:', error);
        showAlert('danger', 'Error printing barcode. Please try again.');
    }
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function showAlert(type, message) {
    let closeButtonHtml = '';
    if (type !== 'success') { // Only show close button for non-success messages;
    }

    const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i> ${message}
            ${closeButtonHtml}
        </div>
    `;
    
    $('.alert').remove();
    $('.container-fluid').prepend(alertHtml);
    
    // Auto-dismiss after 3 seconds for success messages
    if (type === 'success') {
        setTimeout(function() {
            $('.alert').fadeOut(500, function() {
                $(this).remove();
            });
        }, 3000);
    }
}

// ============= ARCHIVE DOCUMENT FUNCTIONALITY =============

// Show archive modal
function showArchiveModal(documentId, documentTitle) {
    $('#archiveDocumentId').val(documentId);
    $('#archiveDocumentTitle').text(documentTitle);
    $('#archiveModal').modal('show');
}

// Handle archive confirmation
$(document).ready(function() {
    $('#confirmArchiveBtn').click(function() {
        const documentId = $('#archiveDocumentId').val();
        
        if (!documentId) {
            showAlert('warning', 'Invalid document ID');
            return;
        }
        
        // Disable button and show loading state
        const $btn = $(this);
        const originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Archiving...');
        
        $.ajax({
            url: `<?= base_url('/documents/archive') ?>/${documentId}`,
            type: 'POST',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    $('#archiveModal').modal('hide');
                    $('#documentsTable').DataTable().ajax.reload();
                } else {
                    showAlert('danger', response.message);
                }
            },
            error: function(xhr) {
                let errorMsg = 'An error occurred while archiving the document';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                showAlert('danger', errorMsg);
            },
            complete: function() {
                // Re-enable button and restore original text
                $btn.prop('disabled', false).html(originalHtml);
            }
        });
    });
});

// ============= CREATE DOCUMENT MODAL FUNCTIONALITY =============

// Available offices for modal
const modalAvailableOffices = {
    <?php foreach ($departments as $index => $department): ?>
    <?= json_encode(strtolower(str_replace(' ', '_', $department['office_name']))) ?>: <?= json_encode($department['office_name']) ?><?= ($index < count($departments) - 1) ? ',' : '' ?>
    <?php endforeach; ?>
};

let modalOfficeCounter = 0;

// Add office step to modal
function modalAddOfficeStep() {
    modalOfficeCounter++;
    $('#modalNoOfficesMessage').hide();
    
    // Check if preset section is visible to determine if Remove button should be shown
    const showRemoveBtn = $('#modalPresetSection').is(':visible');
    
    const officeStep = `
        <div class="office-step mb-3" data-step="${modalOfficeCounter}">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0">Signatories ${modalOfficeCounter}</h6>
                        ${showRemoveBtn ? `
                        <button type="button" class="btn btn-sm btn-outline-danger remove-btn" onclick="modalRemoveOfficeStep(${modalOfficeCounter})">
                            <i class="fas fa-times"></i> Remove
                        </button>
                        ` : ''}
                    </div>
                    <select class="form-select modal-office-select" name="office_${modalOfficeCounter}" data-step="${modalOfficeCounter}" id="modal_office_select_${modalOfficeCounter}">
                        <option value="">Select Department</option>
                        ${Object.entries(modalAvailableOffices).map(([key, value]) => 
                            `<option value="${key}">${value}</option>`
                        ).join('')}
                    </select>
                </div>
            </div>
        </div>
    `;
    
    $('#modalOfficeWorkflowContainer').append(officeStep);
    
    // Initialize Select2 on the newly added dropdown
    $(`#modal_office_select_${modalOfficeCounter}`).select2({
        theme: 'bootstrap-5',
        placeholder: 'Select Department',
        allowClear: false,
        width: '100%',
        dropdownParent: $('#createDocumentModal')
    });
    
    modalUpdateStepNumbers();
}

// Remove office step from modal
function modalRemoveOfficeStep(stepNumber) {
    $(`.office-step[data-step="${stepNumber}"]`).remove();
    modalUpdateStepNumbers();
    
    if ($('.office-step').length === 0) {
        $('#modalNoOfficesMessage').show();
    }
}

// Update step numbers in modal
function modalUpdateStepNumbers() {
    $('.office-step').each(function(index) {
        $(this).find('h6').text(`Signatory ${index + 1}`);
    });
}

// Clear office workflow in modal
function modalClearOfficeWorkflow() {
    $('#modalOfficeWorkflowContainer .office-step').remove();
    $('#modalNoOfficesMessage').show();
    modalOfficeCounter = 0;
}

// Clear all workflow in modal
function modalClearAllWorkflow() {
    // Clear all office steps
    $('#modalOfficeWorkflowContainer .office-step').remove();
    $('#modalNoOfficesMessage').show();
    modalOfficeCounter = 0;
    
    // Clear preset selection
    $('#modal_presets_id').val('');
    $('#modal_preset_display').val('');
}

// Fetch and display preset name in modal
function modalFetchAndDisplayPreset(presetId) {
    if (!presetId) {
        $('#modal_preset_display').val('');
        return;
    }
    
    $.get(`<?= base_url('/api/presets') ?>/${presetId}`, function(response) {
        if (response.success && response.data) {
            $('#modal_preset_display').val(response.data.name || 'Preset');
        }
    }).fail(function() {
        $('#modal_preset_display').val('Preset (ID: ' + presetId + ')');
    });
}

// Toggle preset section visibility
function togglePresetSection() {
    const presetSection = $('#modalPresetSection');
    const clearAllBtn = $('#modalClearAllBtn');
    const addOfficeBtn = $('#modalAddOfficeBtn');
    const workflowInfoAlert = $('#workflowInfoAlert');
    const noOfficesText = $('#noOfficesText');
    
    if (presetSection.is(':visible')) {
        // Hide preset section
        presetSection.hide();
        
        // Hide Clear All and Add Office buttons
        clearAllBtn.hide();
        addOfficeBtn.hide();
        
        // Hide all Remove buttons
        $('.office-step .remove-btn').hide();
        
        // Hide workflow info alert
        workflowInfoAlert.hide();
        
        // Change message back to default
        noOfficesText.text('Select document type');
    } else {
        // Show preset section
        presetSection.show();
        
        // Show Clear All and Add Office buttons
        clearAllBtn.show();
        addOfficeBtn.show();
        
        // Show all Remove buttons
        $('.office-step .remove-btn').show();
        
        // Show workflow info alert
        workflowInfoAlert.show();
        
        // Change message to workflow instructions
        noOfficesText.text('No offices selected. Click "Add Office" to start building your lineup.');
    }
}

// Load preset workflow in modal
function modalLoadPresetWorkflow(presetId) {
    if (!presetId) {
        modalClearOfficeWorkflow();
        return;
    }
    
    $.ajax({
        url: `<?= base_url('/api/presets/') ?>${presetId}`,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                modalClearOfficeWorkflow();
                
                const preset = response.data;
                const workflow = preset.workflow;
                
                if (workflow && Array.isArray(workflow) && workflow.length > 0) {
                    workflow.forEach(function(step) {
                        modalAddOfficeStep();
                        // Convert department ID to office code format
                        const departmentId = step.department_id;
                        const officeName = step.department_name;
                        
                        // Find the matching office key from modalAvailableOffices
                        let officeKey = '';
                        for (const [key, value] of Object.entries(modalAvailableOffices)) {
                            if (value === officeName) {
                                officeKey = key;
                                break;
                            }
                        }
                        
                        if (officeKey) {
                            $(`.modal-office-select[data-step="${modalOfficeCounter}"]`).val(officeKey).trigger('change');
                        }
                    });
                } else {
                    console.log('No workflow found for preset');
                }
            } else {
                showAlert('danger', 'Failed to load preset workflow');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading preset workflow:', error);
            showAlert('danger', 'Failed to load preset workflow');
        }
    });
}

// Reset create document modal (called from "Create Another" button)
function resetCreateDocumentModal() {
    // First reset to original state
    resetCreateDocumentModalToOriginal();
    
    // Keep the modal open
    $('#createDocumentModal').modal('show');
}

// Reset modal to original create document form
function resetCreateDocumentModalToOriginal() {
    // Reset modal header
    $('#createDocumentModalLabel').html('Create Document');
    
    // Reset submit button text
    $('#modalSubmitBtn').html('<span class="spinner-border spinner-border-sm d-none" id="modalSubmitSpinner"></span><i class=""></i> Create Document');
    
    // Clear document ID (edit mode indicator)
    $('#createDocumentForm').removeData('document-id');
    
    // Restore original modal body with form
    const originalFormContent = `
        <form id="createDocumentForm" novalidate>
            <!-- Fixed Top Section (Desktop Only) -->
            <div id="modalFixedSection" style="padding: 1rem;">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="modal_title" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="modal_title" name="title" required>
                        <div class="invalid-feedback" id="modal_title-error"></div>
                    </div>

                    <div class="col-md-6 mb-3">
                    <div class="form-group">
                        <label for="modal_document_type" class="form-label">Document Type <span class="text-danger">*</span></label>
                        <select class="form-control" id="modal_document_type" name="document_type" required>
                            <option value="">Select Document Type</option>
                            <?php if (!empty($documentTypes)): ?>
                                <?php foreach ($documentTypes as $type): ?>
                                    <option value="<?= esc($type['name']) ?>" data-preset-id="<?= esc($type['preset_id'] ?? '') ?>"><?= esc($type['name']) ?></option>
                                <?php endforeach; ?>
                                <option value="Others">Others</option>
                            <?php else: ?>
                                <option value="Memorandum">Memorandum</option>
                                <option value="Letter">Letter</option>
                                <option value="Report">Report</option>
                                <option value="Contract">Contract</option>
                                <option value="Purchase Order">Purchase Order</option>
                                <option value="Invoice">Invoice</option>
                                <option value="Budget Document">Budget Document</option>
                                <option value="Policy Document">Policy Document</option>
                                <option value="Legal Document">Legal Document</option>
                                <option value="Resolution">Resolution</option>
                                <option value="Ordinance">Ordinance</option>
                                <option value="Certificate">Certificate</option>
                                <option value="Permit">Permit</option>
                                <option value="Application">Application</option>
                                <option value="Other">Other</option>
                            <?php endif; ?>
                        </select>
                        <div class="invalid-feedback" id="modal_document_type-error"></div>
                    </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md mb-3 ml-2 mr-2">
                        <label for="modal_information" class="form-label">Remarks (Optional)</label>
                        <textarea class="form-control" id="modal_information" name="information" rows="4" style="resize: none;"></textarea>
                        <div class="invalid-feedback" id="modal_information-error"></div>
                    </div>
                </div>

                <!-- Preset Selection (toggled by Others button) -->
                <div class="row" id="modalPresetSection" style="display: none;">
                    <div class="form-group col-md-6 mb-2">
                        <label for="modal_presets_id" class="form-label">Preset (Optional)</label>
                        <select class="form-control" id="modal_presets_id" name="presets_id">
                            <option value="">No Preset</option>
                            <?php if (isset($presets) && !empty($presets)): ?>
                                <?php foreach ($presets as $preset): ?>
                                    <option value="<?= $preset['id'] ?>"><?= esc($preset['name']) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <small class="text-muted">Select a preset to auto-populate offices</small>
                        <div class="invalid-feedback" id="modal_presets_id-error"></div>
                    </div>
                </div>
            </div>
            
            <!-- Scrollable Office Lineup Section (Desktop Only) -->
            <div id="modalScrollableSection" style="padding: 0 1rem 1rem 1rem;">
                <div class="ml-4 mb-4 mr-4 mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">
                            <i class="text-success"></i> Office Signatories
                        </h6>
                        <div class="ms-auto">
                            <button type="button" class="btn btn-outline-danger btn-sm me-2" id="modalClearAllBtn" style="display: none;">
                                Clear All
                            </button>
                            <button type="button" class="btn btn-outline-success btn-sm" id="modalAddOfficeBtn" style="display: none;">
                                Add Office
                            </button>
                        </div>
                    </div>
                    
                    <!-- Inline error for Office Lineup (shown when no offices are selected) -->
                    <div class="alert alert-danger d-none" id="modalOfficeError" role="alert"></div>
                    
                    <div id="modalOfficeWorkflowContainer">
                        <!-- Office workflow steps will be dynamically added here -->
                        <div class="text-center text-muted py-3" id="modalNoOfficesMessage">
                            <p class="mt-2 mb-0" id="noOfficesText">Select document type</p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    `;
    
    $('#createDocumentModal .modal-body').html(originalFormContent);
    
    // Show footer buttons again
    $('#createDocumentModal .modal-footer').show();
    
    // Reset form
    $('#createDocumentForm')[0].reset();
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').text('');
    $('#modalOfficeError').addClass('d-none').text('');
    
    // Clear office workflow
    modalClearOfficeWorkflow();
    
    // Hide preset section if shown
    $('#modalPresetSection').hide();
    $('#modal_presets_id').val('');
    
    // Show no offices message
    $('#modalNoOfficesMessage').show();
    $('#noOfficesText').text('Select document type');
}

// Generate barcode image for modal
function modalGenerateBarcodeImage(barcodeNumber) {
    console.log('Generating barcode image for modal:', barcodeNumber);
    
    if (typeof JsBarcode === 'undefined') {
        console.error('JsBarcode library not loaded');
        showAlert('danger', 'Barcode library not loaded. Please refresh the page.');
        return;
    }
    
    try {
        $('#modalBarcodeImage').empty();
        const canvas = document.createElement('canvas');
        $('#modalBarcodeImage').append(canvas);
        
        JsBarcode(canvas, barcodeNumber, {
            format: "CODE128",
            width: 2,
            height: 80,
            displayValue: true,
            fontSize: 14,
            margin: 10,
            background: "#ffffff",
            lineColor: "#000000",
            textAlign: "center",
            textPosition: "bottom",
            textMargin: 5
        });
        
        window.modalCurrentBarcodeCanvas = canvas;
        window.modalCurrentBarcodeNumber = barcodeNumber;
        
        console.log('Barcode generated successfully for modal');
        
    } catch (error) {
        console.error('Error generating barcode:', error);
        showAlert('danger', 'Error generating barcode image. Please try again.');
    }
}

// Download barcode from modal
function modalDownloadBarcode() {
    console.log('Downloading barcode from modal:', window.modalCurrentBarcodeNumber);
    
    try {
        const barcodeCanvas = window.modalCurrentBarcodeCanvas;
        if (!barcodeCanvas) {
            showAlert('danger', 'Barcode not found. Please try again.');
            return;
        }
        
        const docData = window.modalCurrentDocumentData || {};
        
        // Initialize jsPDF with letter size
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF({
            orientation: 'portrait',
            unit: 'mm',
            format: 'letter' // US Letter size (8.5" x 11")
        });
        
        // Set font
        pdf.setFont('helvetica', 'bold');
        pdf.setFontSize(8); // Even smaller font
        
        let yPos = 8; // Start closer to top
        const leftMargin = 8; // Smaller margin for smaller paper
        const lineHeight = 4; // Reduced line height
        
        // Add document details
        if (docData.title) {
            pdf.text('Title: ' + docData.title, leftMargin, yPos);
            yPos += lineHeight;
        }
        
        pdf.setFont('helvetica', 'bold');
        if (docData.document_type) {
            pdf.text('Type: ' + docData.document_type, leftMargin, yPos);
            yPos += lineHeight;
        }
        
        if (docData.dt_created) {
            const createdDate = new Date(docData.dt_created).toLocaleString('en-US', { 
                year: 'numeric', 
                month: '2-digit', 
                day: '2-digit', 
                hour: '2-digit', 
                minute: '2-digit' 
            });
            pdf.text('Created: ' + createdDate, leftMargin, yPos);
            yPos += lineHeight;
        }
        
        if (docData.information) {
            pdf.setFont('helvetica', 'normal');
            pdf.setFontSize(7);
            // Truncate long remarks to fit
            const maxLength = 40;
            const remarks = docData.information.length > maxLength ? 
                docData.information.substring(0, maxLength) + '...' : docData.information;
            pdf.text('Remarks: ' + remarks, leftMargin, yPos);
            yPos += lineHeight;
        }
        
        yPos += 3; // Extra spacing before barcode
        
        // Add barcode image to PDF (scaled to fit 1/4 paper)
        const barcodeImgData = barcodeCanvas.toDataURL('image/png');
        const imgWidth = 45; // Even smaller width in mm
        const imgHeight = (barcodeCanvas.height * imgWidth) / barcodeCanvas.width;
        
        pdf.addImage(barcodeImgData, 'PNG', leftMargin, yPos, imgWidth, imgHeight);
        
        // Save PDF
        pdf.save(`barcode_${window.modalCurrentBarcodeNumber}.pdf`);
        
        showAlert('success', 'Barcode PDF downloaded successfully!');
        
    } catch (error) {
        console.error('Error downloading barcode:', error);
        showAlert('danger', 'Error downloading barcode. Please try again.');
    }
}

// Print barcode from modal
function modalPrintBarcode() {
    try {
        const barcodeCanvas = window.modalCurrentBarcodeCanvas;
        if (!barcodeCanvas) {
            showAlert('danger', 'Barcode not found. Please try again.');
            return;
        }
        
        const docData = window.modalCurrentDocumentData || {};
        
        // Create a smaller canvas for 1/4 paper size
        const finalCanvas = document.createElement('canvas');
        const ctx = finalCanvas.getContext('2d');
        
        // Set smaller canvas dimensions (1/4 A4 in pixels at 96 DPI)
        const padding = 20;
        const lineHeight = 15;
        const headerHeight = 70;
        finalCanvas.width = 400; // Smaller width for 1/4 paper
        finalCanvas.height = barcodeCanvas.height * 0.5 + headerHeight + (padding * 2);
        
        // Fill white background
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, finalCanvas.width, finalCanvas.height);
        
        // Add document details with smaller font
        ctx.fillStyle = '#000000';
        ctx.font = 'bold 12px Arial';
        let yPos = padding;
        
        if (docData.title) {
            ctx.fillText('Title: ' + docData.title, padding, yPos);
            yPos += lineHeight;
        }
        
        if (docData.document_type) {
            ctx.fillText('Type: ' + docData.document_type, padding, yPos);
            yPos += lineHeight;
        }
        
        if (docData.dt_created) {
            const createdDate = new Date(docData.dt_created).toLocaleString('en-US', { 
                year: 'numeric', 
                month: '2-digit', 
                day: '2-digit', 
                hour: '2-digit', 
                minute: '2-digit' 
            });
            ctx.fillText('Created: ' + createdDate, padding, yPos);
            yPos += lineHeight;
        }
        
        if (docData.information) {
            ctx.font = '10px Arial';
            // Truncate long remarks
            const maxLength = 50;
            const remarks = docData.information.length > maxLength ? 
                docData.information.substring(0, maxLength) + '...' : docData.information;
            ctx.fillText('Remarks: ' + remarks, padding, yPos);
            yPos += lineHeight;
        }
        
        yPos += 8; // Extra spacing before barcode
        
        // Draw the barcode smaller
        const barcodeWidth = 170; // Smaller barcode width
        const barcodeHeight = (barcodeCanvas.height * barcodeWidth) / barcodeCanvas.width;
        ctx.drawImage(barcodeCanvas, padding, yPos, barcodeWidth, barcodeHeight);
        
        // Open print window with smaller barcode
        const printWindow = window.open('', '_blank');
        printWindow.document.write('<html><head><title>Print Barcode</title>');
        printWindow.document.write('<style>@page { size: 105mm 148.5mm; margin: 0; } body { margin: 0; padding: 0; } img { width: 105mm; height: auto; }</style>');
        printWindow.document.write('</head><body>');
        printWindow.document.write('<img src="' + finalCanvas.toDataURL('image/png') + '">');
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        
        // Wait for content to load before printing
        setTimeout(function() {
            printWindow.print();
        }, 500);
        
    } catch (error) {
        console.error('Error printing barcode:', error);
        showAlert('danger', 'Error printing barcode. Please try again.');
    }
}

// Generate barcode in create modal after document creation
function generateBarcodeInCreateModal(barcodeNumber) {
    console.log('Generating barcode in create modal:', barcodeNumber);
    
    if (typeof JsBarcode === 'undefined') {
        console.error('JsBarcode library not loaded');
        showAlert('danger', 'Barcode library not loaded. Please refresh the page.');
        return;
    }
    
    try {
        $('#modalBarcodeImageCreated').empty();
        const canvas = document.createElement('canvas');
        $('#modalBarcodeImageCreated').append(canvas);
        
        JsBarcode(canvas, barcodeNumber, {
            format: "CODE128",
            width: 2,
            height: 80,
            displayValue: true,
            fontSize: 14,
            margin: 10,
            background: "#ffffff",
            lineColor: "#000000",
            textAlign: "center",
            textPosition: "bottom",
            textMargin: 5
        });
        
        window.createModalBarcodeCanvas = canvas;
        window.createModalBarcodeNumber = barcodeNumber;
        
        console.log('Barcode generated successfully in create modal');
        
    } catch (error) {
        console.error('Error generating barcode:', error);
        showAlert('danger', 'Error generating barcode image. Please try again.');
    }
}

// Download barcode from create modal
function downloadBarcodeFromCreate(barcodeNumber) {
    console.log('Downloading barcode from create modal:', barcodeNumber);
    
    try {
        const barcodeCanvas = window.createModalBarcodeCanvas;
        if (!barcodeCanvas) {
            showAlert('danger', 'Barcode not found. Please try again.');
            return;
        }
        
        const docData = window.createModalDocumentData || {};
        
        // Initialize jsPDF with letter size
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF({
            orientation: 'portrait',
            unit: 'mm',
            format: 'letter' // US Letter size (8.5" x 11")
        });
        
        // Set font
        pdf.setFont('helvetica', 'bold');
        pdf.setFontSize(8); // Even smaller font
        
        let yPos = 8; // Start closer to top
        const leftMargin = 8; // Smaller margin for smaller paper
        const lineHeight = 4; // Reduced line height
        
        // Add document details
        if (docData.title) {
            pdf.text('Title: ' + docData.title, leftMargin, yPos);
            yPos += lineHeight;
        }
        
        pdf.setFont('helvetica', 'bold');
        if (docData.document_type) {
            pdf.text('Type: ' + docData.document_type, leftMargin, yPos);
            yPos += lineHeight;
        }
        
        if (docData.dt_created) {
            const createdDate = new Date(docData.dt_created).toLocaleString('en-US', { 
                year: 'numeric', 
                month: '2-digit', 
                day: '2-digit', 
                hour: '2-digit', 
                minute: '2-digit' 
            });
            pdf.text('Created: ' + createdDate, leftMargin, yPos);
            yPos += lineHeight;
        }
        
        if (docData.information) {
            pdf.setFont('helvetica', 'normal');
            pdf.setFontSize(7);
            // Truncate long remarks to fit
            const maxLength = 40;
            const remarks = docData.information.length > maxLength ? 
                docData.information.substring(0, maxLength) + '...' : docData.information;
            pdf.text('Remarks: ' + remarks, leftMargin, yPos);
            yPos += lineHeight;
        }
        
        yPos += 3; // Extra spacing before barcode
        
        // Add barcode image to PDF (scaled to fit 1/4 paper)
        const barcodeImgData = barcodeCanvas.toDataURL('image/png');
        const imgWidth = 45; // Even smaller width in mm
        const imgHeight = (barcodeCanvas.height * imgWidth) / barcodeCanvas.width;
        
        pdf.addImage(barcodeImgData, 'PNG', leftMargin, yPos, imgWidth, imgHeight);
        
        // Save PDF
        pdf.save(`barcode_${barcodeNumber}.pdf`);
        
        showAlert('success', 'Barcode PDF downloaded successfully!');
        
    } catch (error) {
        console.error('Error downloading barcode:', error);
        showAlert('danger', 'Error downloading barcode. Please try again.');
    }
}

// Print barcode from create modal
function printBarcodeFromCreate(barcodeNumber) {
    try {
        const barcodeCanvas = window.createModalBarcodeCanvas;
        if (!barcodeCanvas) {
            showAlert('danger', 'Barcode not found. Please try again.');
            return;
        }
        
        const docData = window.createModalDocumentData || {};
        
        // Create a canvas for letter size paper
        const finalCanvas = document.createElement('canvas');
        const ctx = finalCanvas.getContext('2d');
        
        // Set canvas dimensions for letter size (much bigger)
        const padding = 40;
        const lineHeight = 28;
        const headerHeight = 140;
        finalCanvas.width = 850;
        finalCanvas.height = barcodeCanvas.height * 0.85 + headerHeight + (padding * 2);
        
        // Fill white background
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, finalCanvas.width, finalCanvas.height);
        
        // Add document details (much bigger text)
        ctx.fillStyle = '#000000';
        ctx.font = 'bold 24px Arial';
        let yPos = padding;
        
        if (docData.title) {
            ctx.fillText('Title: ' + docData.title, padding, yPos);
            yPos += lineHeight;
        }
        
        if (docData.document_type) {
            ctx.fillText('Type: ' + docData.document_type, padding, yPos);
            yPos += lineHeight;
        }
        
        if (docData.dt_created) {
            const createdDate = new Date(docData.dt_created).toLocaleString('en-US', { 
                year: 'numeric', 
                month: '2-digit', 
                day: '2-digit', 
                hour: '2-digit', 
                minute: '2-digit' 
            });
            ctx.fillText('Created: ' + createdDate, padding, yPos);
            yPos += lineHeight;
        }
        
        if (docData.information) {
            ctx.font = '20px Arial';
            const maxLength = 80;
            const remarks = docData.information.length > maxLength ? 
                docData.information.substring(0, maxLength) + '...' : docData.information;
            ctx.fillText('Remarks: ' + remarks, padding, yPos);
            yPos += lineHeight;
        }
        
        yPos += 20;
        
        // Draw the barcode (much bigger)
        const barcodeWidth = 320;
        const barcodeHeight = (barcodeCanvas.height * barcodeWidth) / barcodeCanvas.width;
        ctx.drawImage(barcodeCanvas, padding, yPos, barcodeWidth, barcodeHeight);
        
        // Open print window
        const printWindow = window.open('', '_blank');
        printWindow.document.write('<html><head><title>Print Barcode</title>');
        printWindow.document.write('<style>@page { size: letter; margin: 0; } * { margin: 0; padding: 0; box-sizing: border-box; } body { margin: 0; padding: 0; background: white; position: relative; } img { display: block; position: absolute; top: 0; left: 0; max-width: 100%; height: auto; }</style>');
        printWindow.document.write('</head><body>');
        printWindow.document.write('<img src="' + finalCanvas.toDataURL('image/png') + '">');
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        
        // Wait for content to load before printing
        setTimeout(function() {
            printWindow.print();
        }, 500);
        
    } catch (error) {
        console.error('Error printing barcode:', error);
        showAlert('danger', 'Error printing barcode. Please try again.');
    }
}

// View full document after creation - redirect to document status page
function viewFullDocumentAfterCreate(barcodeNumber) {
    // Construct the document status URL
    const statusPageUrl = `<?= base_url('/document-status/barcode/') ?>${encodeURIComponent(barcodeNumber)}`;
    
    // Redirect to the document status page
    window.location.href = statusPageUrl;
}

// Modal event handlers
$(document).ready(function() {
    // Add office button click for modal (using event delegation)
    $(document).on('click', '#modalAddOfficeBtn', function() {
        modalAddOfficeStep();
    });
    
    // Clear all button click for modal (using event delegation)
    $(document).on('click', '#modalClearAllBtn', function() {
        modalClearAllWorkflow();
    });
    
    // Preset change handler for modal (using event delegation)
    $(document).on('change', '#modal_presets_id', function() {
        const presetId = $(this).val();
        if (presetId) {
            modalLoadPresetWorkflow(presetId);
        } else {
            modalClearOfficeWorkflow();
        }
    });
    
    // Document type change handler for modal - auto-load preset if assigned (using event delegation)
    $(document).on('change', '#modal_document_type', function() {
        const selectedOption = $(this).find('option:selected');
        const presetId = selectedOption.data('preset-id');
        const documentType = $(this).val();
        
        // If "Others" is selected, automatically show the Others section
        if (documentType === 'Others' || documentType === 'Other') {
            // Show the preset section if it's not already visible
            if (!$('#modalPresetSection').is(':visible')) {
                togglePresetSection();
            }
        } else {
            // If any other document type is selected, close the Others section if it's open
            if ($('#modalPresetSection').is(':visible')) {
                togglePresetSection();
            }
        }
        
        if (presetId) {
            // Auto-select the preset
            $('#modal_presets_id').val(presetId);
            // Fetch and display preset name
            modalFetchAndDisplayPreset(presetId);
            // Load the preset workflow
            modalLoadPresetWorkflow(presetId);
        } else {
            // Clear preset selection if no default preset
            $('#modal_presets_id').val('');
            $('#modal_preset_display').val('');
            modalClearOfficeWorkflow();
        }
    });
    
    // Download barcode button click for modal
    $('#modalDownloadBarcodeBtn').click(function() {
        modalDownloadBarcode();
    });
    
    // Print barcode button click for modal
    $('#modalPrintBarcodeBtn').click(function() {
        modalPrintBarcode();
    });
    
    // Clear form when modal is closed (Cancel button or X button)
    $('#createDocumentModal').on('hidden.bs.modal', function() {
        // Reset modal to original state
        resetCreateDocumentModalToOriginal();
    });
    
    // Form submission for modal
    $('#modalSubmitBtn').click(function() {
    const submitBtn = $(this);
    const spinner = $('#modalSubmitSpinner');
    
    // Show loading state
    submitBtn.prop('disabled', true);
    spinner.removeClass('d-none');
    
    // Clear previous errors
    $('.is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').text('');
    // Clear inline office error
    $('#modalOfficeError').addClass('d-none').text('');
    
    // Custom validation for required fields
    let isValid = true;
    
    // Validate title
    const title = $('#modal_title').val().trim();
    if (!title) {
        $('#modal_title').addClass('is-invalid');
        $('#modal_title-error').text('Title is required');
        isValid = false;
    }
    
    // Validate document type
    const documentType = $('#modal_document_type').val();
    if (!documentType) {
        $('#modal_document_type').addClass('is-invalid');
        $('#modal_document_type-error').text('Document type is required');
        isValid = false;
    }
    
    // If validation fails, stop submission
    if (!isValid) {
        submitBtn.prop('disabled', false);
        spinner.addClass('d-none');
        return;
    }
    
    // Collect office workflow data
    const officeWorkflow = [];
    $('.modal-office-select').each(function() {
        const value = $(this).val();
        if (value) {
            officeWorkflow.push(value);
        }
    });
    
    // Client-side guard: require at least one office in lineup
    if (officeWorkflow.length === 0) {
        const msg = 'Please add Signatories';
        $('#modalOfficeError').text(msg).removeClass('d-none');
        // Scroll the error into view
        document.getElementById('modalOfficeError').scrollIntoView({ behavior: 'smooth', block: 'center' });
        submitBtn.prop('disabled', false);
        spinner.addClass('d-none');
        return;
    }
    
    // Get information from the information field
    const information = $('#modal_information').val() || '';
    
    // Check if we're in edit mode
    const documentId = $('#createDocumentForm').data('document-id');
    const isEditMode = documentId ? true : false;
    
    // Prepare form data
    const formData = {
        title: $('#modal_title').val(),
        document_type: $('#modal_document_type').val(),
        presets_id: $('#modal_presets_id').val() || '',
        information: information,
        office_workflow: JSON.stringify(officeWorkflow)
    };
    
    // If manual offices are selected, clear preset_id to ensure manual workflow is used
    if (officeWorkflow.length > 0) {
        formData.presets_id = '';
    }
    
    console.log('Submitting form data:', formData);
    console.log('Edit mode:', isEditMode);
    
    // Determine URL based on mode
    const url = isEditMode ? `<?= base_url('/documents/update') ?>/${documentId}` : '<?= base_url('/documents/store') ?>';
    
    // Submit form via AJAX
    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            console.log('Response received:', response);
            
            submitBtn.prop('disabled', false);
            spinner.addClass('d-none');
            
            if (response.success) {
                if (isEditMode) {
                    // Edit mode - close modal and reload table
                    showAlert('success', 'Document updated successfully!');
                    $('#createDocumentModal').modal('hide');
                    $('#documentsTable').DataTable().ajax.reload();
                } else {
                    // Create mode - Transform the create modal into barcode display
                    const doc = response.data.document;
                    
                    // Update modal header
                    $('#createDocumentModalLabel').html('Document Created Successfully');
                    
                    // Replace modal body with barcode display
                    const barcodeContent = `
                        <div class="text-center p-4">
                            <div class="barcode-display bg-white border rounded p-4 mb-3">
                                <h6 class="mb-3">Generated Barcode</h6>
                                <div id="modalBarcodeImageCreated" class="mb-3"></div>
                                <div class="barcode-number fw-bold mb-3" id="modalBarcodeNumberCreated">${doc.barcode_number}</div>
                                <div class="d-flex justify-content-center gap-2">
                                    <button type="button" class="btn btn-success" onclick="downloadBarcodeFromCreate('${doc.barcode_number}')">
                                        Download Barcode
                                    </button>
                                    <button type="button" class="btn btn-outline-primary ml-2" onclick="printBarcodeFromCreate('${doc.barcode_number}')">
                                        Print
                                    </button>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-center gap-2 mt-3">
                                <button type="button" class="btn btn-primary" onclick="viewFullDocumentAfterCreate('${doc.barcode_number}')">
                                    View Full Document
                                </button>
                                <button type="button" class="btn btn-outline-secondary ml-2" onclick="resetCreateDocumentModal();">
                                    Create Another
                                </button>
                            </div>
                        </div>
                    `;
                    
                    $('#createDocumentModal .modal-body').html(barcodeContent);
                    
                    // Hide the footer buttons
                    $('#createDocumentModal .modal-footer').hide();
                    
                    // Store document metadata for barcode generation
                    window.createModalDocumentData = {
                        barcode_number: doc.barcode_number,
                        title: doc.title,
                        document_type: doc.document_type,
                        dt_created: doc.dt_created,
                        information: doc.information || ''
                    };
                    
                    // Generate barcode
                    generateBarcodeInCreateModal(doc.barcode_number);
                    
                    // Show success message
                    showAlert('success', 'Document created successfully!');
                }
            } else {
                // If server returns specific office lineup message, show inside modal
                const serverMsg = response.message || 'Document creation failed';
                if (serverMsg && serverMsg.indexOf('Please add at least one office to the Office Lineup') !== -1) {
                    $('#modalOfficeError').text(serverMsg).removeClass('d-none');
                    document.getElementById('modalOfficeError').scrollIntoView({ behavior: 'smooth', block: 'center' });
                } else {
                    showAlert('danger', serverMsg);
                }
                
                // Show validation errors if any
                if (response.errors) {
                    Object.keys(response.errors).forEach(function(field) {
                        const modalField = 'modal_' + field;
                        $('#' + modalField).addClass('is-invalid');
                        $('#' + modalField + '-error').text(response.errors[field]);
                    });
                }
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX error:', error);
            console.error('Response:', xhr.responseText);
            
            submitBtn.prop('disabled', false);
            spinner.addClass('d-none');
            
            showAlert('danger', 'An error occurred. Please try again.');
        }
    });
});
    
    // ============================================
    // PRESET MANAGEMENT FUNCTIONALITY
    // ============================================
    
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
                    <button type="button" class="btn btn-outline-danger remove-workflow-step">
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
        
        submitBtn.prop('disabled', true);
        spinner.removeClass('d-none');
        
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');
        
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
                submitBtn.prop('disabled', false);
                spinner.addClass('d-none');
            }
        });
    });
    
    // Edit Presets functionality
    let editWorkflowStepCount = 1;
    let singleEditWorkflowStepCount = 1;
    
    $('#editPresetsModal').on('show.bs.modal', function() {
        loadPresets();
    });
    
    function loadPresets() {
        $.ajax({
            url: '<?= base_url('/api/presets') ?>',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    populatePresetSelect(response.data);
                    populatePresetsTable(response.data);
                }
            }
        });
    }
    
    function populatePresetSelect(presets) {
        const select = $('#presetSelect');
        select.empty().append('<option value="">Choose a preset...</option>');
        presets.forEach(preset => {
            select.append(`<option value="${preset.id}">${preset.name}</option>`);
        });
    }
    
    function populatePresetsTable(presets) {
        const tbody = $('#presetsTableBody');
        tbody.empty();
        presets.forEach(preset => {
            tbody.append(`
                <tr>
                    <td>${preset.name}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" onclick="editPreset(${preset.id})">Edit</button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deletePreset(${preset.id}, '${preset.name}')">Delete</button>
                    </td>
                </tr>
            `);
        });
    }
    
    $('#presetSelect').change(function() {
        const presetId = $(this).val();
        if (presetId) {
            loadPresetForEdit(presetId);
        } else {
            $('#presetEditForm').hide();
            $('#savePresetChanges').hide();
        }
    });
    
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
                }
            }
        });
    }
    
    function populateEditForm(preset) {
        $('#editPresetId').val(preset.id);
        $('#editPresetName').val(preset.name);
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
                            <option value="<?= esc($dept['id']) ?>">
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
        if (departmentId) {
            workflowContainer.find(`.edit-workflow-department[data-step="${stepNumber}"]`).val(departmentId);
        }
        editWorkflowStepCount++;
        updateEditWorkflowRemoveButtons();
    }
    
    $('#addEditWorkflowStep').click(function() {
        addEditWorkflowStep();
    });
    
    $('#clearEditWorkflow').click(function() {
        $('#editDepartmentWorkflow').html('');
        editWorkflowStepCount = 1;
        addEditWorkflowStep();
    });
    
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
    
    $(document).on('click', '.remove-edit-workflow-step', function() {
        $(this).closest('.workflow-step').remove();
        updateEditWorkflowRemoveButtons();
    });
    
    $('#savePresetChanges').click(function() {
        const formData = {
            preset_id: $('#editPresetId').val(),
            preset_name: $('#editPresetName').val(),
            workflow_departments: []
        };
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
                    loadPresets();
                    $('#presetSelect').val('');
                    $('#presetEditForm').hide();
                    $('#savePresetChanges').hide();
                } else {
                    showAlert('danger', response.message);
                }
            },
            complete: function() {
                $('#savePresetSpinner').addClass('d-none');
                $('#savePresetChanges').prop('disabled', false);
            }
        });
    });
    
    window.editPreset = function(presetId) {
        loadSinglePresetForEdit(presetId);
        $('#editSinglePresetModal').modal('show');
    };
    
    function loadSinglePresetForEdit(presetId) {
        $.ajax({
            url: `<?= base_url('/api/presets/') ?>${presetId}`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    populateSingleEditForm(response.data);
                }
            }
        });
    }
    
    function populateSingleEditForm(preset) {
        $('#singleEditPresetId').val(preset.id);
        $('#singleEditPresetName').val(preset.name);
        $('#editingPresetName').text(preset.name);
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
                            <option value="<?= esc($dept['id']) ?>">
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
        if (departmentId) {
            workflowContainer.find(`.single-edit-workflow-department[data-step="${stepNumber}"]`).val(departmentId);
        }
        singleEditWorkflowStepCount++;
        updateSingleEditWorkflowRemoveButtons();
    }
    
    $('#addSingleEditWorkflowStep').click(function() {
        addSingleEditWorkflowStep();
    });
    
    $('#clearSingleEditWorkflow').click(function() {
        $('#singleEditDepartmentWorkflow').html('');
        singleEditWorkflowStepCount = 1;
        addSingleEditWorkflowStep();
    });
    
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
    
    $(document).on('click', '.remove-single-edit-workflow-step', function() {
        $(this).closest('.workflow-step').remove();
        updateSingleEditWorkflowRemoveButtons();
    });
    
    $('#saveSinglePresetChanges').click(function() {
        const formData = {
            preset_id: $('#singleEditPresetId').val(),
            preset_name: $('#singleEditPresetName').val(),
            workflow_departments: []
        };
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
                    loadPresets();
                } else {
                    showAlert('danger', response.message);
                }
            },
            complete: function() {
                $('#saveSinglePresetSpinner').addClass('d-none');
                $('#saveSinglePresetChanges').prop('disabled', false);
            }
        });
    });
    
    window.deletePreset = function(presetId, presetName) {
        // Set the preset name and id in the modal
        $('#deletePresetName').text(presetName);
        $('#deletePresetId').val(presetId);
        
        // Show the modal
        $('#deletePresetModal').modal('show');
    };
    
    // Handle the actual delete when user confirms
    $('#confirmDeletePreset').on('click', function() {
        const presetId = $('#deletePresetId').val();
        
        $.ajax({
            url: '<?= base_url('/departments/delete-preset') ?>',
            type: 'POST',
            data: { preset_id: presetId },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    loadPresets();
                    $('#deletePresetModal').modal('hide');
                } else {
                    showAlert('danger', response.message);
                }
            }
        });
    });
    
    // Document Types Management
    $('#manageDocumentTypesModal').on('show.bs.modal', function() {
        loadDocumentTypes();
    });
    
    function loadDocumentTypes() {
        $.ajax({
            url: '<?= base_url('/api/document-types') ?>',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    populateDocumentTypesTable(response.data);
                }
            }
        });
    }
    
    function populateDocumentTypesTable(documentTypes) {
        const tbody = $('#documentTypesTableBody');
        tbody.empty();
        if (documentTypes.length === 0) {
            tbody.html(`
                <tr>
                    <td colspan="2" class="text-center text-muted">
                        <i class="fas fa-info-circle"></i> No document types found. Add one above.
                    </td>
                </tr>
            `);
            return;
        }
        documentTypes.forEach(type => {
            const presetInfo = type.preset_name ? `<br><small class="text-muted"><i class="fas fa-route"></i> Default: ${type.preset_name}</small>` : '';
            tbody.append(`
                <tr>
                    <td>${type.name}${presetInfo}</td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-primary" onclick='editDocumentType(${type.id}, "${type.name.replace(/"/g, '&quot;')}", ${type.preset_id || 'null'})'>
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
    
    $('#addDocumentTypeForm').submit(function(e) {
        e.preventDefault();
        const documentType = $('#newDocumentType').val().trim();
        const presetId = $('#newDocumentTypePreset').val();
        if (!documentType) {
            $('#newDocumentType-error').text('Please enter a document type name');
            return;
        }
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
                    $('#newDocumentType-error').text(response.message);
                }
            }
        });
    });
    
    window.editDocumentType = function(id, name, presetId) {
        $('#editDocumentTypeId').val(id);
        $('#editDocumentTypeName').val(name);
        $('#editDocumentTypePreset').val(presetId || '');
        $('#editDocumentTypeModal').modal('show');
    };
    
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
            complete: function() {
                $('#editDocumentTypeSpinner').addClass('d-none');
            }
        });
    });
    
    window.deleteDocumentType = function(id, name) {
        // Set the document type name and id in the modal
        $('#deleteDocumentTypeName').text(name);
        $('#deleteDocumentTypeId').val(id);
        
        // Show the modal
        $('#deleteDocumentTypeModal').modal('show');
    };
    
    // Handle the actual delete when user confirms
    $('#confirmDeleteDocumentType').on('click', function() {
        const id = $('#deleteDocumentTypeId').val();
        
        $.ajax({
            url: '<?= base_url('/api/document-types/delete') ?>',
            type: 'POST',
            data: { id: id },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    loadDocumentTypes();
                    $('#deleteDocumentTypeModal').modal('hide');
                } else {
                    showAlert('danger', response.message);
                }
            }
        });
    });
});
</script>

<!-- All CSS moved to consolidated.css - DOCUMENT TRACKING PAGE STYLES section -->

<?= $this->endSection() ?>
