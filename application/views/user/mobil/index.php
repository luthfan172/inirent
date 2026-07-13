<section class="hero-car-index" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('<?php echo base_url('assets/img/bromo.webp'); ?>');">
    <div class="container">
        <div class="hero-content text-center mb-40" style="margin: 0 auto;">
            <h1 class="hero-title" style="font-size: 3rem; color: white; text-shadow: 0 4px 15px rgba(0,0,0,0.5);">Temukan Mobil Impian Anda</h1>
            <p class="hero-subtitle" style="color: rgba(255,255,255,0.9); text-shadow: 0 2px 10px rgba(0,0,0,0.3);">
                Pilih dari berbagai jenis mobil dengan harga terbaik dan kondisi terawat
            </p>
        </div>
        
        <div class="filter-card-premium">
            <form action="<?php echo site_url('user/mobil'); ?>" method="GET" class="grid-filter-premium" style="align-items: end;">
                <div class="form-group-custom">
                    <label class="form-label-white">Cari Mobil</label>
                    <div class="input-with-icon">
                        <i class="fas fa-search"></i>
                        <input type="text" class="form-control-custom" name="search" placeholder="Contoh: Avanza..." 
                               value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                    </div>
                </div>                                                                                                      
                <div class="form-group-custom">
                    <label class="form-label-white">Pilih Merek</label>
                    <select class="form-select-custom" name="brand">
                        <option value="">Semua Merek</option>
                            <?php 
                            if (isset($merek_list) && !empty($merek_list)): 
                                foreach ($merek_list as $merek_item): 
                                    $selected = (isset($_GET['brand']) && $_GET['brand'] == $merek_item->nama_merek) ? 'selected' : '';
                            ?>
                                <option value="<?php echo htmlspecialchars($merek_item->nama_merek); ?>" <?php echo $selected; ?>>
                                    <?php echo htmlspecialchars($merek_item->nama_merek); ?>
                                </option>
                            <?php 
                                endforeach; 
                            endif; 
                            ?>
                        </select>
                </div>
                <div class="form-group-custom">
                    <label class="form-label-white" style="display: flex; justify-content: space-between; margin-bottom: 22px;">
                        Harga Maks
                        <span id="priceLabel" style="color: #ef233c; font-weight: 800;">Rp <?php echo isset($_GET['max_price']) ? number_format($_GET['max_price'], 0, ',', '.') : '0'; ?></span>
                    </label>
                    <div style="height: 55px; display: flex; align-items: center;">
                        <input type="range" class="form-range-custom" name="max_price" id="maxPriceRange" 
                               min="0" max="2000000" step="50000" 
                               value="<?php echo isset($_GET['max_price']) ? $_GET['max_price'] : '0'; ?>"
                               style="margin: 0;">
                    </div>
                </div>
                <div class="form-group-custom">
                    <button type="submit" class="btn btn-primary-premium">
                        Cari
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<style>
.hero-car-index {
    min-height: 70vh;
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    display: flex;
    align-items: center;
    padding-top: 100px;
    padding-bottom: 60px;
}

.filter-card-premium {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 35px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
}

.grid-filter-premium {
    display: grid;
    grid-template-columns: 1.2fr 1fr 1.5fr 0.8fr;
    gap: 25px;
}

.form-label-white {
    color: white;
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 12px;
    display: block;
}

.form-group-custom {
    position: relative;
    margin-bottom: 0;
}

.input-with-icon {
    position: relative;
}

.input-with-icon i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--primary);
    z-index: 5;
}

.form-control-custom {
    width: 100%;
    background: white;
    border: none;
    padding: 12px 15px 12px 45px;
    border-radius: 12px;
    font-family: 'Poppins', sans-serif;
    font-size: 0.95rem;
    font-weight: 500;
    color: var(--primary);
    min-height: 55px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}

.form-control-custom::placeholder {
    color: #94a3b8;
    font-weight: 400;
    font-size: 0.9rem;
}

.form-select-custom {
    appearance: none !important;
    -webkit-appearance: none !important;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%232b2d42' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e") !important;
    background-repeat: no-repeat !important;
    background-position: right 15px center !important;
    background-size: 18px !important;
    padding-right: 45px !important;
    cursor: pointer;
}

.form-control-custom:focus {
    outline: none;
    background: #f8fafc;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.form-select-custom option {
    padding: 15px;
    background: white;
    color: var(--primary);
}

.form-range-custom {
    width: 100%;
    height: 6px;
    background: rgba(255,255,255,0.2);
    border-radius: 10px;
    outline: none;
    -webkit-appearance: none;
    margin: 15px 0; /* Add margin to center it vertically in the 55px height context */
    cursor: pointer;
}

