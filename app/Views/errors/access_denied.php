<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Access Denied - City Government of Binan</title>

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
    
    <style>
        .access-denied-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
        }
        
        .error-card {
            max-width: 600px;
            width: 100%;
            margin: 20px;
            border: 2px solid #dee2e6 !important;
        }
        
        .error-icon {
            font-size: 80px;
            color: #e74a3b;
            margin-bottom: 20px;
        }
        
        .error-code {
            font-size: 120px;
            font-weight: bold;
            color: #5a5c69;
            line-height: 1;
            margin-bottom: 10px;
        }
        
        .error-title {
            font-size: 28px;
            font-weight: bold;
            color: #5a5c69;
            margin-bottom: 15px;
        }
        
        .error-description {
            font-size: 16px;
            color: #858796;
            margin-bottom: 30px;
        }
        
        .btn-back {
            padding: 12px 40px;
            font-size: 16px;
            font-weight: 600;
        }
        
        @media (max-width: 576px) {
            .error-code {
                font-size: 80px;
            }
            
            .error-title {
                font-size: 22px;
            }
            
            .error-icon {
                font-size: 60px;
            }
        }
    </style>
</head>
<body>
    <div class="access-denied-container">
        <div class="card error-card shadow-lg border-0">
            <div class="card-body text-center p-5">
                <!-- Logo -->
                <img src="<?= base_url('assets/logo.png') ?>" alt="City of Binan Logo" style="width: 80px; height: 80px; margin-bottom: 20px;">
                
                <!-- Error Code -->
                <div class="error-code">403</div>
                
                <!-- Error Title -->
                <h1 class="error-title">Access Denied</h1>
                
                <!-- Error Description -->
                <p class="error-description">
                    You do not have permission to access this page.<br>
                    <strong>Admin privileges are required.</strong>
                </p>
                
                <!-- Additional Info -->
                <div class="alert alert-warning" role="alert">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    If you believe this is an error, please contact your system administrator.
                </div>
                
                <!-- Action Buttons -->
                <div class="mt-4">
                    <a href="<?= base_url('/dashboard') ?>" class="btn btn-primary btn-back">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
                    </a>
                </div>
                
                <!-- User Info (if logged in) -->
                <?php if (session()->get('user_id')): ?>
                    <div class="mt-4 text-muted small">
                        Logged in as: <strong><?= esc(session()->get('first_name')) ?> <?= esc(session()->get('last_name')) ?></strong>
                        <br>
                        Role: <strong><?= esc(ucfirst(session()->get('role'))) ?></strong>
                    </div>
                <?php endif; ?>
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
</body>
</html>
