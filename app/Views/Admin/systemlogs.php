<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- System Activity Logs Section with DataTable -->
            <div class="card">
                <!-- Date Range Filter in Card Header -->
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between align-items-center flex-wrap">
                                <!-- Date Range Filter on Left -->
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <div>
                                        <label class="col-form-label mb-0">Date Range Filter: &nbsp;</label>
                                    </div>
                                    <div>
                                        <input type="date" class="form-control form-control-sm" id="startDate" placeholder="Start Date" value="<?= !empty($dateFrom) ? $dateFrom : '' ?>">
                                    </div>
                                    <div>
                                        <span class="col-form-label mb-0">to</span>
                                    </div>
                                    <div>
                                        <input type="date" class="form-control form-control-sm" id="endDate" placeholder="End Date" value="<?= !empty($dateTo) ? $dateTo : '' ?>">
                                    </div>
                                    <div>
                                        <button type="button" class="btn btn-primary btn-sm" onclick="applyDateFilter()">
                                            <i class="bi bi-funnel"></i> Apply Filter
                                        </button>
                                        <button type="button" class="btn btn-secondary btn-sm" onclick="clearDateFilter()">
                                            <i class="bi bi-x-circle"></i> Clear
                                        </button>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0 datatable" id="logsTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center border-end">Activity Type</th>
                                    <th class="text-center border-end">Description</th>
                                    <th class="text-center border-end">Date & Time</th>
                                    <th class="text-center border-end">IP Address</th>
                                    <th class="text-center">User Agent</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($logs)): ?>
                                    <?php foreach ($logs as $log): ?>
                                    <tr>
                                        <td class="text-center border-end">
                                            <span class="badge bg-white text-dark"><?= esc($log['activity_type']) ?></span>
                                        </td>
                                        <td class="text-center border-end">
                                            <?php
                                            // Build the specific description format
                                            $description = esc($log['activity_description']);
                                            
                                            // If we have employee information, enhance the description
                                            if (!empty($log['first_name']) && !empty($log['last_name'])) {
                                                $employeeName = $log['first_name'] . ' ' . $log['last_name'];
                                                $department = !empty($log['department_name']) ? $log['department_name'] : 'Admin';
                                                $employeeNumber = !empty($log['employee_number']) ? $log['employee_number'] : 'ICTO';
                                                
                                                // Check if it's a login activity and enhance the description
                                                if (strpos(strtolower($log['activity_type']), 'login') !== false) {
                                                    if (strpos(strtolower($description), 'success') !== false) {
                                                        $description = $employeeName . ' (' . $department . ') logged in successfully with employee number: ' . $employeeNumber;
                                                    } else {
                                                        $description = $employeeName . ' (' . $department . ') login failed with employee number: ' . $employeeNumber;
                                                    }
                                                }
                                                // Check for logout activity
                                                elseif (strpos(strtolower($log['activity_type']), 'logout') !== false) {
                                                    $description = $employeeName . ' (' . $department . ') logged out with employee number: ' . $employeeNumber;
                                                }
                                                // Check for document activities
                                                elseif (strpos(strtolower($log['activity_type']), 'document') !== false) {
                                                    $description = $employeeName . ' (' . $department . ') ' . $description . ' (Staff: ' . $employeeNumber . ')';
                                                }
                                                // For other activities, add staff info
                                                else {
                                                    $description = $employeeName . ' (' . $department . ') ' . $description . ' (Staff: ' . $employeeNumber . ')';
                                                }
                                            }
                                            ?>
                                            <?= $description ?>
                                        </td>
                                        <td class="border-end">
                                            <div class="d-flex flex-column">
                                                <span class="fw-bold"><?= date('M j, Y', strtotime($log['activity_date'])) ?></span>
                                                <small class="text-muted"><?= date('g:i A', strtotime($log['activity_date'])) ?></small>
                                            </div>
                                        </td>
                                        <td class="border-end">
                                            <code class="text-muted"><?= !empty($log['ip_address']) ? esc($log['ip_address']) : 'N/A' ?></code>
                                        </td>
                                        <td>
                                            <small class="text-muted" title="<?= esc($log['user_agent']) ?>">
                                                <?php
                                                $userAgent = $log['user_agent'] ?? 'N/A';
                                                if ($userAgent !== 'N/A') {
                                                    $userAgent = parseUserAgent($userAgent);
                                                }
                                                echo character_limiter($userAgent, 40);
                                                ?>
                                            </small>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                            No system logs found.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?php
