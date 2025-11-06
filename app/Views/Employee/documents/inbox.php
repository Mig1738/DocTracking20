<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- All CSS moved to consolidated.css - MOBILE CARD VIEW STYLES section -->

<div class="container-fluid">
    <!-- Inbox Stats Cards -->
<!--    Summary Cards -->
    <div class="row mb-2">
        <!-- Total Documents Card -->
        <div class="col-xl-3 col-md-6 mb-2">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Documents</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalCount">0</div>
                        </div>
                        <div class="col-sm-1 mr-3">
                            <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Card -->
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

        <!-- Forwarded Card -->
        <div class="col-xl-3 col-md-6 mb-2">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Forwarded</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="forwardedCount">0</div>
                        </div>
                        <div class="col-sm-1 mr-3">
                            <i class="fas fa-share fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rejected Card -->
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
                        <button type="button" class="btn btn-success mt-2 text-nowrap mt-md-0" onclick="window.location.href='<?= base_url('/employee/scan') ?>'" style="color: white;">
                            Scan Document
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
                            <option value="forwarded">Forwarded</option>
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
                        <table class="table table-hover" id="inboxTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th class="text-center">
                                        Date Forwarded 
                                        <i class="fas fa-sort-down ml-1" style="cursor: pointer; color: #4e73df;" id="inboxDateFilterIcon" title="Sort by Date"></i>
                                    </th>
                                    <th class="text-center">
                                        Title 
                                        <i class="fas fa-sort-up ml-1" style="cursor: pointer; color: #4e73df;" id="inboxTitleFilterIcon" title="Sort by Title"></i>
                                    </th>
                                    <th class="text-center">
                                        Reference No. 
                                        <i class="fas fa-sort-up ml-1" style="cursor: pointer; color: #4e73df;" id="inboxRefFilterIcon" title="Sort by Reference No."></i>
                                    </th>
                                    <th class="text-center">
                                        Type 
                                        <i class="fas fa-sort-up ml-1" style="cursor: pointer; color: #4e73df;" id="inboxTypeFilterIcon" title="Sort by Type"></i>
                                    </th>
                                    <th class="text-center">
                                        Status 
                                        <i class="fas fa-sort-up ml-1" style="cursor: pointer; color: #4e73df;" id="inboxStatusFilterIcon" title="Sort by Status"></i>
                                    </th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="inboxTableBody">
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Mobile Card View -->
                    <div class="mobile-card-view" id="mobileInboxView" style="display: none;">
                        <!-- Cards will be dynamically generated -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- No Documents Message -->
<div id="noDocumentsMessage" class="text-center py-5" style="display: none;">
    <i class="fas fa-inbox fa-3x text-gray-300 mb-3"></i>
    <h4 class="text-gray-500">No Documents Forwarded</h4>
    <p class="text-gray-400">No documents have been forwarded to your department yet.</p>
</div>
</div>