.form-range-custom::-webkit-slider-thumb {
    -webkit-appearance: none;
    width: 18px;
    height: 18px;
    background: #ef233c;
    border: 3px solid white;
    border-radius: 50%;
    cursor: pointer;
    box-shadow: 0 0 10px rgba(0,0,0,0.3);
    transition: all 0.2s ease;
}

.form-range-custom::-webkit-slider-thumb:hover {
    transform: scale(1.2);
    background: #d90429;
}

.btn-primary-premium {
    width: 100%;
    background: #ef233c;
    color: white;
    border: none;
    min-height: 55px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-weight: 800;
    letter-spacing: 1px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 10px 15px -3px rgba(239, 35, 60, 0.4);
    text-transform: uppercase;
}

.btn-primary-premium:hover {
    background: #d90429;
    transform: translateY(-2px);
    box-shadow: 0 15px 20px -3px rgba(239, 35, 60, 0.6);
}
</style>

<section class="py-80">
    <div class="container">
        <div class="flex-between mb-40">
            <div>
                <h2 class="section-title" style="text-align: left; margin-bottom: 5px;">Daftar Mobil Tersedia</h2>
                <p style="color: var(--secondary);"><?php echo $total_cars ?? '0'; ?> mobil ditemukan</p>
            </div>

            <div class="sort-container">
                <select id="sortSelector" class="form-select" style="min-width: 250px;">
                    <option value="default">Urutkan Berdasarkan</option> 
                    <option value="price_low">Terendah ke Tertinggi</option>
                    <option value="price_high">Tertinggi ke Terendah</option>
                    <option value="newest">Terbaru</option>
                    <option value="oldest">Terlama</option>
                </select>
            </div>
        </div>
        
        <?php if(!empty($cars)): ?>
            <div class="grid grid-3">
                <?php foreach($cars as $car): ?>
                    <div class="car-detail-card">
                        <div class="image-wrapper">
                            <img src="<?php echo (filter_var($car->foto, FILTER_VALIDATE_URL) ? $car->foto : base_url('uploads/mobil/' . ($car->foto ?: 'default.jpg'))); ?>" 
                                onerror="this.onerror=null;this.src='https://placehold.co/400x250/fdfdfd/6c757d?text=Mobil+Tidak+Tersedia';"
                                alt="<?php echo $car->nama_mobil; ?>" 
                                class="car-img">
                        </div>
                        <div class="header-info">
                            <img src="<?php echo base_url('uploads/merek/' . $car->logo_merek); ?>" 
                                class="brand-logo" 
                                alt="Logo">
                            
                            <div>
                                <h5 class="card-title"><?php echo $car->nama_mobil; ?></h5>
                                <p class="year"><?php echo $car->merek; ?> • <?php echo $car->tahun; ?></p>
                            </div>
                        </div>
                        <div class="separator"></div>
                        <div class="details-list">
                            <div class="detail-row">
                                <span class="detail-label">Bahan Bakar</span>
                                <span class="detail-value"><?php echo $car->bahan_bakar; ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Transmisi</span>
                                <span class="detail-value"><?php echo $car->transmisi; ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Kapasitas</span>
                                <span class="detail-value"><?php echo $car->kapasitas; ?></span>
                            </div>
                        </div>
                        <div class="footer-price">
                            <span class="price-text">Rp <?php echo number_format($car->harga_sewa, 0, ',', '.'); ?><span>/hr</span></span>
                            <a href="<?php echo site_url('user/mobil/detail/' . $car->id_mobil); ?>" 
                               class="btn btn-primary" style="padding: 10px 20px; font-size: 0.85rem;">
                                Detail
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?php if(isset($pagination)): ?>
                <div class="pagination-wrapper">
                    <?php echo $pagination; ?>
                </div>
            <?php endif; ?>
        
        <?php else: ?>
            <div class="text-center" style="padding: 80px 0;">
                <i class="fas fa-car fa-4x" style="color: var(--secondary); margin-bottom: 25px; display: block;"></i>
                <h4 style="color: var(--secondary); margin-bottom: 15px;">Tidak ada mobil ditemukan</h4>
                <p style="color: var(--secondary); margin-bottom: 30px;">Coba ubah filter pencarian Anda atau hubungi kami untuk informasi lebih lanjut</p>
                <a href="<?php echo site_url('user/mobil'); ?>" class="btn btn-primary">
                    <i class="fas fa-redo" style="margin-right: 8px;"></i> Reset Pencarian
                </a>
            </div>
        <?php endif; ?>     
    </div>
</section>

<script src="<?php echo base_url('assets/js/sort.js'); ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const range = document.getElementById('maxPriceRange');
    const label = document.getElementById('priceLabel');
    
    if (range && label) {
        range.addEventListener('input', function() {
            const value = parseInt(this.value);
            label.textContent = 'Rp ' + value.toLocaleString('id-ID');
        });
    }
});
</script>