// Enhanced User Agent parsing function
function parseUserAgent($userAgent) {
    // Remove Mozilla/5.0 and platform info
    $clean = preg_replace('/^Mozilla\/5\.0\s*\([^)]+\)\s*/', '', $userAgent);
    
    // Browser detection - check for specific browsers in order of specificity
    $browser = 'Unknown Browser';
    
    if (strpos($userAgent, 'Brave') !== false) {
        $browser = 'Brave';
    } else if (strpos($userAgent, 'Edg/') !== false) {
        $browser = 'Edge';
    } else if (strpos($userAgent, 'OPR/') !== false || strpos($userAgent, 'Opera') !== false) {
        $browser = 'Opera';
    } else if (strpos($userAgent, 'Firefox') !== false) {
        $browser = 'Firefox';
    } else if (strpos($userAgent, 'Chrome') !== false) {
        $browser = 'Chrome';
    } else if (strpos($userAgent, 'Safari') !== false) {
        $browser = 'Safari';
    } else if (strpos($userAgent, 'MSIE') !== false || strpos($userAgent, 'Trident') !== false) {
        $browser = 'Internet Explorer';
    }
    
    // Extract device type
    if (strpos($userAgent, 'Mobile') !== false || strpos($userAgent, 'Android') !== false || strpos($userAgent, 'iPhone') !== false) {
        $device = 'Mobile';
    } else if (strpos($userAgent, 'Tablet') !== false || strpos($userAgent, 'iPad') !== false) {
        $device = 'Tablet';
    } else {
        $device = 'Desktop';
    }
    
    // Extract operating system
    $os = 'Unknown OS';
    if (strpos($userAgent, 'Windows') !== false) {
        $os = 'Windows';
    } else if (strpos($userAgent, 'Macintosh') !== false || strpos($userAgent, 'Mac OS') !== false) {
        $os = 'macOS';
    } else if (strpos($userAgent, 'Linux') !== false) {
        $os = 'Linux';
    } else if (strpos($userAgent, 'Android') !== false) {
        $os = 'Android';
    } else if (strpos($userAgent, 'iPhone') !== false || strpos($userAgent, 'iPad') !== false) {
        $os = 'iOS';
    }
    
    return $browser . ' • ' . $device . ' • ' . $os;
}
?>

