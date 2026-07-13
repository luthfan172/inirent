<!-- Custom Styles for Booking Page -->
<style>
    .booking-steps {
        display: flex;
        justify-content: center;
        gap: 40px;
        margin-bottom: 50px;
    }
    .booking-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        position: relative;
    }
    .step-num {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: #e2e8f0;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.9rem;
        z-index: 2;
        transition: all 0.3s ease;
    }
    .booking-step.active .step-num {
        background: var(--primary);
        color: var(--white);
        box-shadow: 0 0 0 5px rgba(43, 45, 66, 0.1);
    }
    .booking-step.completed .step-num {
        background: #10b981;
        color: var(--white);
    }
    .step-text {
        font-size: 0.8rem;
        font-weight: 600;
        color: #64748b;
    }
    .booking-step.active .step-text {
        color: var(--primary);
    }
    
    .payment-option {
        border: 2px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 12px;
    }
    .payment-option:hover {
        border-color: var(--primary);
        background: #f8fafc;
    }
    .payment-option.active {
        border-color: var(--primary);
        background: #eff6ff;
    }
    .payment-radio {
        display: none;
    }
</style>

<section class="dashboard-hero" style="background-image: url('<?php echo base_url('assets/img/borobudur.jpg'); ?>');">
    <div class="container">
        <div class="dashboard-title-white">
            <h1>Lengkapi Pesanan Anda 📝</h1>
            <p>Hanya beberapa langkah lagi untuk mendapatkan unit <?php echo $car->nama_mobil; ?> Anda.</p>
        </div>
    </div>
</section>

