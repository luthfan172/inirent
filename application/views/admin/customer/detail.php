<main class="main-content">
    <?php $this->load->view('admin/templates/navbar'); ?>

    <div class="container-fluid px-4 py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0 fw-bold">Detail Customer</h4>
                <p class="text-muted small mb-0">Informasi lengkap pelanggan: <?php echo $customer->nama; ?></p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?php echo site_url('admin/customer/edit/' . $customer->id_customer); ?>" class="btn btn-primary btn-sm rounded-pill px-3 d-flex align-items-center">
                    <i class="fas fa-edit me-2"></i> Edit
                </a>
                <a href="<?php echo site_url('admin/customer'); ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 d-flex align-items-center">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-9">
                <div class="card border-0 shadow-lg">
                    <div class="card-header border-bottom border-light border-opacity-10 bg-transparent py-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle text-primary me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold text-white">Informasi Customer</h6>
                                <small class="text-muted">Detail lengkap data pelanggan</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <!-- Kolom Kiri: Data Akun -->
                            <div class="col-lg-7">
                                <h6 class="text-uppercase text-muted fw-bold small mb-3 letter-spacing-1 border-bottom border-light border-opacity-10 pb-2">Informasi Pribadi</h6>

                                <div class="mb-3">
                                    <label class="form-label text-muted small">ID Customer</label>
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-primary">#<?php echo str_pad($customer->id_customer, 4, '0', STR_PAD_LEFT); ?></span>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-muted small">Nama Lengkap</label>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-user text-primary me-2"></i>
                                        <span class="fw-bold"><?php echo $customer->nama; ?></span>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">Username</label>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-at text-primary me-2"></i>
                                            <span><?php echo $customer->username; ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small">No. Telepon</label>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-phone text-primary me-2"></i>
                                            <span><?php echo $customer->no_telepon; ?></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-muted small">Email</label>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-envelope text-primary me-2"></i>
                                        <span><?php echo $customer->email; ?></span>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-muted small">Gender</label>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-venus-mars text-primary me-2"></i>
                                        <span><?php echo $customer->gender ?? 'Tidak ditentukan'; ?></span>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-muted small">Alamat Lengkap</label>
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-map-marker-alt text-primary me-2 mt-1"></i>
                                        <span><?php echo $customer->alamat; ?></span>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-muted small">Tanggal Registrasi</label>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-calendar-alt text-primary me-2"></i>
                                        <span><?php echo date('d M Y H:i', strtotime($customer->created_at ?? 'now')); ?></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Kolom Kanan: Dokumen -->
                            <div class="col-lg-5">
                                <h6 class="text-uppercase text-muted fw-bold small mb-3 letter-spacing-1 border-bottom border-light border-opacity-10 pb-2">Dokumen Validasi</h6>

                                <?php if(!empty($customer->foto_ktp)): ?>
                                    <div class="mb-3">
                                        <label class="form-label text-muted small">Foto KTP</label>
                                        <div class="p-3 border border-light border-opacity-10 rounded-3 bg-light bg-opacity-10 text-center">
                                            <img src="<?php echo base_url('uploads/ktp/' . $customer->foto_ktp); ?>" class="img-fluid rounded shadow-sm" style="max-height: 200px;" alt="KTP">
                                            <div class="mt-2">
                                                <a href="<?php echo base_url('uploads/ktp/' . $customer->foto_ktp); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-external-link-alt me-1"></i> Lihat Full Size
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="mb-3">
                                        <label class="form-label text-muted small">Foto KTP</label>
                                        <div class="p-4 border border-light border-opacity-10 rounded-3 bg-light bg-opacity-10 text-center">
                                            <i class="fas fa-id-card fa-2x text-muted mb-2"></i>
                                            <p class="text-muted small mb-0">Belum ada foto KTP</p>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <div class="mb-3">
                                    <label class="form-label text-muted small">Status Akun</label>
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i> Aktif
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>