<!-- Document Details Modal -->
<div class="modal fade" id="documentModal" tabindex="-1" role="dialog" aria-labelledby="documentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary">
                <h5 class="modal-title f-color-white" id="documentModalLabel">Information</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="documentModalBody">
                <!-- Document details will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    Confirm Document Deletion
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <h5>Are you sure you want to delete this document?</h5>
                    <p class="text-muted">This action cannot be undone. The document will be permanently removed from the system.</p>
                    <div class="alert alert-warning">
                        <strong>Warning:</strong> This will delete the document and all its associated data.
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Cancel
                </button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    Delete Document
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="successModalLabel">
                    <i class="fas fa-check-circle"></i>
                    Success
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                <h5 id="successMessage">Operation completed successfully!</h5>
                <p class="text-muted">The action has been completed successfully.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-success" data-dismiss="modal">
                    <i class="fas fa-check"></i>
                    OK
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Action Modal (Approve/Reject) -->
<div class="modal fade" id="actionModal" tabindex="-1" role="dialog" aria-labelledby="actionModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title w-100 text-left" id="actionModalLabel">
                     Document Action
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-2 text-center">Please choose an action for this document:</p>
                <div class="mt-3 mb-3 p-3 bg-light rounded text-center">
                    <h5 class="mb-0 text-dark" id="actionModalDocTitle">Document Title</h5>
                    <div class="mt-2 text-muted" id="actionModalDocInfo"></div>
                </div>
                <div class="mb-3">
                    <label for="actionComments" class="form-label"><strong>Comments:</strong></label>
                    <textarea class="form-control" id="actionComments" rows="3" placeholder="Enter your comments here (optional)"></textarea>
                </div>
                <div class="alert alert-warning mb-0">
                     <strong>Note:</strong> If you reject this document, the entire signatories will be cancelled.
                </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-danger" id="rejectDocumentBtn">
                     Reject
                </button>
                <button type="button" class="btn btn-success" id="approveDocumentBtn">
                     Approve
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Receive First Modal (Error) -->
<div class="modal fade" id="receiveFirstModal" tabindex="-1" role="dialog" aria-labelledby="receiveFirstModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="receiveFirstModalLabel">
                    Take action
                </h5>
            </div>
            <div class="modal-body text-center py-4">
                
                <h4 class="mb-3">Receive the document first</h4>
                <p class="text-muted">You must scan and receive this document before you can approve or reject it.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-primary" data-dismiss="modal">
                    OK
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Already Approved Modal (Info) -->
<div class="modal fade" id="alreadyApprovedModal" tabindex="-1" role="dialog" aria-labelledby="alreadyApprovedModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title w-100 text-center" id="alreadyApprovedModalLabel">
                 
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                <h4 class="mb-3">You Already Approved This Document</h4>
                <div class="mt-3 mb-3 p-3 bg-light rounded">
                    <h5 class="mb-0 text-dark" id="alreadyApprovedModalTitle">Document Title</h5>
                    <div class="mt-2 text-muted" id="alreadyApprovedModalInfo"></div>
                </div>
                <p class="text-muted">You have already approved this document. To forward it to the next department or complete the document, please scan the document.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Close
                </button>
                <button type="button" class="btn btn-success" onclick="window.location.href='<?= base_url('/employee/scan') ?>'">
                    Scan Document
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- All CSS moved to consolidated.css - MOBILE CARD VIEW STYLES section -->

<script>
// Department acronym mapping from PHP
const departmentAcronyms = <?= json_encode($departmentAcronyms ?? []) ?>;

