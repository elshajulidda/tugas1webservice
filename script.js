// Fungsi utama untuk website TiketKonser

document.addEventListener('DOMContentLoaded', function() {
    // 1. Navigation Active State
    updateActiveNav();
    
    // 2. Filter konser di halaman konser.php
    setupFilter();
    
    // 3. Hitung total pembayaran
    setupTotalCalculator();
    
    // 4. Validasi form
    setupFormValidation();
    
    // 5. Animasi scroll
    setupSmoothScroll();
    
    // 6. Notifikasi
    setupNotifications();
    
    // 7. Load konser dari JSON jika menggunakan data statis
    loadConcertsFromJSON();
});

// 1. Update Navigation Active State
function updateActiveNav() {
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.nav-menu a');
    
    navLinks.forEach(link => {
        const linkPage = link.getAttribute('href');
        if (linkPage === currentPage || 
            (currentPage === '' && linkPage === 'index.php')) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
}

// 2. Setup Filter untuk halaman konser
function setupFilter() {
    const filterForm = document.querySelector('.filter form');
    if (filterForm) {
        filterForm.addEventListener('submit', function(e) {
            // Validasi form
            const searchInput = this.querySelector('input[name="cari"]');
            if (searchInput && searchInput.value.length < 2 && searchInput.value.length > 0) {
                e.preventDefault();
                showNotification('Kata pencarian minimal 2 karakter', 'error');
            }
        });
    }
}

// 3. Setup Total Calculator untuk halaman pesan
function setupTotalCalculator() {
    const jumlahSelect = document.getElementById('jumlah');
    if (jumlahSelect) {
        jumlahSelect.addEventListener('change', calculateTotal);
        
        // Hitung total awal
        calculateTotal();
    }
}

function calculateTotal() {
    const jumlahSelect = document.getElementById('jumlah');
    const totalHarga = document.getElementById('totalHarga');
    
    if (jumlahSelect && totalHarga) {
        const jumlah = parseInt(jumlahSelect.value) || 0;
        const hargaPerTiket = parseFloat(document.querySelector('.harga-detail p:first-child')?.textContent?.replace(/[^0-9]/g, '') || 0);
        const total = jumlah * hargaPerTiket;
        
        totalHarga.textContent = formatRupiah(total);
    }
}

// 4. Setup Form Validation
function setupFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const inputs = this.querySelectorAll('input[required], select[required]');
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.style.borderColor = '#ff6b6b';
                    input.parentElement.classList.add('error');
                } else {
                    input.style.borderColor = '#e0e0e0';
                    input.parentElement.classList.remove('error');
                    
                    // Validasi khusus untuk email
                    if (input.type === 'email') {
                        if (!isValidEmail(input.value)) {
                            isValid = false;
                            input.style.borderColor = '#ff6b6b';
                            showNotification('Format email tidak valid', 'error');
                        }
                    }
                    
                    // Validasi khusus untuk telepon
                    if (input.name === 'telepon' || input.name === 'customer_phone') {
                        if (!isValidPhone(input.value)) {
                            isValid = false;
                            input.style.borderColor = '#ff6b6b';
                            showNotification('Format nomor telepon tidak valid', 'error');
                        }
                    }
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                showNotification('Harap isi semua field yang wajib diisi dengan benar', 'error');
            }
        });
    });
}

// 5. Smooth Scroll
function setupSmoothScroll() {
    const links = document.querySelectorAll('a[href^="#"]');
    
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                e.preventDefault();
                window.scrollTo({
                    top: targetElement.offsetTop - 100,
                    behavior: 'smooth'
                });
            }
        });
    });
}

// 6. Setup Notifications
function setupNotifications() {
    // Cek jika ada parameter success di URL
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('success')) {
        showNotification('Pemesanan berhasil! Silakan cek email Anda.', 'success');
    }
    
    if (urlParams.has('error')) {
        showNotification('Terjadi kesalahan. Silakan coba lagi.', 'error');
    }
}

