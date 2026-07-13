
<main class="main-content">
    <?php $this->load->view('admin/templates/navbar'); ?>
    
    <div class="container-fluid px-4 py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0 fw-bold">Tambah Customer Baru</h4>
                <p class="text-muted small mb-0">Lengkapi formulir di bawah untuk mendaftarkan pelanggan</p>
            </div>
            <a href="<?php echo site_url('admin/customer'); ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 d-flex align-items-center">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-xl-9">
                <div class="card border-0 shadow-lg">
                    <div class="card-header border-bottom border-light border-opacity-10 bg-transparent py-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle text-primary me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold text-white">Formulir Pendaftaran</h6>
                                <small class="text-muted">Isi data dengan lengkap dan valid</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <form action="<?php echo site_url('admin/customer/simpan'); ?>" method="post" enctype="multipart/form-data">
                            
                            <div class="row g-4">
                                <!-- Kolom Kiri: Data Akun -->
                                <div class="col-lg-7">
                                    <h6 class="text-uppercase text-muted fw-bold small mb-3 letter-spacing-1 border-bottom border-light border-opacity-10 pb-2">Informasi Pribadi</h6>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            <input type="text" name="nama" class="form-control" value="<?php echo set_value('nama'); ?>" required placeholder="Masukkan nama lengkap">
                                        </div>
                                        <?php echo form_error('nama', '<small class="text-danger ps-2">', '</small>'); ?>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Jenis Kelamin</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-venus-mars"></i></span>
                                                <select name="gender" class="form-select">
                                                    <option value="Laki-laki">Laki-laki</option>
                                                    <option value="Perempuan">Perempuan</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                                <input type="text" name="no_telepon" class="form-control" value="<?php echo set_value('no_telepon'); ?>" required placeholder="08xxxxxxxxxx">
                                            </div>
                                            <?php echo form_error('no_telepon', '<small class="text-danger ps-2">', '</small>'); ?>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Email <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            <input type="email" name="email" class="form-control" value="<?php echo set_value('email'); ?>" required placeholder="Contoh: nama@email.com">
                                        </div>
                                        <?php echo form_error('email', '<small class="text-danger ps-2">', '</small>'); ?>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Password <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                            <input type="password" name="password" class="form-control" required placeholder="Buat password aman">
                                        </div>
                                        <?php echo form_error('password', '<small class="text-danger ps-2">', '</small>'); ?>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                                            <textarea name="alamat" class="form-control" rows="2" required placeholder="Alamat domisili saat ini..."><?php echo set_value('alamat'); ?></textarea>
                                        </div>
                                        <?php echo form_error('alamat', '<small class="text-danger ps-2">', '</small>'); ?>
                                    </div>
                                </div>

                                <!-- Kolom Kanan: Dokumen -->
                                <div class="col-lg-5">
                                    <h6 class="text-uppercase text-muted fw-bold small mb-3 letter-spacing-1 border-bottom border-light border-opacity-10 pb-2">Dokumen Validasi</h6>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Nomor KTP (NIK)</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                            <input type="text" name="no_ktp" class="form-control" value="<?php echo set_value('no_ktp'); ?>" placeholder="16 digit NIK">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Foto KTP</label>
                                        <div class="file-upload-wrapper" onclick="document.getElementById('fileInput').click()">
                                            <input type="file" name="foto_ktp" id="fileInput" class="file-upload-input" onchange="previewImage(this)">
                                            <div class="file-upload-text">
                                                <i class="fas fa-cloud-upload-alt fa-2x mb-2 text-primary"></i>
                                                <p class="mb-0 small text-muted">Klik atau Geser Foto ke Sini</p>
                                                <small class="text-muted opacity-50 f-10">(Maks. 2MB, JPG/PNG)</small>
                                            </div>
                                            <img id="preview" class="file-preview-image">
                                        </div>
                                    </div>
                                    
                                    <div class="alert alert-info bg-opacity-10 border-0 fs-7 text-white p-3 rounded-3 mt-4">
                                        <div class="d-flex">
                                            <i class="fas fa-shield-alt text-info me-3 mt-1"></i>
                                            <div>
                                                <strong>Keamanan Data</strong>
                                                <p class="mb-0 small text-muted mt-1">Data pelanggan disimpan dengan enkripsi aman. Pastikan email aktif untuk notifikasi pemesanan.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <hr class="border-light border-opacity-10 my-4">
                            
                            <div class="d-flex justify-content-end gap-3">
                                <button type="reset" class="btn btn-outline-light px-4">Reset</button>
                                <button type="submit" class="btn btn-primary px-5 fw-bold shadow-lg">
                                    <i class="fas fa-save me-2"></i> Simpan Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('preview').style.display = 'block';
            document.querySelector('.file-upload-text').style.display = 'none';
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>