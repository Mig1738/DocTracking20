<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Mobile View -->
<div class="mobile-profile-container">
    <div class="mobile-profile-card">
        <form id="mobileProfileForm">
            <?= csrf_field() ?>
            
            <div class="mobile-form-group">
                <label class="mobile-form-label">First Name</label>
                <input type="text" class="mobile-form-control" name="first_name" value="<?= esc($user['first_name']) ?>" required>
            </div>
            
            <div class="mobile-form-group">
                <label class="mobile-form-label">Middle Name</label>
                <input type="text" class="mobile-form-control" name="middle_name" value="<?= esc($user['middle_name'] ?? '') ?>" placeholder="Optional">
            </div>
            
            <div class="mobile-form-group">
                <label class="mobile-form-label">Last Name</label>
                <input type="text" class="mobile-form-control" name="last_name" value="<?= esc($user['last_name']) ?>" required>
            </div>
            
            <div class="mobile-form-group">
                <label class="mobile-form-label">Suffix</label>
                <select class="mobile-form-control" name="suffix">
                    <option value="" <?= empty($user['suffix']) ? 'selected' : '' ?>>Select Suffix</option>
                    <option value="Sr." <?= ($user['suffix'] ?? '') === 'Sr.' ? 'selected' : '' ?>>Sr.</option>
                    <option value="Jr." <?= ($user['suffix'] ?? '') === 'Jr.' ? 'selected' : '' ?>>Jr.</option>
                    <option value="II" <?= ($user['suffix'] ?? '') === 'II' ? 'selected' : '' ?>>II</option>
                    <option value="III" <?= ($user['suffix'] ?? '') === 'III' ? 'selected' : '' ?>>III</option>
                    <option value="IV" <?= ($user['suffix'] ?? '') === 'IV' ? 'selected' : '' ?>>IV</option>
                </select>
            </div>
            
            <div class="mobile-form-group">
                <label class="mobile-form-label">Employee Number</label>
                <input type="text" class="mobile-form-control" name="employee_number" value="<?= esc($user['employee_number']) ?>" <?= ($userRole === 'staff') ? 'readonly' : '' ?> style="<?= ($userRole === 'staff') ? 'background: #f5f5f5;' : '' ?>">
            </div>
            
            <div class="mobile-form-group">
                <label class="mobile-form-label">Birthday</label>
                <input type="date" class="mobile-form-control" name="birthday" value="<?= esc($user['birthday'] ?? '') ?>">
            </div>
            
            <div class="mobile-form-group">
                <label class="mobile-form-label">New Password</label>
                <input type="password" class="mobile-form-control" name="password" placeholder="Leave blank to keep current password" minlength="6">
            </div>
            
            <div class="mobile-form-group">
                <label class="mobile-form-label">Confirm New Password</label>
                <input type="password" class="mobile-form-control" id="mobile-confirm-password-field" placeholder="Confirm new password">
            </div>
            
            <button type="submit" class="mobile-save-btn">
                Save Changes
            </button>
        </form>
    </div>
</div>

