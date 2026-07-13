<link rel="stylesheet" href="<?php echo base_url('assets/css/detail.css'); ?>">

<section class="dashboard-hero" style="background-image: url('<?php echo base_url('assets/img/borobudur.jpg'); ?>');">
    <div class="container">
        <div class="dashboard-title-white">
            <h1>Detail Unit Mobil 🚗</h1>
            <p>Temukan spesifikasi lengkap dan kenyamanan dari <?php echo $car->nama_mobil; ?>.</p>
        </div>
    </div>
</section>

<section class="dashboard-container">
    <div class="container">
        <!-- Breadcrumb -->
        <div style="margin-bottom: 30px; display: flex; align-items: center; gap: 10px; font-size: 0.9rem; color: #fff; background: rgba(255,255,255,0.1); padding: 10px 20px; border-radius: 50px; width: fit-content; backdrop-filter: blur(10px);">
            <a href="<?php echo site_url('user/home'); ?>" style="color: rgba(255,255,255,0.8);">Beranda</a>
            <i class="fas fa-chevron-right" style="font-size: 0.7rem; opacity: 0.6;"></i>
            <a href="<?php echo site_url('user/mobil'); ?>" style="color: rgba(255,255,255,0.8);">Katalog</a>
            <i class="fas fa-chevron-right" style="font-size: 0.7rem; opacity: 0.6;"></i>
            <span style="color: #fff; font-weight: 600;"><?php echo $car->nama_mobil; ?></span>
        </div>

        <div class="grid grid-2" style="grid-template-columns: 1.5fr 1fr; gap: 40px; align-items: start;">
            <!-- Left Column: Image & Details -->
            <div>
                <div class="main-content-card" style="padding: 0; overflow: hidden; border-radius: 24px;">
                    <div style="position: relative; height: 500px;">
                        <img src="<?php echo (filter_var($car->foto, FILTER_VALIDATE_URL) ? $car->foto : base_url('uploads/mobil/' . ($car->foto ?: 'default.jpg'))); ?>" 
                             alt="<?php echo $car->nama_mobil; ?>" 
                             style="width: 100%; height: 100%; object-fit: cover;">
                        <div class="status-badge <?php echo ($car->status == 'Tersedia') ? 'status-active' : 'status-cancelled'; ?>" 
                             style="position: absolute; top: 25px; right: 25px; padding: 10px 20px; font-size: 0.85rem; backdrop-filter: blur(10px); box-shadow: 0 10px 20px rgba(0,0,0,0.1);">
                            <i class="fas <?php echo ($car->status == 'Tersedia') ? 'fa-check' : 'fa-times'; ?>" style="margin-right: 8px;"></i>
                            Mobil <?php echo $car->status; ?>
                        </div>
                    </div>

                    <div style="padding: 40px;">
                        <div style="margin-bottom: 30px;">
                            <h1 style="font-size: 2.5rem; font-weight: 800; color: var(--primary); margin-bottom: 10px;"><?php echo $car->nama_mobil; ?></h1>
                            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                                <span class="badge" style="background: var(--light); color: var(--primary); font-weight: 600; padding: 8px 16px; border-radius: 10px;">
                                    <i class="fas fa-tag" style="margin-right: 8px; color: var(--accent);"></i><?php echo $car->merek; ?>
                                </span>
                                <span class="badge" style="background: var(--light); color: var(--primary); font-weight: 600; padding: 8px 16px; border-radius: 10px;">
                                    <i class="fas fa-calendar-alt" style="margin-right: 8px; color: var(--accent);"></i>Tahun <?php echo $car->tahun; ?>
                                </span>
                                <span class="badge" style="background: var(--light); color: var(--primary); font-weight: 600; padding: 8px 16px; border-radius: 10px;">
                                    <i class="fas fa-id-card" style="margin-right: 8px; color: var(--accent);"></i><?php echo $car->plat; ?>
                                </span>
                            </div>
                        </div>

                        <!-- 💡 AI SMART ASSISTANT -->
                        <div style="background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%); border: 1px solid #dbeafe; border-radius: 20px; padding: 25px; margin-bottom: 40px; position: relative; overflow: hidden;">
                            <div style="position: absolute; top: -10px; right: -10px; opacity: 0.05;">
                                <i class="fas fa-robot" style="font-size: 100px;"></i>
                            </div>
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                                <span style="background: var(--primary); color: var(--white); font-size: 0.65rem; font-weight: 800; padding: 4px 10px; border-radius: 50px; text-transform: uppercase; letter-spacing: 1px;">AI ASSISTANT</span>
                                <h4 style="font-size: 1.1rem; font-weight: 700; color: var(--primary); margin: 0;">Tanya Tentang Mobil Ini ✨</h4>
                            </div>
                            <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                                <input type="text" id="aiQuery" class="form-control" placeholder="Contoh: Apakah cocok untuk perjalanan jauh?" style="border-radius: 12px; border-color: #dbeafe;">
                                <button id="askAiBtn" class="btn btn-primary" style="padding: 0 25px; border-radius: 12px;">
                                    <span class="btn-text">Tanya</span>
                                    <i class="fas fa-spinner fa-spin" style="display:none;"></i>
                                </button>
                            </div>
                            <div id="aiResponse" style="display: none; background: var(--white); padding: 15px; border-radius: 12px; font-size: 0.9rem; line-height: 1.6; border: 1px solid #dbeafe; box-shadow: 0 4px 6px rgba(0,0,0,0.02);"></div>
                        </div>

                        <!-- Car Specs -->
                        <div class="grid grid-3" style="gap: 20px; margin-bottom: 40px;">
                            <div style="background: var(--light); padding: 20px; border-radius: 16px; text-align: center;">
                                <i class="fas fa-gas-pump" style="font-size: 1.5rem; color: var(--accent); margin-bottom: 10px;"></i>
                                <span style="display: block; font-size: 0.75rem; color: var(--secondary); text-transform: uppercase; font-weight: 700;">Bahan Bakar</span>
                                <span style="font-weight: 700; color: var(--primary);"><?php echo $car->bahan_bakar ?? 'Bensin'; ?></span>
                            </div>
                            <div style="background: var(--light); padding: 20px; border-radius: 16px; text-align: center;">
                                <i class="fas fa-users" style="font-size: 1.5rem; color: var(--accent); margin-bottom: 10px;"></i>
                                <span style="display: block; font-size: 0.75rem; color: var(--secondary); text-transform: uppercase; font-weight: 700;">Kapasitas</span>
                                <span style="font-weight: 700; color: var(--primary);"><?php echo $car->kapasitas ?? '7 Kursi'; ?></span>
                            </div>
                            <div style="background: var(--light); padding: 20px; border-radius: 16px; text-align: center;">
                                <i class="fas fa-cog" style="font-size: 1.5rem; color: var(--accent); margin-bottom: 10px;"></i>
                                <span style="display: block; font-size: 0.75rem; color: var(--secondary); text-transform: uppercase; font-weight: 700;">Transmisi</span>
                                <span style="font-weight: 700; color: var(--primary);"><?php echo $car->transmisi ?? 'Manual'; ?></span>
                            </div>
                        </div>

                        <div style="margin-bottom: 40px;">
                            <h4 style="font-weight: 700; color: var(--primary); margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                                <i class="fas fa-info-circle text-accent"></i> Deskripsi Mobil
                            </h4>
                            <p style="color: var(--secondary); line-height: 1.8; font-size: 1rem;"><?php echo $car->deskripsi; ?></p>
                        </div>

                        <button id="generateItinerary" class="btn btn-outline" style="width: 100%; padding: 16px; border-style: dashed; border-width: 2px;">
                            <i class="fas fa-map-marked-alt" style="margin-right: 10px;"></i> Rancang Itinerary Wisata dengan Mobil Ini ✨
                        </button>
                        <div id="itineraryResponse" style="display: none; margin-top: 20px; background: #fafafa; padding: 25px; border-radius: 16px; border: 1px solid var(--light);"></div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Booking Panel -->
            <div style="position: sticky; top: 100px;">
                <div class="main-content-card" style="padding: 0; overflow: hidden; border-radius: 24px;">
                    <div style="background: var(--primary); padding: 30px; text-align: center;">
                        <span style="color: var(--secondary); font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Harga Sewa Mulai</span>
                        <div style="color: var(--white); font-size: 2rem; font-weight: 800; margin-top: 5px;">
                            Rp <?php echo number_format($car->harga_sewa, 0, ',', '.'); ?>
                            <small style="font-size: 0.9rem; font-weight: 400; opacity: 0.7;">/hari</small>
                        </div>
                    </div>

                    <div style="padding: 30px;">
                        <?php if($car->status == 'Tersedia'): ?>
                            <form id="bookingForm" action="<?php echo site_url('user/booking/index/' . $car->id_mobil); ?>" method="GET">
                                <div class="grid grid-2" style="gap: 15px; margin-bottom: 20px;">
                                    <div class="form-group">
                                        <label class="form-label" style="font-size: 0.75rem;">TANGGAL MULAI</label>
                                        <input type="date" class="form-control" id="startDate" name="start_date" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" style="font-size: 0.75rem;">JAM</label>
                                        <input type="text" class="form-control" id="startTime" name="start_time" placeholder="09:00" value="09:00" required>
                                    </div>
                                </div>
                                
                                <div class="form-group" style="margin-bottom: 25px;">
                                    <label class="form-label" style="font-size: 0.75rem;">PILIH PAKET SEWA</label>
                                    <select class="form-control" id="paketSewa" name="paket" required style="cursor: pointer;">
                                        <option value="Full Day" data-ratio="1">Full Day (24 Jam)</option>
                                        <option value="Setengah Hari" data-ratio="0.5">Setengah Hari (12 Jam)</option>
                                    </select>
                                </div>

                                <!-- Live Summary Box -->
                                <div style="background: var(--light); border-radius: 16px; padding: 20px; margin-bottom: 30px;">
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.85rem;">
                                        <span style="color: var(--secondary);">Durasi Sewa</span>
                                        <span id="duration-display" style="font-weight: 700; color: var(--primary);">-</span>
                                    </div>
                                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.85rem;">
                                        <span style="color: var(--secondary);">Pengembalian</span>
                                        <span id="end-display" style="font-weight: 700; color: var(--primary);">-</span>
                                    </div>
                                    <div style="border-top: 1px solid #ddd; margin-top: 15px; padding-top: 15px; display: flex; justify-content: space-between; align-items: center;">
                                        <span style="font-weight: 700; color: var(--primary);">Total Estimasi</span>
                                        <span id="total-price-display" style="font-weight: 800; color: var(--accent); font-size: 1.25rem;">Rp 0</span>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px; box-shadow: 0 10px 15px -3px rgba(43, 45, 66, 0.2);">
                                    Pesan Mobil Sekarang <i class="fas fa-arrow-right" style="margin-left: 10px;"></i>
                                </button>
                            </form>
                        <?php else: ?>
                            <div style="text-align: center; padding: 20px; background: #fee2e2; color: #b91c1c; border-radius: 16px;">
                                <i class="fas fa-calendar-times" style="font-size: 2rem; margin-bottom: 10px;"></i>
                                <h5 style="font-weight: 700; margin: 0;">Maaf, Mobil Sedang Disewa</h5>
                                <p style="font-size: 0.85rem; margin-top: 5px;">Silakan pilih mobil lain atau cek kembali nanti.</p>
                            </div>
                        <?php endif; ?>
                        
                        <div style="margin-top: 30px; border-top: 1px solid var(--light); padding-top: 20px; text-align: center;">
                            <p style="font-size: 0.85rem; color: var(--secondary); margin-bottom: 10px;">Butuh pengantaran ke lokasi Anda?</p>
                            <a href="https://wa.me/6281234567890" target="_blank" style="color: #15803d; font-weight: 700; display: flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none;">
                                <i class="fab fa-whatsapp"></i> Hubungi Customer Service
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Trusted Badge -->
                <div style="margin-top: 20px; display: flex; gap: 15px; justify-content: center;">
                    <div style="text-align: center; font-size: 0.7rem; color: var(--secondary);">
                        <i class="fas fa-shield-alt" style="display: block; font-size: 1.25rem; color: #15803d; margin-bottom: 5px;"></i>
                        Asuransi Jiwa
                    </div>
                    <div style="text-align: center; font-size: 0.7rem; color: var(--secondary);">
                        <i class="fas fa-undo" style="display: block; font-size: 1.25rem; color: #2563eb; margin-bottom: 5px;"></i>
                        Free Cancel
                    </div>
                    <div style="text-align: center; font-size: 0.7rem; color: var(--secondary);">
                        <i class="fas fa-clock" style="display: block; font-size: 1.25rem; color: #eab308; margin-bottom: 5px;"></i>
                        Layanan 24/7
                    </div>
                </div>
            </div>
        </div>

        <!-- 🏎️ SIMILAR CARS SECTION -->
        <?php if(!empty($similar_cars)): ?>
            <div style="margin-top: 80px;">
                <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 30px;">
                    <div>
                        <span style="color: var(--accent); font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">Sesuai Preferensi</span>
                        <h2 style="font-size: 2rem; font-weight: 800; color: var(--primary); margin: 0;">Pilihan Serupa Untuk Anda ✨</h2>
                    </div>
                    <a href="<?php echo site_url('user/mobil'); ?>" class="btn-icon" style="text-decoration: none; border-radius: 50px; padding: 10px 25px; font-size: 0.9rem; display: flex; align-items: center; gap: 10px;">
                        Lihat Semua <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="grid grid-4" style="gap: 25px;">
                    <?php foreach($similar_cars as $rec): ?>
                        <div class="main-content-card" style="padding: 0; overflow: hidden; height: 100%; display: flex; flex-direction: column;">
                            <div style="height: 200px; position: relative;">
                                <img src="<?php echo base_url('uploads/mobil/' . ($rec->foto ?: 'default.jpg')); ?>" alt="<?php echo $rec->nama_mobil; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                <div style="position: absolute; top: 15px; right: 15px; background: rgba(255,255,255,0.9); padding: 5px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 700; color: var(--primary); box-shadow: var(--shadow);">
                                    <i class="fas fa-star" style="color: #eab308; margin-right: 5px;"></i>
                                    <?php echo number_format($rec->similarity_score / 36 * 100, 0); ?>% Cocok
                                </div>
                            </div>
                            <div style="padding: 20px; flex-grow: 1; display: flex; flex-direction: column;">
                                <div style="color: var(--secondary); font-size: 0.8rem; font-weight: 600; text-transform: uppercase;"><?php echo $rec->merek; ?></div>
                                <h4 style="font-size: 1.15rem; font-weight: 700; color: var(--primary); margin: 5px 0 15px;"><?php echo $rec->nama_mobil; ?></h4>
                                <div style="margin-top: auto; display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--light); pt: 15px; padding-top: 15px;">
                                    <div>
                                        <div style="font-size: 0.7rem; color: var(--secondary); font-weight: 600;">MULAI DARI</div>
                                        <div style="font-weight: 800; color: var(--primary);">Rp <?php echo number_format($rec->harga_sewa, 0, ',', '.'); ?><small style="font-size: 0.75rem; font-weight: 400; opacity: 0.7;">/hr</small></div>
                                    </div>
                                    <a href="<?php echo site_url('user/mobil/detail/' . $rec->id_mobil); ?>" class="btn btn-primary" style="padding: 8px 16px; font-size: 0.85rem;">Detail</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
