<section class="auth-wrapper">
    <div class="auth-card" style="max-width: 800px;">
        <div class="auth-header">
            <a href="<?php echo site_url(''); ?>" class="logo" style="display: block; margin-bottom: 20px;">
                INI<span>RENT</span>
            </a>
            <h1 class="auth-title">Buat Akun Baru</h1>
            <p class="auth-subtitle">Daftar sekarang untuk mulai menyewa mobil impian Anda</p>
        </div>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo $this->session->flashdata('error'); ?></span>
            </div>
        <?php endif; ?>

        <form action="<?php echo site_url('user/auth/register_process'); ?>" method="POST" enctype="multipart/form-data">
            <div class="grid grid-2" style="gap: 20px; text-align: left;">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" class="form-control" name="nama" placeholder="Contoh: Budi Santoso" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Username *</label>
                    <input type="text" class="form-control" name="username" placeholder="username_anda" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <input type="email" class="form-control" name="email" placeholder="nama@email.com" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Nomor Telepon *</label>
                    <input type="tel" class="form-control" name="no_telepon" placeholder="0812XXXXXXXX" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Password *</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Min. 8 karakter" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Konfirmasi Password *</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Ulangi password" required>
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea class="form-control" name="alamat" rows="2" placeholder="Masukkan alamat lengkap Anda"></textarea>
                </div>
                
                <div class="form-group" style="grid-column: span 2;">
                    <label class="form-label">Foto KTP (Opsional)</label>
                    <input type="file" class="form-control" name="foto_ktp" accept="image/*">
                    <small style="color: var(--secondary); font-size: 0.8rem; margin-top: 5px; display: block;">Format: JPG, PNG. Maksimal 2MB</small>
                </div>
            </div>

            <div style="margin: 20px 0;">
                <label style="display: flex; align-items: start; gap: 10px; font-size: 0.9rem; cursor: pointer; text-align: left;">
                    <input type="checkbox" required style="margin-top: 3px; width: 18px; height: 18px;">
                    <span>Saya setuju dengan <a href="#" style="color: var(--primary); font-weight: 600;">Syarat & Ketentuan</a> serta <a href="#" style="color: var(--primary); font-weight: 600;">Kebijakan Privasi</a> yang berlaku.</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px;">
                <i class="fas fa-user-plus" style="margin-right: 10px;"></i> Daftar Sekarang
            </button>

            <div class="text-center" style="margin-top: 30px; font-size: 0.95rem; color: var(--secondary);">
                Sudah punya akun? 
                <a href="<?php echo site_url('user/auth/login'); ?>" style="font-weight: 700; color: var(--primary);">
                    Masuk Sekarang
                </a>
            </div>
        </form>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm_password');
        
        function validatePassword() {
            if (password.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity('Password tidak cocok');
            } else {
                confirmPassword.setCustomValidity('');
            }
        }
        
        password.addEventListener('change', validatePassword);
        confirmPassword.addEventListener('keyup', validatePassword);
    });
</script>