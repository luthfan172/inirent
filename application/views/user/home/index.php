<!-- Hero Section -->
<section class="hero">
    <div class="hero-slider">
        <div class="slide" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('<?php echo base_url('assets/img/borobudur.jpg'); ?>')"></div>
        <div class="slide" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('<?php echo base_url('assets/img/bromo.webp'); ?>')"></div>
        <div class="slide" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('<?php echo base_url('assets/img/prambanan.jpg'); ?>')"></div>
    </div>
    <div class="container">
        <div class="hero-content-wrapper">
            <div class="hero-content">
                <h1 class="hero-title" style="color: white; text-shadow: 0 2px 10px rgba(0,0,0,0.3);">Sewa Mobil Berkualitas dengan Harga Terjangkau</h1>
                <p class="hero-subtitle" style="color: rgba(255,255,255,0.9); text-shadow: 0 1px 5px rgba(0,0,0,0.2);">
                    Temukan mobil impian Anda untuk perjalanan bisnis, liburan, atau kebutuhan sehari-hari. 
                    Armada terbaru, harga transparan, dan pelayanan terbaik.
                </p>
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <a href="<?php echo site_url('user/mobil'); ?>" class="btn btn-primary" style="padding: 15px 35px; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                        <i class="fas fa-car" style="margin-right: 10px;"></i> Lihat Mobil
                    </a>
                    <a href="#how-it-works" class="btn btn-outline" style="border-color: white; color: white; padding: 15px 35px;">
                        <i class="fas fa-play-circle" style="margin-right: 10px;"></i> Cara Sewa
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        min-height: 90vh;
        padding-top: 80px;
    }
    .hero-slider {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
    }
    .hero-slider .slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        opacity: 0;
        animation: heroSlide 18s infinite;
        transform: scale(1.1);
    }
    .hero-slider .slide:nth-child(1) { animation-delay: 0s; }
    .hero-slider .slide:nth-child(2) { animation-delay: 6s; }
    .hero-slider .slide:nth-child(3) { animation-delay: 12s; }

    @keyframes heroSlide {
        0% { opacity: 0; transform: scale(1.15); }
        5% { opacity: 1; }
        33.33% { opacity: 1; transform: scale(1); }
        38.33% { opacity: 0; transform: scale(1); }
        100% { opacity: 0; }
    }
    .hero .container {
        position: relative;
        z-index: 2;
    }
    .hero-content-wrapper {
        max-width: 800px;
    }
</style>

<!-- Featured Cars -->
<section class="py-80" id="featured-cars">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Mobil Pilihan</h2>
            <p class="section-desc">Pilih dari berbagai mobil berkualitas dengan harga terbaik</p>
        </div>
        
        <div class="grid grid-3">
            <?php if(!empty($featured_cars)): ?>
                <?php foreach($featured_cars as $car): ?>
                    <div class="car-detail-card">
                        <div class="image-wrapper">
                            <img src="<?php echo base_url('uploads/mobil/' . $car->foto); ?>" 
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
            <?php else: ?>
                <div style="grid-column: span 3; text-align: center; padding: 60px 0;">
                    <i class="fas fa-car fa-3x" style="color: var(--secondary); margin-bottom: 20px; display: block;"></i>
                    <h4 style="color: var(--secondary);">Belum ada mobil tersedia</h4>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center" style="margin-top: 50px;">
            <a href="<?php echo site_url('user/mobil'); ?>" class="btn btn-outline" style="padding: 15px 40px;">
                Lihat Semua Mobil <i class="fas fa-arrow-right" style="margin-left: 10px;"></i>
            </a>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-80 bg-light" id="how-it-works">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Cara Sewa Mudah</h2>
            <p class="section-desc">Hanya 4 langkah mudah untuk mulai perjalanan Anda</p>
        </div>
        
        <div class="grid grid-4">
            <div class="step-card">
                <div class="step-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h5 class="mb-20">1. Pilih Mobil</h5>
                <p style="color: var(--secondary); font-size: 0.9rem;">Cari dan pilih mobil yang sesuai dengan kebutuhan Anda</p>
            </div>
            <div class="step-card">
                <div class="step-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h5 class="mb-20">2. Pilih Tanggal</h5>
                <p style="color: var(--secondary); font-size: 0.9rem;">Tentukan tanggal mulai dan selesai penyewaan</p>
            </div>
            <div class="step-card">
                <div class="step-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
                <h5 class="mb-20">3. Bayar</h5>
                <p style="color: var(--secondary); font-size: 0.9rem;">Lakukan pembayaran dengan metode yang tersedia</p>
            </div>
            <div class="step-card">
                <div class="step-icon">
                    <i class="fas fa-car-side"></i>
                </div>
                <h5 class="mb-20">4. Ambil Mobil</h5>
                <p style="color: var(--secondary); font-size: 0.9rem;">Ambil mobil di lokasi yang telah ditentukan</p>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-80">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Mengapa Memilih Kami</h2>
            <p class="section-desc">Keunggulan yang membuat pengalaman sewa Anda lebih berkesan</p>
        </div>
        
        <div class="grid grid-2" style="align-items: center;">
            <div class="feature-image">
                <img src="https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                     alt="Premium Car" style="border-radius: 20px; box-shadow: var(--shadow);">
            </div>
            <div class="features-content">
                <div class="grid grid-2">
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                        <div>
                            <h5 style="margin-bottom: 5px;">Terpercaya</h5>
                            <p style="color: var(--secondary); font-size: 0.85rem;">Layanan profesional dengan reputasi terbaik</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fas fa-dollar-sign"></i></div>
                        <div>
                            <h5 style="margin-bottom: 5px;">Harga Transparan</h5>
                            <p style="color: var(--secondary); font-size: 0.85rem;">Harga kompetitif tanpa biaya tersembunyi</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fas fa-car"></i></div>
                        <div>
                            <h5 style="margin-bottom: 5px;">Armada Terbaru</h5>
                            <p style="color: var(--secondary); font-size: 0.85rem;">Mobil-mobil terbaru dengan kondisi prima</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon"><i class="fas fa-headset"></i></div>
                        <div>
                            <h5 style="margin-bottom: 5px;">24/7 Support</h5>
                            <p style="color: var(--secondary); font-size: 0.85rem;">Layanan pelanggan siap membantu Anda</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>