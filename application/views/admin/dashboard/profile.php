<main class="main-content">
    <?php $this->load->view('admin/templates/navbar'); ?>

    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Profil Admin</h1>
                <p class="text-muted mb-0">Kelola informasi akun Anda</p>
            </div>
        </div>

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

        <div class="row">
            <div class="col-xl-4 col-lg-5">
                <div class="card mb-4">
                    <div class="card-body text-center py-5">
                        <div class="avatar-circle bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px; font-size: 3rem;">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h4 class="mb-1"><?php echo $admin->nama; ?></h4>
                        <p class="text-muted mb-3"><?php echo $admin->email; ?></p>
                        <div class="badge bg-primary px-3 py-2">Administrator</div>
                    </div>
                </div>
            </div>

            <div class="col-xl-8 col-lg-7">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Informasi Pribadi</h5>
                    </div>
                    <div class="card-body">
                        <form action="<?php echo site_url('admin/dashboard/update_profile'); ?>" method="POST">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control" value="<?php echo $admin->nama; ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nomor Telepon</label>
                                    <input type="text" name="no_telepon" class="form-control" value="<?php echo $admin->no_telepon; ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat Email</label>
                                <input type="email" name="email" class="form-control" value="<?php echo $admin->email; ?>" required>
                            </div>
                            
                            <hr class="my-4">
                            <h5 class="mb-3">Keamanan Account</h5>
                            <div class="mb-3">
                                <label class="form-label">Password Baru (Kosongkan jika tidak ingin diubah)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="Masukkan password baru">
                                </div>
                            </div>

                            <div class="mt-4 text-end">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fas fa-save me-2"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
