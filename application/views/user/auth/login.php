<section class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <a href="<?php echo site_url(''); ?>" class="logo" style="display: block; margin-bottom: 20px;">
                INI<span>RENT</span>
            </a>
            <h1 class="auth-title">Selamat Datang</h1>
            <p class="auth-subtitle">Masukkan email dan password untuk masuk ke akun Anda</p>
        </div>

        <!-- Flash Messages -->
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> 
                <span><?php echo $this->session->flashdata('success'); ?></span>
            </div>
        <?php endif; ?>
        
        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo $this->session->flashdata('error'); ?></span>
            </div>
        <?php endif; ?>

        <form action="<?php echo site_url('user/auth/login_process'); ?>" method="POST">
            <div class="form-group">
                <label class="form-label">Email</label>
                <div class="input-icon-wrapper">
                    <i class="fas fa-envelope"></i>
                    <input type="email" class="form-control" name="email" placeholder="nama@email.com" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-icon-wrapper">
                    <i class="fas fa-lock"></i>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                    <button type="button" class="input-group-append" id="togglePassword">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <label style="display: flex; align-items: center; gap: 8px; font-size: 0.9rem; cursor: pointer;">
                    <input type="checkbox" name="remember" style="width: 16px; height: 16px;"> Ingat saya
                </label>
                <a href="<?php echo site_url('user/auth/forgot_password'); ?>" style="font-size: 0.9rem; font-weight: 600; color: var(--primary);">
                    Lupa password?
                </a>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px;">
                <i class="fas fa-sign-in-alt" style="margin-right: 10px;"></i> Masuk Sekarang
            </button>

            <div class="text-center" style="margin-top: 30px; font-size: 0.95rem; color: var(--secondary);">
                Belum punya akun? 
                <a href="<?php echo site_url('user/auth/register'); ?>" style="font-weight: 700; color: var(--primary);">
                    Daftar Sekarang
                </a>
            </div>
        </form>
    </div>
</section>

<script>
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('password');
        const icon = this.querySelector('i');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('fa-eye');     
            icon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });
</script>

