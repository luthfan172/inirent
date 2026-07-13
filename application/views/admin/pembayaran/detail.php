<main class="main-content">
    <?php $this->load->view('admin/templates/navbar'); ?>

    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Detail Pembayaran</h1>
                <p class="text-muted mb-0">Transaksi ID #<?php echo $pembayaran->id_transaksi ?: $pembayaran->id_pembayaran; ?></p>
            </div>
            <div>
                <a href="<?php echo site_url('admin/pembayaran'); ?>" class="btn btn-outline-secondary me-2">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
                <?php if($pembayaran->status == 'Pending'): ?>
                    <a href="<?php echo site_url('admin/pembayaran/verify/'.$pembayaran->id_pembayaran); ?>" class="btn btn-success me-2" onclick="return confirm('Verifikasi pembayaran ini?')">
                        <i class="fas fa-check me-1"></i> Verifikasi
                    </a>
                    <a href="<?php echo site_url('admin/pembayaran/reject/'.$pembayaran->id_pembayaran); ?>" class="btn btn-danger" onclick="return confirm('Tolak pembayaran ini?')">
                        <i class="fas fa-times me-1"></i> Tolak
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="row">
            <!-- Payment Info -->
            <div class="col-xl-4 col-lg-5">
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Status Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <span class="badge rounded-pill bg-<?php 
                                switch($pembayaran->status) {
                                    case 'Success': case 'settlement': case 'capture': case 'Terverifikasi': echo 'success'; break;
                                    case 'Pending': case 'pending': echo 'warning'; break;
                                    case 'Dibatalkan': case 'cancel': case 'expire': case 'Failure': case 'deny': echo 'danger'; break;
                                    default: echo 'secondary';
                                }
                            ?> p-3 fs-6 w-100">
                                <?php 
                                    $display_status = $pembayaran->status;
                                    if(in_array($pembayaran->status, ['settlement', 'capture', 'Terverifikasi', 'Success'])) $display_status = 'Berhasil';
                                    if(in_array($pembayaran->status, ['pending', 'Pending'])) $display_status = 'Menunggu';
                                    if(in_array($pembayaran->status, ['cancel', 'expire', 'Dibatalkan', 'Failure', 'deny'])) $display_status = 'Dibatalkan';
                                    echo strtoupper($display_status);
                                ?>
                            </span>
                        </div>
                        
                        <div class="mb-3 pb-2 border-bottom">
                            <label class="text-muted small d-block mb-1">ID TRANSAKSI</label>
                            <span class="fw-bold"><?php echo $pembayaran->id_transaksi ?: '-'; ?></span>
                        </div>
                        <div class="mb-3 pb-2 border-bottom">
                            <label class="text-muted small d-block mb-1">TANGGAL BAYAR</label>
                            <span class="fw-bold"><?php echo $pembayaran->tanggal_bayar ? date('d M Y, H:i', strtotime($pembayaran->tanggal_bayar)) : '-'; ?></span>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted small d-block mb-1">JUMLAH BAYAR</label>
                            <h4 class="text-primary fw-bold mb-0">Rp <?php echo number_format($pembayaran->jumlah_bayar, 0, ',', '.'); ?></h4>
                        </div>
                    </div>
                </div>

                <?php if($pembayaran->bukti_bayar): ?>
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Bukti Pembayaran</h5>
                    </div>
                    <div class="card-body p-0">
                        <img src="<?php echo base_url('uploads/bukti/'.$pembayaran->bukti_bayar); ?>" alt="Bukti Bayar" class="img-fluid rounded-bottom">
                    </div>
                    <div class="card-footer bg-white border-top-0 text-center">
                        <a href="<?php echo base_url('uploads/bukti/'.$pembayaran->bukti_bayar); ?>" target="_blank" class="btn btn-sm btn-link">
                            <i class="fas fa-search-plus me-1"></i> Perbesar Gambar
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Associated Order Info -->
            <div class="col-xl-8 col-lg-7">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white d-flex align-items-center">
                        <i class="fas fa-file-invoice-dollar text-primary me-2"></i>
                        <h5 class="card-title mb-0">Informasi Pesanan Terkait</h5>
                    </div>
                    <div class="card-body">
                        <?php 
                            $this->load->model('Pemesanan_model');
                            $pemesanan = $this->Pemesanan_model->get_pemesanan_by_id($pembayaran->id_pemesanan);
                        ?>
                        <?php if($pemesanan): ?>
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="text-muted small d-block mb-1">PELANGGAN</label>
                                <h6 class="mb-0"><?php echo $pemesanan->nama_customer; ?></h6>
                                <p class="text-muted small mb-0"><?php echo $pemesanan->email; ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small d-block mb-1">KENDARAAN</label>
                                <h6 class="mb-0"><?php echo $pemesanan->nama_mobil; ?></h6>
                                <span class="badge bg-light text-dark border"><?php echo $pemesanan->plat; ?></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="text-muted small d-block mb-1">JADWAL SEWA</label>
                                <p class="mb-0">
                                    <i class="far fa-calendar-alt me-1 text-primary"></i>
                                    <?php echo date('d M Y', strtotime($pemesanan->tanggal_mulai)); ?> - <?php echo date('d M Y', strtotime($pemesanan->tanggal_selesai)); ?>
                                </p>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <a href="<?php echo site_url('admin/pemesanan/detail/'.$pemesanan->id_pemesanan); ?>" class="btn btn-sm btn-outline-primary">
                                    Lihat Invoice Lengkap <i class="fas fa-chevron-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                        <?php else: ?>
                            <div class="alert alert-warning mb-0">
                                <i class="fas fa-exclamation-triangle me-2"></i> Data pesanan asli tidak ditemukan.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Notes / Audit Log (Static for now) -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Catatan Audit</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex mb-3">
                            <div class="flex-shrink-0">
                                <i class="fas fa-dot-circle text-primary mt-1"></i>
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-0">Pembayaran Dibuat</h6>
                                <small class="text-muted"><?php echo $pembayaran->tanggal_bayar ? date('d M Y, H:i', strtotime($pembayaran->tanggal_bayar)) : 'Waktu tidak tercatat'; ?></small>
                            </div>
                        </div>
                        <?php if($pembayaran->status != 'Pending'): ?>
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-dot-circle text-success mt-1"></i>
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-0">Status Diperbarui ke: <?php echo $pembayaran->status; ?></h6>
                                <small class="text-muted">Oleh Sistem/Admin</small>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
