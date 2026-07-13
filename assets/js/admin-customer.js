// admin-customer.js
let customers = [];
let currentPage = 1;
const itemsPerPage = 10;
let editingCustomerId = null;

// Initial load
document.addEventListener('DOMContentLoaded', function() {
    loadCustomers();
    setupEventListeners();
});

// Setup event listeners
function setupEventListeners() {
    // Search
    document.getElementById('searchCustomer').addEventListener('input', function(e) {
        searchCustomers(e.target.value);
    });

    // Form submission
    document.getElementById('customerForm').addEventListener('submit', function(e) {
        e.preventDefault();
        saveCustomer();
    });
}

// Load customers from API/local storage
function loadCustomers() {
    // In production, this would be an API call
    // For demo, we'll use dummy data
    customers = [
        {
            id: 1,
            nama: 'John Doe',
            username: 'johndoe',
            email: 'john@example.com',
            no_telepon: '08123456789',
            alamat: 'Jl. Sudirman No. 123, Jakarta',
            foto_ktp: null,
            status: 'aktif',
            tanggal_daftar: '2023-12-01'
        },
        {
            id: 2,
            nama: 'Jane Smith',
            username: 'janesmith',
            email: 'jane@example.com',
            no_telepon: '08234567890',
            alamat: 'Jl. Thamrin No. 45, Bandung',
            foto_ktp: 'ktp_jane.jpg',
            status: 'pending',
            tanggal_daftar: '2023-12-05'
        },
        // Add more dummy data as needed
    ];

    updateStats();
    renderCustomerTable();
    renderPagination();
}

// Update statistics
function updateStats() {
    const total = customers.length;
    const active = customers.filter(c => c.status === 'aktif').length;
    const pending = customers.filter(c => c.status === 'pending').length;

    document.getElementById('totalCustomer').textContent = total;
    document.getElementById('activeCustomer').textContent = active;
    document.getElementById('pendingCustomer').textContent = pending;
}