<?= $this->section('scripts') ?>
<!-- Include Bootstrap JS (make sure it's included in your layout) -->
<script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

<!-- Include Simple DataTables -->
<link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.css" rel="stylesheet" type="text/css">
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.js"></script>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<script>
    let dataTable;

    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips for user agent
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        const tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Initialize DataTable with custom pagination styling and ENABLED search
        dataTable = new simpleDatatables.DataTable("#logsTable", {
            searchable: true,
            fixedHeight: false,
            perPage: 10,
            perPageSelect: [10, 25, 50, 10001],
            classes: {
                active: "active",
                disabled: "disabled",
                selector: "form-select",
                paginationList: "pagination mb-0",
                paginationListItem: "page-item",
                paginationListItemLink: "page-link"
            },
            labels: {
                placeholder: "Search within 1000 latest logs...",
                searchTitle: "Search within table",
                pageTitle: "Page {page}",
                perPage: "entries per page",
                noRows: "No entries found",
                info: "Showing {start} to {end} of {rows} entries",
                noResults: "No results match your search query",
            }
        });

        // Position the default search bar to far right and make it longer
        setTimeout(() => {
            const datatableSearch = document.querySelector('.datatable-search');
            if (datatableSearch) {
                // Move the search bar to the far right in the datatable-top section
                const datatableTop = document.querySelector('.datatable-top');
                if (datatableTop) {
                    datatableSearch.style.marginLeft = 'auto';
                    datatableSearch.style.order = '2';
                    
                    // Make the search input longer
                    const searchInput = datatableSearch.querySelector('.datatable-input');
                    if (searchInput) {
                        searchInput.style.width = '340px'; 
                        searchInput.style.maxWidth = '100%';
                    }
                }
            }
        }, 100);

        // Customize pagination to show numbered pages like "3 4 5 Next"
        function customizePagination() {
            setTimeout(() => {
                const pagination = document.querySelector('.datatable-pagination-list');
                if (pagination) {
                    const items = pagination.querySelectorAll('li');
                    items.forEach(item => {
                        const link = item.querySelector('a');
                        if (link) {
                            const text = link.textContent.trim();
                            // Remove first, last, and ellipsis items, keep only numbers and next/prev
                            if (text === '«' || text === '»' || text === '...') {
                                item.remove();
                            }
                            // Rename arrows for better clarity if needed
                            if (text === '‹') {
                                link.textContent = 'Prev';
                            }
                            if (text === '›') {
                                link.textContent = 'Next';
                            }
                        }
                    });
                }
            }, 150);
        }

        // Apply custom pagination on load and page changes
        customizePagination();
        dataTable.on('datatable.page', customizePagination);
        dataTable.on('datatable.sort', customizePagination);
        dataTable.on('datatable.perpage', customizePagination);
        dataTable.on('datatable.search', customizePagination);

        // Add custom CSS for the exact layout 
        const style = document.createElement('style');
        style.textContent = `
            .datatable-wrapper {
                position: relative;
            }
            .datatable-top {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 1rem;
                flex-wrap: wrap;
                gap: 10px;
            }
            .datatable-bottom {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-top: 1rem;
                padding: 1rem 0;
                border-top: 1px solid #dee2e6;
            }
            .datatable-info {
                color: #6c757d;
                font-size: 0.875rem;
            }
            .datatable-pagination {
                margin: 0;
            }
            .datatable-pagination-list {
                display: flex;
                gap: 4px;
                list-style: none;
                padding: 0;
                margin: 0;
            }
            .datatable-pagination-list li.page-item {
                margin: 0;
            }
            .datatable-pagination-list li.page-item a.page-link {
                padding: 6px 12px;
                border: 1px solid #007bff;
                background-color: white;
                color: #111111;
                text-decoration: none;
                border-radius: 0px;
                font-size: 0.875rem;
                min-width: 38px;
                text-align: center;
                transition: all 0.15s ease;
            }
            .datatable-pagination-list li.page-item a.page-link:hover {
                background-color: #e7f3ff;
                border-color: #007bff;
                color: #111111;
            }
            .datatable-pagination-list li.page-item.active a.page-link {
                background-color: #007bff;
                border-color: #007bff;
                color: white;
            }
            .datatable-pagination-list li.page-item.disabled a.page-link {
                color: #6c757d;
                background-color: #f8f9fa;
                border-color: #dee2e6;
                cursor: not-allowed;
            }
            .datatable-dropdown {
                display: flex;
                align-items: center;
                gap: 8px;
            }
            .datatable-dropdown label {
                margin: 0;
                font-size: 0.875rem;
                color: #6c757d;
            }
            .datatable-selector {
                padding: 4px 8px;
                border: 1px solid #ced4da;
                border-radius: 4px;
                font-size: 0.875rem;
            }
            .datatable-input {
                padding: 6px 12px;
                border: 1px solid #ced4da;
                border-radius: 4px;
                font-size: 0.875rem;
                width: 400px !important; /* Make search bar longer */
                max-width: 100%;
            }
            
            /* Ensure the layout is exactly as requested */
            .datatable-container {
                min-height: 400px;
            }
            
            /* Position the datatable search input to far right */
            .datatable-search {
                display: flex !important;
                margin-left: auto;
                order: 2;
            }
            
            /* Center ALL table headers */
            .datatable-table th {
                text-align: center !important;
                vertical-align: middle;
            }
            
            /* Center Activity Type and Description column data cells */
            .datatable-table td:first-child,
            .datatable-table td:nth-child(2) {
                text-align: center !important;
                vertical-align: middle;
            }
            
            /* Add vertical borders to ALL table cells for clean separation */
            .datatable-table th,
            .datatable-table td {
                border-right: 1px solid #dee2e6 !important;
            }
            
            /* Remove right border from last column */
            .datatable-table th:last-child,
            .datatable-table td:last-child {
                border-right: none !important;
            }
            
            /* Ensure proper border styling for the entire table */
            .datatable-table {
                border-collapse: separate !important;
                border-spacing: 0;
            }
            
            /* Add left border to first column for complete framing */
            .datatable-table th:first-child,
            .datatable-table td:first-child {
                border-left: 1px solid #dee2e6 !important;
            }
            
            /* Date filter styling */
            input[type="date"] {
                cursor: pointer;
            }
            
            /* Ensure proper spacing on mobile */
            @media (max-width: 768px) {
                .datatable-top {
                    flex-direction: column;
                    align-items: stretch;
                }
                .datatable-bottom {
                    flex-direction: column;
                    align-items: center;
                    text-align: center;
                    gap: 15px;
                }
                .datatable-info {
                    order: 1;
                }
                .datatable-pagination {
                    order: 2;
                }
                .card-header .d-flex {
                    flex-direction: column;
                    gap: 15px;
                }
                
                .datatable-search {
                    margin-left: 0;
                    order: 1;
                    width: 100%;
                    margin-top: 10px;
                }
                
                .datatable-input {
                    width: 100% !important; /* Full width on mobile */
                }
            }
        `;
        document.head.appendChild(style);

        // Function to ensure proper layout
        function ensureProperLayout() {
            const bottomElement = document.querySelector('.datatable-bottom');
            if (bottomElement) {
                // Ensure info comes first, then pagination
                const infoElement = bottomElement.querySelector('.datatable-info');
                const paginationElement = bottomElement.querySelector('.datatable-pagination');
                
                if (infoElement && paginationElement) {
                    // Remove elements
                    infoElement.remove();
                    paginationElement.remove();
                    
                    // Add back in correct order
                    bottomElement.appendChild(infoElement);
                    bottomElement.appendChild(paginationElement);
                }
            }
        }

        // Run layout function after initialization and on events
        setTimeout(ensureProperLayout, 100);
        dataTable.on('datatable.page', ensureProperLayout);
        dataTable.on('datatable.sort', ensureProperLayout);
        dataTable.on('datatable.perpage', ensureProperLayout);
        dataTable.on('datatable.search', ensureProperLayout);
    });

    // Date Filter Functions - Server-side filtering
    function applyDateFilter() {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;

        if (!startDate && !endDate) {
            showAlert('info', 'Showing 1000 most recent entries. Use date filters to view specific periods.');
            return;
        }

        // Validate date range
        if (startDate && endDate && startDate > endDate) {
            showAlert('danger', 'Start date cannot be after end date.');
            return;
        }

        // Redirect to server with filter parameters
        let url = '<?= site_url('admin/system-logs') ?>?';
        const params = [];
        
        if (startDate) params.push('date_from=' + encodeURIComponent(startDate));
        if (endDate) params.push('date_to=' + encodeURIComponent(endDate));
        
        window.location.href = url + params.join('&');
    }

    function clearDateFilter() {
        window.location.href = '<?= site_url('admin/system-logs') ?>';
    }

    function showAlert(type, message) {
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
        
        // Remove existing alerts
        const existingAlerts = document.querySelectorAll('.alert');
        existingAlerts.forEach(alert => alert.remove());
        
        // Add new alert at the top of container
        const container = document.querySelector('.container-fluid');
        if (container) {
            container.insertAdjacentHTML('afterbegin', alertHtml);
        }
        
        // Auto-dismiss after 5 seconds
        setTimeout(function() {
            const alert = document.querySelector('.alert');
            if (alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 5000);
    }
</script>

<?= $this->endSection() ?>
