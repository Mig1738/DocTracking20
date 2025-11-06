<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<link href="<?= base_url('assets/css/select2.min.css') ?>" rel="stylesheet" />
<link href="<?= base_url('assets/css/select2-bootstrap-5-theme.min.css') ?>" rel="stylesheet" />
<link href="<?= base_url('assets/css/consolidated.css') ?>'" />

<style>
/* Fix modal stacking - ensure confirmation modal appears above edit modal */
.modal-backdrop.show:nth-of-type(2) {
    z-index: 1060;
}
#confirmModal {
    z-index: 1070;
}
#editUserModal {
    z-index: 1050;
}
</style>

<!-- All CSS moved to consolidated.css - MOBILE CARD VIEW STYLES section -->

<div class="container-fluid">
    <!-- Users Table Card -->
    <div class="card shadow mb-0">
        <div class="card-header py-3 d-flex justify-content-between align-items-center flex-column flex-md-row">
            <div class="d-flex align-items-center w-50 mb-2 mb-md-0">
                <label for="advancedSearchInput" class="mb-0 text-nowrap mr-2">Advanced Search:</label>
                <input type="text" id="advancedSearchInput" class="form-control form-control-sm w-100" placeholder="Advance Search">
            </div>
            <div class="d-flex align-items-center w-100 w-md-auto">
                <label for="searchInput" class="mb-0 mr-2">Search:</label>
                <input type="text" id="searchInput" class="form-control form-control-sm mr-2 w-100" placeholder="Search table...">
                <?php if (session()->get('role') === 'dev' || session()->get('role') === 'admin'): ?>
                <button class="btn btn-success mt-2 text-nowrap mt-md-0" data-toggle="modal" data-target="#addUserModal">
                    Add New User
                </button>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body">
            <!-- Desktop Table View -->
            <div class="table-responsive desktop-table-view">
                <table id="usersTable2" class="table table-hover" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>Employee Number</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Account Status</th>
                            <th>Role</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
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
                                    <span class="badge badge-info"><?= esc($user['department_name']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">No Department</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php 
                                $status = $user['account_status'] ?? 'active';
                                $statusBadge = $status === 'active' ? 'badge-success' : 'badge-danger';
                                $statusText = $status === 'active' ? 'Active' : 'Deactivated';
                                ?>
                                <span class="badge <?= $statusBadge ?>">
                                    <?= $statusText ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-<?= $user['role'] === 'admin' ? 'primary' : ($user['role'] === 'dev' ? 'danger' : 'success') ?>">
                                    <?= ucfirst(esc($user['role'])) ?>
                                </span>
                            </td>
                            <td><div class ="btn-group" role="group">
                                <button class="btn btn-sm btn-edit f-color-white edit-btn"
                                        data-id="<?= $user['id'] ?>"
                                        data-firstname="<?= esc($user['first_name']) ?>"
                                        data-lastname="<?= esc($user['last_name']) ?>"
                                        data-middlename="<?= esc($user['middle_name'] ?? '') ?>"
                                        data-suffix="<?= esc($user['suffix'] ?? '') ?>"
                                        data-empnumber="<?= esc($user['employee_number']) ?>"
                                        data-birthday="<?= esc($user['birthday'] ?? '') ?>"
                                        data-role="<?= esc($user['role']) ?>"
                                        data-deptid="<?= esc($user['department_id'] ?? '') ?>"
                                        data-status="<?= esc($user['account_status'] ?? 'active') ?>"
                                        title="Edit User">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <?php
                                // Hide delete button if current user is admin and target user is also admin
                                $currentUserRole = session()->get('role');
                                $canDelete = !($currentUserRole === 'admin' && $user['role'] === 'admin');
                                ?>
                                <?php if ($canDelete): ?>
                                <button class="btn btn-sm btn-danger archive-btn"
                                        data-id="<?= $user['id'] ?>"
                                        title="Archive User">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Mobile Card View -->
            <div class="mobile-card-view" id="mobileUsersView" style="display: none;">
                <?php foreach ($users as $user): ?>
                <div class="mobile-user-card" data-search-text="<?= strtolower(esc($user['first_name']) . ' ' . esc($user['last_name']) . ' ' . esc($user['employee_number'])) ?>">
                    <div class="mobile-user-card-header">
                        <h3 class="mobile-user-card-title">
                            <?= esc($user['first_name']) ?> 
                            <?= !empty($user['middle_name']) ? esc(substr($user['middle_name'], 0, 1)) . '.' : '' ?> 
                            <?= esc($user['last_name']) ?>
                            <?= !empty($user['suffix']) ? ' ' . esc($user['suffix']) : '' ?>
                        </h3>
                        <span class="badge badge-<?= $user['role'] === 'admin' ? 'primary' : ($user['role'] === 'dev' ? 'danger' : 'success' ) ?>">
                            <?= ucfirst(esc($user['role'])) ?>
                        </span>
                    </div>
                    <div class="mobile-user-card-body">
                        <div class="mobile-user-card-row">
                            <span class="mobile-user-card-label">Employee #</span>
                            <span class="mobile-user-card-value"><?= esc($user['employee_number']) ?></span>
                        </div>
                        <div class="mobile-user-card-row">
                            <span class="mobile-user-card-label">Department</span>
                            <span class="mobile-user-card-value">
                                <?php if (!empty($user['department_name'])): ?>
                                    <span class="badge badge-info"><?= esc($user['department_name']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">No Department</span>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="mobile-user-card-row">
                            <span class="mobile-user-card-label">Status</span>
                            <span class="mobile-user-card-value">
                                <?php 
                                $status = $user['account_status'] ?? 'active';
                                $statusBadge = $status === 'active' ? 'badge-success' : 'badge-danger';
                                $statusText = $status === 'active' ? 'Active' : 'Deactivated';
                                ?>
                                <span class="badge <?= $statusBadge ?>">
                                    <?= $statusText ?>
                                </span>
                            </span>
                        </div>
                    </div>
                    <div class="mobile-user-card-actions">
                        <button class="btn btn-sm btn-info edit-btn"
                                data-id="<?= $user['id'] ?>"
                                data-firstname="<?= esc($user['first_name']) ?>"
                                data-lastname="<?= esc($user['last_name']) ?>"
                                data-middlename="<?= esc($user['middle_name'] ?? '') ?>"
                                data-suffix="<?= esc($user['suffix'] ?? '') ?>"
                                data-empnumber="<?= esc($user['employee_number']) ?>"
                                data-birthday="<?= esc($user['birthday'] ?? '') ?>"
                                data-role="<?= esc($user['role']) ?>"
                                data-deptid="<?= esc($user['department_id'] ?? '') ?>"
                                data-status="<?= esc($user['account_status'] ?? 'active') ?>">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <?php
                        $currentUserRole = session()->get('role');
                        $canDelete = !($currentUserRole === 'admin' && $user['role'] === 'admin');
                        ?>
                        <?php if ($canDelete): ?>
                        <button class="btn btn-sm btn-danger archive-btn" data-id="<?= $user['id'] ?>">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    Add New User
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="addUserForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="first_name" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Middle Name</label>
                                <input type="text" class="form-control" name="middle_name">
                            </div>
                        </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Last Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="last_name" required>
                        </div>
                    </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Suffix</label>
                                <select class="form-control" name="suffix">
                                    <option value="">Select Suffix</option>
                                    <option value="Jr.">Jr.</option>
                                    <option value="Sr.">Sr.</option>
                                    <option value="II">II</option>
                                    <option value="III">III</option>
                                    <option value="IV">IV</option>
                                    <option value="V">V</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Employee Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="employee_number" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Birthday</label>
                                <input type="date" class="form-control" name="birthday">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" name="password" id="add_password" required minlength="6">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="add_confirm_password" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Role <span class="text-danger">*</span></label>
                                <select class="form-control" name="role" required>
                                    <option value="">Select Role</option>
                                    <option value="staff">Staff</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Department</label>
                                <select class="form-control" name="department_id" id="add_department">
                                    <option value="">Select Department</option>
                                    <?php foreach ($departments as $dept): ?>
                                        <option value="<?= esc($dept['id']) ?>"><?= esc($dept['office_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        Save User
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
                <h5 class="modal-title" id="confirmModalTitle">Delete User</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="confirmModalMessage">Are you sure you want to proceed?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="confirmModalBtn">OK</button>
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
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Error</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="errorModalMessage">An error occurred. Please try again.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    Edit User
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="editUserForm">
                <input type="hidden" name="user_id" id="edit_user_id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Last Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="last_name" id="edit_last_name" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="first_name" id="edit_first_name" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Middle Name</label>
                                <input type="text" class="form-control" name="middle_name" id="edit_middle_name">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Suffix</label>
                                <select class="form-control" name="suffix" id="edit_suffix">
                                    <option value="">Select Suffix</option>
                                    <option value="Jr.">Jr.</option>
                                    <option value="Sr.">Sr.</option>
                                    <option value="II">II</option>
                                    <option value="III">III</option>
                                    <option value="IV">IV</option>
                                    <option value="V">V</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Employee Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="employee_number" id="edit_employee_number" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Birthday</label>
                                <input type="date" class="form-control" name="birthday" id="edit_birthday">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Password <small class="text-muted">(Leave blank to keep current)</small></label>
                                <input type="password" class="form-control" name="password" id="edit_password" minlength="6">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Confirm Password</label>
                                <input type="password" class="form-control" id="edit_confirm_password">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Role <span class="text-danger">*</span></label>
                                <select class="form-control" name="role" id="edit_role" required>
                                    <option value="">Select Role</option>
                                    <option value="staff">Staff</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Department</label>
                                <select class="form-control" name="department_id" id="edit_department">
                                    <option value="">Select Department</option>
                                    <?php foreach ($departments as $dept): ?>
                                        <option value="<?= esc($dept['id']) ?>"><?= esc($dept['office_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <!-- Inline Alert Messages -->
                    <div id="edit_modal_alert" class="alert alert-dismissible fade show" role="alert" style="display: none;">
                        <strong id="edit_modal_alert_title"></strong>
                        <p id="edit_modal_alert_message" class="mb-0"></p>
                        <button type="button" class="close text-white" onclick="$('#edit_modal_alert').slideUp();">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Account Status</label>
                                <div class="mb-2">
                                    <span id="current_status_text" class="badge badge-success">Active</span>
                                </div>
                                <small class="form-text text-muted">Deactivated accounts cannot log in until reactivated.</small>
                                <div id="status_confirm_section" class="mt-3 p-3 border rounded" style="display: none; background-color: #fff3cd;">
                                    <p class="mb-2" id="status_confirm_message"></p>
                                    <button type="button" class="btn btn-sm btn-danger" id="status_confirm_yes">Yes, Proceed</button>
                                    <button type="button" class="btn btn-sm btn-secondary" id="status_confirm_no">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger text-white" id="deactivate_btn">
                        Deactivate Account
                    </button>
                    <button type="button" class="btn btn-success text-white" id="activate_btn" style="display: none;">
                        Activate Account
                    </button>
                    <button type="submit" class="btn btn-success text-white">
                        Update User
                    </button>
                </div>
            </form>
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
$(document).ready(function() {
    // Initialize Select2 on department dropdowns
    $('#add_department').select2({
        theme: 'bootstrap-5',
        placeholder: 'Select Department',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#addUserModal')
    });
    
    $('#edit_department').select2({
        theme: 'bootstrap-5',
        placeholder: 'Select Department',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#editUserModal')
    });
    
    // Initialize DataTable
    const table = $('#usersTable2').DataTable({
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
    function filterMobileUsers(searchTerm) {
        const cards = $('.mobile-user-card');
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
            filterMobileUsers(searchValue);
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
    
    // Function to show inline alert in edit modal
    function showEditModalAlert(type, title, message) {
        const alertBox = $('#edit_modal_alert');
        alertBox.removeClass('alert-success alert-danger alert-warning alert-info');
        
        if (type === 'success') {
            alertBox.addClass('alert-success');
        } else if (type === 'error') {
            alertBox.addClass('alert-danger');
        } else if (type === 'warning') {
            alertBox.addClass('alert-warning');
        } else {
            alertBox.addClass('alert-info');
        }
        
        $('#edit_modal_alert_title').text(title);
        $('#edit_modal_alert_message').html(message);
        alertBox.slideDown();
        
        // Auto-hide success messages after 3 seconds
        if (type === 'success') {
            setTimeout(function() {
                alertBox.slideUp();
            }, 3000);
        }
    }
    
    // Edit button click handler (works for both desktop table and mobile cards)
    $(document).on('click', '.edit-btn', function() {
        const btn = $(this);
        
        $('#edit_user_id').val(btn.data('id'));
        $('#edit_first_name').val(btn.data('firstname'));
        $('#edit_last_name').val(btn.data('lastname'));
        $('#edit_middle_name').val(btn.data('middlename'));
        $('#edit_suffix').val(btn.data('suffix'));
        $('#edit_employee_number').val(btn.data('empnumber'));
        $('#edit_birthday').val(btn.data('birthday'));
        $('#edit_role').val(btn.data('role'));
        $('#edit_department').val(btn.data('deptid'));
        
        // Set account status
        const status = btn.data('status') || 'active';
        updateStatusDisplay(status);
        
        $('#edit_password').val('');
        $('#edit_confirm_password').val('');
        
        // Hide any previous alerts
        $('#edit_modal_alert').hide();
        
        $('#editUserModal').modal('show');
    });
    
    // Function to update status display
    function updateStatusDisplay(status) {
        if (status === 'active') {
            $('#current_status_text').removeClass('badge-danger').addClass('badge-success').text('Active');
            $('#deactivate_btn').show().prop('disabled', false);
            $('#activate_btn').hide().prop('disabled', false);
        } else {
            $('#current_status_text').removeClass('badge-success').addClass('badge-danger').text('Deactivated');
            $('#deactivate_btn').hide().prop('disabled', false);
            $('#activate_btn').show().prop('disabled', false);
        }
        $('#status_confirm_section').hide();
        $('#edit_modal_alert').hide();
    }
    
    // Deactivate button handler
    $('#deactivate_btn').on('click', function() {
        $('#status_confirm_message').html('<strong>Are you sure you want to deactivate this account?</strong><br>The user will not be able to log in until reactivated.');
        $('#status_confirm_section').slideDown();
        $(this).prop('disabled', true);
    });
    
    // Activate button handler
    $('#activate_btn').on('click', function() {
        $('#status_confirm_message').html('<strong>Are you sure you want to activate this account?</strong><br>The user will be able to log in again.');
        $('#status_confirm_section').slideDown();
        $(this).prop('disabled', true);
    });
    
    // Status confirmation - Yes button
    $('#status_confirm_yes').on('click', function() {
        const userId = $('#edit_user_id').val();
        
        $.ajax({
            url: '<?= base_url('/users2/toggleStatus/') ?>' + userId,
            type: 'POST',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    updateStatusDisplay(response.new_status);
                    $('#status_confirm_section').slideUp();
                    showEditModalAlert('success', 'Success!', response.message);
                    
                    // Reload page after 2 seconds
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                } else {
                    $('#status_confirm_section').slideUp();
                    showEditModalAlert('error', 'Error!', response.message);
                }
            },
            error: function() {
                $('#status_confirm_section').slideUp();
                showEditModalAlert('error', 'Error!', 'An error occurred. Please try again.');
            }
        });
    });
    
    // Status confirmation - Cancel button
    $('#status_confirm_no').on('click', function() {
        $('#status_confirm_section').slideUp();
        $('#deactivate_btn').prop('disabled', false);
        $('#activate_btn').prop('disabled', false);
    });
    
    // Archive button click handler (works for both desktop table and mobile cards)
    $(document).on('click', '.archive-btn', function() {
        const userId = $(this).data('id');
        
        // Show confirmation modal - always say "delete" for all users
        $('#confirmModalMessage').text('Are you sure you want to delete this user?');
        $('#confirmModal').modal('show');
        
        // Handle confirmation
        $('#confirmModalBtn').off('click').on('click', function() {
            $('#confirmModal').modal('hide');
            
            $.ajax({
                url: '<?= base_url('/users2/delete/') ?>' + userId,
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Always show "deleted" message for all users
                        $('#successModalMessage').text('User deleted successfully!');
                        $('#successModal').modal('show');
                        $('#successModal').on('hidden.bs.modal', function() {
                            location.reload();
                        });
                    } else {
                        $('#errorModalMessage').text('Error: ' + response.message);
                        $('#errorModal').modal('show');
                    }
                },
                error: function() {
                    $('#errorModalMessage').text('An error occurred. Please try again.');
                    $('#errorModal').modal('show');
                }
            });
        });
    });
    
    // Add user form submission
    $('#addUserForm').on('submit', function(e) {
        e.preventDefault();
        
        const password = $('#add_password').val();
        const confirmPassword = $('#add_confirm_password').val();
        
        if (password !== confirmPassword) {
            $('#errorModalMessage').text('Passwords do not match!');
            $('#errorModal').modal('show');
            return;
        }
        
        $.ajax({
            url: '<?= base_url('/users2/createEmployee') ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#addUserModal').modal('hide');
                    $('#successModalMessage').text('User created successfully!');
                    $('#successModal').modal('show');
                    $('#successModal').on('hidden.bs.modal', function() {
                        location.reload();
                    });
                } else {
                    // Show specific validation errors if available
                    let errorMessage = response.message || 'Validation failed';
                    if (response.errors && typeof response.errors === 'object') {
                        const errorList = Object.values(response.errors);
                        if (errorList.length > 0) {
                            // Make error messages more user-friendly
                            errorMessage = errorList.map(function(error) {
                                return error
                                    .replace('employee_number', 'Employee Number')
                                    .replace('first_name', 'First Name')
                                    .replace('last_name', 'Last Name')
                                    .replace('middle_name', 'Middle Name')
                                    .replace('_', ' ');
                            }).join('<br>');
                        }
                    }
                    
                    $('#errorModalMessage').html(errorMessage);
                    $('#errorModal').modal('show');
                }
            },
            error: function() {
                $('#errorModalMessage').text('An error occurred. Please try again.');
                $('#errorModal').modal('show');
            }
        });
    });
    
    // Edit user form submission
    $('#editUserForm').on('submit', function(e) {
        e.preventDefault();
        
        const password = $('#edit_password').val();
        const confirmPassword = $('#edit_confirm_password').val();
        
        if (password && password !== confirmPassword) {
            showEditModalAlert('error', 'Error!', 'Passwords do not match!');
            return;
        }
        
        const userId = $('#edit_user_id').val();
        
        $.ajax({
            url: '<?= base_url('/users2/update/') ?>' + userId,
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showEditModalAlert('success', 'Success!', 'User updated successfully!');
                    
                    // Reload page after 2 seconds
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                } else {
                    // Show specific validation errors if available
                    let errorMessage = response.message;
                    if (response.errors && typeof response.errors === 'object') {
                        const errorList = Object.values(response.errors);
                        if (errorList.length > 0) {
                            errorMessage = errorList.join('<br>');
                        }
                    }
                    showEditModalAlert('error', 'Error!', errorMessage);
                }
            },
            error: function() {
                showEditModalAlert('error', 'Error!', 'An error occurred. Please try again.');
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
