<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Rental Mobil</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #1a1f2c 0%, #2e3440 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Outfit', sans-serif;
            color: #eceff4;
        }
        
        .login-card {
            background: rgba(129, 161, 193, 0.05);
            border: 1px solid rgba(129, 161, 193, 0.15);
            border-radius: 20px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3), 0 0 15px rgba(129, 161, 193, 0.15);
            width: 100%;
            max-width: 400px;
            padding: 40px;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .login-header .logo-image {
            width: 3rem;
            height: 3rem;
            margin-bottom: 15px;
            object-fit: contain;
        }
        
        .login-header h2 {
            color: #eceff4;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .login-header p {
            color: #81a1c1;
            font-size: 0.9rem;
        }
        
        .form-control {
            background: rgba(236, 239, 244, 0.05);
            border: 1px solid rgba(129, 161, 193, 0.15);
            color: #eceff4;
        }
        
        .form-control:focus {
            border-color: #81a1c1;
            box-shadow: 0 0 0 0.2rem rgba(129, 161, 193, 0.25);
            background: rgba(236, 239, 244, 0.05);
        }
        
        .input-group-text {
            background: rgba(129, 161, 193, 0.1);
            border: 1px solid rgba(129, 161, 193, 0.15);
            color: #81a1c1;
        }
        
        .btn-login {
            background: linear-gradient(135deg, #81a1c1 0%, #5e81ac 100%);
            color: #1a1f2c;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            margin-top: 10px;
            transition: all 0.3s;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(129, 161, 193, 0.3);
        }
        
        .alert {
            border-radius: 10px;
            border: none;
            background: rgba(191, 97, 106, 0.1);
            color: #bf616a;
        }
        
        .alert-success {
            background: rgba(163, 190, 140, 0.1);
            color: #a3be8c;
        }
        
        .form-check-label {
            color: #81a1c1;
        }
        
        .footer-text {
            text-align: center;
            margin-top: 20px;
            color: #81a1c1;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <img src="<?php echo base_url('assets/img/logo.png'); ?>" alt="Logo" class="logo-image">
            <h2>INIRENT</h2>
            <p>Admin Panel Login</p>
        </div>
        
        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> <?php echo $this->session->flashdata('error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> <?php echo $this->session->flashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <form action="<?php echo site_url('admin/auth/login'); ?>" method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" class="form-control" id="email" name="email" placeholder="admin@example.com" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
                </div>
            </div>
            
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label" for="remember">Remember me</label>
            </div>
            
            <button type="submit" class="btn btn-login">
                <i class="fas fa-sign-in-alt me-2"></i> Login
            </button>
        </form>
        
        <div class="footer-text">
            <p>&copy; <?php echo date('Y'); ?> Rental Mobil System</p>
        </div>
    </div>
    
    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>