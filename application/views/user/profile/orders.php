<section class="dashboard-hero" style="background-image: url('<?php echo base_url('assets/img/prambanan.jpg'); ?>');">
    <div class="container">
        <div class="dashboard-title-white">
            <h1>Riwayat Pesanan Anda 📋</h1>
            <p>Pantau status penyewaan dan riwayat transaksi Anda dengan mudah.</p>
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
                    <a href="<?php echo site_url('user/profile/orders'); ?>" class="sidebar-link active">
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
                    <h2 class="section-title" style="text-align: left; font-size: 1.75rem; margin-bottom: 30px;">Riwayat Pesanan</h2>
                    
                    <div class="tab-group">
                        <button class="tab-button active" onclick="filterOrders('all', this)">Semua (<?php echo count($orders); ?>)</button>
                        <button class="tab-button" onclick="filterOrders('Pending', this)">Menunggu</button>
                        <button class="tab-button" onclick="filterOrders('Active', this)">Aktif</button>
                        <button class="tab-button" onclick="filterOrders('Selesai', this)">Selesai</button>
                    </div>

                    <div class="order-list">
                        <?php if(!empty($orders)): ?>
                            <?php foreach($orders as $order): ?>
                                <div class="order-item" data-status="<?php 
                                    $status = $order->status_pemesanan;
                                    echo (in_array($status, ['Diproses', 'Aktif', 'Lunas', 'Booking'])) ? 'Active' : $status;
                                ?>">
                                    <div class="order-header">
                                        <div class="order-id">#<?php echo str_pad($order->id_pemesanan, 6, '0', STR_PAD_LEFT); ?></div>
                                        <span class="status-badge <?php 
                                            switch($order->status_pemesanan) {
                                                case 'Pending': echo 'status-pending'; break;
                                                case 'Diproses': case 'Aktif': case 'Lunas': case 'Booking': echo 'status-active'; break;
                                                case 'Selesai': echo 'status-completed'; break;
                                                case 'Dibatalkan': case 'Expired': case 'Denied': echo 'status-cancelled'; break;
                                                default: echo 'status-pending';
                                            }
                                        ?>">
                                            <?php echo $order->status_pemesanan; ?>
                                        </span>
                                    </div>
                                    <div class="order-body">
                                        <div class="order-info">
                                            <h5><?php echo $order->nama_mobil; ?></h5>
                                            <div class="order-meta">
                                                <span><i class="fas fa-calendar-alt"></i> <?php echo date('d M Y H:i', strtotime($order->tanggal_mulai)); ?> - <?php echo date('d M Y H:i', strtotime($order->tanggal_selesai)); ?></span>
                                                <span><i class="fas fa-box"></i> <?php echo $order->paket; ?></span>
                                                <span><i class="fas fa-clock"></i> Pesan: <?php echo date('d M Y H:i', strtotime($order->tanggal_pemesanan)); ?></span>
                                            </div>
                                        </div>
                                        <div class="order-price-action">
                                            <div>
                                                <div class="price-display">Rp <?php echo number_format($order->total_harga, 0, ',', '.'); ?></div>
                                                <?php if($order->denda_telat > 0): ?>
                                                    <div style="color: var(--accent); font-size: 0.85rem; font-weight: 700;">+ Denda: Rp <?php echo number_format($order->denda_telat, 0, ',', '.'); ?></div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="action-buttons">
                                                <a href="<?php echo site_url('user/booking/konfirmasi/' . $order->id_pemesanan); ?>" class="btn-icon" title="Lihat Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <?php if(in_array($order->status_pemesanan, ['Diproses', 'Aktif', 'Lunas', 'Booking'])): ?>
                                                    <?php if($order->denda_telat > 0): ?>
                                                        <a href="<?php echo site_url('user/booking/perpanjang_dengan_denda/' . $order->id_pemesanan); ?>" class="btn-icon" title="Perpanjang + Bayar Denda" style="color: #92400e;">
                                                            <i class="fas fa-calendar-plus"></i>
                                                        </a>
                                                        <a href="<?php echo site_url('user/booking/pay_fine/' . $order->id_pemesanan); ?>" class="btn-icon" title="Bayar Denda Saja" style="color: var(--accent);">
                                                            <i class="fas fa-hand-holding-dollar"></i>
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="<?php echo site_url('user/booking/extend/' . $order->id_pemesanan); ?>" class="btn-icon" title="Perpanjang Sewa" style="color: var(--primary);">
                                                            <i class="fas fa-calendar-plus"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                <?php endif; ?>

                                                <?php if($order->status_pemesanan == 'Pending'): ?>
                                                    <a href="<?php echo site_url('user/booking/konfirmasi/' . $order->id_pemesanan); ?>" class="btn-icon" title="Bayar Sekarang" style="color: #15803d;">
                                                        <i class="fas fa-credit-card"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <?php if(in_array($order->status_pemesanan, ['Pending', 'Booking'])): ?>
                                                    <a href="<?php echo site_url('user/booking/cancel/' . $order->id_pemesanan); ?>" class="btn-icon" title="Batalkan" style="color: var(--accent);" onclick="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?');">
                                                        <i class="fas fa-times"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center" style="padding: 60px 0;">
                                <i class="fas fa-receipt fa-4x" style="color: var(--light); margin-bottom: 20px; display: block;"></i>
                                <h5 style="color: var(--secondary);">Belum ada riwayat pesanan</h5>
                                <a href="<?php echo site_url('user/mobil'); ?>" class="btn btn-primary" style="margin-top: 20px;">Sewa Mobil Sekarang</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function filterOrders(status, btn) {
    // Update active button
    document.querySelectorAll('.tab-button').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    // Filter items
    const items = document.querySelectorAll('.order-item');
    items.forEach(item => {
        if (status === 'all' || item.getAttribute('data-status') === status) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}
</script>