$(document).ready(function() {
    // Current status filter
    let currentStatusFilter = 'all';
    // Current entries limit
    let currentEntriesLimit = 10;
    
    // Load stats once on page load (independent of filters)
    loadStats();
    
    // Initialize DataTable
    const table = $('#inboxTable').DataTable({
        processing: true,
        serverSide: false,
        responsive: true,
        autoWidth: false,
        searching: true,
        ordering: true,
        dom: 'rtip', // Removed 'l' to hide default length dropdown (using custom one)
        ajax: {
            url: "<?= base_url('inbox/data') ?>",
            type: "GET",
            data: function(d) {
                d.search = $('#advancedSearchInput').val();
                d.statusFilter = currentStatusFilter;
                d.entriesLimit = currentEntriesLimit;
            },
            dataSrc: function(json) {
                if (json && json.data) {
                    updateMobileInboxView(json.data);
                    return json.data;
                }
                return [];
            }
        },
        columns: [
            { 
                data: 'forwarded_date',
                className: 'text-nowrap text-center',
                responsivePriority: 5,
                render: function(data) { 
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
                    return `<div style="display: flex; flex-direction: column; align-items: center; justify-content: center;"><div class="fw-bold" style="white-space: normal; min-width: 250px; max-width: 250px; word-wrap: break-word; text-align: center;" title="${data}">${data}</div><small class="text-muted" style="display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 250px; text-align: center;" title="${row.information || ''}">${row.information || ''}</small></div>`;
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
                render: function(data) { return `<span>${data}</span>`; }
            },
            { 
                data:'status',
                className: 'status-column text-center',
                responsivePriority: 2,
                render: function(data, type, row) {
                    if (data === 'completed') {
                        return '<span class="status-completed" style="background-color: #28a745 !important; background: #28a745 !important; color: #000000 !important; padding: 6px 12px; border: 2px solid #28a745; border-radius: 4px; display: inline-block;">Completed</span>';
                    }
                    if (data === 'rejected') {
                        return '<span class="status-rejected" style="background-color: #dc3545 !important; background: #dc3545 !important; color: #000000 !important; padding: 6px 12px; border: 2px solid #dc3545; border-radius: 4px; display: inline-block;">Rejected</span>';
                    }
                    if (row.authorized_departments) {
                        try {
                            const departments = JSON.parse(row.authorized_departments);
                            if (Array.isArray(departments) && departments.length > 0) {
                                const currentOffice = row.current_office || '';
                                const currentIndex = departments.findIndex(dept => dept === currentOffice);
                                const deptList = departments.map((dept, index) => {
                                    let bgColor, borderColor, textColor;
                                    if (currentIndex === -1) {
                                        bgColor = '#e0e0e0';
                                        borderColor = '#bdbdbd';
                                        textColor = '#000000';
                                    } else if (index < currentIndex) {
                                        bgColor = '#4caf50';
                                        borderColor = '#388e3c';
                                        textColor = '#000000';
                                    } else if (index === currentIndex) {
                                        bgColor = '#ffd54f';
                                        borderColor = '#fbc02d';
                                        textColor = '#000000';
                                    } else {
                                        bgColor = '#e0e0e0';
                                        borderColor = '#bdbdbd';
                                        textColor = '#000000';
                                    }
                                    // Use acronym if available, otherwise use full name
                                    const displayName = departmentAcronyms[dept] || dept;
                                    return `<div style="padding: 6px 12px; margin: 2px 0; border: 1px solid ${borderColor}; border-radius: 4px; background-color: ${bgColor} !important; color: ${textColor} !important; font-weight: ${index === currentIndex ? '600' : '400'};">${displayName}</div>`;
                                }).join('');
                                return `<div style="min-width: 150px; max-width:450px;">${deptList}</div>`;
                            }
                        } catch (e) {
                            console.error('Error parsing authorized_departments:', e);
                        }
                    }
                    return row.current_office ? getCurrentDepartmentBadge(row.current_office, data) : (data || 'N/A');
                }
            },
            {
                data: null,
                orderable: false,
                className: 'text-center',
                responsivePriority: 1,
                render: function(data, type, row) {
                    let buttons = `
                        <div class="btn-group" role="group">
                            <button class="btn btn-sm btn-info" onclick="viewDocumentDetails(${row.id})" title="View Details">
                                <i class="fas fa-info-circle"></i>
                            </button>
                    `;
                    
                    // Only show action button if document is not completed or rejected
                    if (row.status !== 'completed' && row.status !== 'rejected') {
                        buttons += `
                            <button class="btn btn-sm btn-success" onclick="openActionModal(${row.id}, '${row.title.replace(/'/g, "\\'")}', '${row.information ? row.information.replace(/'/g, "\\'") : ''}')" title="Take Action">
                                <i class="fas fa-tasks"></i>
                            </button>
                        `;
                    }
                    
                    buttons += `</div>`;
                    return buttons;
                }
            }
        ],
        order: [[0, 'desc']],
        pageLength: 25,
        columnDefs: [
            { width: '12%', targets: 0 },
            { width: '18%', targets: 1 },
            { width: '15%', targets: 2 },
            { width: '12%', targets: 3 },
            { width: '25%', targets: 4 },
            { width: '18%', targets: 5 }
        ],
        language: {
            emptyTable: "No documents have been forwarded to your department yet",
            processing: "Loading documents..."
        },
        drawCallback: function() {
            // Ensure header alignment after each draw
            $(this.api().table().header()).css('width', '100%');
        }
    });

    // Status filter dropdown change handler
    $('#statusFilterDropdown').on('change', function() {
        currentStatusFilter = $(this).val();
        table.ajax.reload();
    });

    // Entries dropdown change handler
    $('#entriesDropdown').on('change', function() {
        currentEntriesLimit = parseInt($(this).val());
        table.ajax.reload();
    });

    // Mobile view update function
    function updateMobileInboxView(data) {
        const mobileView = $('#mobileInboxView');
        mobileView.empty();
        
        if (data.length === 0) {
            mobileView.html('<div class="text-center py-5"><i class="fas fa-inbox fa-3x text-muted mb-3"></i><h4 class="text-gray-500">No Documents Forwarded</h4><p class="text-gray-400">No documents have been forwarded to your department yet.</p></div>');
            return;
        }
        
        data.forEach(function(row) {
            const forwardedDate = new Date(row.forwarded_date);
            const forwardedDateStr = forwardedDate.toLocaleDateString() + ' ' + forwardedDate.toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'});
            let statusHtml = '';
            
            if (row.status === 'completed') {
                statusHtml = '<div class="mobile-status-item" style="background-color: #28a745; color: #000; padding: 6px 12px; margin: 2px 0; border-radius: 4px; font-size: 0.85rem;">Completed</div>';
            } else if (row.status === 'rejected') {
                statusHtml = '<div class="mobile-status-item" style="background-color: #dc3545; color: #000; padding: 6px 12px; margin: 2px 0; border-radius: 4px; font-size: 0.85rem;">Rejected</div>';
            } else if (row.authorized_departments) {
                try {
                    const departments = JSON.parse(row.authorized_departments);
                    if (Array.isArray(departments) && departments.length > 0) {
                        const currentOffice = row.current_office || '';
                        const currentIndex = departments.findIndex(dept => dept === currentOffice);
                        
                        statusHtml = departments.map((dept, index) => {
                            let bgColor, textColor;
                            if (currentIndex === -1) {
                                bgColor = '#e0e0e0'; textColor = '#000';
                            } else if (index < currentIndex) {
                                bgColor = '#4caf50'; textColor = '#000';
                            } else if (index === currentIndex) {
                                bgColor = '#ffd54f'; textColor = '#000';
                            } else {
                                bgColor = '#e0e0e0'; textColor = '#000';
                            }
                            // Use acronym if available, otherwise use full name
                            const displayName = departmentAcronyms[dept] || dept;
                            return `<div style="background-color: ${bgColor}; color: ${textColor}; padding: 6px 12px; margin: 2px 0; border-radius: 4px; font-size: 0.85rem;">${displayName}</div>`;
                        }).join('');
                    }
                } catch (e) {}
            }
            
            const card = `
                <div class="mobile-inbox-card">
                    <div class="mobile-inbox-card-header">
                        <h3 class="mobile-inbox-card-title">${row.title}</h3>
                        <span class="badge badge-info" style="font-size: 0.75rem;">${row.document_type}</span>
                    </div>
                    <div class="mobile-inbox-card-body">
                        <div class="mobile-inbox-card-row">
                            <span class="mobile-inbox-card-label">Reference No.</span>
                            <span class="mobile-inbox-card-value"><code style="font-size: 0.8rem;">${row.barcode_number}</code></span>
                        </div>
                        <div class="mobile-inbox-card-row">
                            <span class="mobile-inbox-card-label">Forwarded</span>
                            <span class="mobile-inbox-card-value">${forwardedDateStr}</span>
                        </div>
                    </div>
                    <div class="mobile-inbox-card-status">
                        <div class="mobile-inbox-card-status-title">Status:</div>
                        ${statusHtml}
                    </div>
                    <div class="mobile-inbox-card-actions">
                        <div class="btn-group" role="group">
                            <button class="btn btn-sm btn-info" onclick="viewDocumentDetails(${row.id})">
                                <i class="fas fa-info-circle"></i>
                            </button>
                            ${row.status !== 'completed' && row.status !== 'rejected' ? `
                            <button class="btn btn-sm btn-success" onclick="openActionModal(${row.id}, '${row.title.replace(/'/g, "\\'")}', '${row.information ? row.information.replace(/'/g, "\\'") : ''}')">
                                <i class="fas fa-tasks"></i>
                            </button>
                            ` : ''}
                        </div>
                    </div>
                </div>
            `;
            mobileView.append(card);
        });
    }
    
    // Filter mobile view
    function filterMobileInboxView(searchTerm) {
        const cards = $('.mobile-inbox-card');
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
    
    // Regular search (client-side)
    $('#searchInput').on('keyup', function() {
        const searchValue = this.value;
        table.search(searchValue).draw();
        
        // Also filter mobile view
        if (window.innerWidth <= 768) {
            filterMobileInboxView(searchValue);
        }
    });

    // Advanced search (server-side via AJAX param)
    let searchTimeout;
    $('#advancedSearchInput').on('keyup', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            table.ajax.reload();
        }, 500);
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
    $('#inboxTable thead th').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const columnIndex = $(this).index();
        
        // Trigger the appropriate filter based on column
        switch(columnIndex) {
            case 0: // Date Forwarded
                handleSort(0, 'date', '#inboxDateFilterIcon');
                break;
            case 1: // Title
                handleSort(1, 'title', '#inboxTitleFilterIcon');
                break;
            case 2: // Reference No.
                handleSort(2, 'ref', '#inboxRefFilterIcon');
                break;
            case 3: // Type
                handleSort(3, 'type', '#inboxTypeFilterIcon');
                break;
            case 4: // Status
                handleSort(4, 'status', '#inboxStatusFilterIcon');
                break;
            // Column 5 (Actions) - do nothing
        }
    });

    // Delete confirmation modal event handler
    $('#confirmDeleteBtn').click(function() {
        if (window.documentToDelete) {
            deleteDocument(window.documentToDelete);
        }
    });
    
    // Function to load stats independently (without filters)
    function loadStats() {
        // Get pending documents (forwarded TO this department)
        $.ajax({
            url: "<?= base_url('inbox/data') ?>",
            type: "GET",
            data: {
                statusFilter: 'all',  // Get all pending documents
                entriesLimit: 1000
            },
            success: function(response) {
                if (response && response.data) {
                    const pendingDocs = response.data;
                    
                    // Get forwarded documents (forwarded BY this department)
                    $.ajax({
                        url: "<?= base_url('inbox/data') ?>",
                        type: "GET",
                        data: {
                            statusFilter: 'forwarded',  // Get forwarded documents
                            entriesLimit: 1000
                        },
                        success: function(forwardedResponse) {
                            const forwardedDocs = forwardedResponse.data || [];
                            updateStats(pendingDocs, forwardedDocs);
                        },
                        error: function() {
                            // If forwarded request fails, just update with pending docs
                            updateStats(pendingDocs, []);
                        }
                    });
                }
            },
            error: function() {
                console.error('Failed to load stats');
            }
        });
    }
});

