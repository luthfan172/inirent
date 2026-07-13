</div> </div> </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.querySelector('.sidebar');
        const mainContent = document.querySelector('.main-content');
        
        if (sidebarToggle && sidebar && mainContent) {
            
            // Periksa status LocalStorage saat memuat halaman (Hanya Desktop)
            if (window.innerWidth >= 992) {
                if (localStorage.getItem('sidebarState') === 'collapsed') {
                    sidebar.classList.add('no-transition');
                    mainContent.classList.add('no-transition');
                    sidebar.classList.add('collapsed');
                    mainContent.classList.add('collapsed');

                    setTimeout(() => {
                        sidebar.classList.remove('no-transition');
                        mainContent.classList.remove('no-transition');
                        document.documentElement.classList.remove('sidebar-collapsed-init');
                    }, 10); 
                } else {
                    document.documentElement.classList.remove('sidebar-collapsed-init');
                }
            } else {
                document.documentElement.classList.remove('sidebar-collapsed-init');
            }
            
            // Logika Toggle Sidebar
            sidebarToggle.addEventListener('click', function(e) {
                e.preventDefault();
                
                if (window.innerWidth < 992) {
                    // Mobile: Toggle .show class and overlay
                    sidebar.classList.toggle('show');
                } else {
                    // Desktop: Toggle .collapsed class
                    sidebar.classList.toggle('collapsed');
                    mainContent.classList.toggle('collapsed');
                    
                    if (sidebar.classList.contains('collapsed')) {
                        localStorage.setItem('sidebarState', 'collapsed');
                    } else {
                        localStorage.setItem('sidebarState', 'expanded');
                    }
                }
            });

            // Mobile Overlay Click to Close
            const overlay = document.querySelector('.sidebar-overlay');
            if(overlay) {
                overlay.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                });
            }
        }
        
        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                if (alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            });
        }, 5000);
        
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>

<?php if (isset($custom_js)): ?>
<script>
    <?php echo $custom_js; ?>
</script>
<?php endif; ?>
</body>
</html>