const apiKey = "AIzaSyAE94YhgQZSvHnoTGmKW9zbSijQwdtDfJk";
const carData = {
    name: "<?php echo $car->nama_mobil; ?>",
    brand: "<?php echo $car->merek; ?>",
    price: <?php echo $car->harga_sewa; ?>,
    fuel: "<?php echo $car->bahan_bakar; ?>",
    transmission: "<?php echo $car->transmisi; ?>", 
    capacity: "<?php echo $car->kapasitas; ?>",
    status: "<?php echo $car->status; ?>",
    description: "<?php echo addslashes($car->deskripsi); ?>"
};

async function callGemini(prompt) {
        const url = `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-lite:generateContent?key=${apiKey}`;    
    let retries = 0;
    const maxRetries = 5;
    
    while (retries < maxRetries) {
        try {
            const response = await fetch(url, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    contents: [{ parts: [{ text: prompt }] }],
                    generationConfig: {
                            maxOutputTokens: 500,
                            temperature: 0.7
                        },
                    systemInstruction: { 
                        parts: [{ 
                            text: `Anda adalah INIRENT Smart Assistant. 
                            Tugas Anda adalah membantu penyewa mobil. 
                            Gunakan data mobil yang diberikan untuk menjawab. 
                            Jika ditanya harga, hitung berdasarkan harga per hari yang ada di sistem. 
                            Jika ditanya ketersediaan, informasikan sesuai status yang ada.
                            Gunakan bahasa yang sopan dan persuasif agar pelanggan tertarik menyewa.` 
                        }] 
                    }
                })
            });
            
            const result = await response.json();
            return result.candidates?.[0]?.content?.parts?.[0]?.text;
        } catch (error) {
            retries++;
            const delay = Math.pow(2, retries) * 500;
            await new Promise(resolve => setTimeout(resolve, delay));
        }
    }
    throw new Error("Gagal menghubungi AI setelah beberapa percobaan.");
}