<!-- Desktop View -->
<div class="container-fluid desktop-profile-container">
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <form id="profileForm">
                        <?= csrf_field() ?>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="first_name" name="first_name"
                                       value="<?= esc($user['first_name']) ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="middle_name" class="form-label">Middle Name</label>
                                <input type="text" class="form-control" id="middle_name" name="middle_name"
                                       value="<?= esc($user['middle_name'] ?? '') ?>" placeholder="Optional">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="last_name" name="last_name"
                                       value="<?= esc($user['last_name']) ?>">
                            </div>

                        <div class="row">
                            <div class="col-lg-6 mb-3">
                                <label for="suffix" class="form-label">Suffix</label>
                                <select class="form-control" id="suffix" name="suffix">
                                    <option value="" <?= empty($user['suffix']) ? 'selected' : '' ?>> </option>
                                    <option value="Sr." <?= ($user['suffix'] ?? '') === 'Sr.' ? 'selected' : '' ?>>Sr.</option>
                                    <option value="Jr." <?= ($user['suffix'] ?? '') === 'Jr.' ? 'selected' : '' ?>>Jr.</option>
                                    <option value="II" <?= ($user['suffix'] ?? '') === 'II' ? 'selected' : '' ?>>II</option>
                                    <option value="III" <?= ($user['suffix'] ?? '') === 'III' ? 'selected' : '' ?>>III</option>
                                    <option value="IV" <?= ($user['suffix'] ?? '') === 'IV' ? 'selected' : '' ?>>IV</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="employee_number" class="form-label">Employee Number</label>
                                <input type="text" class="form-control" id="employee_number" name="employee_number" 
                                       value="<?= esc($user['employee_number']) ?>" 
                                       <?= ($userRole === 'staff') ? 'readonly' : '' ?>>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="birthday" class="form-label">Birthday</label>
                                <input type="date" class="form-control" id="birthday" name="birthday"
                                       value="<?= esc($user['birthday'] ?? '') ?>">
                            </div>
                        </div>

                            <?php if ($userRole === 'admin' || $userRole === 'dev'): ?>
                                    <div class="col-md-6 mb-3">
                                        <label for="department_id" class="form-label">Department</label>
                                        <select class="form-control" id="department_id" name="department_id">
                                            <option value="">Select Department</option>
                                            <?php foreach ($departments as $dept): ?>
                                                <option value="<?= esc($dept['id']) ?>"
                                                        <?= ($user['department_id'] == $dept['id']) ? 'selected' : '' ?>>
                                                    <?= esc($dept['office_name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                            <?php else: ?>
                            <?php endif; ?>
                                <div class="col-md-6 mb-3">

                                    <?php if ($userRole === 'admin' || $userRole === 'dev'): ?>
                                    <label for="role" class="form-label">Access Level</label>
                                        <select class="form-control" id="role" name="role">
                                            <option value="staff" <?= ($user['role'] === 'staff') ? 'selected' : '' ?>>Staff</option>
                                            <option value="admin" <?= ($user['role'] === 'admin') ? 'selected' : '' ?>>Admin</option>
                                            <?php if ($userRole === 'dev'): ?>
                                                <option value="dev" <?= ($user['role'] === 'dev') ? 'selected' : '' ?>>Developer</option>
                                            <?php endif; ?>
                                        </select>
                                    <?php else: ?>
                                    <div class="col-md-6 mb-3"
                                        <input type="text" class="form-control" value="<?= ucfirst($user['role']) ?>" readonly>
                                        <input type="hidden" name="role" value="<?= esc($user['role']) ?>">
                                </div>
                                    <?php endif; ?>
                                </div>
                            </div>


                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">New Password</label>
                                <input type="password" class="form-control" id="password" name="password" 
                                       placeholder="Leave blank to keep current password" minlength="6">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="confirm_password" class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" id="confirm_password" 
                                       placeholder="Confirm new password">
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                Save Changes
                            </button>
                            <a href="<?= base_url('/dashboard') ?>" class="btn btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Details</h6>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <h5 class="mb-1"><?= esc($user['first_name'] . ' ' . $user['middle_name'] . ' ' . $user['last_name']. ' '. $user['suffix']) ?></h5>
                        <p class="text-muted mb-0"><?= ucfirst($user['role']) ?></p>
                        <p class="text-muted small"><?= esc($user['office_name'] ?? 'No Department') ?></p>
                    </div>
                    <hr>
                    <div class="small">
                        <p class="mb-2"><strong>Employee Number:</strong><br><?= esc($user['employee_number']) ?></p>
                        <?php if (!empty($user['birthday'])): ?>
                        <p class="mb-2"><strong>Birthday:</strong><br><?= date('F d, Y', strtotime($user['birthday'])) ?></p>
                        <?php endif; ?>
                        <?php if (!empty($user['last_login'])): ?>
                        <p class="mb-0"><strong>Last Login:</strong><br><?= date('M d, Y g:i A', strtotime($user['last_login'])) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Custom Select2 Styling -->
<style>
.select2-container--bootstrap-5 .select2-selection {
    min-height: 38px;
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
}

.select2-container--bootstrap-5 .select2-selection--single {
    height: 38px;
    line-height: 38px;
}

.select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
    padding-left: 12px;
    padding-right: 20px;
    color: #495057;
}

.select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
    height: 36px;
    right: 3px;
}

