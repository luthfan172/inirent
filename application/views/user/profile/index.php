<section class="dashboard-hero" style="background-image: url('<?php echo base_url('assets/img/borobudur.jpg'); ?>');">
    <div class="container">
        <div class="dashboard-title-white">
            <h1>Selamat Datang, <?php echo explode(' ', $customer->nama)[0]; ?>! 👋</h1>
            <p>Kelola profil dan pantau aktivitas penyewaan Anda di sini.</p>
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
                    <p style="font-size: 0.75rem; color: var(--secondary); opacity: 0.7; margin-top: 5px;">Member sejak <?php echo date('M Y', strtotime($customer->created_at ?? 'now')); ?></p>
                </div>
                
                <div class="sidebar-menu">
                    <a href="<?php echo site_url('user/profile/index'); ?>" class="sidebar-link active">
                        <i class="fas fa-user-circle"></i> Profil Saya
                    </a>
                    <a href="<?php echo site_url('user/profile/orders'); ?>" class="sidebar-link">
                        <i class="fas fa-history"></i> Pesanan Saya
                    </a>
                    <a href="<?php echo site_url('user/profile/edit'); ?>" class="sidebar-link">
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
                    <h2 class="section-title" style="text-align: left; font-size: 1.75rem; margin-bottom: 30px;">Informasi Profil</h2>
                    
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Nama Lengkap</label>
                            <div class="info-value"><?php echo $customer->nama; ?></div>
                        </div>
                        <div class="info-item">
                            <label>Username</label>
                            <div class="info-value"><?php echo $customer->username; ?></div>
                        </div>
                        <div class="info-item">
                            <label>Alamat Email</label>
                            <div class="info-value"><?php echo $customer->email; ?></div>
                        </div>
                        <div class="info-item">
                            <label>Nomor Telepon</label>
                            <div class="info-value"><?php echo $customer->no_telepon; ?></div>
                        </div>
                        <div class="info-item" style="grid-column: span 2;">
                            <label>Alamat Tinggal</label>
                            <div class="info-value" style="min-height: 80px;"><?php echo $customer->alamat; ?></div>
                        </div>
                    </div>

                    <?php if($customer->foto_ktp): ?>
                        <div style="margin-top: 30px;">
                            <label style="display: block; font-size: 0.8rem; font-weight: 700; color: var(--secondary); text-transform: uppercase; margin-bottom: 15px;">Identitas KTP</label>
                            <img src="<?php echo base_url('uploads/ktp/' . $customer->foto_ktp); ?>" 
                                 alt="KTP" style="max-width: 300px; border-radius: 12px; box-shadow: var(--shadow);">
                        </div>
                    <?php endif; ?>

                    <div class="stat-grid">
                        <div class="stat-card primary">
                            <div class="stat-value"><?php echo $stats['total_orders'] ?? 0; ?></div>
                            <div class="stat-label">Total Pesanan</div>
                        </div>
                        <div class="stat-card secondary">
                            <div class="stat-value"><?php echo $stats['completed_orders'] ?? 0; ?></div>
                            <div class="stat-label">Selesai</div>
                        </div>
                        <div class="stat-card accent">
                            <div class="stat-value"><?php echo $stats['active_orders'] ?? 0; ?></div>
                            <div class="stat-label">Aktif</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
