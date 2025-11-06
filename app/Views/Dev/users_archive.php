<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<link href="<?= base_url('assets/css/select2.min.css') ?>" rel="stylesheet" />
<link href="<?= base_url('assets/css/select2-bootstrap-5-theme.min.css') ?>" rel="stylesheet" />
<link href="<?= base_url('assets/css/consolidated.css') ?>'" />

<!-- All CSS moved to consolidated.css - MOBILE CARD VIEW STYLES section -->

<div class="container-fluid">


    <!-- Archived Users Table Card -->
    <div class="card shadow mb-0">
        <div class="card-header py-3 d-flex justify-content-between align-items-center flex-column flex-md-row">
            <div class="d-flex align-items-center w-50 mb-2 mb-md-0">
                <label for="advancedSearchInput" class="mb-0 text-nowrap mr-2">Advanced Search:</label>
                <input type="text" id="advancedSearchInput" class="form-control form-control-sm w-100" placeholder="Advance Search.">
            </div>
            <div class="d-flex align-items-center w-100 w-md-auto">
                <label for="searchInput" class="mb-0 mr-2">Search:</label>
                <input type="text" id="searchInput" class="form-control form-control-sm mr-2 w-100" placeholder="Search table...">
            </div>
        </div>
        <div class="card-body">
            <?php if (empty($archivedUsers)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-archive fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Archived Users</h5>
                    <p class="text-muted">There are no archived users at the moment.</p>
                </div>
            <?php else: ?>
                <!-- Desktop Table View -->
                <div class="table-responsive desktop-table-view">
                    <table id="archivedUsersTable" class="table table-hover" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>Employee Number</th>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Role</th>
                                <th>Archived By</th>
                                <th>Archived Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($archivedUsers as $user): ?>
                            <tr>
                                <td><?= esc($user['employee_number']) ?></td>
                                <td>
                                    <strong style="white-space: normal; word-wrap: break-word;">
                                        <?= esc($user['first_name']) ?> 
                                        <?= !empty($user['middle_name']) ? esc(substr($user['middle_name'], 0, 1)) . '.' : '' ?> 
                                        <?= esc($user['last_name']) ?>
                                        <?= !empty($user['suffix']) ? ' ' . esc($user['suffix']) : '' ?>
                                    </strong>
                                </td>
                                <td>
                                    <?php if (!empty($user['department_name'])): ?>
                                        <?= esc($user['department_name']) ?>
                                    <?php else: ?>
                                        <span class="text-muted">No Department</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= ucfirst(esc($user['role'])) ?>
                                </td>
                                <td><?= esc($user['archived_by_name']) ?></td>
                                <td><?= date('M d, Y h:i A', strtotime($user['archived_at'])) ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-success restore-btn"
                                                data-id="<?= $user['id'] ?>"
                                                data-name="<?= esc($user['first_name'] . ' ' . $user['last_name']) ?>"
                                                title="Restore User">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card View -->
                <div class="mobile-card-view">
                    <?php foreach ($archivedUsers as $user): ?>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">
                                <?= esc($user['first_name']) ?> 
                                <?= !empty($user['middle_name']) ? esc(substr($user['middle_name'], 0, 1)) . '.' : '' ?> 
                                <?= esc($user['last_name']) ?>
                                <?= !empty($user['suffix']) ? ' ' . esc($user['suffix']) : '' ?>
                            </h5>
                            <p class="card-text">
                                <strong>Employee Number:</strong> <?= esc($user['employee_number']) ?><br>
                                <strong>Department:</strong> 
                                <?php if (!empty($user['department_name'])): ?>
                                    <?= esc($user['department_name']) ?>
                                <?php else: ?>
                                    <span class="text-muted">No Department</span>
                                <?php endif; ?><br>
                                <strong>Role:</strong> <?= ucfirst(esc($user['role'])) ?><br>
                                <strong>Archived By:</strong> <?= esc($user['archived_by_name']) ?><br>
                                <strong>Archived Date:</strong> <?= date('M d, Y h:i A', strtotime($user['archived_at'])) ?>
                            </p>
                            <div class="btn-group w-100" role="group">
                                <button class="btn btn-sm btn-success restore-btn w-100"
                                        data-id="<?= $user['id'] ?>"
                                        data-name="<?= esc($user['first_name'] . ' ' . $user['last_name']) ?>">
                                    <i class="fas fa-undo"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Restore Confirmation Modal -->
<div class="modal fade" id="restoreModal" tabindex="-1" role="dialog" aria-labelledby="restoreModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="restoreModalLabel">Restore User</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to restore <strong id="restoreUserName"></strong>?</p>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> The user will be restored with a default password: <strong>password123</strong>
                </div>
                <input type="hidden" id="restoreUserId">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="confirmRestoreBtn">
                     Restore User
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="successModalLabel">
                    <i class="fas fa-check-circle"></i> User Restored Successfully
                </h5>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                <h5 class="mt-3" id="successUserName"></h5>
                <p class="text-muted">has been restored successfully!</p>
                <div class="alert alert-info mt-3">
                    <i class="fas fa-key"></i> <strong>Default Password:</strong> <code class="bg-white px-2 py-1">password123</code>
                </div>
                <p class="text-muted small">Please inform the user to change their password after logging in.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-success" id="closeSuccessBtn">
                    <i class="fas fa-check"></i> OK
                </button>
            </div>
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
    const table = $('#archivedUsersTable').DataTable({
        responsive: true,
        pageLength: 10,
        order: [[4, 'desc']], // Sort by archived date descending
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

    // Restore button click
    $(document).on('click', '.restore-btn', function() {
        var userId = $(this).data('id');
        var userName = $(this).data('name');
        
        $('#restoreUserId').val(userId);
        $('#restoreUserName').text(userName);
        $('#restoreModal').modal('show');
    });

    // Close success modal and reload
    $('#closeSuccessBtn').on('click', function() {
        location.reload();
    });

    // Confirm restore
    $('#confirmRestoreBtn').on('click', function() {
        var userId = $('#restoreUserId').val();
        var btn = $(this);
        var originalText = btn.html();
        
        btn.html('<i class="fas fa-spinner fa-spin"></i> Restoring...').prop('disabled', true);

        $.ajax({
            url: '<?= base_url('users2/restore') ?>/' + userId,
            type: 'POST',
            dataType: 'json',
            data: {
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
            },
            success: function(response) {
                if (response.success) {
                    $('#restoreModal').modal('hide');
                    
                    // Show success modal
                    var userName = $('#restoreUserName').text();
                    $('#successUserName').text(userName);
                    $('#successModal').modal('show');
                } else {
                    alert('Error: ' + response.message);
                    btn.html(originalText).prop('disabled', false);
                }
            },
            error: function(xhr, status, error) {
                console.error('Restore error:', error);
                console.error('XHR Status:', xhr.status);
                console.error('XHR Response:', xhr.responseText);
                
                var errorMsg = 'An error occurred while restoring the user.';
                if (xhr.responseText) {
                    try {
                        var response = JSON.parse(xhr.responseText);
                        errorMsg = response.message || errorMsg;
                    } catch(e) {
                        errorMsg += ' Status: ' + xhr.status;
                    }
                }
                
                alert(errorMsg);
                btn.html(originalText).prop('disabled', false);
            }
        });
    });
});
</script>

<?= $this->endSection() ?>
