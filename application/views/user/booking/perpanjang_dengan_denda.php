<section class="dashboard-hero" style="background-image: url('<?php echo base_url('assets/img/borobudur.jpg'); ?>');">
    <div class="container">

    </div>
</section>

<section class="dashboard-container">
    <div class="container">
        <div class="grid grid-2" style="grid-template-columns: 1.6fr 1.1fr; gap: 30px; align-items: start;">
            <!-- Left Column: Details & Selection -->
            <div>
                <div class="main-content-card" style="padding: 40px; border-radius: 24px;">
                    <div class="d-flex align-items-center mb-4">
                        <a href="<?php echo site_url('user/profile/orders'); ?>" class="btn btn-outline-primary btn-sm me-3" style="width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-arrow-left"></i>
                        </a>
                        <h4 style="font-weight: 800; color: var(--primary); margin: 0;">Konfigurasi Perpanjangan</h4>
                    </div>

                    <div style="background: #f8fafc; border-radius: 20px; padding: 25px; margin-bottom: 35px; border: 1px solid #e2e8f0;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
                            <div>
                                <h6 style="font-weight: 800; color: var(--primary); margin-bottom: 5px;"><?php echo $booking->nama_mobil; ?></h6>
                                <span style="font-size: 0.8rem; color: var(--secondary); font-weight: 600; text-transform: uppercase;"><?php echo $booking->plat; ?></span>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-size: 0.75rem; color: var(--secondary); font-weight: 700; margin-bottom: 5px;">HARGA STANDAR</div>
                                <div style="font-weight: 800; color: var(--accent);">Rp <?php echo number_format($booking->harga_sewa, 0, ',', '.'); ?><small style="font-size: 0.7rem; font-weight: 400; color: var(--secondary);">/hr</small></div>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div style="background: var(--white); padding: 15px; border-radius: 12px; border: 1px solid #edf2f7;">
                                <span style="display: block; font-size: 0.7rem; color: var(--secondary); text-transform: uppercase; font-weight: 700; margin-bottom: 5px;">Mulai Sewa</span>
                                <span style="font-weight: 700; color: var(--primary); font-size: 0.85rem;"><?php echo date('d M Y, H:i', strtotime($booking->tanggal_mulai)); ?></span>
                            </div>
                            <div style="background: #fff5f5; padding: 15px; border-radius: 12px; border: 1px solid #feb2b2;">
                                <span style="display: block; font-size: 0.7rem; color: #c53030; text-transform: uppercase; font-weight: 700; margin-bottom: 5px;">Sewa Berakhir</span>
                                <span style="font-weight: 700; color: #c53030; font-size: 0.85rem;"><?php echo date('d M Y, H:i', strtotime($booking->tanggal_selesai)); ?></span>
                            </div>
                        </div>
                    </div>

                    <div style="margin-bottom: 35px;">
                        <h5 style="font-weight: 700; color: var(--primary); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-history text-accent"></i> Pilih Durasi Perpanjangan
                        </h5>
                        <div style="display: flex; gap: 15px; width: 100%;">
                            <div style="flex: 1;">
                                <label style="cursor: pointer; width: 100%; display: block;" for="half">
                                    <input type="radio" name="paket" value="Setengah Hari" class="btn-check" id="half" autocomplete="off" required style="display: none;">
                                    <div class="extension-card p-4 text-center" style="border: 2px solid #e2e8f0; border-radius: 20px; transition: all 0.2s ease-in-out; background: var(--white); height: 100%;">
                                        <div style="width: 44px; height: 44px; background: rgba(37, 99, 235, 0.08); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; color: #2563eb;">
                                            <i class="fas fa-clock"></i>
                                        </div>
                                        <h6 style="font-weight: 800; color: var(--primary); margin-bottom: 4px;">+ 12 JAM</h6>
                                        <p style="font-size: 0.75rem; color: var(--secondary); margin-bottom: 10px; font-weight: 500;">Setengah Hari</p>
                                        <div style="font-weight: 800; color: #2563eb; font-size: 1rem;">Rp <?php echo number_format($booking->harga_sewa * 0.5, 0, ',', '.'); ?></div>
                                    </div>
                                </label>
                            </div>
                            <div style="flex: 1;">
                                <label style="cursor: pointer; width: 100%; display: block;" for="full">
                                    <input type="radio" name="paket" value="Hari Penuh" class="btn-check" id="full" autocomplete="off" required style="display: none;">
                                    <div class="extension-card p-4 text-center" style="border: 2px solid #e2e8f0; border-radius: 20px; transition: all 0.2s ease-in-out; background: var(--white); height: 100%;">
                                        <div style="width: 44px; height: 44px; background: rgba(16, 185, 129, 0.08); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; color: #10b981;">
                                            <i class="fas fa-calendar-check"></i>
                                        </div>
                                        <h6 style="font-weight: 800; color: var(--primary); margin-bottom: 4px;">+ 24 JAM</h6>
                                        <p style="font-size: 0.75rem; color: var(--secondary); margin-bottom: 10px; font-weight: 500;">Hari Penuh</p>
                                        <div style="font-weight: 800; color: #10b981; font-size: 1rem;">Rp <?php echo number_format($booking->harga_sewa, 0, ',', '.'); ?></div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div style="background: #fffbeb; border-radius: 16px; padding: 20px; border-left: 4px solid #f59e0b;">
                        <div style="display: flex; gap: 15px;">
                            <i class="fas fa-info-circle" style="color: #f59e0b; font-size: 1.25rem; margin-top: 2px;"></i>
                            <div>
                                <h6 style="font-weight: 700; color: #92400e; margin-bottom: 5px;">Catatan Perpanjangan</h6>
                                <p style="font-size: 0.85rem; color: #b45309; line-height: 1.6; margin: 0;">
                                    Perpanjangan akan langsung aktif setelah pembayaran berhasil diverifikasi. Waktu sewa baru akan dihitung sejak waktu berakhir sewa sebelumnya.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Summary & Fines -->
            <div style="position: sticky; top: 100px;">
                <div class="main-content-card" style="padding: 0; overflow: hidden; border-radius: 24px;">
                    <div style="background: #c53030; padding: 25px; color: var(--white); text-align: center;">
                        <span style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; opacity: 0.8;">Status Pembayaran</span>
                        <h4 style="font-weight: 800; margin-top: 5px;">Total Tagihan</h4>
                    </div>

                    <div style="padding: 30px;">
                        <?php if($booking->denda_telat > 0): ?>
                            <div style="background: #fff5f5; border-radius: 12px; padding: 15px; margin-bottom: 25px; border: 1px dashed #feb2b2;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                                    <span style="font-size: 0.85rem; color: #c53030; font-weight: 700;">Denda Keterlambatan</span>
                                    <span style="color: #c53030; font-weight: 800;">Rp <?php echo number_format($booking->denda_telat, 0, ',', '.'); ?></span>
                                </div>
                                <div style="font-size: 0.7rem; color: #c53030; opacity: 0.8;">Dihitung Rp 200.000 per jam keterlambatan</div>
                            </div>
                        <?php endif; ?>

                        <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 30px;">
                            <div style="display: flex; justify-content: space-between; font-size: 0.9rem;">
                                <span style="color: var(--secondary);">Biaya Perpanjangan</span>
                                <span id="tambahan-harga" style="font-weight: 700; color: var(--primary);">Rp 0</span>
                            </div>
                            <hr style="border-top: 1px solid #edf2f7; margin: 5px 0;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="font-weight: 700; color: var(--primary);">Total Bayar</span>
                                <span id="total-pembayaran" style="font-weight: 800; color: #c53030; font-size: 1.5rem;">
                                    Rp <?php echo number_format($booking->denda_telat, 0, ',', '.'); ?>
                                </span>
                            </div>
                        </div>

                        <div class="d-grid gap-3">
                            <button id="pay-extend-fine-button" class="btn btn-primary" style="padding: 16px; font-weight: 700; box-shadow: 0 10px 15px -3px rgba(197, 48, 48, 0.2);" disabled>
                                <span id="button-text">Pilih Durasi</span>
                            </button>
                            
                            <div style="text-align: center; margin-top: 10px;">
                                <a href="<?php echo site_url('user/booking/pay_fine/' . $booking->id_pemesanan); ?>" style="color: var(--secondary); font-size: 0.85rem; font-weight: 600; text-decoration: none;">
                                    Hanya bayar denda? <span style="color: var(--accent);">Klik di sini</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* CSS khusus untuk kartu interaktif */
