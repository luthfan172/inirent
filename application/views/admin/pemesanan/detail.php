
<main class="main-content">
    <?php $this->load->view('admin/templates/navbar'); ?>

    <div class="container-fluid px-4 py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0 fw-bold">Detail Pemesanan</h4>
                <p class="text-muted small mb-0">Invoice #<?php echo str_pad($pemesanan->id_pemesanan, 6, '0', STR_PAD_LEFT); ?></p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?php echo site_url('admin/pemesanan'); ?>" class="btn btn-light border btn-sm d-flex align-items-center">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
                <a href="<?php echo site_url('admin/pemesanan/edit/'.$pemesanan->id_pemesanan); ?>" class="btn btn-primary btn-sm d-flex align-items-center shadow-sm">
                    <i class="fas fa-edit me-2"></i> Update Status
                </a>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Column: Status & Payment -->
            <div class="col-lg-4">
                <!-- Status Card -->
                <div class="card border-0 shadow-lg mb-4" style="background: rgba(255, 255, 255, 0.05);">
                    <div class="card-body text-center p-4">
                        <?php 
                            $statusClass = 'secondary';
                            $statusIcon = 'fa-info-circle';
                            $statusLabel = 'Dibatalkan';
                            
                            switch($pemesanan->status_pemesanan) {
                                case 'Pending': 
                                    $statusClass = 'warning'; 
                                    $statusIcon = 'fa-clock';
                                    break;
                                case 'Lunas': 
                                case 'Diproses': 
                                case 'Aktif': 
                                    $statusClass = 'primary'; 
                                    $statusIcon = 'fa-check-circle';
                                    break;
                                case 'Selesai': 
                                    $statusClass = 'success'; 
                                    $statusIcon = 'fa-flag-checkered';
                                    break;
                                case 'Dibatalkan': 
                                case 'Expired': 
                                    $statusClass = 'danger'; 
                                    $statusIcon = 'fa-times-circle';
                                    break;
                                case 'Booking': 
                                    $statusClass = 'info'; 
                                    $statusIcon = 'fa-bookmark';
                                    break;
                            }
                        ?>
                        <div class="avatar-lg bg-<?php echo $statusClass; ?> bg-opacity-10 rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="fas <?php echo $statusIcon; ?> fa-3x text-<?php echo $statusClass; ?>"></i>
                        </div>
                        <h5 class="fw-bold text-white"><?php echo $pemesanan->status_pemesanan; ?></h5>
                        <p class="text-muted small">ID Order: #<?php echo str_pad($pemesanan->id_pemesanan, 6, '0', STR_PAD_LEFT); ?></p>
                        
                        <div class="border-top border-light border-opacity-10 pt-3 mt-3">
                            <div class="d-flex justify-content-between mb-2 small">
                                <span class="text-muted">Dipesan pada</span>
                                <span class="text-white"><?php echo date('d M Y, H:i', strtotime($pemesanan->tanggal_pemesanan)); ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Card -->
                <div class="card border-0 shadow-lg" style="background: rgba(255, 255, 255, 0.05);">
                    <div class="card-header bg-transparent border-bottom border-light border-opacity-10 py-3">
                        <h6 class="mb-0 fw-bold text-white"><i class="fas fa-wallet me-2 text-primary"></i>Rincian Pembayaran</h6>
                    </div>
                    <div class="card-body p-4">
                        <?php if($pembayaran): ?>
                            <div class="mb-4">
                                <label class="text-muted small text-uppercase fw-bold mb-2">Status Pembayaran</label>
                                <div>
                                    <span class="badge bg-<?php echo ($pembayaran->status == 'Success' || $pembayaran->status == 'settlement' || $pembayaran->status == 'capture') ? 'success' : 'warning'; ?> px-3 py-2 rounded-pill">
                                        <?php echo strtoupper($pembayaran->status); ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="text-muted small text-uppercase fw-bold mb-1">ID Transaksi / Metode</label>
                                <div class="text-white font-monospace"><?php echo $pembayaran->id_transaksi ?: '-'; ?></div>
                            </div>

                            <?php if($pembayaran->bukti_bayar): ?>
                                <label class="text-muted small text-uppercase fw-bold mb-2">Bukti Pembayaran</label>
                                <div class="position-relative group-hover-zoom overflow-hidden rounded-3 border border-light border-opacity-10">
                                    <img src="<?php echo base_url('uploads/bukti/'.$pembayaran->bukti_bayar); ?>" class="img-fluid w-100" alt="Bukti Bayar">
                                    <a href="<?php echo base_url('uploads/bukti/'.$pembayaran->bukti_bayar); ?>" target="_blank" class="position-absolute top-50 start-50 translate-middle btn btn-primary btn-sm opacity-0 group-hover-opacity transition-all">
                                        <i class="fas fa-expand me-1"></i> Perbesar
                                    </a>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                             <div class="text-center py-4">
                                <div class="avatar-sm bg-secondary bg-opacity-10 rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="fas fa-receipt text-muted fa-lg"></i>
                                </div>
                                <p class="text-muted small mb-0">Belum ada data pembayaran</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Right Column: Details -->
            <div class="col-lg-8">
                <!-- Customer & Car Grid -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm" style="background: rgba(255, 255, 255, 0.05);">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar-sm bg-primary bg-opacity-10 rounded d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-user text-primary"></i>
                                    </div>
                                    <h6 class="mb-0 fw-bold text-white">Data Pelanggan</h6>
                                </div>
                                <h5 class="fw-bold text-white mb-1"><?php echo $pemesanan->nama_customer; ?></h5>
                                <p class="text-muted small mb-3"><?php echo $pemesanan->email; ?></p>
                                <div class="d-flex align-items-center p-2 rounded bg-dark bg-opacity-25 border border-light border-opacity-10">
                                    <i class="fas fa-phone text-success me-2 ms-2"></i>
                                    <span class="text-white small"><?php echo $pemesanan->no_telepon; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm" style="background: rgba(255, 255, 255, 0.05);">
                            <div class="card-body p-4">
                                 <div class="d-flex align-items-center mb-3">
                                    <div class="avatar-sm bg-info bg-opacity-10 rounded d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-car text-info"></i>
                                    </div>
                                    <h6 class="mb-0 fw-bold text-white">Data Kendaraan</h6>
                                </div>
                                <h5 class="fw-bold text-white mb-1"><?php echo $pemesanan->nama_mobil; ?></h5>
                                <p class="text-muted small mb-3"><?php echo $pemesanan->merek ?: '-'; ?></p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-light text-dark font-monospace"><?php echo $pemesanan->plat; ?></span>
                                    <small class="text-primary fw-bold">Rp <?php echo number_format($pemesanan->harga_sewa, 0, ',', '.'); ?>/hari</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Schedule & Timeline -->
                <div class="card border-0 shadow-lg mb-4" style="background: rgba(255, 255, 255, 0.05);">
                     <div class="card-header bg-transparent border-bottom border-light border-opacity-10 py-3">
                        <h6 class="mb-0 fw-bold text-white"><i class="fas fa-calendar-alt me-2 text-warning"></i>Jadwal Sewa</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center position-relative my-4 px-4">
                            <!-- Line -->
                            <div class="position-absolute top-50 start-0 w-100 border-top border-light border-opacity-25" style="z-index: 0;"></div>
                            
                            <!-- Start Date -->
                            <div class="text-center position-relative" style="z-index: 1;">
                                <div class="bg-dark border border-light border-opacity-25 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 40px; height: 40px;">
                                    <i class="fas fa-play text-success small"></i>
                                </div>
                                <small class="text-muted d-block mb-1">Ambil Mobil</small>
                                <div class="fw-bold text-white"><?php echo date('d M Y', strtotime($pemesanan->tanggal_mulai)); ?></div>
                                <div class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 fw-normal mt-1">
                                    <?php echo date('H:i', strtotime($pemesanan->tanggal_mulai)); ?> WIB
                                </div>
                            </div>
                            
                             <!-- Duration Badge (Center) -->
                             <div class="text-center position-relative bg-dark px-3 py-1 rounded-pill border border-light border-opacity-25" style="z-index: 1;">
                                <small class="text-muted">Durasi</small>
                                <div class="text-info fw-bold">
                                    <?php 
                                        $start = new DateTime($pemesanan->tanggal_mulai);
                                        $end = new DateTime($pemesanan->tanggal_selesai);
                                        $diff = $start->diff($end);
                                        echo ($diff->days > 0) ? $diff->days . ' Hari' : '12 Jam';
                                    ?>
                                </div>
                            </div>

                            <!-- End Date -->
                             <div class="text-center position-relative" style="z-index: 1;">
                                <div class="bg-dark border border-light border-opacity-25 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 40px; height: 40px;">
                                    <i class="fas fa-stop text-danger small"></i>
                                </div>
                                <small class="text-muted d-block mb-1">Kembali</small>
                                <div class="fw-bold text-white"><?php echo date('d M Y', strtotime($pemesanan->tanggal_selesai)); ?></div>
                                <div class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 fw-normal mt-1">
                                    <?php echo date('H:i', strtotime($pemesanan->tanggal_selesai)); ?> WIB
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Financial Summary -->
                <div class="card border-0 shadow-lg" style="background: rgba(255, 255, 255, 0.05);">
                    <div class="card-header bg-transparent border-bottom border-light border-opacity-10 py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold text-white"><i class="fas fa-file-invoice-dollar me-2 text-success"></i>Rincian Biaya</h6>
                         <span class="badge bg-light text-dark"><?php echo $pemesanan->paket; ?></span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-borderless text-white mb-0">
                                <tbody>
                                    <tr>
                                        <td class="ps-4 py-3 text-muted">Biaya Sewa Mobil</td>
                                        <td class="pe-4 py-3 text-end fw-bold">Rp <?php echo number_format($pemesanan->total_harga, 0, ',', '.'); ?></td>
                                    </tr>
                                    <?php if($pemesanan->denda_telat > 0): ?>
                                    <tr class="bg-danger bg-opacity-10">
                                        <td class="ps-4 py-3 text-danger"><i class="fas fa-exclamation-circle me-2"></i>Denda Keterlambatan</td>
                                        <td class="pe-4 py-3 text-end fw-bold text-danger">Rp <?php echo number_format($pemesanan->denda_telat, 0, ',', '.'); ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    <tr class="border-top border-light border-opacity-10">
                                        <td class="ps-4 py-4 h5 mb-0 fw-bold">Total Tagihan</td>
                                        <td class="pe-4 py-4 h4 mb-0 fw-bold text-primary text-end">
                                            Rp <?php echo number_format($pemesanan->total_harga + $pemesanan->denda_telat, 0, ',', '.'); ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>
