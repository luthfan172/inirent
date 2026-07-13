<section class="dashboard-hero" style="background-image: url('<?php echo base_url('assets/img/borobudur.jpg'); ?>');">
    <div class="container">
        <div class="dashboard-title-white">
            <h1>Pengaturan Akun ⚙️</h1>
            <p>Perbarui informasi profil dan pastikan data Anda tetap akurat.</p>
        </div>
    </div>
</section>

<section class="dashboard-container">
    <div class="container">
        <div class="dashboard-grid">
            <!-- Sidebar -->
            <div class="sidebar">
                <div class="sidebar-header">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--primary); margin-bottom: 5px;"><?php echo $customer->nama; ?></h3>
                    <p style="font-size: 0.85rem; color: var(--secondary); margin-bottom: 0;"><?php echo $customer->email; ?></p>
                </div>
                
                <div class="sidebar-menu">
                    <a href="<?php echo site_url('user/profile/index'); ?>" class="sidebar-link">
                        <i class="fas fa-user-circle"></i> Profil Saya
                    </a>
                    <a href="<?php echo site_url('user/profile/orders'); ?>" class="sidebar-link">
                        <i class="fas fa-history"></i> Pesanan Saya
                    </a>
                    <a href="<?php echo site_url('user/profile/edit'); ?>" class="sidebar-link active">
                        <i class="fas fa-edit"></i> Edit Profil
                    </a>
                    <a href="<?php echo site_url('user/auth/logout'); ?>" class="sidebar-link" style="color: var(--accent);">
                        <i class="fas fa-sign-out-alt"></i> Keluar
                    </a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <div class="main-content-card shadow-lg" style="padding: 40px;">
                    <div style="margin-bottom: 35px;">
                        <h2 style="font-size: 1.8rem; font-weight: 800; color: var(--primary); margin: 0;">Pengaturan Profil</h2>
                        <p style="color: var(--secondary); margin-top: 8px;">Perbarui informasi akun dan dokumen identitas Anda.</p>
                    </div>
                    
                    <?php if($this->session->flashdata('success')): ?>
                        <div class="alert alert-success" style="margin-bottom: 30px;">
                            <i class="fas fa-check-circle" style="font-size: 1.2rem;"></i> 
                            <div><?php echo $this->session->flashdata('success'); ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger" style="margin-bottom: 30px;">
                            <i class="fas fa-exclamation-circle" style="font-size: 1.2rem;"></i> 
                            <div><?php echo $this->session->flashdata('error'); ?></div>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo site_url('user/profile/update'); ?>" method="POST" enctype="multipart/form-data">
                        <div class="grid grid-2" style="gap: 30px;">
                            <div class="form-group">
                                <label class="form-label">Nama Lengkap</label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-user"></i>
                                    <input type="text" class="form-control" name="nama" value="<?php echo $customer->nama; ?>" required placeholder="Masukkan nama lengkap">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Alamat Email</label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-envelope"></i>
                                    <input type="email" class="form-control" name="email" value="<?php echo $customer->email; ?>" required placeholder="nama@email.com">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Nomor Telepon / WA</label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-phone"></i>
                                    <input type="text" class="form-control" name="no_telepon" value="<?php echo $customer->no_telepon; ?>" placeholder="0812xxxx">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Password Baru <small style="color: var(--secondary); text-transform: none; font-weight: 400;">(Kosongkan jika tak diubah)</small></label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-lock"></i>
                                    <input type="password" class="form-control" name="password" placeholder="Min. 6 karakter">
                                </div>
                            </div>
                            <div class="form-group" style="grid-column: span 2;">
                                <label class="form-label">Alamat Lengkap</label>
                                <div class="input-icon-wrapper" style="align-items: flex-start; padding-top: 15px;">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <textarea class="form-control" name="alamat" rows="3" style="padding-left: 45px;" placeholder="Masukkan alamat lengkap pengantaran"><?php echo $customer->alamat; ?></textarea>
                                </div>
                            </div>
                            <div class="form-group" style="grid-column: span 2;">
                                <label class="form-label">Dokumen Identitas (KTP)</label>
                                <div style="background: #f8fafc; border: 2px dashed #e2e8f0; border-radius: 16px; padding: 25px; display: flex; gap: 30px; align-items: center;">
                                    <div style="flex-grow: 1;">
                                        <input type="file" class="form-control" name="foto_ktp" accept="image/jpeg,image/png,image/jpg" style="background: white;">
                                        <p style="color: var(--secondary); font-size: 0.8rem; margin-top: 10px; margin-bottom: 0;">Upload foto KTP yang jelas untuk mempermudah verifikasi sewa mobil.</p>
                                    </div>
                                    <?php if(!empty($customer->foto_ktp)): ?>
                                        <div style="flex-shrink: 0; text-align: center;">
                                            <div style="font-size: 0.7rem; font-weight: 800; color: #10b981; text-transform: uppercase; margin-bottom: 8px;">Terverifikasi</div>
                                            <img src="<?php echo base_url('uploads/ktp/' . $customer->foto_ktp); ?>" alt="KTP Saat Ini" style="width: 140px; height: 90px; object-fit: cover; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); border: 3px solid white;">
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div style="display: flex; justify-content: flex-end; margin-top: 50px; padding-top: 30px; border-top: 1px solid var(--light);">
                            <button type="submit" class="btn btn-primary" style="padding: 16px 50px; border-radius: 14px; box-shadow: 0 10px 15px -3px rgba(43, 45, 66, 0.2);">
                                <i class="fas fa-check-circle" style="margin-right: 12px;"></i> Simpan Perubahan Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
