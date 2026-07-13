    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <!-- Company Info -->
                <div class="footer-info">
                    <a href="#" class="footer-logo">INI<span>RENT</span></a>
                    <p class="footer-desc">
                        Penyedia jasa rental mobil terpercaya dengan armada terbaru dan harga terjangkau. 
                        Melayani sewa mobil harian, mingguan, dan bulanan.
                    </p>
                    <div style="display: flex; gap: 15px;">
                        <a href="#" style="color: var(--secondary); font-size: 1.2rem;"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" style="color: var(--secondary); font-size: 1.2rem;"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="color: var(--secondary); font-size: 1.2rem;"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="color: var(--secondary); font-size: 1.2rem;"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h5 class="footer-title">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="<?php echo site_url('user/home'); ?>">Home</a></li>
                        <li><a href="<?php echo site_url('user/mobil'); ?>">Mobil</a></li>
                        <li><a href="<?php echo site_url('about'); ?>">Tentang Kami</a></li>
                        <li><a href="<?php echo site_url('contact'); ?>">Kontak</a></li>
                    </ul>
                </div>
                
                <!-- Layanan -->
                <div>
                    <h5 class="footer-title">Layanan</h5>
                    <ul class="footer-links">
                        <li><a href="<?php echo site_url('user/booking'); ?>">Booking Online</a></li>
                        <li><a href="<?php echo site_url('user/profile'); ?>">Akun Saya</a></li>
                        <li><a href="<?php echo site_url('user/support'); ?>">Bantuan</a></li>
                        <li><a href="<?php echo site_url('user/faq'); ?>">FAQ</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h5 class="footer-title">Kontak Kami</h5>
                    <ul class="footer-links" style="color: var(--secondary); font-size: 0.9rem;">
                        <li style="display: flex; gap: 10px; margin-bottom: 15px;">
                            <i class="fas fa-map-marker-alt" style="color: var(--white); margin-top: 5px;"></i>
                            <span>Jl. Contoh No. 123, Jakarta</span>
                        </li>
                        <li style="display: flex; gap: 10px; margin-bottom: 15px;">
                            <i class="fas fa-phone" style="color: var(--white);"></i>
                            <span>(021) 1234-5678</span>
                        </li>
                        <li style="display: flex; gap: 10px; margin-bottom: 15px;">
                            <i class="fas fa-envelope" style="color: var(--white);"></i>
                            <span>info@ini-rent.com</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Copyright -->
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> INIRENT. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <!-- Custom Scripts -->
    <script>
        // Auto-close alerts
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert-custom');
            alerts.forEach(function(alert) {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.5s';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Mobile Menu Toggle
        const mobileToggle = document.querySelector('.mobile-toggle');
        const navMenu = document.querySelector('.nav-menu');
        if(mobileToggle && navMenu) {
            mobileToggle.addEventListener('click', () => {
                navMenu.style.display = navMenu.style.display === 'flex' ? 'none' : 'flex';
                if(navMenu.style.display === 'flex') {
                    navMenu.style.flexDirection = 'column';
                    navMenu.style.position = 'absolute';
                    navMenu.style.top = '80px';
                    navMenu.style.left = '0';
                    navMenu.style.width = '100%';
                    navMenu.style.background = 'white';
                    navMenu.style.padding = '20px';
                    navMenu.style.boxShadow = '0 10px 10px rgba(0,0,0,0.1)';
                }
            });
        }
        // Premium Custom Dropdown System
        document.addEventListener('DOMContentLoaded', function() {
            const selects = document.querySelectorAll('select.form-select, select.form-select-custom');
            
            selects.forEach(select => {
                // If it's already wrapped or should be ignored, skip
                if (select.parentNode.classList.contains('custom-select-wrapper')) return;

                const wrapper = document.createElement('div');
                wrapper.className = 'custom-select-wrapper';
                
                // Copy some style attributes to wrapper if needed
                if (select.style.width) wrapper.style.width = select.style.width;
                
                select.parentNode.insertBefore(wrapper, select);
                wrapper.appendChild(select);
                
                // Helper to get icon based on select name/id
                const getIconHtml = (sel) => {
                    if (sel.name === 'brand') return '<i class="fas fa-tag" style="margin-right: 12px; color: var(--primary); width: 16px;"></i>';
                    if (sel.id === 'sortSelector') return '<i class="fas fa-sort-amount-down-alt" style="margin-right: 12px; color: var(--primary); width: 16px;"></i>';
                    return '';
                };
                
                const trigger = document.createElement('div');
                trigger.className = 'select-trigger';
                const currentText = select.options[select.selectedIndex] ? select.options[select.selectedIndex].textContent : 'Pilih...';
                trigger.innerHTML = `<span>${getIconHtml(select)}${currentText}</span>`;

                wrapper.appendChild(trigger);
                
                const optionsContainer = document.createElement('div');
                optionsContainer.className = 'custom-options';
                
                const updateOptions = () => {
                    optionsContainer.innerHTML = '';
                    Array.from(select.options).forEach(option => {
                        const customOption = document.createElement('div');
                        customOption.className = 'custom-option';
                        if (option.selected) customOption.classList.add('selected');
                        customOption.textContent = option.textContent;
                        customOption.dataset.value = option.value;
                        
                        customOption.addEventListener('click', () => {
                            select.value = customOption.dataset.value;
                            
                            // Re-build trigger content with icon
                            trigger.innerHTML = `<span>${getIconHtml(select)}${customOption.textContent}</span>`;

                            optionsContainer.querySelectorAll('.custom-option').forEach(opt => opt.classList.remove('selected'));
                            customOption.classList.add('selected');
                            wrapper.classList.remove('open');
                            
                            // Trigger change event
                            select.dispatchEvent(new Event('change'));
                        });
                        
                        optionsContainer.appendChild(customOption);
                    });
                };

                updateOptions();
                wrapper.appendChild(optionsContainer);
                
                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    document.querySelectorAll('.custom-select-wrapper').forEach(w => {
                        if (w !== wrapper) w.classList.remove('open');
                    });
                    wrapper.classList.toggle('open');
                });

                // Observe changes to the original select if it's dynamic
                const observer = new MutationObserver(() => {
                    updateOptions();
                    trigger.textContent = select.options[select.selectedIndex] ? select.options[select.selectedIndex].textContent : 'Pilih...';
                });
                observer.observe(select, { childList: true });
            });
            
            document.addEventListener('click', () => {
                document.querySelectorAll('.custom-select-wrapper').forEach(w => w.classList.remove('open'));
            });
        });
    </script>
</body>
</html>