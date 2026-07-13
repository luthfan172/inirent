
<main class="main-content">
    <?php $this->load->view('admin/templates/navbar'); ?>
    
    <div class="container-fluid px-4 py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0 fw-bold">Edit Data Mobil</h4>
                <p class="text-muted small mb-0">Perbarui informasi armada: <?php echo $mobil->nama_mobil; ?></p>
            </div>
            <a href="<?php echo site_url('admin/mobil'); ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 d-flex align-items-center">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="card border-0 shadow-lg">
                    <div class="card-header border-bottom border-light border-opacity-10 bg-transparent py-3">
                        <h6 class="mb-0 fw-bold text-white">Formulir Edit Mobil</h6>
                    </div>
                    <div class="card-body p-4">
                        <form action="<?php echo site_url('admin/mobil/update/' . $mobil->id_mobil); ?>" method="POST" enctype="multipart/form-data">
                            
                            <div class="row g-4">
                                <!-- Kolom Kiri: Info Utama -->
                                <div class="col-lg-6">
                                    <h6 class="text-uppercase text-muted fw-bold small mb-3 letter-spacing-1 border-bottom border-light border-opacity-10 pb-2">Identitas Mobil</h6>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Nama Mobil <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-car"></i></span>
                                            <input type="text" class="form-control <?php echo form_error('nama_mobil') ? 'is-invalid' : ''; ?>" 
                                                   name="nama_mobil" value="<?php echo set_value('nama_mobil', $mobil->nama_mobil); ?>" required>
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
                                                        <option value="<?php echo $merek_item->id_merek; ?>" 
                                                            <?php 
                                                                $selected = set_select('id_merek', $merek_item->id_merek);
                                                                if (empty($selected) && $merek_item->id_merek == $mobil->id_merek) {
                                                                    $selected = 'selected';
                                                                }
                                                                echo $selected;
                                                            ?>>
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
                                                <input type="number" class="form-control" name="tahun" 
                                                       value="<?php echo set_value('tahun', $mobil->tahun); ?>" min="2000" max="<?php echo date('Y'); ?>" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Nomor Plat <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-id-card-alt"></i></span>
                                            <input type="text" class="form-control <?php echo form_error('plat') ? 'is-invalid' : ''; ?>" 
                                                   name="plat" value="<?php echo set_value('plat', $mobil->plat); ?>" required>
                                        </div>
                                        <?php echo form_error('plat', '<small class="text-danger ps-2">', '</small>'); ?>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Deskripsi</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                                            <textarea class="form-control" name="deskripsi" rows="3"><?php echo set_value('deskripsi', $mobil->deskripsi); ?></textarea>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Status Ketersediaan <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-info-circle"></i></span>
                                            <select class="form-select" name="status" required>
                                                <option value="Tersedia" <?php echo set_select('status', 'Tersedia', $mobil->status == 'Tersedia'); ?>>Tersedia</option>
                                                <option value="Booking" <?php echo set_select('status', 'Booking', $mobil->status == 'Booking'); ?>>Booking</option>
                                                <option value="Disewa" <?php echo set_select('status', 'Disewa', $mobil->status == 'Disewa'); ?>>Disewa</option>
                                            </select>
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
                                                    <option value="Bensin" <?php echo set_select('bahan_bakar', 'Bensin', $mobil->bahan_bakar == 'Bensin'); ?>>Bensin</option>
                                                    <option value="Solar" <?php echo set_select('bahan_bakar', 'Solar', $mobil->bahan_bakar == 'Solar'); ?>>Solar</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Transmisi <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-cogs"></i></span>
                                                <select class="form-select" name="transmisi" required>
                                                    <option value="">-- Pilih --</option>
                                                    <option value="Manual" <?php echo set_select('transmisi', 'Manual', $mobil->transmisi == 'Manual'); ?>>Manual</option>
                                                    <option value="Automatic" <?php echo set_select('transmisi', 'Automatic', $mobil->transmisi == 'Automatic'); ?>>Automatic</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Kapasitas <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="fas fa-users"></i></span>
                                                <input type="number" class="form-control" name="kapasitas" 
                                                       value="<?php echo set_value('kapasitas', $mobil->kapasitas); ?>" min="1" max="50" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Harga Sewa/Hari <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text">Rp</span>
                                                <input type="number" class="form-control <?php echo form_error('harga_sewa') ? 'is-invalid' : ''; ?>" 
                                                       name="harga_sewa" value="<?php echo set_value('harga_sewa', $mobil->harga_sewa); ?>" required>
                                            </div>
                                            <?php echo form_error('harga_sewa', '<small class="text-danger ps-2">', '</small>'); ?>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Foto Saat Ini</label>
                                        <div class="p-3 border border-light border-opacity-10 rounded-3 bg-light bg-opacity-10">
                                            <img src="<?php echo base_url('uploads/mobil/' . ($mobil->foto ?: 'default.jpg')); ?>" 
                                                 class="img-fluid rounded shadow-sm" style="max-height: 150px; object-fit: cover;">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Ganti Foto Mobil</label>
                                        <div class="file-upload-wrapper" onclick="document.getElementById('fileInput').click()">
                                            <input type="file" name="foto" id="fileInput" class="file-upload-input" accept="image/*" onchange="previewImage(this)">
                                            <div class="file-upload-text">
                                                <i class="fas fa-cloud-upload-alt fa-2x mb-2 text-primary"></i>
                                                <p class="mb-0 small text-muted">Klik atau Geser Foto Baru ke Sini</p>
                                                <small class="text-muted opacity-50 f-10">(Kosongkan jika tidak ubah)</small>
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
                                    <i class="fas fa-save me-2"></i> Update Mobil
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