// Fitur Tanya AI
document.getElementById('askAiBtn').addEventListener('click', async function() {
    const query = document.getElementById('aiQuery').value;
    const responseDiv = document.getElementById('aiResponse');
    const spinner = this.querySelector('.fa-spinner');
    const btnText = this.querySelector('.btn-text');

    if (!query) return;

    spinner.style.display = 'inline-block';
    btnText.style.display = 'none';
    this.disabled = true;

try {
    const prompt = `
    KONTEKS MOBIL:
    - Nama: ${carData.name}
    - Merek: ${carData.brand}
    - Kapasitas: ${carData.capacity}
    - Harga: Rp ${Number(carData.price).toLocaleString('id-ID')}/hari
    - Status: ${carData.status}
    - Keunggulan: ${carData.description}

    PERTANYAAN USER: "${query}"

    (Berikan jawaban yang sangat spesifik mengenai mobil ini. Jika user bertanya tentang kenyamanan, hubungkan dengan kapasitas ${carData.capacity} atau deskripsi yang ada). Gunakan bahasa yang ramah dan persuasif.`;
    
    const aiText = await callGemini(prompt);
        
        responseDiv.style.display = 'block';
        responseDiv.innerHTML = `<strong>Jawaban ✨:</strong><br>${aiText.replace(/\n/g, '<br>')}`;
    } catch (err) {
        responseDiv.style.display = 'block';
        responseDiv.innerHTML = "Maaf, asisten AI sedang sibuk. Silakan coba lagi nanti.";
    } finally {
        spinner.style.display = 'none';
        btnText.style.display = 'inline-block';
        this.disabled = false;
    }
});