function updateStats(documents, forwardedDocuments = []) {
    const total = documents.length;
    
    // Count pending documents (not completed, not rejected)
    const pending = documents.filter(d => 
        d.status !== 'completed' && 
        d.status !== 'rejected'
    ).length;
    
    // Count forwarded documents (documents this department has forwarded)
    const forwarded = forwardedDocuments.length;
    
    // Count rejected documents
    const rejected = documents.filter(d => d.status === 'rejected').length;
    
    // Update card values
    $('#totalCount').text(total);
    $('#pendingCount').text(pending);
    $('#forwardedCount').text(forwarded);
    $('#rejectedCount').text(rejected);
}

function getCurrentDepartmentBadge(currentOffice, status) {
    // Handle special cases
    if (status === 'completed' || currentOffice === 'completed') {
        return '<span class="status-completed" style="background-color: #28a745 !important; background: #28a745 !important; color: #000000 !important; padding: 6px 12px; border: 2px solid #28a745; border-radius: 4px; display: inline-block;">Completed</span>';
    }
    if (status === 'rejected' || currentOffice === 'rejected') {
        return '<span class="status-rejected" style="background-color: #dc3545 !important; background: #dc3545 !important; color: #000000 !important; padding: 6px 12px; border: 2px solid #dc3545; border-radius: 4px; display: inline-block;">Rejected</span>';
    }
    
    // Show current department/office
    if (currentOffice && currentOffice !== 'N/A') {
        return currentOffice;
    }
    
    return 'Not Assigned';
}