.btn-check:checked + .extension-card {
    border-color: var(--primary) !important;
    background-color: #f0f7ff !important;
    box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    transform: translateY(-5px);
}
.extension-card:hover {
    border-color: var(--primary) !important;
    background-color: #fafbfc;
}
</style>

<!-- Midtrans Snap JS -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?php echo $this->config->item('midtrans_client_key'); ?>"></script>
<script type="text/javascript">
    const payExtendFineButton = document.getElementById('pay-extend-fine-button');
    const buttonText = document.getElementById('button-text');

    // Tangani pemilihan paket
    document.querySelectorAll('input[name="paket"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const hargaSewa = <?php echo $booking->harga_sewa; ?>;
            const denda = <?php echo $booking->denda_telat; ?>;
            let tambahanHarga = 0;
            let packageName = '';

            if (this.value === 'Setengah Hari') {
                tambahanHarga = hargaSewa * 0.5;
                packageName = '+12 Jam';
            } else if (this.value === 'Hari Penuh') {
                tambahanHarga = hargaSewa;
                packageName = '+24 Jam';
            }

            // Perbarui ringkasan pembayaran
            document.getElementById('tambahan-harga').textContent = 'Rp ' + tambahanHarga.toLocaleString('id-ID');
            document.getElementById('total-pembayaran').textContent = 'Rp ' + (tambahanHarga + denda).toLocaleString('id-ID');

            // Aktifkan tombol pembayaran
            payExtendFineButton.disabled = false;
            buttonText.innerHTML = `Bayar ${packageName} + Denda`;
        });
    });

    // Tangani klik tombol pembayaran
    if (payExtendFineButton) {
        payExtendFineButton.addEventListener('click', function(e) {
            e.preventDefault();

            // Dapatkan paket yang dipilih
            const selectedPaket = document.querySelector('input[name="paket"]:checked');
            if (!selectedPaket) {
                alert('Silakan pilih paket perpanjangan terlebih dahulu.');
                return;
            }

            const paket = selectedPaket.value;

            // Nonaktifkan tombol saat memproses
            payExtendFineButton.disabled = true;
            buttonText.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyiapkan Pembayaran...';

            // Tampilkan status loading
            payExtendFineButton.classList.add('btn-secondary');
            payExtendFineButton.classList.remove('btn-success');

            // 1. Ambil Token dari Server dengan paket yang dipilih
            fetch('<?php echo site_url("snap/token_extend_fine/" . $booking->id_pemesanan); ?>?paket=' + encodeURIComponent(paket))
            .then(response => response.text())
            .then(token => {
                console.log('Snap Token Extend Fine:', token);

                // 2. Munculkan Popup Midtrans
                window.snap.pay(token, {
                    onSuccess: function(result) {
                        /* Dipanggil saat pembayaran berhasil di sisi UI */
                        window.location.href = "<?php echo site_url('user/booking/perpanjang_dengan_denda_proses/' . $booking->id_pemesanan); ?>?paket=" + encodeURIComponent(paket);
                    },
                    onPending: function(result) {
                        /* Dipanggil saat user menutup popup tapi belum bayar (Menunggu) */
                        alert("Silakan selesaikan pembayaran Anda sesuai instruksi.");
                        window.location.reload();
                    },
                    onError: function(result) {
                        /* Dipanggil saat terjadi error */
                        alert("Pembayaran Gagal. Silakan coba lagi.");
                        resetPaymentButton();
                    },
                    onClose: function() {
                        /* Dipanggil saat user menutup popup secara manual */
                        resetPaymentButton();
                    }
                });
            })
            .catch(err => {
                console.error(err);
                alert('Gagal menghubungi server pembayaran.');
                resetPaymentButton();
            });
        });
    }

    function resetPaymentButton() {
        payExtendFineButton.disabled = false;
        payExtendFineButton.classList.remove('btn-secondary');
        payExtendFineButton.classList.add('btn-success');

        const selectedPaket = document.querySelector('input[name="paket"]:checked');
        if (selectedPaket) {
            const hargaSewa = <?php echo $booking->harga_sewa; ?>;
            const denda = <?php echo $booking->denda_telat; ?>;
            const tambahanHarga = selectedPaket.value === 'Setengah Hari' ? hargaSewa * 0.5 : hargaSewa;
            const packageName = selectedPaket.value === 'Setengah Hari' ? '+12 Jam' : '+24 Jam';

            buttonText.innerHTML = `<i class="fas fa-credit-card me-2"></i>Bayar ${packageName} + Denda (Rp ${(tambahanHarga + denda).toLocaleString('id-ID')})`;
        } else {
            buttonText.innerHTML = 'Pilih Paket Perpanjangan Terlebih Dahulu';
        }
    }
</script>