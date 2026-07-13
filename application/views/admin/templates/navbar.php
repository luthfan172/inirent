<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-transparent mb-4">
    <div class="container-fluid">
        <button class="btn" id="sidebarToggle">
            <i class="fas fa-indent"></i>
        </button>
        
        <div class="ms-3 d-none d-md-block">
            <h5 class="mb-0 fw-bold text-white"><?php echo $title ?? 'Dashboard'; ?></h5>
            <small class="text-muted">Manajemen Panel Rental Mobil</small>
        </div>
        
        <div class="navbar-nav ms-auto align-items-center">
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center p-0" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                    <div class="avatar-circle bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2 border border-primary border-opacity-20" style="width: 40px; height: 40px; box-shadow: 0 0 15px rgba(59, 130, 246, 0.3);">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="d-none d-md-block">
                        <p class="mb-0 text-white small fw-bold"><?php echo $this->session->userdata('admin_name') ?? 'Administrator'; ?></p>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="<?php echo site_url('admin/dashboard/profile'); ?>"><i class="fas fa-user-circle"></i> Profil Saya</a></li>
                    <li><a class="dropdown-item" href="#"><i class="fas fa-cog"></i> Pengaturan</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?php echo site_url('admin/auth/logout'); ?>"><i class="fas fa-sign-out-alt"></i> Keluar</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>
