# Frontend Development Guide - Stock Management System

## Overview
Frontend ini menggunakan HTML native dengan Bootstrap 5 dan JavaScript vanilla untuk berinteraksi dengan backend PHP melalui REST API.

## Struktur Direktori
```
frontend/
├── index.html          # Halaman utama aplikasi
├── js/
│   └── app.js         # JavaScript utama untuk API dan UI
├── css/
│   └── custom.css     # Custom CSS (opsional)
├── assets/
│   ├── images/        # Gambar dan ikon
│   └── fonts/         # Font custom (jika ada)
└── README.md          # Dokumentasi ini
```

## Teknologi yang Digunakan
- **HTML5**: Struktur halaman
- **Bootstrap 5.1.3**: Framework CSS untuk UI responsif
- **Font Awesome 6.0**: Ikon
- **JavaScript Vanilla**: Logika frontend dan komunikasi API
- **Fetch API**: Untuk komunikasi dengan backend

## Setup dan Instalasi

### 1. Persiapan Server
Pastikan backend PHP sudah berjalan di server lokal (XAMPP/WAMP/LAMP):
```bash
# Pastikan Apache dan MySQL aktif
# Backend API tersedia di: http://localhost/stockmanagement/api/
```

### 2. Konfigurasi API
Edit file `js/app.js` untuk menyesuaikan URL API:
```javascript
const API_BASE_URL = '../api'; // Sesuaikan dengan lokasi API backend
```

### 3. Akses Frontend
Buka `index.html` di browser atau setup virtual host:
```
http://localhost/stockmanagement/frontend/
```

## Fitur yang Sudah Diimplementasi

### 1. Dashboard
- ✅ Statistik overview (total produk, lokasi, transaksi)
- ✅ Alert stok rendah
- ✅ Tabel transaksi terbaru
- ✅ Auto-refresh data

### 2. Manajemen Produk
- ✅ Daftar produk dengan tabel responsif
- ✅ Pencarian produk
- ✅ Form tambah produk (modal)
- ⏳ Edit produk (placeholder)
- ⏳ Hapus produk (placeholder)

### 3. Analytics & Forecasting
- ✅ Analisis penggunaan produk per lokasi
- ✅ Custom forecast dengan input manual
- ✅ Tampilan hasil analisis yang informatif

### 4. Navigation
- ✅ Sidebar navigation dengan ikon
- ✅ Single Page Application (SPA) behavior
- ✅ Active state management

## API Endpoints yang Digunakan

### Dashboard
```javascript
GET /api/analytics/dashboard
// Response: { total_products, total_locations, total_transactions, low_stock_alerts, recent_transactions }
```

### Products
```javascript
GET /api/products                    // Semua produk
GET /api/products/search?q=query     // Pencarian produk
POST /api/products                   // Tambah produk
PUT /api/products/{id}               // Update produk
DELETE /api/products/{id}            // Hapus produk
```

### Master Data
```javascript
GET /api/categories                  // Semua kategori
GET /api/suppliers                   // Semua supplier
GET /api/locations                   // Semua lokasi
GET /api/units                       // Semua unit
```

### Analytics
```javascript
GET /api/analytics/{productId}/usage/{locationId}?days=30  // Analisis penggunaan
POST /api/analytics/forecast         // Custom forecast
```

## Pengembangan Selanjutnya

### Prioritas Tinggi
1. **Manajemen Stok**
   - Tampilan stok per lokasi
   - Form input transaksi (masuk/keluar)
   - Real-time update stok

2. **Transaksi**
   - Form transaksi dengan validasi
   - Riwayat transaksi dengan filter
   - Export data transaksi

3. **Master Data Management**
   - CRUD untuk kategori, supplier, lokasi, unit
   - Bulk import/export
   - Validasi data

### Prioritas Sedang
4. **Advanced Analytics**
   - Grafik penggunaan (Chart.js)
   - Trend analysis
   - Laporan bulanan/tahunan

5. **User Management**
   - Login/logout system
   - Role-based access
   - User profile management

6. **Notifications**
   - Real-time alerts untuk stok rendah
   - Toast notifications
   - Email notifications

