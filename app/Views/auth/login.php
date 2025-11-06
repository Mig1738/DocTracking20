<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Login - City Government of Binan</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= base_url('assets/logo.png') ?>">

    <!-- Custom fonts for this template (Local)-->
    <link href="<?= base_url('assets/css/font-awesome.min.css') ?>" rel="stylesheet" type="text/css">
    <!-- Google Fonts (Local) -->
    <link href="<?= base_url('assets/fonts/nunito.css') ?>" rel="stylesheet">

    <!-- Bootstrap CSS (Local) -->
    <link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    
    <!-- Custom styles for this template-->
    <link href="<?= base_url('assets/css/sb-admin-2.min.css') ?>" rel="stylesheet">
    
    <!-- Consolidated Custom CSS -->
    <link href="<?= base_url('assets/css/consolidated.css') ?>" rel="stylesheet">
    
</head>
<body class="bg-gradient-primary">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <img src="<?= base_url('assets/logo.png?_t=' . time()) ?>" alt="City of Binan Logo" class="login-logo">
                                        <h1 class="h4 text-gray-900 mb-4">Document Tracking System</h1>
                                        <p class="text-gray-600 mb-4">City Government of Binan</p>
                                    </div>
                                    <!-- Fixed Alert Container -->
                                    <div id="alertContainer" style="min-height: 70px; margin-bottom: 1rem;">
                                        <!-- Alerts will be inserted here -->
                                    </div>
                                    <form class="user" id="loginForm" novalidate>
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-user"
                                                id="employee_number" name="employee_number" placeholder="Enter Employee Number..." required>
                                            <div class="invalid-feedback" id="employee_number-error"></div>
                                        </div>
                                        <div class="form-group">
                                            <input type="password" class="form-control form-control-user"
                                                id="password" name="password" placeholder="Password" required>
                                            <div class="invalid-feedback" id="password-error"></div>
                                        </div>
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox small">
                                                <input type="checkbox" class="custom-control-input" id="rememberMe" name="remember">
                                                <label class="custom-control-label" for="rememberMe">Remember
                                                    Me</label>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-user btn-block" id="loginBtn">
                                            <span class="spinner-border spinner-border-sm d-none" id="loginSpinner"></span>
                                            <i class="fas fa-sign-in-alt fa-sm fa-fw mr-2"></i>Login
                                        </button>
                                    </form>
                                    <hr>
                                    <div class="text-center">
                                      
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
    
    <script>
        $(document).ready(function() {

            // Form validation
            $('#loginForm').submit(function(e) {
                e.preventDefault();
                
                if (validateForm()) {
                    submitLogin();
                }
            });

            // Real-time validation
            $('#employee_number, #password').on('blur', function() {
                validateField($(this));
            });

            // Forgot password (placeholder)
            $('#forgotPassword').click(function(e) {
                e.preventDefault();
                showAlert('info', 'Password reset functionality will be implemented soon.');
            });
        });

        function validateForm() {
            let isValid = true;
            
            // Clear previous validation
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').text('');
            
            // Validate employee number
            const employeeNumber = $('#employee_number');
            if (!validateField(employeeNumber)) {
                isValid = false;
            }
            
            // Validate password
            const password = $('#password');
            if (!validateField(password)) {
                isValid = false;
            }
            
            return isValid;
        }

        function validateField(field) {
            const value = field.val().trim();
            const fieldName = field.attr('name');
            let isValid = true;
            let errorMessage = '';

            if (!value) {
                errorMessage = 'This field is required.';
                isValid = false;
            } else if (fieldName === 'employee_number') {
                if (value.length < 3) {
                    errorMessage = 'Employee number must be at least 3 characters long.';
                    isValid = false;
                }
            } else if (fieldName === 'password' && value.length < 6) {
                errorMessage = 'Password must be at least 6 characters long.';
                isValid = false;
            }

            if (!isValid) {
                field.addClass('is-invalid');
                $('#' + fieldName + '-error').text(errorMessage);
            } else {
                field.removeClass('is-invalid');
            }

            return isValid;
        }

        function submitLogin() {
            const loginBtn = $('#loginBtn');
            const spinner = $('#loginSpinner');
            
            // Show loading state
            loginBtn.prop('disabled', true);
            spinner.removeClass('d-none');
            
            $.ajax({
                url: '<?= base_url('/auth/login') ?>',
                type: 'POST',
                data: $('#loginForm').serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        showAlert('success', response.message);
                        
                        // Add success animation
                        loginBtn.html('<i class="bi bi-check-circle me-2"></i>Success!');
                        loginBtn.removeClass('btn-login').addClass('btn-success');
                        
                        // Redirect after delay
                        setTimeout(function() {
                            window.location.href = response.redirect;
                        }, 1500);
                    } else {
                        showAlert('danger', response.message);
                        
                        // Show field errors if any
                        if (response.errors) {
                            Object.keys(response.errors).forEach(function(field) {
                                $('#' + field).addClass('is-invalid');
                                $('#' + field + '-error').text(response.errors[field]);
                            });
                        }
                        
                        // Reset button
                        resetLoginButton();
                    }
                },
                error: function(xhr) {
                    let errorMessage = 'An error occurred. Please try again.';
                    
                    if (xhr.status === 401) {
                        errorMessage = 'Invalid email or password.';
                    } else if (xhr.status === 429) {
                        errorMessage = 'Too many login attempts. Please try again later.';
                    } else if (xhr.status === 500) {
                        errorMessage = ' Incorrect password. please try again.';
                    }
                    
                    showAlert('danger', errorMessage);
                    resetLoginButton();
                },
                complete: function() {
                    // This runs after success or error
                }
            });
        }

        function resetLoginButton() {
            const loginBtn = $('#loginBtn');
            const spinner = $('#loginSpinner');
            
            setTimeout(function() {
                loginBtn.prop('disabled', false);
                spinner.addClass('d-none');
                loginBtn.html('<i class="bi bi-box-arrow-in-right me-2"></i>Sign In');
                loginBtn.removeClass('btn-success').addClass('btn-login');
            }, 2000);
        }

        function showAlert(type, message) {
            const alertClass = type === 'success' ? 'alert-success' : 
                             type === 'danger' ? 'alert-danger' : 
                             type === 'warning' ? 'alert-warning' : 'alert-info';
            
            const iconClass = type === 'success' ? '' : 
                            type === 'danger' ? '' : 
                            type === 'warning' ? 'exclamation-triangle' : 'info-circle';
            
            const iconHtml = iconClass ? `<i class="fas fa-${iconClass} me-2"></i>` : '';
            
            const alertHtml = `
                <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                    ${iconHtml}${message}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            `;
            
            // Remove existing alerts
            $('#alertContainer .alert').remove();
            
            // Add new alert to the fixed container
            $('#alertContainer').html(alertHtml);
            
            // Auto-hide after 5 seconds
            setTimeout(function() {
                $('#alertContainer .alert').fadeOut();
            }, 5000);
        }
    </script>
</body>
</html>
