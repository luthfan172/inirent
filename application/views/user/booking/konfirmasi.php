<section class="dashboard-hero" style="background-image: url('<?php echo base_url('assets/img/borobudur.jpg'); ?>');">
    <div class="container">
</section>

<section class="dashboard-container">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto;">
            <div class="main-content-card text-center" style="padding: 60px 40px;">
                <!-- Status Icon -->
                <div style="margin-bottom: 30px;">
                    <?php 
                        $status_color = 'var(--primary)';
                        $icon_class = 'fa-check-circle';
                        if ($booking->status_pemesanan == 'Dibatalkan' || $booking->status_pemesanan == 'Expired') {
                            $status_color = 'var(--accent)';
                            $icon_class = 'fa-times-circle';
                        } else if ($booking->status_pemesanan == 'Pending') {
                            $status_color = '#eab308';
                            $icon_class = 'fa-clock';
                        }
                    ?>
                    <i class="fas <?php echo $icon_class; ?>" style="font-size: 5rem; color: <?php echo $status_color; ?>;"></i>
                </div>
                
                <!-- Dynamic Message -->
                <?php if($booking->status_pemesanan == 'Lunas'): ?>
                    <h1 class="hero-title" style="font-size: 2.5rem; margin-bottom: 15px;">Pembayaran Berhasil!</h1>
                    <p class="hero-subtitle">Terima kasih, pembayaran Anda telah kami terima. Silakan tekan tombol di bawah untuk melihat rincian pengambilan mobil.</p>
                <?php elseif($booking->status_pemesanan == 'Dibatalkan'): ?>
                    <h1 class="hero-title" style="font-size: 2.5rem; margin-bottom: 15px; color: var(--accent);">Pesanan Dibatalkan</h1>
                    <p class="hero-subtitle">Mohon maaf, pesanan ini telah dibatalkan. Hubungi dukungan pelanggan jika Anda merasa ada kesalahan.</p>
                <?php elseif($booking->status_pemesanan == 'Expired'): ?>
                    <h1 class="hero-title" style="font-size: 2.5rem; margin-bottom: 15px; color: var(--secondary);">Waktu Habis</h1>
                    <p class="hero-subtitle">Batas waktu pembayaran telah terlewati. Silakan lakukan pemesanan ulang untuk mobil pilihan Anda.</p>
                <?php else: ?>
                    <h1 class="hero-title" style="font-size: 2.5rem; margin-bottom: 15px;">Pemesanan Berhasil!</h1>
                    <p class="hero-subtitle">Pesanan Anda telah kami terima dengan ID #<?php echo str_pad($booking->id_pemesanan, 6, '0', STR_PAD_LEFT); ?>. Silakan selesaikan pembayaran untuk mengonfirmasi sewa.</p>
                <?php endif; ?>

                <!-- Order Details Card -->
                <div style="background: var(--light); border-radius: 16px; padding: 30px; margin: 40px 0; text-align: left;">
                    <h4 style="font-weight: 700; color: var(--primary); margin-bottom: 20px; border-bottom: 1px solid #ddd; padding-bottom: 10px;">Ringkasan Pesanan</h4>
                    <div class="grid grid-2" style="gap: 15px;">
                        <div class="info-item">
                            <label>Mobil</label>
                            <div style="font-weight: 700; color: var(--primary);"><?php echo $car->nama_mobil; ?> (<?php echo $car->plat; ?>)</div>
                        </div>
                        <div class="info-item">
                            <label>Total Pembayaran</label>
                            <div style="font-weight: 800; color: var(--primary); font-size: 1.25rem;">Rp <?php echo number_format($booking->total_harga, 0, ',', '.'); ?></div>
                        </div>
                        <div class="info-item">
                            <label>Tanggal Sewa</label>
                            <div style="font-weight: 600;"><?php echo date('d M Y', strtotime($booking->tanggal_mulai)); ?> - <?php echo date('d M Y', strtotime($booking->tanggal_selesai)); ?></div>
                        </div>
                        <div class="info-item">
                            <label>Durasi</label>
                            <div style="font-weight: 600;">
                                <?php 
                                    $start = new DateTime($booking->tanggal_mulai);
                                    $end = new DateTime($booking->tanggal_selesai);
                                    $interval = $start->diff($end);
                                    $days = $interval->days ?: 1;
                                    echo $days . ' Hari';
                                ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if($booking->status_pemesanan == 'Pending'): ?>
                    <div class="alert alert-success" style="background: #eff6ff; border-color: #dbeafe; color: #1e40af; text-align: left; margin-bottom: 40px;">
                        <i class="fas fa-info-circle" style="font-size: 1.2rem;"></i>
                        <div>
                            <strong style="display: block; margin-bottom: 5px;">Informasi Pembayaran</strong>
                            <p style="margin: 0; font-size: 0.85rem; line-height: 1.5;">Gunakan tombol di bawah untuk membayar melalui Midtrans secara aman. Jika sudah membayar namun status belum berubah, klik "Cek Status" di menu Pesanan Saya.</p>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Actions -->
                <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 15px;">
                    <?php if($booking->status_pemesanan == 'Pending'): ?>
                        <button id="pay-button" class="btn btn-primary" style="padding: 14px 30px;">
                            <i class="fas fa-credit-card" style="margin-right: 10px;"></i> Bayar Sekarang
                        </button>
                    <?php endif; ?>
                    
                    <a href="<?php echo site_url('user/profile/orders'); ?>" class="btn btn-outline" style="padding: 12px 30px;">
                        <i class="fas fa-list-ul" style="margin-right: 10px;"></i> Lihat Riwayat Pesanan
                    </a>
                    <a href="<?php echo site_url('user/mobil'); ?>" class="btn" style="background: #ddd; color: var(--primary); padding: 12px 30px;">
                        Kembali ke Katalog
                    </a>
                </div>

                <!-- Footer Support -->
                <div style="margin-top: 60px; padding-top: 30px; border-top: 1px solid var(--light);">
                    <p style="color: var(--secondary); font-size: 0.9rem;">Butuh bantuan? Hubungi kami di <a href="https://wa.me/6281234567890" style="color: var(--primary); font-weight: 700;">WhatsApp Support</a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Midtrans Snap JS -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?php echo $this->config->item('midtrans_client_key'); ?>"></script>