.select2-container--bootstrap-5.select2-container--focus .select2-selection {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.select2-dropdown {
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
}

.select2-container--bootstrap-5 .select2-results__option--highlighted {
    background-color: #0d6efd;
    color: white;
}

/* Mobile Select2 styling */
.mobile-profile-container .select2-container {
    width: 100% !important;
}

.mobile-profile-container .select2-selection {
    background-color: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    min-height: 44px;
}

.mobile-profile-container .select2-selection--single {
    height: 44px;
    line-height: 44px;
}
</style>

<script>
$(document).ready(function() {
    // Initialize Select2 for all dropdown fields to make them typeable/searchable
    $('#suffix').select2({
        theme: 'bootstrap-5',
        placeholder: 'Select or type suffix',
        allowClear: true,
        tags: true, // Allow custom values to be typed
        width: '100%'
    });
    
    $('#department_id').select2({
        theme: 'bootstrap-5',
        placeholder: 'Select or search department',
        allowClear: true,
        width: '100%'
    });
    
    // Role/Access Level dropdown - keep as regular dropdown (not typeable)
    // $('#role').select2() - commented out to keep as standard dropdown
    
    // Initialize Select2 for mobile dropdowns
    $('.mobile-form-control[name="suffix"]').select2({
        theme: 'bootstrap-5',
        placeholder: 'Select or type suffix',
        allowClear: true,
        tags: true, // Allow custom values to be typed
        width: '100%',
        dropdownParent: $('.mobile-profile-container')
    });

    // Desktop form submission
    $('#profileForm').on('submit', function(e) {
        e.preventDefault();

        const password = $('#password').val();
        const confirmPassword = $('#confirm_password').val();

        // Validate password match if password is provided
        if (password && password !== confirmPassword) {
            Swal.fire({
                icon: 'error',
                title: 'Password Mismatch',
                text: 'Passwords do not match',
                confirmButtonColor: '#d33',
                showClass: { popup: '', backdrop: '', icon: '' },
                hideClass: { popup: '', backdrop: '', icon: '' }
            });
            return;
        }

        // Validate password length if provided
        if (password && password.length < 6) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Password',
                text: 'Password must be at least 6 characters long',
                confirmButtonColor: '#d33',
                showClass: { popup: '', backdrop: '', icon: '' },
                hideClass: { popup: '', backdrop: '', icon: '' }
            });
            return;
        }

        const formData = $(this).serialize();

        // Show confirmation modal before saving
        Swal.fire({
            title: 'Confirm Changes',
            text: 'Are you sure you want to save these changes to your profile?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fas fa-check"></i> Yes, Save Changes',
            cancelButtonText: '<i class="fas fa-times"></i> Cancel',
            reverseButtons: true,
            showClass: {
                popup: '',
                backdrop: ''
            },
            hideClass: {
                popup: '',
                backdrop: ''
            }
        }).then((result) => {
            if (result.isConfirmed) {
                submitProfileUpdate(formData);
            }
        });
    });
    
    // Mobile form submission
    $('#mobileProfileForm').on('submit', function(e) {
        e.preventDefault();
        
        const password = $('[name="password"]', this).val();
        const confirmPassword = $('#mobile-confirm-password-field').val();
        
        // Validate password match if password is provided
        if (password && password !== confirmPassword) {
            Swal.fire({
                icon: 'error',
                title: 'Password Mismatch',
                text: 'Passwords do not match',
                confirmButtonColor: '#d33'
            });
            return;
        }
        
        // Validate password length if provided
        if (password && password.length < 6) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Password',
                text: 'Password must be at least 6 characters long',
                confirmButtonColor: '#d33'
            });
            return;
        }
        
        const formData = $(this).serialize();
        
        Swal.fire({
            title: 'Confirm Changes',
            text: 'Save changes to your profile?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, Save',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                submitProfileUpdate(formData);
            }
        });
    });
    
    function submitProfileUpdate(formData) {
        $.ajax({
            url: '<?= base_url('/profile/update') ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            beforeSend: function() {
                Swal.fire({
                    title: 'Updating Profile...',
                    html: '<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    showClass: { popup: '', backdrop: '' },
                    hideClass: { popup: '', backdrop: '' }
                });
            },
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        confirmButtonColor: '#28a745',
                        timer: 2000,
                        showClass: { popup: '', backdrop: '', icon: '' },
                        hideClass: { popup: '', backdrop: '', icon: '' }
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Update Failed',
                        text: response.message,
                        confirmButtonColor: '#d33',
                        showClass: { popup: '', backdrop: '', icon: '' },
                        hideClass: { popup: '', backdrop: '', icon: '' }
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Connection Error',
                    text: 'An error occurred while updating your profile.',
                    confirmButtonColor: '#d33',
                    showClass: { popup: '', backdrop: '', icon: '' },
                    hideClass: { popup: '', backdrop: '', icon: '' }
                });
            }
        });
    }
});
</script>
<?= $this->endSection() ?>
