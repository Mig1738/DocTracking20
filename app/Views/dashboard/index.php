<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Content Row - Cards with Conditional Layout -->
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-black">
                    <?php if (isset($userRole) && ($userRole === 'admin' || $userRole === 'dev')): ?>
                        <!-- Header removed for admin/dev -->
                    <?php else: ?>
                        <!-- Header removed for staff -->
                    <?php endif; ?>
                </h6>
                <!-- Removed slider navigation for staff -->
            </div>
            <div class="card-body p-0">
                <?php if (isset($userRole) && ($userRole === 'admin' || $userRole === 'dev')): ?>
                <!-- Admin/Dev View - Only 3 Cards Without Slider -->
                <div class="row p-4">
                    <!-- Pending Documents Card -->
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Total Pending</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="pendingDocuments"><?= isset($documentStats['by_status']['pending']) ? $documentStats['by_status']['pending'] : 0 ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-clock fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Completed Documents Card -->
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Completed</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="approvedDocuments"><?= isset($documentStats['by_status']['completed']) ? $documentStats['by_status']['completed'] : 0 ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Documents Card -->
                    <div class="col-xl-4 col-md-6 mb-4">
                        <div class="card border-left-secondary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                            Total Documents</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800" id="totalDocuments"><?= isset($documentStats['total']) ? $documentStats['total'] : 0 ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <!-- Staff View - Summary Cards from document_tracking.php -->
                <!-- My Document Statistics Section -->
                <div class="p-4 border-bottom">
                    <h6 class="m-0 font-weight-bold text-black mb-3">My Document Statistics</h6>
                    <div class="row">
                        <div class="col-xl-3 col-md-6 mb-4">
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

                        <div class="col-xl-3 col-md-6 mb-4">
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

                        <div class="col-xl-3 col-md-6 mb-4">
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

                        <div class="col-xl-3 col-md-6 mb-4">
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
                </div>

                <!-- Shared Document Statistics Section -->
                <div class="p-4">
                    <h6 class="m-0 font-weight-bold text-black mb-3">Shared Document Statistics</h6>
                    <div class="row">
                        <!-- Total Pending Card (Switched with Total Shared) -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-danger shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                                Total Pending</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= isset($departmentStats['pending']) ? $departmentStats['pending'] : 0 ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Checked Card (SWAPPED with Total Forwarded) -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Total Checked</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= isset($departmentStats['checked']) ? $departmentStats['checked'] : 0 ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-check-double fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Forwarded Card (SWAPPED with Total Checked) -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Total Forwarded</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= isset($departmentStats['forwarded']) ? $departmentStats['forwarded'] : 0 ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-exchange-alt fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Shared Card (Switched with Total Pending) -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Total Shared</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= isset($departmentStats['shared']) ? $departmentStats['shared'] : 0 ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-share-alt fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Rest of your code remains exactly the same -->
<!-- Content Row - Recent Documents Only -->
<div class="row">
    <!-- Recent Documents - Full width for both Admin/Dev and Staff -->
    <div class="col-lg-12 mb-4">
        <div class="card shadow mb-4 h-100">
            <!-- Card Header - Dropdown -->
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-black">User Documents</h6>
                <a href="<?= base_url('/documents') ?>" class="btn btn-sm btn-primary shadow-sm">
                    <i class="fas fa-eye fa-sm text-white-50"></i> View All
                </a>
            </div>
            <!-- Card Body -->
            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                <div class="table-responsive" style="max-height: 350px; overflow-y: auto;">
                    <table class="table table-bordered" id="recentDocumentsTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th class="text-center">Title</th>
                                <th class="text-center">Type</th>
                                <th class="text-center">Current Department</th>
                                <th class="text-center">Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recentDocuments)): ?>
                                <?php 
                                // Ensure documents are sorted by creation date in descending order (newest first)
                                usort($recentDocuments, function($a, $b) {
                                    $dateA = strtotime($a['dt_created'] ?? '');
                                    $dateB = strtotime($b['dt_created'] ?? '');
                                    return $dateB - $dateA; // Descending order (newest first)
                                });
                                ?>
                                <?php foreach ($recentDocuments as $doc): ?>
                                <tr>
                                    <td class="text-center">
                                        <div class="font-weight-bold d-flex flex-column align-items-center">
                                            <div><?= esc($doc['title'] ?? '') ?></div>
                                            <small class="text-muted mt-1"><?= esc($doc['barcode_number'] ?? '') ?></small>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-light"><?= esc($doc['document_type'] ?? '') ?></span>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                        $currentOffice = $doc['current_office'] ?? 'N/A';
                                        ?>
                                        <span class="badge"><?= esc($currentOffice) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex flex-column align-items-center">
                                            <small class="font-weight-bolder text-dark"><?= !empty($doc['dt_created']) ? date('M d, Y', strtotime($doc['dt_created'])) : 'N/A' ?></small>
                                            <small class="font-weight-bolder text-dark mt-1"><?= !empty($doc['dt_created']) ? date('h:i A', strtotime($doc['dt_created'])) : '' ?></small>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No documents found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Quick Actions Button -->
