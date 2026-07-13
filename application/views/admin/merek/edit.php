<main class="main-content">
    <?php $this->load->view('admin/templates/navbar'); ?> 
    
    <div class="container-fluid px-4 py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0 fw-bold"><?php echo $title; ?></h4>
                <p class="text-muted small mb-0">Perbarui data dan logo merek</p>
            </div>
            <a href="<?php echo site_url('admin/merek'); ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 d-flex align-items-center">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-xl-6">
                <div class="card border-0 shadow-lg">
                    <div class="card-header border-bottom border-light border-opacity-10 bg-transparent py-3">
                        <h6 class="mb-0 fw-bold text-white">Edit Merek</h6>
                    </div>
                    <div class="card-body p-4">
                        
                        <?php echo form_open_multipart('admin/merek/update/' . $merek->id_merek); ?>
                            
                            <input type="hidden" name="id_merek" value="<?php echo $merek->id_merek; ?>">

                            <div class="mb-4">
                                <label class="form-label">Nama Merek <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                    <input type="text" class="form-control <?php echo (form_error('nama_merek')) ? 'is-invalid' : ''; ?>" 
                                        name="nama_merek" value="<?php echo set_value('nama_merek', $merek->nama_merek); ?>" required>
                                </div>
                                <?php echo form_error('nama_merek', '<small class="text-danger ps-2">', '</small>'); ?>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">Logo Saat Ini</label>
                                <div class="p-3 border border-light border-opacity-10 rounded-3 bg-light bg-opacity-10 d-flex align-items-center">
                                    <img src="<?php echo base_url('uploads/merek/' . htmlspecialchars($merek->logo_merek)); ?>" 
                                            alt="Logo <?php echo htmlspecialchars($merek->nama_merek); ?>" 
                                            class="img-thumbnail border-0 bg-transparent" width="100" style="object-fit: contain;">
                                    <span class="ms-3 text-muted small fst-italic">Logo yang sedang aktif</span>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">Ganti Logo Merek</label>
                                <div class="file-upload-wrapper" onclick="document.getElementById('fileInput').click()">
                                    <input type="file" name="logo_merek" id="fileInput" class="file-upload-input" accept="image/jpeg,image/png,image/gif" onchange="previewImage(this)">
                                    <div class="file-upload-text">
                                        <i class="fas fa-cloud-upload-alt fa-2x mb-2 text-primary"></i>
                                        <p class="mb-0 small text-muted">Klik atau Geser Logo Baru ke Sini</p>
                                        <small class="text-muted opacity-50 f-10">(Kosongkan jika tidak ubah)</small>
                                    </div>
                                    <img id="preview" class="file-preview-image">
                                </div>
                                <?php if(isset($error)): ?>
                                    <small class="text-danger mt-2 d-block"><?php echo $error; ?></small>
                                <?php endif; ?>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <button type="reset" class="btn btn-outline-light px-4">Reset</button>
                                <button type="submit" class="btn btn-primary px-4 fw-bold">
                                    <i class="fas fa-save me-2"></i>Update Merek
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