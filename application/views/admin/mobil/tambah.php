
<main class="main-content">
    <?php $this->load->view('admin/templates/navbar'); ?>
    
    <div class="container-fluid px-4 py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0 fw-bold">Tambah Mobil Baru</h4>
                <p class="text-muted small mb-0">Lengkapi data armada baru untuk disewakan</p>
            </div>
            <a href="<?php echo site_url('admin/mobil'); ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 d-flex align-items-center">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="card border-0 shadow-lg">
                    <div class="card-header border-bottom border-light border-opacity-10 bg-transparent py-3">
                        <h6 class="mb-0 fw-bold text-white">Formulir Data Mobil</h6>
                    </div>
                    <div class="card-body p-4">
                        <?php echo form_open_multipart('admin/mobil/store'); ?>
                            
                            <div class="row g-4">
                                <!-- Kolom Kiri: Info Utama -->
                                <div class="col-lg-6">
                                    <h6 class="text-uppercase text-muted fw-bold small mb-3 letter-spacing-1 border-bottom border-light border-opacity-10 pb-2">Identitas Mobil</h6>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Nama Mobil <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-car"></i></span>
                                            <input type="text" class="form-control <?php echo form_error('nama_mobil') ? 'is-invalid' : ''; ?>" 
                                                   name="nama_mobil" value="<?php echo set_value('nama_mobil'); ?>" required placeholder="Contoh: Toyota Avanza Veloz">
                                        </div>
                                        <?php echo form_error('nama_mobil', '<small class="text-danger ps-2">', '</small>'); ?>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Merek <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                                <select class="form-select <?php echo form_error('id_merek') ? 'is-invalid' : ''; ?>" name="id_merek" required>
                                                    <option value="">-- Pilih --</option>
                                                    <?php foreach ($merek_list as $merek_item): ?>
                                                        <option value="<?php echo $merek_item->id_merek; ?>" <?php echo set_select('id_merek', $merek_item->id_merek); ?>>
                                                            <?php echo htmlspecialchars($merek_item->nama_merek); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <?php echo form_error('id_merek', '<small class="text-danger ps-2">', '</small>'); ?>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Tahun Rilis <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                                <input type="number" class="form-control" name="tahun" value="<?php echo set_value('tahun'); ?>" min="2000" max="<?php echo date('Y'); ?>" required placeholder="202X">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Nomor Plat <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-id-card-alt"></i></span>
                                            <input type="text" class="form-control <?php echo form_error('plat') ? 'is-invalid' : ''; ?>" 
                                                   name="plat" value="<?php echo set_value('plat'); ?>" required placeholder="B 1234 XYZ">
                                        </div>
                                        <?php echo form_error('plat', '<small class="text-danger ps-2">', '</small>'); ?>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Deskripsi</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                                            <textarea class="form-control" name="deskripsi" rows="3" placeholder="Fitur tambahan atau kondisi mobil..."><?php echo set_value('deskripsi'); ?></textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Kolom Kanan: Spesifikasi & Foto -->
                                <div class="col-lg-6">
                                    <h6 class="text-uppercase text-muted fw-bold small mb-3 letter-spacing-1 border-bottom border-light border-opacity-10 pb-2">Spesifikasi & Harga</h6>
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Bahan Bakar <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-gas-pump"></i></span>
                                                <select class="form-select" name="bahan_bakar" required>
                                                    <option value="">-- Pilih --</option>
                                                    <option value="Bensin" <?php echo set_select('bahan_bakar', 'Bensin'); ?>>Bensin</option>
                                                    <option value="Solar" <?php echo set_select('bahan_bakar', 'Solar'); ?>>Solar</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Transmisi <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-cogs"></i></span>
                                                <select class="form-select" name="transmisi" required>
                                                    <option value="">-- Pilih --</option>
                                                    <option value="Manual" <?php echo set_select('transmisi', 'Manual'); ?>>Manual</option>
                                                    <option value="Automatic" <?php echo set_select('transmisi', 'Automatic'); ?>>Automatic</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Kapasitas <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-users"></i></span>
                                                <input type="number" class="form-control" name="kapasitas" value="<?php echo set_value('kapasitas'); ?>" min="1" max="50" required placeholder="Orang">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Harga Sewa/Hari <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text">Rp</span>
                                                <input type="number" class="form-control <?php echo form_error('harga_sewa') ? 'is-invalid' : ''; ?>" 
                                                       name="harga_sewa" value="<?php echo set_value('harga_sewa'); ?>" required placeholder="0">
                                            </div>
                                            <?php echo form_error('harga_sewa', '<small class="text-danger ps-2">', '</small>'); ?>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Foto Mobil</label>
                                        <div class="file-upload-wrapper" onclick="document.getElementById('fileInput').click()">
                                            <input type="file" name="foto" id="fileInput" class="file-upload-input" accept="image/*" onchange="previewImage(this)">
                                            <div class="file-upload-text">
                                                <i class="fas fa-cloud-upload-alt fa-2x mb-2 text-primary"></i>
                                                <p class="mb-0 small text-muted">Klik atau Geser Foto Mobil ke Sini</p>
                                                <small class="text-muted opacity-50 f-10">(Maks. 2MB, JPG/PNG)</small>
                                            </div>
                                            <img id="preview" class="file-preview-image">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <hr class="border-light border-opacity-10 my-4">
                            
                            <div class="d-flex justify-content-end gap-3">
                                <button type="reset" class="btn btn-outline-light px-4">Reset</button>
                                <button type="submit" class="btn btn-primary px-5 fw-bold shadow-lg">
                                    <i class="fas fa-save me-2"></i> Simpan Data Mobil
                                </button>
                            </div>
                        <?php echo form_close(); ?>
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