<div class="quick-actions-floating">
    <!-- Main Quick Action Button -->
    <button class="quick-action-btn" id="quickActionBtn">
        <i class="fas fa-bolt"></i>
    </button>
    
    <!-- Action Buttons (Hidden by default) -->
    <div class="quick-action-menu" id="quickActionMenu">
        <a href="<?= base_url('/employee/scan') ?>" class="quick-action-item scan-btn" title="Scan Document">
            <span class="quick-action-text">Scan Document</span>
        </a>
        <a href="<?= base_url('/documents') ?>" class="quick-action-item create-btn" title="Create Document">
            <i class="fas fa-plus"></i>
            <span class="quick-action-text">Create Document</span>
        </a>
    </div>
</div>

<?php if (isset($userRole) && ($userRole === 'admin' || $userRole === 'dev')): ?>
<!-- Admin Quick Actions -->
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- All CSS moved to consolidated.css - DASHBOARD SPECIFIC STYLES section -->
<script>
$(document).ready(function() {
    // Simple table without DataTable to maintain PHP sorting
    // This prevents client-side reordering that might conflict with our PHP sorting

    // Load summary cards for staff
    <?php if (!isset($userRole) || ($userRole !== 'admin' && $userRole !== 'dev')): ?>
    loadSummaryCards();
    <?php endif; ?>

    // Refresh stats every 30 seconds
    setInterval(loadStats, 30000);
    
    <?php if (!isset($userRole) || ($userRole !== 'admin' && $userRole !== 'dev')): ?>
    setInterval(loadSummaryCards, 30000);
    <?php endif; ?>
});

function loadStats() {
    $.get('<?= base_url('/dashboard/stats') ?>', function(response) {
        if (response.success) {
            const stats = response.data.documents;
            $('#totalDocuments').text(stats.total || 0);
            $('#approvedDocuments').text(stats.by_status?.completed || 0);
            $('#pendingDocuments').text(stats.by_status?.pending || 0);
        }
    }).fail(function() {
        console.error('Failed to load stats');
    });
}

<?php if (!isset($userRole) || ($userRole !== 'admin' && $userRole !== 'dev')): ?>
function loadSummaryCards() {
    $.ajax({
        url: '<?= base_url('/documents/summary') ?>',
        type: 'GET',
        data: {
            search: '' // You can add search functionality if needed
        },
        success: function(response) {
            if (response.success) {
                updateSummaryCards(response.data);
            }
        }
    });
}

function updateSummaryCards(documents) {
    const total = documents.length;
    const completed = documents.filter(d => d.status === 'completed').length;
    const rejected = documents.filter(d => d.status === 'rejected').length;
    const pending = documents.filter(d => d.status !== 'completed' && d.status !== 'rejected').length;
    
    $('#totalDocuments').text(total);
    $('#pendingCount').text(pending);
    $('#completedCount').text(completed);
    $('#rejectedCount').text(rejected);
}
<?php endif; ?>
</script>
<?= $this->endSection() ?>