function getStatusBadge(status) {
    const badges = {
        'pending': '<span class="badge badge-warning">Pending</span>',
        'processing': '<span class="badge badge-info">Processing</span>',
        'received': '<span class="badge badge-primary">Received</span>',
        'sent': '<span class="badge badge-secondary">Sent</span>',
        'forwarded': '<span class="badge badge-info">Forwarded</span>',
        'review': '<span class="badge badge-warning">Review</span>',
        'checked': '<span class="badge badge-success">Checked</span>',
        'approved': '<span class="badge badge-success">Approved</span>',
        'completed': '<span class="badge badge-success">Completed</span>',
        'rejected': '<span class="status-rejected" style="background-color: #dc3545 !important; background: #dc3545 !important; color: #000000 !important; padding: 6px 12px; border: 2px solid #dc3545; border-radius: 4px; display: inline-block;">Rejected</span>'
    };
    return badges[status] || '<span class="badge badge-secondary">' + status + '</span>';
}

function getActionButtons(row) {
    return `
        <button class="btn btn-sm btn-outline-primary" onclick="viewDocumentDetails(${row.id})" title="View Details">
            <i class="fas fa-eye"></i>
         </button>
    `;
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'});
}

function viewDocument(id) {
    // Get the barcode from the document data
    const document = window.currentDocument || null;
    if (document && document.barcode_number) {
        window.location.href = '<?= base_url('document-status/barcode/') ?>' + document.barcode_number;
    } else {
        // Fallback to ID if barcode not available
        window.location.href = '<?= base_url('document-status/id/') ?>' + id;
    }
}