function showNotification(message, type = 'info') {
    // Remove existing notification
    const existingNotification = document.querySelector('.notification');
    if (existingNotification) {
        existingNotification.remove();
    }
    
    // Create new notification
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <span>${message}</span>
        <button onclick="this.parentElement.remove()">&times;</button>
    `;
    
    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 8px;
        color: white;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-width: 300px;
        max-width: 500px;
        animation: slideIn 0.3s ease;
    `;
    
    if (type === 'success') {
        notification.style.background = 'linear-gradient(45deg, #4ecdc4, #44a08d)';
    } else if (type === 'error') {
        notification.style.background = 'linear-gradient(45deg, #ff6b6b, #ff8e53)';
    } else {
        notification.style.background = '#333';
    }
    
    notification.querySelector('button').style.cssText = `
        background: none;
        border: none;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        margin-left: 15px;
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 5000);
}

// 7. Load concerts from JSON (jika menggunakan data statis)
function loadConcertsFromJSON() {
    const konserContainer = document.getElementById('konser-container');
    
    if (konserContainer && window.location.pathname.includes('konser.php')) {
        fetch('data/konser.json')
            .then(response => response.json())
            .then(data => {
                if (data.konser && data.konser.length > 0) {
                    displayConcerts(data.konser);
                }
            })
            .catch(error => {
                console.error('Error loading concerts:', error);
            });
    }
}

function displayConcerts(concerts) {
    const container = document.getElementById('konser-container');
    if (!container) return;
    
    const searchParams = new URLSearchParams(window.location.search);
    const searchTerm = (searchParams.get('cari') || '').toLowerCase();
    const category = searchParams.get('kategori') || '';
    const city = searchParams.get('kota') || '';
    
    const filteredConcerts = concerts.filter(concert => {
        // Filter by search term
        if (searchTerm && !concert.nama.toLowerCase().includes(searchTerm) && 
            !concert.artis.toLowerCase().includes(searchTerm)) {
            return false;
        }
        
        // Filter by category
        if (category && concert.kategori !== category) {
            return false;
        }
        
        // Filter by city
        if (city && concert.kota !== city) {
            return false;
        }
        
        return true;
    });
    
    if (filteredConcerts.length === 0) {
        container.innerHTML = `
            <div class="no-data">
                <i class="fas fa-music"></i>
                <p>Tidak ada konser ditemukan</p>
            </div>
        `;
        return;
    }
    
    let html = '';
    filteredConcerts.forEach(concert => {
        html += `
            <div class="konser-item">
                <img src="${concert.gambar}" alt="${concert.nama}">
                <div class="konser-content">
                    <div class="konser-header">
                        <span class="kategori">${concert.kategori}</span>
                        <h3>${concert.nama}</h3>
                        <p class="artis">${concert.artis}</p>
                    </div>
                    <div class="konser-detail">
                        <p><i class="fas fa-calendar"></i> ${formatDate(concert.tanggal)}</p>
                        <p><i class="fas fa-clock"></i> ${concert.waktu} WIB</p>
                        <p><i class="fas fa-map-marker-alt"></i> ${concert.lokasi}, ${concert.kota}</p>
                    </div>
                    <div class="konser-footer">
                        <div class="harga">
                            <p>Mulai dari</p>
                            <h4>${formatRupiah(1000000)}</h4>
                        </div>
                        <a href="detail.php?id=${concert.id}" class="btn-beli">Pesan Tiket</a>
                    </div>
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

// Helper Functions
function formatRupiah(amount) {
    return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function formatDate(dateString) {
    const date = new Date(dateString);
    const options = { day: 'numeric', month: 'long', year: 'numeric' };
    return date.toLocaleDateString('id-ID', options);
}

function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function isValidPhone(phone) {
    const re = /^[0-9]{10,13}$/;
    return re.test(phone);
}

// Add CSS animations for notifications
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    .form-group.error label {
        color: #ff6b6b;
    }
    
    .form-group.error input,
    .form-group.error select {
        border-color: #ff6b6b;
        background: #fff5f5;
    }
`;
document.head.appendChild(style);

// Global functions for button clicks
window.showTerms = function() {
    alert('Syarat dan Ketentuan:\n\n1. Tiket tidak dapat dikembalikan\n2. Wajib bawa KTP asli\n3. Pembayaran dalam 24 jam\n4. E-ticket dikirim via email\n5. Maksimal 4 tiket per pemesanan');
};

window.confirmOrder = function() {
    const confirmed = confirm('Apakah Anda yakin dengan data yang diisi?');
    if (confirmed) {
        showNotification('Mengirim data pesanan...', 'info');
        return true;
    }
    return false;
};