// Render customer table
function renderCustomerTable(filteredCustomers = customers) {
    const tbody = document.getElementById('customerTableBody');
    const startIndex = (currentPage - 1) * itemsPerPage;
    const endIndex = startIndex + itemsPerPage;
    const pageCustomers = filteredCustomers.slice(startIndex, endIndex);

    tbody.innerHTML = '';

    if (pageCustomers.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center py-4">
                    <i class="fas fa-users fa-2x text-muted mb-3"></i>
                    <p class="text-muted">Tidak ada data customer</p>
                </td>
            </tr>
        `;
        return;
    }

    pageCustomers.forEach(customer => {
        const row = document.createElement('tr');
        
        // Status badge
        let statusClass = 'badge-warning';
        let statusText = 'Pending';
        
        if (customer.status === 'aktif') {
            statusClass = 'badge-success';
            statusText = 'Aktif';
        } else if (customer.status === 'nonaktif') {
            statusClass = 'badge-danger';
            statusText = 'Nonaktif';
        }

        row.innerHTML = `
            <td>${customer.id}</td>
            <td>
                <div class="fw-bold">${customer.nama}</div>
                <small class="text-muted">${customer.email}</small>
            </td>
            <td>${customer.username}</td>
            <td>${customer.email}</td>
            <td>${customer.no_telepon}</td>
            <td><span class="badge ${statusClass}">${statusText}</span></td>
            <td>
                <div class="d-flex gap-2">
                    <button class="btn-action btn-view" onclick="viewCustomer(${customer.id})">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="btn-action btn-edit" onclick="editCustomer(${customer.id})">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn-action btn-delete" onclick="deleteCustomer(${customer.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        `;
        
        tbody.appendChild(row);
    });
}

// Render pagination
function renderPagination(filteredCustomers = customers) {
    const pagination = document.getElementById('pagination');
    const totalPages = Math.ceil(filteredCustomers.length / itemsPerPage);
    
    if (totalPages <= 1) {
        pagination.innerHTML = '';
        return;
    }

    let paginationHTML = '';
    
    // Previous button
    paginationHTML += `
        <a href="#" class="page-link ${currentPage === 1 ? 'disabled' : ''}" 
           onclick="changePage(${currentPage - 1})">
            <i class="fas fa-chevron-left"></i>
        </a>
    `;
    
    // Page numbers
    for (let i = 1; i <= totalPages; i++) {
        if (i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1)) {
            paginationHTML += `
                <a href="#" class="page-link ${i === currentPage ? 'active' : ''}" 
                   onclick="changePage(${i})">${i}</a>
            `;
        } else if (i === currentPage - 2 || i === currentPage + 2) {
            paginationHTML += `<span class="page-link">...</span>`;
        }
    }
    
    // Next button
    paginationHTML += `
        <a href="#" class="page-link ${currentPage === totalPages ? 'disabled' : ''}" 
           onclick="changePage(${currentPage + 1})">
            <i class="fas fa-chevron-right"></i>
        </a>
    `;
    
    pagination.innerHTML = paginationHTML;
}

// Change page
function changePage(page) {
    currentPage = page;
    renderCustomerTable();
    renderPagination();
}

// Search customers
function searchCustomers(keyword) {
    if (!keyword.trim()) {
        currentPage = 1;
        renderCustomerTable(customers);
        renderPagination(customers);
        return;
    }

    const filtered = customers.filter(customer => 
        customer.nama.toLowerCase().includes(keyword.toLowerCase()) ||
        customer.username.toLowerCase().includes(keyword.toLowerCase()) ||
        customer.email.toLowerCase().includes(keyword.toLowerCase()) ||
        customer.no_telepon.includes(keyword)
    );

    currentPage = 1;
    renderCustomerTable(filtered);
    renderPagination(filtered);
}

// Show add customer modal
function showAddCustomerModal() {
    editingCustomerId = null;
    document.getElementById('modalTitle').textContent = 'Tambah Customer Baru';
    document.getElementById('passwordNote').textContent = '(wajib diisi)';
    document.getElementById('customerForm').reset();
    document.getElementById('currentKtp').innerHTML = '';
    
    // Show modal
    document.getElementById('customerModal').classList.add('show');
}

// Show edit customer modal
function editCustomer(id) {
    const customer = customers.find(c => c.id === id);
    if (!customer) return;

    editingCustomerId = id;
    document.getElementById('modalTitle').textContent = 'Edit Customer';
    document.getElementById('passwordNote').textContent = '(kosongkan jika tidak diubah)';
    
    // Fill form
    document.getElementById('customerId').value = customer.id;
    document.getElementById('modalNama').value = customer.nama;
    document.getElementById('modalUsername').value = customer.username;
    document.getElementById('modalEmail').value = customer.email;
    document.getElementById('modalNoTelepon').value = customer.no_telepon;
    document.getElementById('modalAlamat').value = customer.alamat;
    document.getElementById('modalStatus').value = customer.status;
    
    // Show current KTP if exists
    const currentKtpDiv = document.getElementById('currentKtp');
    if (customer.foto_ktp) {
        currentKtpDiv.innerHTML = `
            <div class="alert alert-info p-2">
                <i class="fas fa-id-card"></i> KTP sudah diupload
                <a href="#" class="float-end" onclick="removeKtp(${customer.id})">
                    <i class="fas fa-times text-danger"></i>
                </a>
            </div>
        `;
    } else {
        currentKtpDiv.innerHTML = '';
    }
    
    // Show modal
    document.getElementById('customerModal').classList.add('show');
}

// View customer details
function viewCustomer(id) {
    const customer = customers.find(c => c.id === id);
    if (!customer) return;

    // Fill detail modal
    document.getElementById('detailNama').textContent = customer.nama;
    document.getElementById('detailUsername').textContent = customer.username;
    document.getElementById('detailEmail').textContent = customer.email;
    document.getElementById('detailTelepon').textContent = customer.no_telepon;
    document.getElementById('detailAlamat').textContent = customer.alamat;
    document.getElementById('detailTanggal').textContent = formatDate(customer.tanggal_daftar);
    
    // Status badge
    let statusClass = 'badge-warning';
    let statusText = 'Pending';
    
    if (customer.status === 'aktif') {
        statusClass = 'badge-success';
        statusText = 'Aktif';
    } else if (customer.status === 'nonaktif') {
        statusClass = 'badge-danger';
        statusText = 'Nonaktif';
    }
    
    const statusBadge = document.getElementById('detailStatus');
    statusBadge.className = `badge ${statusClass}`;
    statusBadge.textContent = statusText;
    
    // Avatar
    const avatar = document.querySelector('#detailModal .user-avatar');
    avatar.textContent = customer.nama.charAt(0).toUpperCase();
    
    // KTP image
    const ktpImage = document.getElementById('detailKtpImage');
    if (customer.foto_ktp) {
        ktpImage.src = `../assets/images/${customer.foto_ktp}`;
        ktpImage.style.display = 'block';
    } else {
        ktpImage.style.display = 'none';
    }
    
    // Show modal
    document.getElementById('detailModal').classList.add('show');
}

// Save customer (add or edit)
function saveCustomer() {
    const form = document.getElementById('customerForm');
    const formData = new FormData(form);
    
    // Get values
    const customerData = {
        id: editingCustomerId || Date.now(),
        nama: document.getElementById('modalNama').value,
        username: document.getElementById('modalUsername').value,
        email: document.getElementById('modalEmail').value,
        no_telepon: document.getElementById('modalNoTelepon').value,
        alamat: document.getElementById('modalAlamat').value,
        status: document.getElementById('modalStatus').value,
        tanggal_daftar: editingCustomerId ? 
            customers.find(c => c.id === editingCustomerId)?.tanggal_daftar || new Date().toISOString().split('T')[0] : 
            new Date().toISOString().split('T')[0]
    };
    
    // Handle password
    const password = document.getElementById('modalPassword').value;
    if (password) {
        customerData.password = password; // In production, hash this
    }
    
    // Handle KTP upload
    const ktpFile = document.getElementById('modalFotoKtp').files[0];
    if (ktpFile) {
        customerData.foto_ktp = `ktp_${customerData.username}_${Date.now()}.${ktpFile.name.split('.').pop()}`;
    } else if (editingCustomerId) {
        // Keep existing KTP if not uploading new one
        const existingCustomer = customers.find(c => c.id === editingCustomerId);
        if (existingCustomer) {
            customerData.foto_ktp = existingCustomer.foto_ktp;
        }
    }
    
    if (editingCustomerId) {
        // Update existing customer
        const index = customers.findIndex(c => c.id === editingCustomerId);
        if (index !== -1) {
            customers[index] = { ...customers[index], ...customerData };
        }
    } else {
        // Add new customer
        customers.push(customerData);
    }
    
    // Show success message
    showAlert('Customer berhasil disimpan!', 'success');
    
    // Close modal and refresh
    closeCustomerModal();
    updateStats();
    renderCustomerTable();
    renderPagination();
}

// Delete customer
function deleteCustomer(id) {
    if (!confirm('Apakah Anda yakin ingin menghapus customer ini?')) {
        return;
    }
    
    const index = customers.findIndex(c => c.id === id);
    if (index !== -1) {
        customers.splice(index, 1);
        showAlert('Customer berhasil dihapus!', 'success');
        updateStats();
        renderCustomerTable();
        renderPagination();
    }
}

// Remove KTP
function removeKtp(id) {
    const customer = customers.find(c => c.id === id);
    if (customer) {
        customer.foto_ktp = null;
        document.getElementById('currentKtp').innerHTML = '';
    }
}

// Close customer modal
function closeCustomerModal() {
    document.getElementById('customerModal').classList.remove('show');
    document.getElementById('customerForm').reset();
}

// Close detail modal
function closeDetailModal() {
    document.getElementById('detailModal').classList.remove('show');
}

// Format date
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('id-ID', options);
}

// Show alert message
function showAlert(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Add to top of main content
    const mainContent = document.querySelector('.main-content');
    mainContent.insertBefore(alertDiv, mainContent.firstChild);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}