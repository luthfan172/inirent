<main class="main-content">
    <?php $this->load->view('admin/templates/navbar'); ?>
    
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Tambah Pembayaran Baru</h1>
            <p class="text-muted mb-0">Tambah data pembayaran manual</p>
        </div>
        <a href="<?php echo site_url('admin/pembayaran'); ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>
    
    <!-- Form -->
    <div class="card">
        <div class="card-body">
            <form action="<?php echo site_url('admin/pembayaran/store'); ?>" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="id_pemesanan" class="form-label">Pemesanan *</label>
                        <select class="form-select" id="id_pemesanan" name="id_pemesanan" required>
                            <option value="">Pilih Pemesanan</option>
                            <?php if(!empty($pemesanan)): ?>
                                <?php foreach($pemesanan as $order): ?>
                                    <option value="<?php echo $order->id_pemesanan; ?>" data-total="<?php echo $order->total_harga; ?>">
                                        #<?php echo str_pad($order->id_pemesanan, 6, '0', STR_PAD_LEFT); ?> - 
                                        <?php echo $order->nama_customer; ?> - 
                                        Rp <?php echo number_format($order->total_harga, 0, ',', '.'); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="id_transaksi" class="form-label">ID Transaksi</label>
                        <input type="text" class="form-control" id="id_transaksi" name="id_transaksi" value="TRX<?php echo time(); ?>" readonly>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_bayar" class="form-label">Tanggal Bayar *</label>
                        <input type="datetime-local" class="form-control" id="tanggal_bayar" name="tanggal_bayar" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="jumlah_bayar" class="form-label">Jumlah Bayar *</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control" id="jumlah_bayar" name="jumlah_bayar" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status *</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Pending">Pending</option>
                            <option value="Terverifikasi">Terverifikasi</option>
                            <option value="Ditolak">Ditolak</option>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="bukti_bayar" class="form-label">Bukti Bayar</label>
                        <input type="file" class="form-control" id="bukti_bayar" name="bukti_bayar" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG. Maksimal 2MB</small>
                    </div>
                    
                    <div class="col-12">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?php echo site_url('admin/pembayaran'); ?>" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-custom">
                                <i class="fas fa-save me-2"></i> Simpan Pembayaran
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const pemesananSelect = document.getElementById('id_pemesanan');
    const jumlahBayar = document.getElementById('jumlah_bayar');
    
    pemesananSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const total = selectedOption.getAttribute('data-total');
        if (total) {
            jumlahBayar.value = total;
        }
    });
    
    // Set current datetime for tanggal_bayar
    const now = new Date();
    const timezoneOffset = now.getTimezoneOffset() * 60000;
    const localISOTime = new Date(now - timezoneOffset).toISOString().slice(0, 16);
    document.getElementById('tanggal_bayar').value = localISOTime;
});
</script>