function viewDocumentDetails(id) {
    $.ajax({
        url: '<?= base_url('documents/get-details/') ?>' + id,
        type: 'GET',
        success: function(response) {
            if (response.success) {
                showDocumentModal(response.data);
            } else {
                showError('Failed to load document details: ' + response.message);
            }
        },
        error: function() {
            showError('Failed to load document details. Please try again.');
        }
    });
}

function showDocumentModal(data) {
    const document = data.document;
    const creator = data.creator;
    
    // Store document data globally for viewDocument function
    window.currentDocument = document;
    
    $('#documentModalLabel').text('Information - ' + document.title);
    $('#documentModalBody').html(`
        <div class="row">
            <div class="col-md-6">
                        <div class="row mb-2">
                            <div class="col-4"><strong>Barcode:</strong></div>
                            <div class="col-8">
                                <code class="text-break" style="word-break: break-all;">${document.barcode_number}</code>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-4"><strong>Title:</strong></div>
                            <div class="col-8 text-break">${document.title}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-4"><strong>Type:</strong></div>
                            <div class="col-8">${document.document_type}</div>
                        </div>
                        <div class="row">
                            <div class="col-4"><strong>Current Office:</strong></div>
                            <div class="col-8 text-break">${document.current_office || 'N/A'}</div>
                        </div>
                    </div>
            <div class=" col-md-6 ">
                <h6 class="fw-bold">Created by:</h6>
                        <div class="row mb-2">
                            <div class="col-4"><strong>Name:</strong></div>
                            <div class="col-8 text-break">${creator.first_name} ${creator.last_name}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-5"><strong>Employee #:</strong></div>
                            <div class="col-5">${creator.employee_number}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-4"><strong>Created:</strong></div>
                            <div class="col-8 text-break small">${formatDate(document.dt_created)}</div>
                        </div>
                        <div class="row">
                            <div class="col-4"><strong>Updated:</strong></div>
                            <div class="col-8 text-break small">${formatDate(document.dt_updated)}</div>
                        </div>
                    </div>
        ${document.information ? '<div class="row mt-3"><div class="col-12"><h6 class="fw-bold text-primary">Additional Information</h6><div class="card bg-light"><div class="card-body"><p class="text-break">' + document.information + '</p></div></div></div></div>' : ''}
    `);
    
    $('#documentModal').modal('show');
}



