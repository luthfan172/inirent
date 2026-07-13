<div class="nav-wrapper">
    <div class="container">
        <nav class="navbar">
            <!-- Brand Logo -->
            <a class="logo" href="<?php echo site_url('user/home'); ?>">
                INI<span>RENT</span>
            </a>
            
            <!-- Navbar Items -->
            <ul class="nav-menu">
                <li>
                    <a class="nav-link <?php echo ($this->uri->segment(1) == '' || $this->uri->segment(1) == 'home') ? 'active' : ''; ?>" 
                       href="<?php echo site_url('user/home'); ?>">Home</a>
                </li>
                <li>
                    <a class="nav-link <?php echo ($this->uri->segment(1) == 'mobil') ? 'active' : ''; ?>" 
                       href="<?php echo site_url('user/mobil/index'); ?>">Mobil</a>
                </li>
                <li>
                    <a class="nav-link <?php echo ($this->uri->segment(1) == 'about') ? 'active' : ''; ?>"
                       href="<?php echo site_url('user/home/tentang'); ?>">Tentang</a>
                </li>
                <li>
                    <a class="nav-link <?php echo ($this->uri->segment(1) == 'contact') ? 'active' : ''; ?>"
                       href="<?php echo site_url('user/home/kontak'); ?>">Kontak</a>
                </li>
            </ul>
            
            <!-- Auth Buttons -->
            <div class="nav-actions">
                <?php if($this->session->userdata('customer_logged_in')): ?>
                    <div class="user-profile-nav" style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <div style="width: 35px; height: 35px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user"></i>
                        </div>
                        <span style="font-weight: 500;"><?php echo $this->session->userdata('customer_name'); ?></span>
                        <div class="dropdown-content-custom">
                            <!-- In a real implementation, you'd add JS for this dropdown or use a hover effect -->
                            <a href="<?php echo site_url('user/profile/index'); ?>">Profile</a>
                            <a href="<?php echo site_url('user/profile/orders'); ?>">Pesanan Saya</a>
                            <a href="<?php echo site_url('user/auth/logout'); ?>" style="color: var(--accent);">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo site_url('user/auth/login'); ?>" class="btn btn-outline">
                        Login
                    </a>
                    <a href="<?php echo site_url('user/auth/register'); ?>" class="btn btn-primary">
                        Daftar
                    </a>
                <?php endif; ?>
                
                <div class="mobile-toggle">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
        </nav>
    </div>
</div>

<script>
window.addEventListener('scroll', function() {
    const nav = document.querySelector('.nav-wrapper');
    if (window.scrollY > 50) {
        nav.classList.add('scrolled');
    } else {
        nav.classList.remove('scrolled');
    }
});

// Initial check on load
document.addEventListener('DOMContentLoaded', function() {
    const nav = document.querySelector('.nav-wrapper');
    if (window.scrollY > 50) {
        nav.classList.add('scrolled');
    }
});
</script>

<style>
/* Addition for the user profile in navbar */
.user-profile-nav {
    position: relative;
    padding: 10px 0;
    color: var(--white);
    transition: var(--transition);
}
.nav-wrapper.scrolled .user-profile-nav {
    color: var(--text-dark);
}
.dropdown-content-custom {
    display: none;
    position: absolute;
    top: 100%;
    right: 0;
    background: white;
    min-width: 180px;
    box-shadow: var(--shadow);
    border-radius: 8px;
    padding: 10px 0;
    z-index: 1001;
}
.user-profile-nav:hover .dropdown-content-custom {
    display: block;
}
.dropdown-content-custom a {
    display: block;
    padding: 10px 20px;
    color: var(--text-dark) !important;
    font-size: 0.9rem;
}
.dropdown-content-custom a:hover {
    background: var(--light);
}

/* Mobile Toggle Color */
.mobile-toggle {
    color: var(--white);
}
.nav-wrapper.scrolled .mobile-toggle {
    color: var(--primary);
}
</style>