<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<link href="<?= base_url('assets/css/select2.min.css') ?>" rel="stylesheet" />
<link href="<?= base_url('assets/css/select2-bootstrap-5-theme.min.css') ?>" rel="stylesheet" />
<link href="<?= base_url('assets/css/consolidated.css') ?>" rel="stylesheet" />

<!-- All CSS moved to consolidated.css - MOBILE CARD VIEW STYLES section -->

<div class="container-fluid">

    <!-- Archived Documents Table Card -->
    <div class="card shadow mb-0">
        <div class="card-header py-3 d-flex justify-content-between align-items-center flex-column flex-md-row">
            <div class="d-flex align-items-center w-50 mb-2 mb-md-0">
                <label for="advancedSearchInput" class="mb-0 text-nowrap mr-2">Advanced Search:</label>
                <input type="text" id="advancedSearchInput" class="form-control form-control-sm w-100" placeholder="Advanced Search">
            </div>
            <div class="d-flex align-items-center w-100 w-md-auto">
                <label for="searchInput" class="mb-0 mr-2">Search:</label>
                <input type="text" id="searchInput" class="form-control form-control-sm mr-2 w-100" placeholder="Search table...">
            </div>
        </div>
        <div class="card-body">
            <?php if (empty($archivedDocuments)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-archive fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Archived Documents</h5>
                    <p class="text-muted">There are no archived documents at the moment.</p>
                </div>
            <?php else: ?>
                <!-- Desktop Table View -->
                <div class="table-responsive desktop-table-view">
                    <table id="archivedDocumentsTable" class="table table-hover" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>Archived Date</th>
                                <th>Title</th>
                                <th>Barcode Number</th>
                                <th>Document Type</th>
                                <th>Creator</th>
                                <th>Archived By</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($archivedDocuments as $doc): ?>
                            <tr>
                                <td><?= date('M d, Y h:i A', strtotime($doc['archived_at'])) ?></td>
                                <td>
                                    <strong style="white-space: normal; word-wrap: break-word;">
                                        <?= esc($doc['title']) ?>
                                    </strong>
                                </td>
                                <td><?= esc($doc['barcode_number']) ?></td>
                                <td><?= esc($doc['document_type']) ?></td>
                                <td>
                                    <?php if (!empty($doc['first_name'])): ?>
                                        <?= esc($doc['first_name']) ?> <?= esc($doc['last_name']) ?>
                                        <br><small class="text-muted"><?= esc($doc['employee_number']) ?></small>
                                    <?php else: ?>
                                        <span class="text-muted">Unknown</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($doc['archived_by_name']) ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="<?= base_url('document-status/barcode/' . esc($doc['barcode_number'])) ?>" 
                                           class="btn btn-sm btn-info" 
                                           target="_blank"
                                           title="View Document Status">
                                            <i class="fas fa-info-circle"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card View -->
                <div class="mobile-card-view">
                    <?php foreach ($archivedDocuments as $doc): ?>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">
                                <?= esc($doc['title']) ?>
                            </h5>
                            <p class="card-text">
                                <strong>Archived Date:</strong> <?= date('M d, Y h:i A', strtotime($doc['archived_at'])) ?><br>
                                <strong>Barcode Number:</strong> <?= esc($doc['barcode_number']) ?><br>
                                <strong>Document Type:</strong> <?= esc($doc['document_type']) ?><br>
                                <strong>Creator:</strong> 
                                <?php if (!empty($doc['first_name'])): ?>
                                    <?= esc($doc['first_name']) ?> <?= esc($doc['last_name']) ?>
                                    <br><small class="text-muted"><?= esc($doc['employee_number']) ?></small>
                                <?php else: ?>
                                    <span class="text-muted">Unknown</span>
                                <?php endif; ?><br>
                                <strong>Archived By:</strong> <?= esc($doc['archived_by_name']) ?>
                            </p>
                            <div class="mobile-card-actions">
                                <div class="btn-group" role="group">
                                    <a href="<?= base_url('document-status/barcode/' . esc($doc['barcode_number'])) ?>" 
                                       class="btn btn-sm btn-info" 
                                       target="_blank"
                                       title="View Document Status">
                                        <i class="fas fa-info-circle"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/vendor/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/datatables/dataTables.bootstrap4.min.js') ?>"></script>

<!-- All CSS moved to consolidated.css - MOBILE CARD VIEW STYLES section -->

<script>
$(document).ready(function() {
    // Initialize DataTable
    const table = $('#archivedDocumentsTable').DataTable({
        responsive: true,
        pageLength: 10,
        order: [[0, 'desc']], // Sort by archived date descending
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
    function filterMobileCards(searchTerm) {
        const cards = $('.mobile-card-view .card');
        if (!searchTerm) {
            cards.show();
            return;
        }
        
        cards.each(function() {
            const cardText = $(this).text().toLowerCase();
            if (cardText.indexOf(searchTerm.toLowerCase()) > -1) {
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
            filterMobileCards(searchValue);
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
});
</script>

<?= $this->endSection() ?>
