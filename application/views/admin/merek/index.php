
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
                <h4 class="mb-0 fw-bold">Management Merek</h4>
                <p class="text-muted small mb-0">Kelola daftar produsen dan brand mobil rental</p>
            </div>
            <a href="<?php echo site_url('admin/merek/tambah'); ?>" class="btn btn-custom btn-mobile-icon">
                <i class="fas fa-plus me-2"></i> <span>Tambah Merek</span>
            </a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover"> 
                        <thead>
                            <tr>
                                <th width="80">No</th>
                                <th>Nama Merek</th>
                                <th>Logo Merek</th> 
                                <th width="150" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($merek)): ?>
                                <?php $no = 1; ?>
                                <?php foreach($merek as $m): ?>
                                    <tr>
                                        <td><span class="text-muted small"><?php echo $no++; ?></span></td>
                                        <td>
                                            <div class="fw-bold"><?php echo htmlspecialchars($m->nama_merek); ?></div>
                                        </td>
                                        <td>
                                            <div class="bg-white p-2 rounded-3 d-inline-block" style="background: rgba(255,255,255,0.05) !important; border: 1px solid var(--glass-border);">
                                                <img src="<?php echo base_url('uploads/merek/' . htmlspecialchars($m->logo_merek)); ?>" 
                                                    alt="Logo <?php echo htmlspecialchars($m->nama_merek); ?>" 
                                                    class="img-fluid" width="60" style="object-fit: contain;">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="<?php echo site_url('admin/merek/edit/' . $m->id_merek); ?>" 
                                                    class="btn btn-sm btn-light border" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="<?php echo site_url('admin/merek/delete/' . $m->id_merek); ?>" 
                                                    class="btn btn-sm btn-light border text-danger" title="Hapus"
                                                    onclick="return confirm('Yakin ingin menghapus merek <?php echo addslashes(htmlspecialchars($m->nama_merek)); ?>?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <i class="fas fa-tags fa-3x text-muted mb-3 opacity-25"></i>
                                        <h5>Belum ada data merek</h5>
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