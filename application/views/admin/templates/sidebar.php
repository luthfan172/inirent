<nav class="sidebar">
    <div class="sidebar-brand">
        <h3><img src="<?php echo base_url('assets/img/logo.png'); ?>" alt="Logo" class="sidebar-logo">
        <span>INIRENT</span></h3>
    </div>
    
    <div class="sidebar-menu">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo ($this->uri->segment(2) == 'dashboard' || $this->uri->segment(2) == '') ? 'active' : ''; ?>" href="<?php echo site_url('admin/dashboard'); ?>">
                    <i class="fas fa-th-large"></i> <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($this->uri->segment(2) == 'mobil') ? 'active' : ''; ?>" href="<?php echo site_url('admin/mobil'); ?>">
                    <i class="fas fa-car-side"></i> <span>Armada Mobil</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($this->uri->segment(2) == 'customer') ? 'active' : ''; ?>" href="<?php echo site_url('admin/customer'); ?>">
                    <i class="fas fa-user-friends"></i> <span>Pelanggan</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($this->uri->segment(2) == 'merek') ? 'active' : ''; ?>" href="<?php echo site_url('admin/merek'); ?>">
                    <i class="fas fa-tags"></i> <span>Merek & Tipe</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($this->uri->segment(2) == 'pemesanan') ? 'active' : ''; ?>" href="<?php echo site_url('admin/pemesanan'); ?>">
                    <i class="fas fa-calendar-check"></i> <span>Pemesanan</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($this->uri->segment(2) == 'pembayaran') ? 'active' : ''; ?>" href="<?php echo site_url('admin/pembayaran'); ?>">
                    <i class="fas fa-wallet"></i> <span>Keuangan</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($this->uri->segment(2) == 'laporan') ? 'active' : ''; ?>" href="<?php echo site_url('admin/laporan'); ?>">
                    <i class="fas fa-file-alt"></i> <span>Laporan</span>
                </a>
            </li>
            
            <li class="nav-item mt-4">
                <div class="px-3 mb-2">
                    <small class="text-uppercase text-muted opacity-50 fw-bold" style="font-size: 10px; letter-spacing: 2px;">Sistem</small>
                </div>
                <a class="nav-link text-danger" href="<?php echo site_url('admin/auth/logout'); ?>">
                    <i class="fas fa-sign-out-alt"></i> <span>Keluar</span>
                </a>
            </li>
        </ul>
    </div>
    
    <div class="sidebar-footer mt-auto p-4">
            <div class="progress bg-white bg-opacity-10 mb-2" style="height: 4px;">
                <div class="progress-bar bg-success" style="width: 100%"></div>
            </div>
            <small class="text-muted" style="font-size: 10px;">v2.0.4 Online</small>
        </div>
    </div>
</nav>
<div class="sidebar-overlay"></div>
