
<main class="main-content">
    <?php $this->load->view('admin/templates/navbar'); ?>
    
    <!-- Flash Messages -->
    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?php echo $this->session->flashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> <?php echo $this->session->flashdata('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="container-fluid px-4 py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0 fw-bold">Management Pembayaran</h4>
                <p class="text-muted small mb-0">Verifikasi transaksi dan kelola laporan keuangan</p>
            </div>
            <div class="d-flex gap-2">
                <!-- Desktop Filters -->
                <div class="btn-group d-none d-md-inline-flex">
                    <a href="?filter=all" class="btn btn-sm <?php echo ($current_filter == 'all') ? 'active' : ''; ?>">All</a>
                    <a href="?filter=pending" class="btn btn-sm <?php echo ($current_filter == 'pending') ? 'active' : ''; ?>">Pending</a>
                    <a href="?filter=verified" class="btn btn-sm <?php echo ($current_filter == 'verified') ? 'active' : ''; ?>">Verified</a>
                    <a href="?filter=rejected" class="btn btn-sm <?php echo ($current_filter == 'rejected') ? 'active' : ''; ?>">Rejected</a>
                </div>

                <!-- Mobile Filter Dropdown -->
                <div class="dropdown d-inline-flex d-md-none">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-filter"></i> Filter: <?php echo ucfirst($current_filter); ?>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item <?php echo ($current_filter == 'all') ? 'active' : ''; ?>" href="?filter=all">All</a></li>
                        <li><a class="dropdown-item <?php echo ($current_filter == 'pending') ? 'active' : ''; ?>" href="?filter=pending">Pending</a></li>
                        <li><a class="dropdown-item <?php echo ($current_filter == 'verified') ? 'active' : ''; ?>" href="?filter=verified">Verified</a></li>
                        <li><a class="dropdown-item <?php echo ($current_filter == 'rejected') ? 'active' : ''; ?>" href="?filter=rejected">Rejected</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Table Card -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Transaksi</th>
                                <th>Order ID</th>
                                <th>Pelanggan</th>
                                <th>Jenis Pembayaran</th>
                                <th>Waktu Bayar</th>
                                <th>Nominal</th>
                                <th>Status</th>
                                <th>Bukti</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($pembayaran)): ?>
                                <?php foreach($pembayaran as $p): ?>
                                    <tr>
                                        <td><span class="text-muted small"><?php echo $p->id_transaksi ?? 'TRX-'.str_pad($p->id_pemesanan, 6, '0', STR_PAD_LEFT); ?></span></td>
                                        <td class="fw-bold">#<?php echo str_pad($p->id_pemesanan, 6, '0', STR_PAD_LEFT); ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm me-2" style="width:30px; height:30px; font-size: 0.8rem;">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                                <span><?php echo $p->nama_customer; ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <?php
                                                $jenis = $p->jenis_pembayaran ?? 'Sewa Mobil';
                                                $badge_class = 'primary';
                                                if (strpos($jenis, 'Denda') !== false) $badge_class = 'warning';
                                                elseif (strpos($jenis, 'Perpanjangan') !== false) $badge_class = 'info';
                                                elseif (strpos($jenis, 'Manual') !== false) $badge_class = 'secondary';
                                            ?>
                                            <span class="badge bg-<?php echo $badge_class; ?>">
                                                <?php echo $jenis; ?>
                                            </span>
                                        </td>
                                        <td><small><?php echo $p->tanggal_bayar ? date('d M Y, H:i', strtotime($p->tanggal_bayar)) : '-'; ?></small></td>
                                        <td class="fw-bold">Rp <?php echo number_format($p->jumlah_bayar, 0, ',', '.'); ?></td>
                                        <td>
                                            <?php
                                                $status = $p->status ?? 'Pending';
                                                $badge_class = 'secondary';
                                                if (in_array($status, ['Terverifikasi', 'Success', 'settlement', 'capture'])) $badge_class = 'success';
                                                elseif (in_array($status, ['Dibatalkan', 'cancel', 'expire', 'Ditolak', 'Failure', 'deny'])) $badge_class = 'danger';
                                                elseif (in_array($status, ['Pending', 'pending'])) $badge_class = 'warning';
                                            ?>
                                            <span class="badge bg-<?php echo $badge_class; ?>">
                                                <?php echo $status; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if(!empty($p->bukti_bayar)): ?>
                                                <button type="button" class="btn btn-sm btn-light border" data-bs-toggle="modal" data-bs-target="#proofModal<?php echo $p->id_pembayaran; ?>" title="Lihat Bukti">
                                                    <i class="fas fa-image"></i>
                                                </button>
                                            <?php else: ?>
                                                <span class="text-muted small">Tanpa Bukti</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <?php if(($p->status ?? 'Pending') == 'Pending' && !empty($p->id_pembayaran)): ?>
                                                    <a href="<?php echo site_url('admin/pembayaran/verify/' . $p->id_pembayaran); ?>" class="btn btn-sm btn-light border" data-bs-toggle="tooltip" title="Setujui">
                                                        <i class="fas fa-check text-success"></i>
                                                    </a>
                                                    <a href="<?php echo site_url('admin/pembayaran/reject/' . $p->id_pembayaran); ?>" class="btn btn-sm btn-light border" data-bs-toggle="tooltip" title="Tolak">
                                                        <i class="fas fa-times text-danger"></i>
                                                    </a>
                                                <?php endif; ?>
                                                
                                                <?php if(!empty($p->id_pembayaran)): ?>
                                                    <a href="<?php echo site_url('admin/pembayaran/detail/' . $p->id_pembayaran); ?>" class="btn btn-sm btn-light border" data-bs-toggle="tooltip" title="Detail">
                                                        <i class="fas fa-info-circle"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Proof Modal -->
                                    <?php if(!empty($p->bukti_bayar)): ?>
                                        <div class="modal fade" id="proofModal<?php echo $p->id_pembayaran; ?>" tabindex="-1">
                                            <div class="modal-dialog modal-md">
                                                <div class="modal-content border-0" style="background: var(--bg-main); border: 1px solid var(--glass-border) !important;">
                                                    <div class="modal-header border-bottom border-light border-opacity-10">
                                                        <h5 class="modal-title fw-bold">Bukti Pembayaran</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body text-center p-4">
                                                        <img src="<?php echo base_url('uploads/pembayaran/' . $p->bukti_bayar); ?>" class="img-fluid rounded-4 shadow" alt="Bukti Pembayaran">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="fas fa-credit-card fa-3x text-muted mb-3 opacity-25"></i>
                                        <h5 class="text-muted">Tidak ada data pembayaran</h5>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>