<script type="text/javascript">
    const payButton = document.getElementById('pay-button');
    if (payButton) {
        payButton.addEventListener('click', function(e) {
            e.preventDefault();
            payButton.disabled = true;
            payButton.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right: 10px;"></i> Memproses...';

            fetch('<?php echo site_url("snap/token/" . $booking->id_pemesanan); ?>')
            .then(response => response.text())
            .then(token => {
                window.snap.pay(token, {
                    onSuccess: function(result) {
                        window.location.href = "<?php echo site_url('snap/status/' . $booking->id_pemesanan); ?>";
                    },
                    onPending: function(result) {
                        alert("Silakan selesaikan pembayaran Anda.");
                        window.location.reload();
                    },
                    onError: function(result) {
                        alert("Pembayaran Gagal.");
                        payButton.disabled = false;
                        payButton.innerHTML = '<i class="fas fa-credit-card" style="margin-right: 10px;"></i> Bayar Sekarang';
                    },
                    onClose: function() {
                        payButton.disabled = false;
                        payButton.innerHTML = '<i class="fas fa-credit-card" style="margin-right: 10px;"></i> Bayar Sekarang';
                    }
                });
            })
            .catch(err => {
                alert('Terjadi kesalahan koneksi.');
                payButton.disabled = false;
                payButton.innerHTML = '<i class="fas fa-credit-card" style="margin-right: 10px;"></i> Bayar Sekarang';
            });
        });
    }
</script>
