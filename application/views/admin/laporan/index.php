
<main class="main-content">
    <?php $this->load->view('admin/templates/navbar'); ?>
    
    <div class="container-fluid px-4 py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0 fw-bold">Pusat Laporan</h4>
                <p class="text-muted small mb-0">Export dan cetak laporan kinerja rental</p>
            </div>
            
            <a href="<?php echo site_url('admin/laporan/print_laporan?tipe='.$tipe.'&start_date='.$start_date.'&end_date='.$end_date); ?>" 
               target="_blank" class="btn btn-custom">
                <i class="fas fa-print me-2"></i> Cetak Laporan
            </a>
        </div>
        
        <!-- Filter Card -->
        <div class="card mb-4">
            <div class="card-body">
                <form action="" method="get" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label text-muted small fw-bold">Dari Tanggal</label>
                        <input type="date" name="start_date" class="form-control" value="<?php echo $start_date; ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted small fw-bold">Sampai Tanggal</label>
                        <input type="date" name="end_date" class="form-control" value="<?php echo $end_date; ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted small fw-bold">Jenis Laporan</label>
                        <select name="tipe" class="form-select">
                            <option value="transaksi" <?php echo $tipe == 'transaksi' ? 'selected' : ''; ?>>Riwayat Transaksi</option>
                            <option value="pendapatan" <?php echo $tipe == 'pendapatan' ? 'selected' : ''; ?>>Laporan Pendapatan</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-2"></i> Tampilkan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Report Content -->
        <div class="card">
            <div class="card-body">
                <?php if($tipe == 'transaksi'): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Kode Booking</th>
                                    <th>Tanggal</th>
                                    <th>Pelanggan</th>
                                    <th>Mobil</th>
                                    <th>Total Biaya</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($laporan)): ?>
                                    <tr><td colspan="6" class="text-center py-5 text-muted">Tidak ada data transaksi pada periode ini.</td></tr>
                                <?php else: ?>
                                    <?php foreach($laporan as $row): ?>
                                    <tr>
                                        <td><span class="fw-bold">#<?php echo $row->id_pemesanan; ?></span></td>
                                        <td><?php echo date('d/m/Y', strtotime($row->tanggal_pemesanan)); ?></td>
                                        <td><?php echo $row->nama_customer; ?></td>
                                        <td><?php echo $row->nama_mobil; ?> <span class="badge bg-light text-dark border ms-1"><?php echo $row->plat; ?></span></td>
                                        <td class="fw-bold">Rp <?php echo number_format($row->total_harga, 0, ',', '.'); ?></td>
                                        <td>
                                            <?php 
                                            $badges = [
                                                'Pending' => 'warning',
                                                'Aktif' => 'primary',
                                                'Selesai' => 'success',
                                                'Batal' => 'danger'
                                            ];
                                            $bg = isset($badges[$row->status_pemesanan]) ? $badges[$row->status_pemesanan] : 'secondary';
                                            ?>
                                            <span class="badge bg-<?php echo $bg; ?>"><?php echo $row->status_pemesanan; ?></span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                
                <?php elseif($tipe == 'pendapatan'): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th class="text-center">Jumlah Transaksi</th>
                                    <th class="text-end">Total Pendapatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $grand_total = 0;
                                $total_trx = 0;
                                if(empty($laporan)): ?>
                                    <tr><td colspan="3" class="text-center py-5 text-muted">Tidak ada pendapatan pada periode ini.</td></tr>
                                <?php else: ?>
                                    <?php foreach($laporan as $row): 
                                        $grand_total += $row->pendapatan;
                                        $total_trx += $row->total_transaksi;
                                    ?>
                                    <tr>
                                        <td><?php echo date('d F Y', strtotime($row->tanggal)); ?></td>
                                        <td class="text-center"><?php echo $row->total_transaksi; ?></td>
                                        <td class="text-end fw-bold">Rp <?php echo number_format($row->pendapatan, 0, ',', '.'); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <tr class="table-active fw-bold">
                                        <td>Grand Total</td>
                                        <td class="text-center"><?php echo $total_trx; ?></td>
                                        <td class="text-end text-success">Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
    </div>
</main>
