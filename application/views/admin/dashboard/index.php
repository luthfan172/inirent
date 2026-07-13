<main class="main-content">
    <?php $this->load->view('admin/templates/navbar'); ?>
    
    <div class="container-fluid px-4 py-4">
        <!-- Dashboard Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0 fw-bold">Ringkasan Statisik</h4>
                <p class="text-muted small mb-0">Selamat datang kembali, admin. Berikut performa bisnis Anda hari ini.</p>
            </div>
        </div>

        <!-- Statistics Section (Bento Style) -->
        <div class="row g-4 mb-5">
            <div class="col-xl-3 col-md-6">
                <div class="stat-card revenue">
                    <div class="icon-circle">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div>
                        <h6>Total Pendapatan</h6>
                        <h3>Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></h3>
                        <div class="mt-2">
                            <span class="badge <?php echo $revenue_growth >= 0 ? 'bg-success' : 'bg-danger'; ?> me-2">
                                <i class="fas fa-arrow-<?php echo $revenue_growth >= 0 ? 'up' : 'down'; ?> me-1"></i>
                                <?php echo abs($revenue_growth); ?>%
                            </span>
                            <small class="text-muted">dari bulan lalu</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6">
                <div class="stat-card users">
                    <div class="icon-circle">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <h6>Total Pelanggan</h6>
                        <h3><?php echo number_format($total_customers, 0, ',', '.'); ?></h3>
                        <div class="mt-2">
                            <span class="badge bg-primary me-2">
                                <i class="fas fa-user-check me-1"></i> Aktif
                            </span>
                            <small class="text-muted">User terdaftar</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6">
                <div class="stat-card orders">
                    <div class="icon-circle">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div>
                        <h6>Total Transaksi</h6>
                        <h3><?php echo number_format($total_orders, 0, ',', '.'); ?></h3>
                        <div class="mt-2">
                            <?php if($pending_orders > 0): ?>
                                <span class="badge bg-warning me-2">
                                    <i class="fas fa-exclamation-circle me-1"></i> <?php echo $pending_orders; ?> Pending
                                </span>
                                <small class="text-muted">Butuh tindakan</small>
                            <?php else: ?>
                                <span class="badge bg-success me-2">
                                    <i class="fas fa-check-circle me-1"></i> Selesai
                                </span>
                                <small class="text-muted">Semua diproses</small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6">
                <div class="stat-card cars">
                    <div class="icon-circle">
                        <i class="fas fa-car-side"></i>
                    </div>
                    <div>
                        <h6>Armada Siap</h6>
                        <h3><?php echo $available_cars; ?> <small class="fs-6 text-muted">/ <?php echo $total_cars; ?> Unit</small></h3>
                        <div class="mt-2">
                            <div class="progress bg-white bg-opacity-10" style="height: 6px; border-radius: 10px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $total_cars > 0 ? round(($available_cars/$total_cars)*100) : 0; ?>%"></div>
                            </div>
                            <small class="text-muted mt-1 d-block"><?php echo $total_cars > 0 ? round(($available_cars/$total_cars)*100) : 0; ?>% Unit tersedia</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <!-- Revenue Chart -->
            <div class="col-xl-8">
                <div class="card h-100 shadow-none">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-0">Analisis Pendapatan</h5>
                            <small class="text-muted">Periode <?php echo $chart_period; ?></small>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle border-0" data-bs-toggle="dropdown">
                                <?php 
                                    $labels = [
                                        'daily' => 'Harian',
                                        'weekly' => 'Mingguan',
                                        'monthly' => 'Bulanan',
                                        'yearly' => 'Tahunan'
                                    ];
                                    echo isset($labels[$chart_filter]) ? $labels[$chart_filter] : 'Bulanan'; 
                                ?>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="?chart_filter=daily">Harian</a></li>
                                <li><a class="dropdown-item" href="?chart_filter=weekly">Mingguan</a></li>
                                <li><a class="dropdown-item" href="?chart_filter=monthly">Bulanan</a></li>
                                <li><a class="dropdown-item" href="?chart_filter=yearly">Tahunan</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body">
                        <div style="height: 380px;">
                            <canvas id="revenueChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Orders -->
            <div class="col-xl-4">
                <div class="card h-100 shadow-none">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Pesanan Terbaru</h5>
                        <a href="<?php echo site_url('admin/pemesanan'); ?>" class="btn btn-sm btn-outline-primary border-0">
                            Lihat Semua <i class="fas fa-chevron-right ms-1 small"></i>
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush bg-transparent">
                            <?php if(!empty($recent_orders)): ?>
                                <?php foreach($recent_orders as $order): ?>
                                    <div class="list-group-item px-4 py-3 bg-transparent border-0 border-bottom border-white border-opacity-10">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px; min-width: 45px;">
                                                <i class="fas fa-receipt text-primary"></i>
                                            </div>
                                            <div class="flex-grow-1 overflow-hidden">
                                                <h6 class="mb-0 text-truncate fw-bold text-white"><?php echo $order->nama_customer; ?></h6>
                                                <small class="text-muted text-truncate d-block"><?php echo $order->nama_mobil; ?></small>
                                            </div>
                                            <div class="text-end">
                                                <div class="fw-bold mb-1 text-white">Rp <?php echo number_format($order->total_harga, 0, ',', '.'); ?></div>
                                                <span class="badge bg-<?php echo ($order->status_pemesanan == 'Lunas') ? 'success' : 'warning'; ?> f-10">
                                                    <?php echo $order->status_pemesanan; ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="p-5 text-center">
                                    <i class="fas fa-inbox fa-3x text-muted opacity-20 mb-3"></i>
                                    <p class="text-muted">Belum ada pesanan terbaru</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rental Today Table -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-none">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Aktivitas Rental Hari Ini</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Pelanggan</th>
                                        <th>Mobil</th>
                                        <th>Jam Masuk</th>
                                        <th>Durasi</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th class="text-center">Detail</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($recent_rentals)): ?>
                                        <?php foreach($recent_rentals as $order): ?>
                                            <tr>
                                                <td class="fw-bold text-white">
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-xs bg-secondary bg-opacity-10 rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                                            <i class="fas fa-user small"></i>
                                                        </div>
                                                        <?php echo $order->nama_customer; ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center text-muted">
                                                        <i class="fas fa-car-side me-2"></i>
                                                        <?php echo $order->nama_mobil; ?>
                                                    </div>
                                                </td>
                                                <td class="text-muted"><?php echo date('H:i', strtotime($order->tanggal_pemesanan)); ?> WIB</td>
                                                <td>
                                                    <?php 
                                                        $start = new DateTime($order->tanggal_mulai);
                                                        $end = new DateTime($order->tanggal_selesai);
                                                        $diff = $start->diff($end);
                                                        echo ($diff->days > 0) ? $diff->days . ' Hari' : 'Sengah Hari';
                                                    ?>
                                                </td>
                                                <td class="fw-bold text-white">Rp <?php echo number_format($order->total_harga, 0, ',', '.'); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        switch($order->status_pemesanan) {
                                                            case 'Pending': echo 'warning'; break;
                                                            case 'Lunas': case 'Diproses': case 'Aktif': echo 'primary'; break;
                                                            case 'Selesai': echo 'success'; break;
                                                            case 'Dibatalkan': case 'Expired': echo 'danger'; break;
                                                            default: echo 'secondary';
                                                        }
                                                    ?>">
                                                        <?php echo $order->status_pemesanan; ?>
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <a href="<?php echo site_url('admin/pemesanan/detail/'.$order->id_pemesanan); ?>" class="btn btn-sm btn-outline-light border-0">
                                                        <i class="fas fa-arrow-right"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-5">
                                                <i class="fas fa-calendar-times fa-3x text-muted opacity-20 mb-3"></i>
                                                <p class="text-muted">Tidak ada rental aktif hari ini</p>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Chart Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('revenueChart');
    if (ctx) {
        // Create Gradient
        const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(129, 161, 193, 0.4)');
        gradient.addColorStop(1, 'rgba(129, 161, 193, 0)');

        new Chart(ctx.getContext('2d'), {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chart_labels); ?>,
                datasets: [{
                    label: 'Pendapatan',
                    data: <?php echo json_encode($chart_data); ?>,
                    borderColor: '#81a1c1',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: '#81a1c1',
                    pointHoverBorderColor: '#fff',
                    pointHoverBorderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 12,
                        titleFont: { family: "'Outfit', sans-serif", size: 14 },
                        bodyFont: { family: "'Outfit', sans-serif", size: 13 },
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [5, 5], color: 'rgba(255, 255, 255, 0.05)', drawBorder: false },
                        ticks: {
                            color: '#94a3b8',
                            font: { family: "'Outfit', sans-serif" },
                            callback: function(value) {
                                if (value >= 1000000) return 'Rp' + (value/1000000) + 'M';
                                return 'Rp' + (value/1000).toLocaleString() + 'k';
                            }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { 
                            color: '#94a3b8',
                            font: { family: "'Outfit', sans-serif" } 
                        }
                    }
                }
            }
        });
    }
});
</script>