<section class="dashboard-container">
    <div class="container">

        <div class="grid grid-2" style="grid-template-columns: 1fr 1.5fr; gap: 30px; align-items: start;">
            <!-- Left: Car Summary -->
            <div style="position: sticky; top: 100px;">
                <div class="main-content-card" style="padding: 30px;">
                    <h4 style="font-weight: 800; color: var(--primary); margin-bottom: 25px;">Ringkasan Pesanan</h4>
                    
                    <div style="display: flex; gap: 20px; margin-bottom: 25px; padding-bottom: 25px; border-bottom: 1px solid var(--light);">
                        <img src="<?php echo base_url('uploads/mobil/' . ($car->foto ?: 'default.jpg')); ?>" 
                             style="width: 120px; height: 80px; object-fit: cover; border-radius: 12px;">
                        <div>
                            <h5 style="font-weight: 700; color: var(--primary); margin: 0;"><?php echo $car->nama_mobil; ?></h5>
                            <div style="font-size: 0.85rem; color: var(--secondary); margin-top: 5px;">
                                <i class="fas fa-tag" style="margin-right: 5px;"></i> <?php echo $car->merek; ?> • <?php echo $car->tahun; ?>
                            </div>
                            <div style="font-size: 0.85rem; color: #10b981; margin-top: 5px; font-weight: 600;">
                                <i class="fas fa-check-circle"></i> Unit Siap Pakai
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--secondary); font-size: 0.9rem;">Harga Sewa</span>
                            <span style="font-weight: 700; color: var(--primary);">Rp <?php echo number_format($car->harga_sewa, 0, ',', '.'); ?>/hari</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--secondary); font-size: 0.9rem;">Paket</span>
                            <span id="summaryPaket" style="font-weight: 700; color: var(--primary);"><?php echo $paket; ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--secondary); font-size: 0.9rem;">Durasi</span>
                            <span id="summaryDuration" style="font-weight: 700; color: var(--primary);">-</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <span style="color: var(--secondary); font-size: 0.9rem;">Waktu Mulai</span>
                            <span id="summaryStart" style="font-weight: 700; color: var(--primary); text-align: right;">-</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                            <span style="color: var(--secondary); font-size: 0.9rem;">Waktu Selesai</span>
                            <span id="summaryEnd" style="font-weight: 700; color: var(--primary); text-align: right;">-</span>
                        </div>
                        
                        <div style="margin-top: 15px; padding-top: 15px; border-top: 2px dashed var(--light); display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: 700; color: var(--primary); font-size: 1.1rem;">Total Pembayaran</span>
                            <span id="summaryTotal" style="font-weight: 800; color: var(--accent); font-size: 1.5rem;">Rp 0</span>
                        </div>
                    </div>

                    <div style="margin-top: 30px; background: #fffbeb; border-radius: 12px; padding: 15px; color: #92400e; font-size: 0.8rem; line-height: 1.5;">
                        <i class="fas fa-info-circle" style="margin-right: 8px;"></i>
                        Harga sudah termasuk asuransi dasar. Unit dapat diambil di garasi kami atau diantar dengan biaya tambahan.
                    </div>
                </div>
            </div>

            <!-- Right: Booking Form -->
            <div>
                <div class="main-content-card" style="padding: 40px;">
                    <h4 style="font-weight: 800; color: var(--primary); margin-bottom: 30px;">Detail Informasi Penyewa</h4>
                    
                    <?php if($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger" style="margin-bottom: 25px;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 10px;"></i>
                            <?php echo $this->session->flashdata('error'); ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo site_url('user/booking/process'); ?>" method="POST" id="bookingForm">
                        <input type="hidden" name="id_mobil" value="<?php echo $car->id_mobil; ?>">
                        <input type="hidden" name="tanggal_mulai" id="startDate" value="<?php echo $start_date; ?>">
                        <input type="hidden" name="jam_mulai" id="startTime" value="<?php echo $start_time; ?>">
                        <input type="hidden" name="paket" id="paketSewa" value="<?php echo $paket; ?>">

                        <div class="grid grid-2" style="gap: 20px; margin-bottom: 25px;">
                            <div class="form-group">
                                <label class="form-label">Nama Lengkap</label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-user"></i>
                                    <input type="text" class="form-control" name="nama_pemesan" value="<?php echo $customer->nama; ?>" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Nomor WhatsApp</label>
                                <div class="input-icon-wrapper">
                                    <i class="fas fa-phone"></i>
                                    <input type="tel" class="form-control" name="telepon_pemesan" value="<?php echo $customer->no_telepon; ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group" style="margin-bottom: 25px;">
                            <label class="form-label">Alamat Penjemputan (Opsional)</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-map-marker-alt"></i>
                                <input type="text" class="form-control" name="lokasi_jemput" placeholder="Kosongkan jika ingin mengambil sendiri di garasi kami">
                            </div>
                        </div>

                        <div class="form-group" style="margin-bottom: 35px;">
                            <label class="form-label">Catatan Tambahan</label>
                            <textarea class="form-control" name="catatan" rows="3" placeholder="Contoh: Butuh kursi bayi, permohonan jam khusus, dll." style="padding: 15px; border-radius: 12px;"></textarea>
                        </div>

                        <h5 style="font-weight: 700; color: var(--primary); margin-bottom: 20px;">Pilih Metode Pembayaran</h5>
                        
                        <div style="margin-bottom: 35px;">
                            <label class="payment-option active" for="transfer">
                                <input type="radio" name="metode_bayar" value="transfer" id="transfer" checked class="payment-radio">
                                <div style="width: 24px; height: 24px; border-radius: 50%; border: 2px solid var(--primary); display: flex; align-items: center; justify-content: center; background: var(--white);">
                                    <div style="width: 12px; height: 12px; border-radius: 50%; background: var(--primary);"></div>
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: var(--primary);">Transfer Bank (Midtrans)</div>
                                    <div style="font-size: 0.8rem; color: var(--secondary);">Proses instan melalui Virtual Account atau E-Wallet</div>
                                </div>
                                <i class="fas fa-credit-card" style="margin-left: auto; font-size: 1.5rem; color: var(--secondary); opacity: 0.5;"></i>
                            </label>

                            <label class="payment-option" for="cod">
                                <input type="radio" name="metode_bayar" value="cod" id="cod" class="payment-radio">
                                <div style="width: 24px; height: 24px; border-radius: 50%; border: 2px solid #cbd5e1; display: flex; align-items: center; justify-content: center; background: var(--white);">
                                    <div style="width: 12px; height: 12px; border-radius: 50%; background: transparent;"></div>
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: var(--primary);">Bayar di Tempat (COD)</div>
                                    <div style="font-size: 0.8rem; color: var(--secondary);">Bayar tunai saat penyerahan kunci unit</div>
                                </div>
                                <i class="fas fa-money-bill-wave" style="margin-left: auto; font-size: 1.5rem; color: var(--secondary); opacity: 0.5;"></i>
                            </label>
                        </div>

                        <div style="margin-bottom: 30px;">
                            <label style="display: flex; gap: 12px; align-items: flex-start; cursor: pointer; font-size: 0.9rem;">
                                <input type="checkbox" id="terms" required style="margin-top: 4px; width: 18px; height: 18px;">
                                <span>Saya telah membaca dan menyetujui <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal" style="color: var(--accent); font-weight: 700; text-decoration: none;">Syarat & Ketentuan</a> yang berlaku.</span>
                            </label>
                        </div>

                        <div style="display: flex; gap: 15px;">
                            <a href="<?php echo site_url('user/mobil/detail/' . $car->id_mobil); ?>" class="btn btn-outline" style="flex: 1; padding: 16px;">
                                <i class="fas fa-arrow-left" style="margin-right: 10px;"></i> Kembali
                            </a>
                            <button type="submit" id="submitBtn" class="btn btn-primary" style="flex: 2; padding: 16px; box-shadow: 0 10px 15px -3px rgba(43, 45, 66, 0.2);">
                                Lanjutkan ke Pembayaran <i class="fas fa-arrow-right" style="margin-left: 10px;"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Terms Modal -->
<div class="modal fade" id="termsModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius: 24px; border: none; overflow: hidden;">
            <div class="modal-header" style="border: none; padding: 30px 40px; background: var(--primary);">
                <h5 class="modal-title" style="color: var(--white); font-weight: 800;">Syarat & Ketentuan Penyewaan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding: 40px; color: var(--primary); line-height: 1.8;">
                <h6 style="font-weight: 800; margin-bottom: 15px;">1. Persyaratan Pengemudi</h6>
                <ul style="padding-left: 20px; margin-bottom: 25px;">
                    <li>Wajib memiliki SIM A yang masih berlaku (Asli).</li>
                    <li>Membawa KTP asli untuk verifikasi saat penjemputan unit.</li>
                    <li>Usia minimal penyewa adalah 21 tahun.</li>
                </ul>
                
                <h6 style="font-weight: 800; margin-bottom: 15px;">2. Ketentuan Waktu & Biaya</h6>
                <ul style="padding-left: 20px; margin-bottom: 25px;">
                    <li>Pengembalian unit melebihi waktu yang ditentukan dikenakan biaya overtime sebesar 10% per jam dari harga sewa harian.</li>
                    <li>Keterlambatan lebih dari 5 jam akan dikenakan biaya sewa 1 hari penuh.</li>
                    <li>Bahan bakar (BBM) harus dikembalikan dalam posisi yang sama saat unit diterima.</li>
                </ul>
                
                <h6 style="font-weight: 800; margin-bottom: 15px;">3. Pembatalan & Pengembalian</h6>
                <ul style="padding-left: 20px; margin-bottom: 25px;">
                    <li>Pembatalan kurang dari 24 jam sebelum waktu sewa dikenakan potongan 50%.</li>
                    <li>Unit yang sudah dibawa tidak dapat dibatalkan atau direfund uang sewanya.</li>
                </ul>
            </div>
            <div class="modal-footer" style="border: none; padding: 0 40px 40px;">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal" style="width: 200px; padding: 12px;">Saya Mengerti</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const startDate = document.getElementById('startDate');
    const startTime = document.getElementById('startTime');
    const paketSewa = document.getElementById('paketSewa');
    const pricePerDay = <?php echo $car->harga_sewa; ?>;
    
    function updateSummary() {
        const startVal = startDate.value;
        const timeVal = startTime.value;
        const paketVal = paketSewa.value;
        
        if (startVal && timeVal) {
            let [hours, minutes] = timeVal.split(':');
            if(!minutes) minutes = '00';
            
            const startObj = new Date(startVal + 'T' + hours.padStart(2, '0') + ':' + minutes.padStart(2, '0') + ':00');
            if (isNaN(startObj.getTime())) return;

            let ratio = (paketVal === 'Setengah Hari') ? 0.5 : 1;
            let total = pricePerDay * ratio;
            
            const endObj = new Date(startObj);
            endObj.setHours(endObj.getHours() + (ratio === 0.5 ? 12 : 24));

            const formatDate = (date) => {
                const options = { day: '2-digit', month: 'short', year: 'numeric' };
                return date.toLocaleDateString('id-ID', options) + ' ' + 
                       date.getHours().toString().padStart(2, '0') + ':' + 
                       date.getMinutes().toString().padStart(2, '0');
            };
            
            document.getElementById('summaryStart').textContent = formatDate(startObj);
            document.getElementById('summaryEnd').textContent = formatDate(endObj);
            document.getElementById('summaryDuration').textContent = (paketVal === 'Setengah Hari') ? '12 Jam' : '24 Jam';
            document.getElementById('summaryTotal').textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');
        }
    }
    
    // Payment selection UI
    const options = document.querySelectorAll('.payment-option');
    options.forEach(opt => {
        opt.addEventListener('click', function() {
            options.forEach(o => {
                o.classList.remove('active');
                o.querySelector('.payment-radio').checked = false;
                o.querySelector('div div').nextElementSibling.previousElementSibling.style.borderColor = '#cbd5e1';
                o.querySelector('div div').nextElementSibling.previousElementSibling.children[0].style.background = 'transparent';
            });
            this.classList.add('active');
            const radio = this.querySelector('.payment-radio');
            radio.checked = true;
            this.querySelector('div div').nextElementSibling.previousElementSibling.style.borderColor = 'var(--primary)';
            this.querySelector('div div').nextElementSibling.previousElementSibling.children[0].style.background = 'var(--primary)';
        });
    });
    
    updateSummary();

    document.getElementById('bookingForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right: 10px;"></i> Memproses...';
    });
});
</script>
