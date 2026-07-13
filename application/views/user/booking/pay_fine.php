<section class="dashboard-hero" style="background-image: url('<?php echo base_url('assets/img/borobudur.jpg'); ?>');">
    <div class="container">
        <div class="dashboard-title-white">
            <h1>Pembayaran Denda 🚩</h1>
            <p>Selesaikan kewajiban denda untuk mengakhiri masa sewa Anda.</p>
        </div>
    </div>
</section>

<section class="dashboard-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="main-content-card" style="padding: 40px; border-radius: 24px;">
                    <div class="d-flex align-items-center mb-4">
                        <a href="<?php echo site_url('user/profile/orders'); ?>" class="btn btn-outline-primary btn-sm me-3" style="width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-arrow-left"></i>
                        </a>
                        <h4 style="font-weight: 800; color: var(--primary); margin: 0;">Detail Denda</h4>
                    </div>

                    <div style="background: #fff5f5; border-radius: 20px; padding: 25px; margin-bottom: 30px; border: 1px dashed #feb2b2;">
                        <h6 style="font-weight: 800; color: #c53030; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-exclamation-triangle"></i> Terdeteksi Keterlambatan
                        </h6>
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <div style="display: flex; justify-content: space-between; font-size: 0.9rem;">
                                <span style="color: var(--secondary);">Unit Mobil</span>
                                <span style="font-weight: 700; color: var(--primary);"><?php echo $booking->nama_mobil; ?></span>
                            </div>
                            <div style="display: flex; justify-content: space-between; font-size: 0.9rem;">
                                <span style="color: var(--secondary);">Harus Kembali</span>
                                <span style="font-weight: 700; color: var(--primary);"><?php echo date('d M Y, H:i', strtotime($booking->tanggal_selesai)); ?></span>
                            </div>
                            <hr style="border-top: 1px solid #feb2b2; margin: 5px 0; opacity: 0.3;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="font-weight: 700; color: #c53030;">Total Denda</span>
                                <span style="font-weight: 800; color: #c53030; font-size: 1.5rem;">Rp <?php echo number_format($booking->denda_telat, 0, ',', '.'); ?></span>
                            </div>
                        </div>
                    </div>

                    <div style="background: #f8fafc; border-radius: 16px; padding: 20px; margin-bottom: 35px; border: 1px solid #e2e8f0;">
                        <h6 style="font-weight: 700; color: var(--primary); margin-bottom: 10px;">Informasi Denda:</h6>
                        <ul style="margin: 0; padding-left: 20px; font-size: 0.85rem; color: var(--secondary); line-height: 1.6;">
                            <li>Tarif denda flat <strong>Rp 200.000/jam</strong> keterlambatan.</li>
                            <li>Pembayaran denda akan otomatis menyelesaikan status pesanan.</li>
                            <li>Status unit akan kembali <strong>Tersedia</strong> setelah denda lunas.</li>
                        </ul>
                    </div>

                    <div class="d-grid gap-3">
                        <button id="pay-fine-button" class="btn btn-primary" style="padding: 16px; font-weight: 700; background: #c53030; border-color: #c53030; box-shadow: 0 10px 15px -3px rgba(197, 48, 48, 0.2);">
                            <i class="fas fa-credit-card me-2"></i>
                            Bayar Denda (Midtrans)
                        </button>

                        <a href="<?php echo site_url('user/booking/perpanjang_dengan_denda/' . $booking->id_pemesanan); ?>" class="btn btn-outline-primary" style="padding: 14px; font-weight: 600;">
                            <i class="fas fa-clock me-2"></i> Perpanjang Waktu Saja
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Midtrans Snap JS -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?php echo $this->config->item('midtrans_client_key'); ?>"></script>
<script type="text/javascript">
    const payFineButton = document.getElementById('pay-fine-button');
    if (payFineButton) {
        payFineButton.addEventListener('click', function(e) {
            e.preventDefault();

            // Disable button while processing
            payFineButton.disabled = true;
            payFineButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Menyiapkan Pembayaran Denda...';

            // 1. Ambil Token dari Server
            fetch('<?php echo site_url("snap/token_fine/" . $booking->id_pemesanan); ?>')
            .then(response => response.text())
            .then(token => {
                console.log('Snap Token Fine:', token);

                // 2. Munculkan Popup Midtrans
                window.snap.pay(token, {
                    onSuccess: function(result) {
                        /* Terpanggil saat pembayaran berhasil di sisi UI */
                        window.location.href = "<?php echo site_url('user/booking/process_fine_payment/' . $booking->id_pemesanan); ?>";
                    },
                    onPending: function(result) {
                        /* Terpanggil saat user menutup popup tapi belum bayar (Menunggu) */
                        alert("Silakan selesaikan pembayaran denda Anda sesuai instruksi.");
                        window.location.reload();
                    },
                    onError: function(result) {
                        /* Terpanggil saat terjadi error */
                        alert("Pembayaran Denda Gagal. Silakan coba lagi.");
                        payFineButton.disabled = false;
                        payFineButton.innerHTML = '<i class="fas fa-credit-card me-2"></i> Bayar Denda Rp <?php echo number_format($booking->denda_telat, 0, ',', '.'); ?> (Midtrans)';
                    },
                    onClose: function() {
                        /* Terpanggil saat user menutup popup secara manual */
                        payFineButton.disabled = false;
                        payFineButton.innerHTML = '<i class="fas fa-credit-card me-2"></i> Bayar Denda Rp <?php echo number_format($booking->denda_telat, 0, ',', '.'); ?> (Midtrans)';
                    }
                });
            })
            .catch(err => {
                console.error(err);
                alert('Gagal menghubungi server pembayaran.');
                payFineButton.disabled = false;
                payFineButton.innerHTML = '<i class="fas fa-credit-card me-2"></i> Bayar Denda Rp <?php echo number_format($booking->denda_telat, 0, ',', '.'); ?> (Midtrans)';
            });
        });
    }
</script>