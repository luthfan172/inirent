
<main class="main-content">
    <?php $this->load->view('admin/templates/navbar'); ?>
    
    <div class="container-fluid px-4 py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0 fw-bold">Edit Pemesanan</h4>
                <p class="text-muted small mb-0">Perbarui data booking #<?php echo str_pad($pemesanan->id_pemesanan, 6, '0', STR_PAD_LEFT); ?></p>
            </div>
            <a href="<?php echo site_url('admin/pemesanan'); ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 d-flex align-items-center">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
        
        <!-- Order Info Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm" style="background: rgba(255, 255, 255, 0.05);">
                    <div class="card-body">
                        <h6 class="text-muted text-uppercase small fw-bold mb-3 border-bottom border-light border-opacity-10 pb-2">Customer Info</h6>
                        <h5 class="fw-bold text-white mb-2"><?php echo $pemesanan->nama_customer; ?></h5>
                        <p class="mb-1 text-muted small"><i class="fas fa-envelope me-2 w-20"></i> <?php echo $pemesanan->email; ?></p>
                        <p class="mb-0 text-muted small"><i class="fas fa-phone me-2 w-20"></i> <?php echo $pemesanan->no_telepon; ?></p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm" style="background: rgba(255, 255, 255, 0.05);">
                    <div class="card-body">
                        <h6 class="text-muted text-uppercase small fw-bold mb-3 border-bottom border-light border-opacity-10 pb-2">Car Info</h6>
                        <h5 class="fw-bold text-white mb-2"><?php echo $pemesanan->nama_mobil; ?></h5>
                        <p class="mb-1 text-muted small"><i class="fas fa-car me-2 w-20"></i> <?php echo $pemesanan->merek; ?></p>
                        <p class="mb-0 text-muted small"><i class="fas fa-tag me-2 w-20"></i> <?php echo $pemesanan->plat; ?></p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm" style="background: rgba(255, 255, 255, 0.05);">
                    <div class="card-body">
                        <h6 class="text-muted text-uppercase small fw-bold mb-3 border-bottom border-light border-opacity-10 pb-2">Financial Info</h6>
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Paket</span>
                            <span class="fw-bold text-white"><?php echo $pemesanan->paket; ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Durasi</span>
                            <span class="text-white"><?php echo ($pemesanan->paket == 'Setengah Hari') ? '12 Jam' : '24 Jam'; ?></span>
                        </div>
                        <?php if($pemesanan->denda_telat > 0): ?>
                        <div class="d-flex justify-content-between mb-2 text-danger fw-bold small">
                            <span>Denda Telat</span>
                            <span>Rp <?php echo number_format($pemesanan->denda_telat, 0, ',', '.'); ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="d-flex justify-content-between mt-3 pt-2 border-top border-light border-opacity-10">
                            <strong class="text-light">Grand Total</strong>
                            <strong class="text-primary">Rp <?php echo number_format($pemesanan->total_harga + $pemesanan->denda_telat, 0, ',', '.'); ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Edit Form -->
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card border-0 shadow-lg">
                    <div class="card-header border-bottom border-light border-opacity-10 bg-transparent py-3">
                        <h6 class="mb-0 fw-bold text-white">Edit Rincian Pesanan</h6>
                    </div>
                    <div class="card-body p-4">
                        <form action="<?php echo site_url('admin/pemesanan/update/' . $pemesanan->id_pemesanan); ?>" method="POST">
                            <input type="hidden" name="id_mobil" value="<?php echo $pemesanan->id_mobil; ?>">
                            
                            <div class="row g-4">
                                <div class="col-md-4 mb-3">
                                    <label for="tanggal_mulai" class="form-label">Tanggal Mulai *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                        <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" value="<?php echo date('Y-m-d', strtotime($pemesanan->tanggal_mulai)); ?>" required>
                                    </div>
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label for="jam_mulai" class="form-label">Jam (24 Jam) *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                        <input type="text" class="form-control" id="jam_mulai" name="jam_mulai" 
                                               value="<?php echo date('H:i', strtotime($pemesanan->tanggal_mulai)); ?>" maxlength="5" required>
                                    </div>
                                </div>
            
                                <div class="col-md-4 mb-3">
                                    <label for="paket" class="form-label">Paket Sewa *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-box"></i></span>
                                        <select class="form-select" id="paket" name="paket" required>
                                            <option value="Full Day" <?php echo ($pemesanan->paket == 'Full Day') ? 'selected' : ''; ?>>Full Day (24 Jam)</option>
                                            <option value="Setengah Hari" <?php echo ($pemesanan->paket == 'Setengah Hari') ? 'selected' : ''; ?>>Setengah Hari (12 Jam)</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="total_harga" class="form-label">Update Total Harga *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" class="form-control fw-bold text-success" id="total_harga" name="total_harga" value="<?php echo $pemesanan->total_harga; ?>" required>
                                    </div>
                                    <small class="text-muted">Total ini tidak termasuk denda.</small>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="status_pemesanan" class="form-label">Status Pemesanan *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-info-circle"></i></span>
                                        <select class="form-select" id="status_pemesanan" name="status_pemesanan" required>
                                            <option value="Pending" <?php echo ($pemesanan->status_pemesanan == 'Pending') ? 'selected' : ''; ?>>Pending (Menunggu Persetujuan)</option>
                                            <option value="Booking" <?php echo ($pemesanan->status_pemesanan == 'Booking') ? 'selected' : ''; ?>>Booking (Disetujui/Belum Bayar)</option>
                                            <option value="Lunas" <?php echo ($pemesanan->status_pemesanan == 'Lunas') ? 'selected' : ''; ?>>Lunas (Siap/Sedang Jalan)</option>
                                            <option value="Selesai" <?php echo ($pemesanan->status_pemesanan == 'Selesai') ? 'selected' : ''; ?>>Selesai (Mobil Kembali)</option>
                                            <option value="Dibatalkan" <?php echo ($pemesanan->status_pemesanan == 'Dibatalkan') ? 'selected' : ''; ?>>Dibatalkan</option>
                                            <option value="Expired" <?php echo ($pemesanan->status_pemesanan == 'Expired') ? 'selected' : ''; ?>>Expired</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-12 mt-3">
                                    <div class="d-flex justify-content-end gap-3">
                                        <a href="<?php echo site_url('admin/pemesanan'); ?>" class="btn btn-outline-light px-4">Batal</a>
                                        <button type="submit" class="btn btn-primary px-5 fw-bold shadow-lg">
                                            <i class="fas fa-save me-2"></i> Simpan Perubahan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>