function showError(message) {
    // Update the success modal to show error instead
    $('#successMessage').text(message);
    // Change modal styling to error theme
    $('#successModal .modal-header').removeClass('bg-success').addClass('bg-danger');
    $('#successModal .modal-title').html('<i class="fas fa-exclamation-triangle"></i> Error');
    $('#successModal .modal-body i').removeClass('fa-check-circle text-success').addClass('fa-exclamation-triangle text-danger');
    $('#successModal .modal-footer button').removeClass('btn-success').addClass('btn-danger');
    $('#successModal .modal-footer button i').removeClass('fa-check').addClass('fa-times');
    // Show the modal
    $('#successModal').modal('show');
}

function confirmDeleteDocument(id) {
    // Store the document ID for the delete action
    window.documentToDelete = id;
    
    // Show the delete confirmation modal
    $('#deleteModal').modal('show');
}

function deleteDocument(id) {
    $.ajax({
        url: '<?= base_url('documents/delete/') ?>' + id,
        type: 'DELETE',
        success: function(response) {
            if (response.success) {
                // Close the modal
                $('#deleteModal').modal('hide');
                // Reload the DataTable
                $('#inboxTable').DataTable().ajax.reload(null, false);
                // Show success message
                showSuccess('Document deleted successfully');
            } else {
                showError('Failed to delete document: ' + response.message);
            }
        },
        error: function() {
            showError('Failed to delete document. Please try again.');
        }
    });
}

function showSuccess(message) {
    // Reset modal styling to success theme
    $('#successModal .modal-header').removeClass('bg-danger').addClass('bg-success');
    $('#successModal .modal-title').html('<i class="fas fa-check-circle"></i> Success');
    $('#successModal .modal-body i').removeClass('fa-exclamation-triangle text-danger').addClass('fa-check-circle text-success');
    $('#successModal .modal-footer button').removeClass('btn-danger').addClass('btn-success');
    $('#successModal .modal-footer button i').removeClass('fa-times').addClass('fa-check');
    // Update the success message in the modal
    $('#successMessage').text(message);
    // Show the success modal
    $('#successModal').modal('show');
}

function generateBarcodeImage(barcodeNumber) {
    console.log('Generating barcode image for:', barcodeNumber);
    
    // Check if JsBarcode is available
    if (typeof JsBarcode === 'undefined') {
        console.error('JsBarcode library not loaded');
        showError('Barcode library not loaded. Please refresh the page.');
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
        showError('Error generating barcode image. Please try again.');
    }
}

function downloadBarcode(barcodeNumber) {
    if (!window.currentBarcodeCanvas) {
        showError('Barcode not available for download. Please try again.');
        return;
    }
    
    try {
        // Create download link
        const link = document.createElement('a');
        link.download = `barcode_${barcodeNumber}.png`;
        link.href = window.currentBarcodeCanvas.toDataURL();
        link.click();
        
        console.log('Barcode download initiated for:', barcodeNumber);
    } catch (error) {
        console.error('Error downloading barcode:', error);
        showError('Error downloading barcode. Please try again.');
    }
}

function scanDocument(id, barcodeNumber) {
    // Redirect to the document scanner page with autostart parameter
    window.location.href = '<?= base_url('employee/scan') ?>?autostart=true';
}

// Store current document ID for modal actions
let currentActionDocumentId = null;

