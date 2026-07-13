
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
                <h4 class="mb-0 fw-bold">Management Armada</h4>
                <p class="text-muted small mb-0">Kelola ketersediaan dan informasi mobil rental</p>
            </div>
            <a href="<?php echo site_url('admin/mobil/add'); ?>" class="btn btn-custom btn-mobile-icon">
                <i class="fas fa-plus me-2"></i> <span>Tambah Mobil</span>
            </a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Mobil</th>
                                <th>Merek/Tahun</th>
                                <th>Plat Nomor</th>
                                <th>Bahan Bakar</th>
                                <th>Transmisi</th>
                                <th>Kapasitas</th>
                                <th>Harga Sewa/Hari</th>
                                <th>Status</th>
                                <th>Deskripsi Singkat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($mobil)): ?>
                                <?php foreach($mobil as $car): ?>
                                    <tr>
                                        <td><?php echo $car->id_mobil; ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                                    <i class="fas fa-car"></i>
                                                </div>
                                                <?php echo $car->nama_mobil; ?>
                                            </div>
                                        </td>
                                        <td><?php echo $car->merek; ?> (<?php echo $car->tahun; ?>)</td>
                                        <td><span class="badge bg-primary"><?php echo $car->plat; ?></span></td>
                                        <td><?php echo $car->bahan_bakar; ?></td>
                                        <td><?php echo $car->transmisi; ?></td>
                                        <td><?php echo $car->kapasitas; ?> orang</td>
                                        <td>Rp <?php echo number_format($car->harga_sewa, 0, ',', '.'); ?></td>
                                        <td>
                                            <?php 
                                                $status_class = 'success';
                                                if ($car->status == 'Disewa') $status_class = 'danger';
                                                else if ($car->status == 'Booking') $status_class = 'warning';
                                            ?>
                                            <span class="badge bg-<?php echo $status_class; ?>">
                                                <?php echo $car->status; ?>
                                            </span>
                                        </td>
                                        <td class="text-truncate" style="max-width: 250px;"><?php echo $car->deskripsi; ?></td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="<?php echo site_url('admin/mobil/detail/' . $car->id_mobil); ?>" class="btn btn-sm btn-light border" data-bs-toggle="tooltip" title="Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?php echo site_url('admin/mobil/edit/' . $car->id_mobil); ?>" class="btn btn-sm btn-light border" data-bs-toggle="tooltip" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="11" class="text-center">Tidak ada data mobil yang ditemukan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modals -->
    <?php if(!empty($mobil)): ?>
        <?php foreach($mobil as $car): ?>
            <div class="modal fade" id="deleteModal<?php echo $car->id_mobil; ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Konfirmasi Hapus</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>Apakah Anda yakin ingin menghapus mobil <strong><?php echo $car->nama_mobil; ?></strong>?</p>
                            <p class="text-danger"><small>Data yang dihapus tidak dapat dikembalikan.</small></p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <a href="<?php echo site_url('admin/mobil/delete/' . $car->id_mobil); ?>" class="btn btn-danger">Hapus</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</main>