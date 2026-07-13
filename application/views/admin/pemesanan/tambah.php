
<main class="main-content">
    <?php $this->load->view('admin/templates/navbar'); ?>
    
    <div class="container-fluid px-4 py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0 fw-bold">Tambah Pemesanan Baru</h4>
                <p class="text-muted small mb-0">Buat pemesanan mobil baru untuk customer</p>
            </div>
            <a href="<?php echo site_url('admin/pemesanan'); ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 d-flex align-items-center">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="card border-0 shadow-lg">
                    <div class="card-header border-bottom border-light border-opacity-10 bg-transparent py-3">
                        <h6 class="mb-0 fw-bold text-white">Formulir Pemesanan</h6>
                    </div>
                    <div class="card-body p-4">
                        <form action="<?php echo site_url('admin/pemesanan/store'); ?>" method="POST">
                            <div class="row g-4">
                                <div class="col-md-6 mb-3">
                                    <label for="id_customer" class="form-label">Customer *</label>
                                    
                                    <!-- Custom Searchable UI for Customer -->
                                    <div class="custom-dropdown-container">
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            <input type="text" id="customerSearch" class="form-control" placeholder="Ketik untuk mencari customer..." autocomplete="off">
                                            <input type="hidden" name="id_customer" id="id_customer_hidden" required>
                                        </div>
                                        
                                        <!-- Custom Dropdown Menu for Customer -->
                                        <div id="customCustomerDropdown" class="custom-dropdown-menu">
                                            <!-- Options will be populated by JS -->
                                        </div>
                                    </div>
                                    <small class="text-muted">Cari berdasarkan nama atau email.</small>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="id_mobil" class="form-label">Mobil *</label>
                                    
                                    <!-- Custom Searchable UI -->
                                    <div class="custom-dropdown-container">
                                         <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-car"></i></span>
                                            <input type="text" id="mobilSearch" class="form-control" placeholder="Ketik untuk mencari mobil..." autocomplete="off">
                                            <input type="hidden" name="id_mobil" id="id_mobil_hidden" required>
                                        </div>
                                        
                                        <!-- Custom Dropdown Menu -->
                                        <div id="customDropdown" class="custom-dropdown-menu">
                                            <!-- Options will be populated by JS -->
                                        </div>
                                    </div>
                                    <small class="text-muted">Ketik nama mobil atau merek untuk memfilter.</small>
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label for="tanggal_mulai" class="form-label">Tanggal Mulai *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                        <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required>
                                    </div>
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label for="jam_mulai" class="form-label">Jam (24 Jam) *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                        <input type="text" class="form-control" id="jam_mulai" name="jam_mulai" placeholder="09:00" value="09:00" maxlength="5" required>
                                    </div>
                                </div>
            
                                <div class="col-md-4 mb-3">
                                    <label for="paket" class="form-label">Pilih Paket *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-box"></i></span>
                                        <select class="form-select" id="paket" name="paket" required>
                                            <option value="Full Day" data-ratio="1">Full Day (24 Jam)</option>
                                            <option value="Setengah Hari" data-ratio="0.5">Setengah Hari (12 Jam)</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Durasi (hari)</label>
                                    <input type="text" class="form-control" id="durasi" readonly style="background: rgba(255,255,255,0.05);">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Harga per Hari</label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="text" class="form-control" id="harga_per_hari" readonly style="background: rgba(255,255,255,0.05);">
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="total_harga" class="form-label">Total Harga *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" class="form-control fw-bold text-success" id="total_harga" name="total_harga" required readonly style="background: rgba(255,255,255,0.05);">
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="status_pemesanan" class="form-label">Status *</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-info-circle"></i></span>
                                        <select class="form-select" id="status_pemesanan" name="status_pemesanan" required>
                                            <option value="Pending">Pending</option>
                                            <option value="Lunas">Lunas</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-12 mt-4">
                                    <div class="d-flex justify-content-end gap-3">
                                        <a href="<?php echo site_url('admin/pemesanan'); ?>" class="btn btn-outline-light px-4">Batal</a>
                                        <button type="submit" class="btn btn-primary px-5 fw-bold shadow-lg">
                                            <i class="fas fa-save me-2"></i> Simpan Pemesanan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tanggalMulai = document.getElementById('tanggal_mulai');
    const durasi = document.getElementById('durasi');
    
    // CUSTOMER DROPDOWN COMPONENTS
    const customerHiddenInput = document.getElementById('id_customer_hidden');
    const customerSearch = document.getElementById('customerSearch');
    const customCustomerDropdown = document.getElementById('customCustomerDropdown');

    // MOBIL DROPDOWN COMPONENTS
    const mobilHiddenInput = document.getElementById('id_mobil_hidden');
    const mobilSearch = document.getElementById('mobilSearch');
    const customDropdown = document.getElementById('customDropdown');
    
    // OTHER FORM COMPONENTS
    const paket = document.getElementById('paket');
    const hargaPerHari = document.getElementById('harga_per_hari');
    const totalHarga = document.getElementById('total_harga');

    // --- DATA CUSTOMER (Populated from PHP) ---
    const customersData = [
        <?php if(!empty($customers)): ?>
            <?php foreach($customers as $customer): ?>
            {
                id: "<?php echo $customer->id_customer; ?>",
                name: "<?php echo addslashes($customer->nama); ?>",
                email: "<?php echo addslashes($customer->email); ?>",
                phone: "<?php echo addslashes($customer->no_telepon); ?>",
                searchString: "<?php echo strtolower($customer->nama . ' ' . $customer->email); ?>"
            },
            <?php endforeach; ?>
        <?php endif; ?>
    ];

    // --- DATA MOBIL (Populated from PHP) ---
    const carsData = [
        <?php if(!empty($available_mobil)): ?>
            <?php foreach($available_mobil as $car): ?>
            {
                id: "<?php echo $car->id_mobil; ?>",
                name: "<?php echo addslashes($car->nama_mobil); ?>",
                brand: "<?php echo addslashes($car->merek); ?>",
                price: <?php echo $car->harga_sewa; ?>,
                priceFormatted: "<?php echo number_format($car->harga_sewa, 0, ',', '.'); ?>",
                logo: "<?php echo $car->logo_merek ? base_url('uploads/merek/'.$car->logo_merek) : ''; ?>", 
                searchString: "<?php echo strtolower($car->nama_mobil . ' ' . $car->merek); ?>"
            },
            <?php endforeach; ?>
        <?php endif; ?>
    ];
    
    // --- LOGIC CUSTOMER DROPDOWN ---
    function renderCustomerDropdown(filterText = '') {
        customCustomerDropdown.innerHTML = ''; 
        const filter = filterText.toLowerCase();
        let hasResults = false;

        customersData.forEach(cust => {
            if (cust.searchString.includes(filter)) {
                hasResults = true;
                const option = document.createElement('div');
                option.className = 'custom-option';
                option.onclick = function() {
                    selectCustomer(cust);
                };

                option.innerHTML = `
                    <div class="d-flex align-items-center w-100">
                        <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle text-primary me-3 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <i class="fas fa-user small"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-white small">${cust.name}</div>
                            <div class="text-muted f-10">${cust.email}</div>
                        </div>
                    </div>
                `;
                customCustomerDropdown.appendChild(option);
            }
        });

        if (!hasResults) {
             const noResult = document.createElement('div');
             noResult.className = 'custom-option text-muted justify-content-center';
             noResult.innerHTML = '<i>Customer tidak ditemukan</i>';
             customCustomerDropdown.appendChild(noResult);
        }

        customCustomerDropdown.classList.add('show');
    }

    function selectCustomer(cust) {
        customerHiddenInput.value = cust.id;
        customerSearch.value = `${cust.name} (${cust.email})`;
        customCustomerDropdown.classList.remove('show');
    }

    // Customer Event Listeners
    customerSearch.addEventListener('focus', function() { renderCustomerDropdown(this.value); });
    customerSearch.addEventListener('input', function() { renderCustomerDropdown(this.value); });

    // --- LOGIC MOBIL DROPDOWN ---
    function renderDropdown(filterText = '') {
        customDropdown.innerHTML = ''; // Clear existing
        const filter = filterText.toLowerCase();
        let hasResults = false;

        carsData.forEach(car => {
            if (car.searchString.includes(filter)) {
                hasResults = true;
                const option = document.createElement('div');
                option.className = 'custom-option';
                option.onclick = function() {
                    selectCar(car);
                };

                // Logic Image Icon
                let iconHtml = '<i class="fas fa-car fa-lg me-3 text-secondary"></i>';
                if(car.logo) {
                    iconHtml = `<img src="${car.logo}" class="brand-logo" alt="logo">`;
                }

                option.innerHTML = `
                    ${iconHtml}
                    <span class="car-name">${car.brand} ${car.name}</span>
                    <span class="car-price">Rp ${car.priceFormatted}/hari</span>
                `;
                customDropdown.appendChild(option);
            }
        });

        if (!hasResults) {
             const noResult = document.createElement('div');
             noResult.className = 'custom-option text-muted justify-content-center';
             noResult.innerHTML = '<i>Tidak ada mobil ditemukan</i>';
             customDropdown.appendChild(noResult);
        }

        customDropdown.classList.add('show');
    }

    function selectCar(car) {
        mobilHiddenInput.value = car.id;
        mobilSearch.value = `${car.brand} ${car.name}`;
        customDropdown.classList.remove('show');
        
        // Trigger calculation
        updatePriceLogic(car.price);
    }

    // Mobil Event Listeners
    mobilSearch.addEventListener('focus', function() { renderDropdown(this.value); });
    mobilSearch.addEventListener('input', function() { renderDropdown(this.value); });

    // Close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        if (!mobilSearch.contains(e.target) && !customDropdown.contains(e.target)) {
            customDropdown.classList.remove('show');
        }
        if (!customerSearch.contains(e.target) && !customCustomerDropdown.contains(e.target)) {
            customCustomerDropdown.classList.remove('show');
        }
    });

    // --- Logic Perhitungan Harga ---
    function updatePriceLogic(price) {
        if (price) {
            hargaPerHari.value = parseInt(price).toLocaleString('id-ID');
            calculateDuration();
        } else {
            hargaPerHari.value = '';
            totalHarga.value = '';
        }
    }

    function calculateDuration() {
        const ratio = paket.options[paket.selectedIndex].getAttribute('data-ratio');
        const durationText = paket.options[paket.selectedIndex].text;
        
        durasi.value = durationText;
        
        if (hargaPerHari.value) {
            const harga = parseFloat(hargaPerHari.value.replace(/[^0-9]/g, ''));
            totalHarga.value = Math.round(harga * ratio);
        }
    }

    // Set default date to tomorrow
    const today = new Date();
    const tomorrow = new Date(today);
    tomorrow.setDate(tomorrow.getDate() + 1);
    const formatDateInput = (date) => {
        const pad = (n) => n.toString().padStart(2, '0');
        return `${date.getFullYear()}-${pad(date.getMonth()+1)}-${pad(date.getDate())}`;
    };
    if (!tanggalMulai.value) tanggalMulai.value = formatDateInput(tomorrow);
    
    tanggalMulai.addEventListener('change', calculateDuration);
    paket.addEventListener('change', calculateDuration);
});
</script>