// Open action modal for approve/reject
function openActionModal(id, title, information) {
    currentActionDocumentId = id;
    
    // First, check if the document has been received and approved by the current department
    $.ajax({
        url: '<?= base_url('inbox/check-received/') ?>' + id,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                if (!response.has_received) {
                    // Document has not been received - show error modal
                    $('#receiveFirstModal').modal('show');
                } else if (response.has_approved) {
                    // Document has already been approved - show info modal
                    $('#alreadyApprovedModalTitle').text(title || 'Untitled Document');
                    if (information) {
                        $('#alreadyApprovedModalInfo').html('<small>' + information + '</small>');
                    } else {
                        $('#alreadyApprovedModalInfo').empty();
                    }
                    $('#alreadyApprovedModal').modal('show');
                } else {
                    // Document has been received but not approved - proceed to show action modal
                    // Set document details in modal
                    $('#actionModalDocTitle').text(title || 'Untitled Document');
                    if (information) {
                        $('#actionModalDocInfo').html('<small>' + information + '</small>');
                    } else {
                        $('#actionModalDocInfo').empty();
                    }
                    
                    // Clear previous comments
                    $('#actionComments').val('');
                    
                    // Show the action modal
                    $('#actionModal').modal('show');
                }
            } else {
                showError('Failed to check document status');
            }
        },
        error: function() {
            showError('Failed to check document status');
        }
    });
}

// Handle approve button click from modal
$('#approveDocumentBtn').on('click', function(e) {
    e.preventDefault();
    
    if (!currentActionDocumentId) {
        showError('No document selected');
        return;
    }
    
    const comments = $('#actionComments').val().trim();
    const docTitle = $('#actionModalDocTitle').text();
    const docInfo = $('#actionModalDocInfo').html();
    
    // Disable button to prevent double-clicks
    $(this).prop('disabled', true);
    
    $.ajax({
        url: '<?= base_url('inbox/approve/') ?>' + currentActionDocumentId,
        type: 'POST',
        dataType: 'json',
        data: {
            comments: comments
        },
        success: function(response) {
            // Hide action modal
            $('#actionModal').modal('hide');
            
            if (response.success) {
                // Wait for action modal to close, then show "Already Approved" modal
                setTimeout(function() {
                    $('#alreadyApprovedModalTitle').text(docTitle || 'Untitled Document');
                    if (docInfo) {
                        $('#alreadyApprovedModalInfo').html(docInfo);
                    } else {
                        $('#alreadyApprovedModalInfo').empty();
                    }
                    $('#alreadyApprovedModal').modal('show');
                }, 500);
                
                // Reload the table
                $('#inboxTable').DataTable().ajax.reload(null, false);
            } else {
                showError(response.message || 'Failed to approve document');
            }
            
            // Re-enable button
            $('#approveDocumentBtn').prop('disabled', false);
        },
        error: function(xhr, status, error) {
            // Hide modal
            $('#actionModal').modal('hide');
            
            console.error('Error approving document:', error);
            showError('An error occurred while approving the document');
            
            // Re-enable button
            $('#approveDocumentBtn').prop('disabled', false);
        }
    });
});

// Handle reject button click from modal
$('#rejectDocumentBtn').on('click', function(e) {
    e.preventDefault();
    
    if (!currentActionDocumentId) {
        showError('No document selected');
        return;
    }
    
    const comments = $('#actionComments').val().trim();
    
    // Disable button to prevent double-clicks
    $(this).prop('disabled', true);
    
    $.ajax({
        url: '<?= base_url('inbox/reject/') ?>' + currentActionDocumentId,
        type: 'POST',
        dataType: 'json',
        data: {
            comments: comments
        },
        success: function(response) {
            // Hide modal
            $('#actionModal').modal('hide');
            
            if (response.success) {
                showSuccess(response.message || 'Document rejected successfully');
                // Reload the table
                $('#inboxTable').DataTable().ajax.reload(null, false);
            } else {
                showError(response.message || 'Failed to reject document');
            }
            
            // Re-enable button
            $('#rejectDocumentBtn').prop('disabled', false);
        },
        error: function(xhr, status, error) {
            // Hide modal
            $('#actionModal').modal('hide');
            
            console.error('Error rejecting document:', error);
            showError('An error occurred while rejecting the document');
            
            // Re-enable button
            $('#rejectDocumentBtn').prop('disabled', false);
        }
    });
});

</script>

<?= $this->endSection() ?>