### Prioritas Rendah
7. **UI/UX Improvements**
   - Dark mode toggle
   - Customizable dashboard
   - Mobile app (PWA)

8. **Advanced Features**
   - Barcode scanning
   - Multi-language support
   - Advanced reporting

## Panduan Pengembangan

### 1. Menambah Halaman Baru
```html
<!-- Tambahkan di sidebar -->
<a class="nav-link" href="#" data-page="new-page">
    <i class="fas fa-icon me-2"></i> New Page
</a>

<!-- Tambahkan konten halaman -->
<div id="new-page-page" class="page-content" style="display: none;">
    <h2>New Page</h2>
    <!-- Konten halaman -->
</div>
```

```javascript
// Tambahkan di app.js
case 'new-page':
    loadNewPageData();
    break;

async function loadNewPageData() {
    // Implementasi load data
}
```

### 2. Menambah API Call Baru
```javascript
async function newApiFunction() {
    try {
        showLoading();
        const data = await apiRequest('/new-endpoint', {
            method: 'POST',
            body: JSON.stringify(requestData)
        });
        
        // Process response
        showAlert('Success!', 'success');
        
    } catch (error) {
        console.error('Error:', error);
    } finally {
        hideLoading();
    }
}
```

### 3. Menambah Form Baru
```html
<!-- Modal form -->
<div class="modal fade" id="newModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="newForm">
                <!-- Form fields -->
            </form>
        </div>
    </div>
</div>
```

```javascript
async function saveNewData() {
    const formData = {
        field1: document.getElementById('field1').value,
        field2: document.getElementById('field2').value
    };
    
    await apiRequest('/endpoint', {
        method: 'POST',
        body: JSON.stringify(formData)
    });
}
```

## Best Practices

### 1. Error Handling
- Selalu gunakan try-catch untuk API calls
- Tampilkan pesan error yang user-friendly
- Log error ke console untuk debugging

### 2. Loading States
- Tampilkan loading indicator untuk operasi async
- Disable form/button saat proses berlangsung
- Berikan feedback visual yang jelas

### 3. Data Validation
- Validasi input di frontend sebelum kirim ke API
- Gunakan HTML5 validation attributes
- Tambahkan custom validation untuk business rules

### 4. Performance
- Minimize API calls dengan caching
- Lazy load data yang tidak immediately needed
- Optimize DOM manipulation

### 5. Security
- Sanitize user input
- Implement proper authentication
- Use HTTPS in production

## Troubleshooting

### Common Issues

1. **CORS Error**
   ```
   Solution: Pastikan backend API sudah set CORS headers
   ```

2. **API Not Found (404)**
   ```
   Solution: Periksa URL API di app.js dan pastikan backend running
   ```

3. **Bootstrap/FontAwesome Not Loading**
   ```
   Solution: Periksa koneksi internet atau gunakan local files
   ```

4. **JavaScript Error**
   ```
   Solution: Buka Developer Tools (F12) untuk melihat error detail
   ```

## Testing

### Manual Testing Checklist
- [ ] Dashboard loads dengan data yang benar
- [ ] Navigation antar halaman berfungsi
- [ ] Form submission berhasil
- [ ] Search functionality bekerja
- [ ] Error handling menampilkan pesan yang tepat
- [ ] Responsive design di berbagai ukuran layar

### Browser Compatibility
- ✅ Chrome 90+
- ✅ Firefox 88+
- ✅ Safari 14+
- ✅ Edge 90+

## Deployment

### Development
```bash
# Jalankan di local server
http://localhost/stockmanagement/frontend/
```

### Production
1. Upload semua file frontend ke web server
2. Update API_BASE_URL di app.js
3. Pastikan backend API accessible
4. Test semua functionality

## Kontribusi

1. Fork repository
2. Buat feature branch
3. Commit changes
4. Push ke branch
5. Create Pull Request

## Support

Untuk pertanyaan atau bantuan:
- Buka issue di repository
- Dokumentasi API: `/api/` (endpoint info)
- Backend documentation: `../DOKUMENTASI_PROJECT.md`