// Fitur Buat Itinerary
document.getElementById('generateItinerary').addEventListener('click', async function() {
    const responseDiv = document.getElementById('itineraryResponse');
    const btnText = this.innerHTML;
    
    this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Merancang Itinerary... ✨';
    this.disabled = true;

    try {
        const prompt = `Buatkan rencana perjalanan wisata 1 hari (pagi sampai malam) yang cocok menggunakan mobil ${carData.name} yang mewah ini. Berikan 3-4 destinasi populer di daerah perkotaan atau wisata alam. Format dengan poin-poin yang indah.`;
        const aiText = await callGemini(prompt);
        
        responseDiv.style.display = 'block';
        responseDiv.innerHTML = `<strong>Rencana Perjalanan Eksklusif ✨:</strong><br>${aiText.replace(/\n/g, '<br>')}`;
    } catch (err) {
        responseDiv.style.display = 'block';
        responseDiv.innerHTML = "Gagal membuat itinerary. Silakan coba lagi.";
    } finally {
        this.innerHTML = btnText;
        this.disabled = false;
    }
});

// Calculator Logic
document.addEventListener('DOMContentLoaded', function() {
    const startInput = document.getElementById('startDate');
    const timeInput = document.getElementById('startTime');
    const paketSelect = document.getElementById('paketSewa');
    const durDisp = document.getElementById('duration-display');
    const endDisp = document.getElementById('end-display');
    const priceDisp = document.getElementById('total-price-display');

    function update() {
        if (!startInput.value) return;
        const ratio = paketSelect.options[paketSelect.selectedIndex].getAttribute('data-ratio');
        const duration = (ratio == 0.5) ? '12 Jam' : '24 Jam';
        
        let [h, m] = timeInput.value.split(':');
        if(!m) m = '00';
        const date = new Date(startInput.value + 'T' + h.padStart(2, '0') + ':' + m.padStart(2, '0'));
        
        if (!isNaN(date.getTime())) {
            const endDate = new Date(date);
            endDate.setHours(endDate.getHours() + (ratio == 0.5 ? 12 : 24));
            durDisp.innerText = duration;
            endDisp.innerText = endDate.toLocaleDateString('id-ID', {day:'2-digit', month:'short'}) + ' ' + endDate.getHours().toString().padStart(2,'0') + ':' + endDate.getMinutes().toString().padStart(2,'0');
        }
        
        priceDisp.innerText = "Rp " + Math.round(carData.price * ratio).toLocaleString('id-ID');
    }

    if (startInput) {
        const tom = new Date();
        tom.setDate(tom.getDate() + 1);
        startInput.value = tom.toISOString().split('T')[0];
        update();
        startInput.addEventListener('change', update);
        timeInput.addEventListener('change', update);
        paketSelect.addEventListener('change', update);
    }
});
</script>