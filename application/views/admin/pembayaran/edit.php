<main class="main-content">
    <?php $this->load->view('admin/templates/navbar'); ?>
    
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Edit Pembayaran</h1>
            <p class="text-muted mb-0">Edit data pembayaran <?php echo $pembayaran->id_transaksi; ?></p>
        </div>
        <a href="<?php echo site_url('admin/pembayaran'); ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>
    
    <!-- Payment Info -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title text-muted">Payment Details</h6>
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Transaction ID</dt>
                        <dd class="col-sm-8"><?php echo $pembayaran->id_transaksi; ?></dd>
                        
                        <dt class="col-sm-4">Order ID</dt>
                        <dd class="col-sm-8">#<?php echo str_pad($pembayaran->id_pemesanan, 6, '0', STR_PAD_LEFT); ?></dd>
                        
                        <dt class="col-sm-4">Payment Date</dt>
                        <dd class="col-sm-8"><?php echo date('d M Y H:i', strtotime($pembayaran->tanggal_bayar)); ?></dd>
                    </dl>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title text-muted">Amount Details</h6>
                    <div class="text-center py-3">
                        <h1 class="text-success">Rp <?php echo number_format($pembayaran->jumlah_bayar, 0, ',', '.'); ?></h1>
                        <span class="badge bg-<?php 
                            $status = $pembayaran->status ?? 'Pending';
                            if ($status == 'Terverifikasi') echo 'success';
                            elseif ($status == 'Ditolak') echo 'danger';
                            else echo 'warning';
                        ?>">
                            <?php echo $status; ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Proof Image -->
    <?php if(!empty($pembayaran->bukti_bayar)): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Bukti Pembayaran</h5>
            </div>
            <div class="card-body text-center">
                <img src="<?php echo base_url('uploads/pembayaran/' . $pembayaran->bukti_bayar); ?>" class="img-fluid rounded" style="max-height: 300px;" alt="Bukti Pembayaran">
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Form -->
    <div class="card">
        <div class="card-body">
            <form action="<?php echo site_url('admin/pembayaran/update/' . $pembayaran->id_pembayaran); ?>" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_bayar" class="form-label">Tanggal Bayar *</label>
                        <input type="datetime-local" class="form-control" id="tanggal_bayar" name="tanggal_bayar" value="<?php echo date('Y-m-d\TH:i', strtotime($pembayaran->tanggal_bayar)); ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="jumlah_bayar" class="form-label">Jumlah Bayar *</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control" id="jumlah_bayar" name="jumlah_bayar" value="<?php echo $pembayaran->jumlah_bayar; ?>" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status *</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Pending" <?php echo (($pembayaran->status ?? 'Pending') == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="Terverifikasi" <?php echo (($pembayaran->status ?? 'Pending') == 'Terverifikasi') ? 'selected' : ''; ?>>Terverifikasi</option>
                            <option value="Ditolak" <?php echo (($pembayaran->status ?? 'Pending') == 'Ditolak') ? 'selected' : ''; ?>>Ditolak</option>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="bukti_bayar" class="form-label">Ganti Bukti Bayar</label>
                        <input type="file" class="form-control" id="bukti_bayar" name="bukti_bayar" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti bukti bayar</small>
                    </div>
                    
                    <div class="col-12">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?php echo site_url('admin/pembayaran'); ?>" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-custom">
                                <i class="fas fa-save me-2"></i> Update Pembayaran
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>