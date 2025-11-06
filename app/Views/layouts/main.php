<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title><?= $title ?? 'City Government of Binan - Document Tracking System' ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= base_url('assets/logo.png') ?>">

    <!-- Custom fonts for this template (Local)-->
    <link href="<?= base_url('assets/css/font-awesome.min.css') ?>" rel="stylesheet" type="text/css">
    <!-- Google Fonts (Local) -->
    <link href="<?= base_url('assets/fonts/nunito.css') ?>" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="<?= base_url('assets/css/sb-admin-2.min.css') ?>" rel="stylesheet">
    
    <!-- Bootstrap CSS (Local) -->
    <link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Consolidated Custom CSS -->
    <link href="<?= base_url('assets/css/consolidated.css?_t=' . time()) ?>" rel="stylesheet">
    <!-- Chart.js -->
    <script src="<?= base_url('assets/vendor/chart.js/Chart.min.js') ?>"></script>
    
    <!-- All CSS moved to consolidated.css - MAIN LAYOUT STYLES section -->
</head>
<body>
    <?php if (session()->get('user_id')): ?>
    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar Overlay for Mobile -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Desktop Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('/dashboard') ?>">
                <div class="sidebar-brand-icon">
                    <img src="<?= base_url('assets/logo.png?_t=' . time()) ?>" alt="City of Binan Logo" style="width: 40px; height: 40px;">
                </div>
                <div class="sidebar-brand-text mx-3">City of Biñan</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item <?= (current_url() == base_url('/dashboard')) ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('/dashboard?_t=' . time()) ?>">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Documents
            </div>

            <!-- Nav Item - Track Documents -->
            <li class="nav-item <?= (strpos(current_url(), '/documents') !== false && strpos(current_url(), '/documents/create') === false && strpos(current_url(), '/inbox') === false && strpos(current_url(), '/documents/archive') === false) ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('/documents?_t=' . time()) ?>">
                    <i class="fas fa-fw fa-file-alt" style="position: relative;">
                        <span class="badge badge-danger badge-counter" id="trackDocumentsCount" style="position: absolute; top: -5px; right: -10px; font-size: 0.75em; padding: 0.3em 0.5em; border-radius: 50%; display: none;">0</span>
                    </i>
                    <span><?= (session()->get('role') === 'admin' || session()->get('role') === 'dev') ? 'User Documents' : 'My Documents' ?></span></a>
            </li>

            <?php if (session()->get('role') === 'dev'): ?>
            <!-- Nav Item - Archive Documents (Dev Only) -->
            <li class="nav-item <?= (str_contains(current_url(), '/documents/archive')) ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('/documents/archive?_t=' . time()) ?>">
                    <i class="fas fa-fw fa-archive"></i>
                    <span>Archive Documents</span></a>
            </li>
            <?php endif; ?>

            <?php if (session()->get('role') !== 'admin' && session()->get('role') !== 'dev'): ?>
            <!-- Nav Item - Inbox -->
            <li class="nav-item <?= (strpos(current_url(), '/inbox') !== false) ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('/inbox?_t=' . time()) ?>">
                    <i class="fas fa-fw fa-inbox" style="position: relative;">
                        <span class="badge badge-danger badge-counter" id="inboxCount" style="position: absolute; top: -5px; right: -10px; font-size: 0.75em; padding: 0.3em 0.5em; border-radius: 50%; display: none;">0</span>
                    </i>
                    <span>Shared Documents</span>
                </a>
            </li>

            <!-- Nav Item - Scan Document -->
            <li class="nav-item <?= (strpos(current_url(), '/scan') !== false) ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('/scan?_t=' . time()) ?>">
                    <i class="fas fa-fw fa-qrcode"></i>
                    <span>Scan Document</span></a>
            </li>
            <?php endif; ?>

            <?php if (session()->get('role') === 'admin' || session()->get('role') === 'dev'): ?>
            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Administration
            </div>
            <!-- Nav Item - Departments -->
            <li class="nav-item <?= (str_contains(current_url(), '/departments')) ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('/departments?_t=' . time()) ?>">
                    <i class="fas fa-fw fa-building"></i>
                    <span>Departments</span></a>
            </li>

            <!-- Nav Item - User Management -->
            <li class="nav-item <?= (str_contains(current_url(), '/users2') && !str_contains(current_url(), '/users2/archive')) ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('/users2?_t=' . time()) ?>">
                    <i class="fas fa-fw fa-users"></i>
                    <span>User Management</span></a>
            </li>

            <!-- Nav Item - User Archive (Dev Only) -->
            <?php if (session()->get('role') === 'dev'): ?>
            <li class="nav-item <?= (str_contains(current_url(), '/users2/archive')) ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('/users2/archive?_t=' . time()) ?>">
                    <i class="fas fa-fw fa-archive"></i>
                    <span>User Archive</span></a>
            </li>
            <?php endif; ?>

            <!-- Nav Item - Custom Presets -->
            <li class="nav-item <?= (str_contains(current_url(), '/presets')) ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('/presets?_t=' . time()) ?>">
                    <i class="fas fa-fw fa-layer-group"></i>
                    <span>Custom Presets</span></a>
            </li>

            <!-- Nav Item - Document Types -->
            <li class="nav-item <?= (str_contains(current_url(), '/document-types')) ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('/document-types?_t=' . time()) ?>">
                    <i class="fas fa-fw fa-file-alt"></i>
                    <span>Manage Document Types</span></a>
            </li>

            <?php endif; ?>

            <?php if (session()->get('role') === 'admin' || session()->get('role') === 'dev'): ?>
            <!-- Nav Item - Reports (Hidden) -->
            <!-- <li class="nav-item <?= (str_contains(current_url(), '/reports')) ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('/reports?_t=' . time()) ?>">
                    <i class="fas fa-fw fa-chart-area"></i>
                    <span>Reports</span></a>
            </li> -->

                <?= $userDepartment ?? '' ?>
            <li class="nav-item <?= (str_contains(current_url(), '/system-logs')) ? 'active' : '' ?>">
                <a class="nav-link" href="<?= base_url('/system-logs?_t=' . time()) ?>">
                    <i class="fas fa-fw fa-clipboard-list"></i>
                    <span>System Logs</span></a>
            </li>
            <?php endif; ?>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Copyright -->
            <div class="text-center d-none d-md-block sidebar-copyright">
                <div class="small text-white-50">Copyright &copy; City Government of Biñan <?= date('Y') ?></div>
            </div>

        </ul>
        <!-- End of Desktop Sidebar -->

        <!-- Mobile Sidebar -->
        <div class="sidebar-mobile" id="sidebarMobile">
            <div class="user-info">
                <img src="<?= base_url('assets/logo.png?_t=' . time()) ?>" alt="City of Binan Logo" style="width: 60px; height: 60px; border-radius: 50%; object-fit: contain; background-color: #fff; padding: 5px;">
                <h3><?= session()->get('first_name') . ' ' . session()->get('last_name') ?></h3>
                <p><?= session()->get('email') ?></p>
            </div>
            <ul class="nav-menu">
                <li onclick="navigateTo('<?= base_url('/dashboard?_t=' . time()) ?>')">
                    <i class="fas fa-tachometer-alt"></i><span>Dashboard</span>
                </li>
                <li onclick="navigateTo('<?= base_url('/documents?_t=' . time()) ?>')">
                    <i class="fas fa-file-alt" style="position: relative;">
                        <span class="badge badge-danger badge-counter" id="trackDocumentsCountMobile" style="position: absolute; top: -5px; right: -10px; font-size: 0.75em; padding: 0.3em 0.5em; border-radius: 50%; display: none;">0</span>
                    </i><span><?= (session()->get('role') === 'admin' || session()->get('role') === 'dev') ? 'User Documents' : 'My Documents' ?></span>
                </li>
                <?php if (session()->get('role') === 'dev'): ?>
                <li onclick="navigateTo('<?= base_url('/documents/archive?_t=' . time()) ?>')">
                    <i class="fas fa-archive"></i><span>Archive Documents</span>
                </li>
                <?php endif; ?>
                <?php if (session()->get('role') !== 'admin' && session()->get('role') !== 'dev'): ?>
                <li onclick="navigateTo('<?= base_url('/inbox?_t=' . time()) ?>')">
                    <i class="fas fa-inbox" style="position: relative;">
                        <span class="badge badge-danger badge-counter" id="inboxCountMobile" style="position: absolute; top: -5px; right: -10px; font-size: 0.75em; padding: 0.3em 0.5em; border-radius: 50%; display: none;">0</span>
                    </i><span>Documents</span>
                </li>
                <li onclick="navigateTo('<?= base_url('/scan?_t=' . time()) ?>')">
                    <i class="fas fa-qrcode"></i><span>Scan Document</span>
                </li>
                <?php endif; ?>
                <li onclick="navigateTo('<?= base_url('/profile?_t=' . time()) ?>')">
                    <i class="fas fa-user"></i><span>Edit Profile</span>
                </li>
                <?php if (session()->get('role') === 'admin' || session()->get('role') === 'dev'): ?>
                <li onclick="navigateTo('<?= base_url('/departments?_t=' . time()) ?>')">
                    <i class="fas fa-building"></i><span>Departments</span>
                </li>
                <li onclick="navigateTo('<?= base_url('/users2?_t=' . time()) ?>')">
                    <i class="fas fa-users"></i><span>User Management</span>
                </li>
                <?php if (session()->get('role') === 'dev'): ?>
                <li onclick="navigateTo('<?= base_url('/users2/archive?_t=' . time()) ?>')">
                    <i class="fas fa-archive"></i><span>User Archive</span>
                </li>
                <?php endif; ?>
                <li onclick="navigateTo('<?= base_url('/presets?_t=' . time()) ?>')">
                    <i class="fas fa-layer-group"></i><span>Custom Presets</span>
                </li>
                <li onclick="navigateTo('<?= base_url('/document-types?_t=' . time()) ?>')">
                    <i class="fas fa-file-alt"></i><span>Manage Document Types</span>
                </li>
                <?php endif; ?>
                <?php if (session()->get('role') === 'admin' || session()->get('role') === 'dev'): ?>
                <!-- Reports (Hidden) -->
                <!-- <li onclick="navigateTo('<?= base_url('/reports?_t=' . time()) ?>')">
                    <i class="fas fa-chart-area"></i><span>Reports</span>
                </li> -->
                <li onclick="navigateTo('<?= base_url('/system-logs?_t=' . time()) ?>')">
                    <i class="fas fa-clipboard-list"></i><span>System Logs</span>
                </li>
                <?php endif; ?>
            </ul>
            <div class="logout" onclick="logout()">
                <i class="fas fa-sign-out-alt"></i><span>Log Out</span>
            </div>
        </div>
        <!-- End of Mobile Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Mobile) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3" onclick="toggleMobileSidebar()">
                        <i class="fa fa-bars"></i>
                    </button>
                    
                    <!-- Desktop Sidebar Toggle -->
                    <button id="sidebarToggle" class="btn btn-link d-none d-md-inline-block rounded-circle" title="Toggle Sidebar">
                        <i class="fas fa-bars"></i>
                    </button>

                    <!-- Page Title in Topbar (Centered) -->
                    <div class="flex-grow-1 d-flex justify-content-center align-items-center">
                        <h1 class="h5 mb-0 text-gray-800 font-weight-bold">
                            <?php 
                            // Use title from controller if available, otherwise determine from URL
                            if (isset($title) && !empty($title)) {
                                echo esc($title);
                            } else {
                                $currentUrl = current_url();
                                if (strpos($currentUrl, '/profile') !== false) {
                                    echo 'Edit Profile';
                                } elseif (strpos($currentUrl, '/documents/create') !== false) {
                                    echo 'Add Documents';
                                } elseif (strpos($currentUrl, '/documents/show') !== false) {
                                    echo 'Document Details';
                                } elseif (strpos($currentUrl, '/documents/edit') !== false) {
                                    echo 'Edit Document';
                                } elseif (strpos($currentUrl, '/documents/archive') !== false) {
                                    echo 'Archive Documents';
                                } elseif (strpos($currentUrl, '/documents') !== false) {
                                    echo (session()->get('role') === 'admin' || session()->get('role') === 'dev') ? 'User Documents' : 'My Documents';
                                } elseif (strpos($currentUrl, '/scan') !== false) {
                                    echo 'Scan Document';
                                } elseif (strpos($currentUrl, '/departments') !== false) {
                                    echo 'Departments';
                                } elseif (strpos($currentUrl, '/reports') !== false) {
                                    echo 'Reports';
                                } elseif (strpos($currentUrl, '/system-logs') !== false) {
                                    echo 'System Logs';
                                } elseif (strpos($currentUrl, '/users2/archive') !== false) {
                                    echo 'User Archive';
                                } elseif (strpos($currentUrl, '/users2') !== false || strpos($currentUrl, '/users') !== false) {
                                    echo 'User Management';
                                } elseif (strpos($currentUrl, '/presets') !== false) {
                                    echo 'Custom Presets';
                                } elseif (strpos($currentUrl, '/document-types') !== false) {
                                    echo 'Manage Document Types';
                                } elseif (strpos($currentUrl, '/inbox') !== false) {
                                    echo 'Documents';
                                } elseif (strpos($currentUrl, '/dashboard') !== false) {
                                    echo 'Dashboard';
                                } else {
                                    echo $pageTitle ?? 'Dashboard';
                                }
                            }
                            ?>
                        </h1>
                    </div>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">
                        
                        <!-- User Avatar Dropdown (Desktop Only) -->
                        <div class="text-black">
                            <h5 class="mb-1 text-center">
                                <?= esc(session()->get('first_name') . ' ' . session()->get('last_name')) ?>
                            </h5>
                            <p class ="text-info text-center text- mb-0">
                            <?php
                                // Resolve department name per request to avoid stale cache
                                $officeNameTop = $user['office_name'] ?? null;
                                $acronymTop = null;
                                // Prefer department_id from $user for the current request, fallback to session
                                $deptIdTop = $user['department_id'] ?? session()->get('department_id');
                                if (empty($officeNameTop) && !empty($deptIdTop)) {
                                    $deptModelTop = model('App\\Models\\DepartmentModel');
                                    $deptTop = $deptModelTop->find($deptIdTop);
                                    if (!empty($deptTop['office_name'])) {
                                        $officeNameTop = $deptTop['office_name'];
                                        $acronymTop = $deptTop['acronym'] ?? null;
                                    }
                                } else if (!empty($deptIdTop)) {
                                    // Get acronym even if we have office_name
                                    $deptModelTop = model('App\\Models\\DepartmentModel');
                                    $deptTop = $deptModelTop->find($deptIdTop);
                                    if (!empty($deptTop['acronym'])) {
                                        $acronymTop = $deptTop['acronym'];
                                    }
                                }
                                // As a fallback, use session office_name only if still empty
                                if (empty($officeNameTop)) {
                                    $officeNameTop = session()->get('office_name');
                                }
                                // Ensure a friendly default
                                if (empty($officeNameTop)) {
                                    $officeNameTop = 'No Department';
                                }
                                // Use acronym if available, otherwise use office name
                                $displayName = !empty($acronymTop) ? $acronymTop : $officeNameTop;
                                
                                // Optionally keep session in sync when department_id changed
                                $sessionOffice = session()->get('office_name');
                                $sessionDeptId = session()->get('department_id');
                                if (!empty($deptIdTop) && $sessionDeptId !== $deptIdTop) {
                                    session()->set('department_id', $deptIdTop);
                                }
                                if (!empty($deptIdTop) && !empty($officeNameTop) && $sessionOffice !== $officeNameTop) {
                                    session()->set('office_name', $officeNameTop);
                                }
                            ?>
                            <p class="text-info text-center justify-content-center small"><?= esc($displayName) ?> </p>
                                </p>
                        </div>
                        <li class="nav-item dropdown no-arrow d-none d-md-block">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <div class="user-avatar">
                                    <?= strtoupper(substr(session()->get('first_name', 'U'), 0, 1) . substr(session()->get('last_name', 'S'), 0, 1)) ?>
                                </div>
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="<?= base_url('/profile') ?>">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Edit Profile
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" onclick="logout()">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Flash Messages -->
                    <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <?php endif; ?>

                    <!-- Content Area -->
                    <?= $this->renderSection('content') ?>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->
    <?php else: ?>
    <!-- No sidebar for non-authenticated users -->
    <div class="main-content">
        <?= $this->renderSection('content') ?>
    </div>
    <?php endif; ?>

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <!-- Logout Confirmation Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Confirm Logout</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to logout?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success" id="confirmLogoutBtn">
                        Logout
                    </button>
                </div>
            </div>
        </div>
    </div>


    <!-- Bootstrap core JavaScript (Local)-->
    <script src="<?= base_url('assets/bootstrap/js/jquery.min.js') ?>"></script>
    <script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?= base_url('assets/vendor/jquery-easing/jquery.easing.min.js') ?>"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?= base_url('assets/js/sb-admin-2.min.js') ?>"></script>
    
    <!-- DataTables JS -->
    <script src="<?= base_url('assets/vendor/datatables/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('assets/vendor/datatables/dataTables.bootstrap4.min.js') ?>"></script>
    
    <!-- JsBarcode Library for barcode generation -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    
    <!-- jsPDF Library for PDF generation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    
    <!-- Override SB Admin 2 sidebar toggle -->
    <script>
        // Override the default SB Admin 2 sidebar toggle behavior
        $(document).ready(function() {
            // Wait a bit for other scripts to load, then override
            setTimeout(function() {
                // Remove any existing event handlers and add our custom ones
                $('#sidebarToggle').off('click').on('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('Toggle button clicked - before toggle');
                    
                    // Toggle the sidebar
                    $('#accordionSidebar').toggleClass('toggled');
                    $('body').toggleClass('sidebar-toggled');
                    
                    console.log('Toggle button clicked - after toggle');
                    console.log('Sidebar classes:', $('#accordionSidebar').attr('class'));
                    console.log('Body classes:', $('body').attr('class'));
                });
                
                // Also try with direct event delegation
                $(document).off('click', '#sidebarToggle').on('click', '#sidebarToggle', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('Delegated toggle clicked');
                    $('#accordionSidebar').toggleClass('toggled');
                    $('body').toggleClass('sidebar-toggled');
                });
            }, 100);
        });
    </script>
    
    <script>
        // Mobile sidebar functions
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebarMobile');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
            
            // Ensure content wrapper doesn't respond to mobile sidebar toggle
            const contentWrapper = document.getElementById('content-wrapper');
            if (contentWrapper) {
                contentWrapper.style.marginLeft = '0';
                contentWrapper.style.width = '100%';
            }
        }
        
        function navigateTo(url) {
            window.location.href = url;
        }
        

        // Mobile Responsiveness Scripts
        $(document).ready(function() {
            // Desktop sidebar toggle - prevent default and handle manually (only on desktop)
            $('#sidebarToggle').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                // Only apply desktop sidebar behavior on desktop screens
                if ($(window).width() > 768) {
                    $('#accordionSidebar').toggleClass('toggled');
                    $('body').toggleClass('sidebar-toggled');
                }
                console.log('Sidebar toggle clicked');
            });
            
            // Mobile sidebar toggle - handled by onclick attribute
            
            // Close sidebar when clicking overlay
            $('#sidebarOverlay').on('click', function() {
                $('#sidebarMobile').removeClass('show');
                $('#sidebarOverlay').removeClass('show');
            });
            
            // Close sidebar when clicking outside on mobile
            $(document).on('click', function(e) {
                if ($(window).width() <= 768) {
                    if (!$(e.target).closest('#sidebarMobile, #sidebarToggleTop').length) {
                        $('#sidebarMobile').removeClass('show');
                        $('#sidebarOverlay').removeClass('show');
                    }
                }
            });
            
            // Handle window resize
            $(window).on('resize', function() {
                if ($(window).width() > 768) {
                    $('#sidebarMobile').removeClass('show');
                    $('#sidebarOverlay').removeClass('show');
                }
            });
            
            // Initialize DataTables with responsive options
            if ($.fn.DataTable) {
                $('.dataTable').DataTable({
                    responsive: true,
                    scrollX: true, // Enable horizontal scrolling
                    pageLength: 10,
                    lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
                    language: {
                        search: "Search:",
                        lengthMenu: "Show entries _MENU_",
                        info: "Showing _START_ to _END_ of _TOTAL_ entries",
                        paginate: {
                            first: "First",
                            last: "Last",
                            next: "Next",
                            previous: "Previous"
                        }
                    },
                    // Mobile-specific options
                    dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                         '<"row"<"col-sm-12"tr>>' +
                         '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                    // Auto-adjust column widths
                    autoWidth: false,
                    // Enable horizontal scrolling on mobile
                    scrollCollapse: true
                });
            }
            
            // Mobile-friendly form validation
            $('form').on('submit', function() {
                if ($(window).width() <= 768) {
                    // Scroll to first error on mobile
                    var firstError = $(this).find('.is-invalid').first();
                    if (firstError.length) {
                        $('html, body').animate({
                            scrollTop: firstError.offset().top - 100
                        }, 500);
                    }
                }
            });
        });
        
        // Logout function
        function logout(event) {
            $('#logoutModal').modal('show');
        }
                // Show loading state
        $(document).on('click', '#confirmLogoutBtn', function () {
            const logoutBtn = $(this);
            const originalText = logoutBtn.html();
            logoutBtn.html('<i class="fas fa-spinner fa-spin fa-sm fa-fw mr-2"></i>Logging out...');
            logoutBtn.prop('disabled', true);

            $.ajax({
                url: '<?= base_url('/auth/logout') ?>',
                type: 'GET',
                success: function(response) {
                    window.location.href = '<?= base_url('/auth') ?>';
                },
                error: function() {
                    logoutBtn.html(originalText);
                    logoutBtn.prop('disabled', false);
                    alert('Error logging out. Please try again.');
                }
            });
        });

        // Update inbox count
        function updateInboxCount() {
            $.ajax({
                url: '<?= base_url('inbox/data') ?>',
                type: 'GET',
                success: function(response) {
                    if (response.success && response.data) {
                        const count = response.data.length;
                        const displayCount = count > 99 ? '99+' : count.toString();
                        
                        $('#inboxCount').text(displayCount);
                        $('#inboxCountMobile').text(displayCount);
                        
                        // Show/hide badge based on count
                        if (count > 0) {
                            $('#inboxCount, #inboxCountMobile').show();
                        } else {
                            $('#inboxCount, #inboxCountMobile').hide();
                        }
                    } else {
                        // Hide badges if no data or error in response
                        $('#inboxCount, #inboxCountMobile').hide();
                    }
                },
                error: function() {
                    // Hide badges on error
                    $('#inboxCount, #inboxCountMobile').hide();
                }
            });
        }

        // Update track documents count
        function updateTrackDocumentsCount() {
            $.ajax({
                url: '<?= base_url('documents/data') ?>',
                type: 'GET',
                success: function(response) {
                    if (response.success && response.data) {
                        const count = response.data.length;
                        const displayCount = count > 99 ? '99+' : count.toString();
                        
                        $('#trackDocumentsCount').text(displayCount);
                        $('#trackDocumentsCountMobile').text(displayCount);
                        
                        // Show/hide badge based on count
                        if (count > 0) {
                            $('#trackDocumentsCount, #trackDocumentsCountMobile').show();
                        } else {
                            $('#trackDocumentsCount, #trackDocumentsCountMobile').hide();
                        }
                    } else {
                        // Hide badges if no data or error in response
                        $('#trackDocumentsCount, #trackDocumentsCountMobile').hide();
                    }
                },
                error: function() {
                    // Hide badges on error
                    $('#trackDocumentsCount, #trackDocumentsCountMobile').hide();
                }
            });
        }
        
        // Update counts on page load
        $(document).ready(function() {
            updateInboxCount();
            updateTrackDocumentsCount();
            
            // Update every 30 seconds
            setInterval(updateInboxCount, 30000);
            setInterval(updateTrackDocumentsCount, 30000);
        });

    </script>
    
    <?= $this->renderSection('scripts') ?>
</body>
</html>