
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
                <h4 class="mb-0 fw-bold">Management Pemesanan</h4>
                <p class="text-muted small mb-0">Lacak dan kelola riwayat penyewaan mobil</p>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <!-- Desktop Filters -->
                <div class="btn-group d-none d-md-inline-flex">
                    <a href="?filter=all" class="btn btn-sm <?php echo ($current_filter == 'all') ? 'active' : ''; ?>">All</a>
                    <a href="?filter=today" class="btn btn-sm <?php echo ($current_filter == 'today') ? 'active' : ''; ?>">Today</a>
                    <a href="?filter=week" class="btn btn-sm <?php echo ($current_filter == 'week') ? 'active' : ''; ?>">Week</a>
                    <a href="?filter=month" class="btn btn-sm <?php echo ($current_filter == 'month') ? 'active' : ''; ?>">Month</a>
                </div>

                <!-- Mobile Filter Dropdown -->
                <div class="dropdown d-inline-flex d-md-none">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-filter"></i> Filter: <?php echo ucfirst($current_filter); ?>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item <?php echo ($current_filter == 'all') ? 'active' : ''; ?>" href="?filter=all">All</a></li>
                        <li><a class="dropdown-item <?php echo ($current_filter == 'today') ? 'active' : ''; ?>" href="?filter=today">Today</a></li>
                        <li><a class="dropdown-item <?php echo ($current_filter == 'week') ? 'active' : ''; ?>" href="?filter=week">Week</a></li>
                        <li><a class="dropdown-item <?php echo ($current_filter == 'month') ? 'active' : ''; ?>" href="?filter=month">Month</a></li>
                    </ul>
                </div>

                <a href="<?php echo site_url('admin/pemesanan/create'); ?>" class="btn btn-custom btn-mobile-icon">
                    <i class="fas fa-plus me-2"></i> <span>Tambah</span>
                </a>
            </div>
        </div>
    
        <!-- Stats Cards (Bento Style) -->
        <div class="row g-4 mb-5">
            <div class="col-xl-3 col-md-6">
                <div class="stat-card orders">
                    <div class="icon-circle">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div>
                        <h6>Total Pemesanan</h6>
                        <h3><?php echo number_format($total_orders, 0, ',', '.'); ?></h3>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6">
                <div class="stat-card users">
                    <div class="icon-circle">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <h6>Pesanan Pending</h6>
                        <h3><?php echo $pending_orders; ?></h3>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6">
                <div class="stat-card revenue">
                    <div class="icon-circle">
                        <i class="fas fa-car-side"></i>
                    </div>
                    <div>
                        <h6>Sedang Disewa</h6>
                        <h3><?php echo $processing_orders; ?></h3>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6">
                <div class="stat-card cars">
                    <div class="icon-circle">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <h6>Selesai</h6>
                        <h3><?php echo $completed_orders; ?></h3>
                    </div>
                </div>
            </div>
        </div>
    
        <!-- Orders Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID Order</th>
                                <th>Customer</th>
                                <th>Mobil</th>
                                <th>Tanggal Sewa</th>
                                <th>Durasi</th>
                                <th>Total Harga</th>
                                <th>Denda</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($pemesanan)): ?>
                                <?php foreach($pemesanan as $order): ?>
                                    <tr>
                                        <td><span class="text-muted">#<?php echo str_pad($order->id_pemesanan, 6, '0', STR_PAD_LEFT); ?></span></td>
                                        <td class="fw-bold"><?php echo $order->nama_customer; ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle me-3" style="width: 32px; height: 32px;">
                                                    <i class="fas fa-car f-12"></i>
                                                </div>
                                                <span><?php echo $order->nama_mobil; ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="d-block"><?php echo date('d M Y', strtotime($order->tanggal_mulai)); ?></span>
                                            <small class="text-muted">s/d <?php echo date('d M Y', strtotime($order->tanggal_selesai)); ?></small>
                                        </td>
                                        <td>
                                            <?php 
                                                $start = new DateTime($order->tanggal_mulai);
                                                $end = new DateTime($order->tanggal_selesai);
                                                $interval = $start->diff($end);
                                                $days = $interval->days;
                                                if ($days == 0) $days = 1;
                                                echo '<span class="badge bg-primary">' . $days . ' Hari</span>';
                                            ?>
                                        </td>
                                        <td class="fw-bold">Rp <?php echo number_format($order->total_harga, 0, ',', '.'); ?></td>
                                        <td>
                                            <?php if($order->denda_telat > 0): ?>
                                                <span class="text-danger fw-bold">Rp <?php echo number_format($order->denda_telat, 0, ',', '.'); ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php 
                                                $status_class = 'secondary';
                                                switch($order->status_pemesanan) {
                                                    case 'Pending': $status_class = 'warning'; break;
                                                    case 'Lunas': case 'Diproses': case 'Aktif': $status_class = 'primary'; break;
                                                    case 'Selesai': $status_class = 'success'; break;
                                                    case 'Dibatalkan': case 'Expired': $status_class = 'danger'; break;
                                                }
                                            ?>
                                            <span class="badge bg-<?php echo $status_class; ?>">
                                                <?php echo $order->status_pemesanan; ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="<?php echo site_url('admin/pemesanan/detail/' . $order->id_pemesanan); ?>" class="btn btn-sm btn-light border" data-bs-toggle="tooltip" title="Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?php echo site_url('admin/pemesanan/edit/' . $order->id_pemesanan); ?>" class="btn btn-sm btn-light border" data-bs-toggle="tooltip" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="text-muted opacity-50 mb-3"><i class="fas fa-folder-open fa-3x"></i></div>
                                        <h5>Tidak ada data pemesanan</h5>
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