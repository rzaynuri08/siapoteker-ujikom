# PANDUAN TESTING DASHBOARD ADMIN

## 🔐 Setup Authentication

Dashboard admin memerlukan login. Untuk testing, ikuti langkah berikut:

### Option 1: Menggunakan Laravel Breeze/UI (Recommended)
```bash
php artisan install:api
```

Atau install Laravel Breeze:
```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
php artisan migrate
```

### Option 2: Quick Fix untuk Testing
Jika ingin testing cepat tanpa login, edit file `app/Http/Middleware/Authenticate.php`:

Ganti:
```php
protected $redirectTo = 'login';
```

Menjadi:
```php
protected $redirectTo = null; // Untuk development saja!
```

Dan masukkan middleware 'web' di routes:
```php
Route::middleware(['web'])->prefix('admin')->group(function () {
    // Admin routes
});
```

## 📋 Testing Checklist

### 1. Dashboard
- [ ] Klik menu Dashboard di sidebar
- [ ] Verifikasi Total Penjualan = Rp 0 (belum ada yang selesai)
- [ ] Verifikasi Total Obat = 8
- [ ] Verifikasi Total Supplier = 4 (aktif)
- [ ] Verifikasi Total Pelanggan = 10
- [ ] Lihat Grafik Penjualan muncul dengan chart
- [ ] Lihat Obat Terlaris menampilkan data
- [ ] Lihat Transaksi Terbaru menampilkan 5 transaksi terakhir

### 2. CRUD Obat

#### Index
- [ ] Klik menu Obat
- [ ] Verifikasi list menampilkan semua 8 obat
- [ ] Cek pagination bekerja (jika > 10)
- [ ] Lihat stok dan min_stock
- [ ] Cek badge "Stok Rendah" untuk obat dengan stok ≤ min_stock

#### Create
- [ ] Klik tombol "Tambah Obat"
- [ ] Isi form dengan data baru
- [ ] Verifikasi validasi (coba submit kosong)
- [ ] Submit form
- [ ] Verifikasi pesan sukses
- [ ] Cek data muncul di list

#### Edit
- [ ] Klik tombol Edit pada salah satu obat
- [ ] Ubah beberapa field
- [ ] Submit
- [ ] Verifikasi perubahan tersimpan

#### Delete
- [ ] Klik tombol Delete
- [ ] Confirm dialog muncul
- [ ] Verifikasi data terhapus dari list

### 3. CRUD Supplier

#### Index
- [ ] Klik menu Supplier
- [ ] Verifikasi list menampilkan 4 supplier
- [ ] Lihat status aktif/tidak aktif (badge)

#### Create
- [ ] Klik "Tambah Supplier"
- [ ] Isi semua field required
- [ ] Submit
- [ ] Verifikasi berhasil ditambah

#### Edit
- [ ] Klik Edit di salah satu supplier
- [ ] Ubah data
- [ ] Submit
- [ ] Verifikasi perubahan

#### Delete
- [ ] Klik Delete
- [ ] Confirm dan hapus

### 4. CRUD Diskon

#### Index
- [ ] Klik menu Diskon
- [ ] Verifikasi 4 diskon muncul
- [ ] Lihat informasi: kode, potongan %, tanggal berlaku, status
- [ ] Cek usage counter

#### Create
- [ ] Klik "Tambah Diskon"
- [ ] Isi form (pastikan end_date > start_date)
- [ ] Coba diskon_percent = 0 (harus error)
- [ ] Coba diskon_percent = 101 (harus error)
- [ ] Submit dengan data valid
- [ ] Verifikasi berhasil ditambah

#### Edit
- [ ] Klik Edit diskon
- [ ] Ubah persentase/tanggal
- [ ] Submit
- [ ] Verifikasi perubahan

#### Delete
- [ ] Klik Delete
- [ ] Hapus diskon

### 5. View Akun Pelanggan

#### Index
- [ ] Klik menu Akun Pelanggan
- [ ] Verifikasi 10 customer muncul
- [ ] Lihat informasi: ID, Nama, Email, Phone, Alamat
- [ ] Cek pagination

#### Show Detail
- [ ] Klik tombol "Lihat" di salah satu customer
- [ ] Verifikasi data customer muncul
- [ ] Lihat Riwayat Pembelian mereka
- [ ] Klik salah satu transaksi untuk lihat detail

### 6. View Riwayat Penjualan

#### Index
- [ ] Klik menu Riwayat Penjualan
- [ ] Verifikasi list transaksi muncul
- [ ] Lihat: ID Transaksi, Pelanggan, Jumlah Item, Total, Status, Tanggal
- [ ] Filter berdasarkan status

#### Show Detail
- [ ] Klik "Lihat" di salah satu transaksi
- [ ] Verifikasi data transaksi dan customer muncul
- [ ] Lihat detail items yang dibeli
- [ ] Verifikasi total sesuai

## 🐛 Testing Error Handling

### Validasi Form
```
Test Cases:
1. Submit form kosong → Harus error pada required fields
2. Code/Nama duplikat → Harus error unique
3. Email tidak valid → Harus error format
4. Harga negatif → Harus error numeric
5. End date < Start date → Harus error after
6. Diskon > 100% → Harus error max
```

### SQL Injection Test
```
Coba input di form:
- Name: test' OR '1'='1
- Email: test@test.com'; DROP TABLE medicines;--

Seharusnya aman karena Laravel menggunakan parameterized queries
```

### CSRF Protection
```
Coba edit request form di browser dev tools:
- Hapus @csrf token
- Submit form
Seharusnya error atau tidak bisa submit
```

## 📊 Data Testing Scenarios

### Scenario 1: Test Grafik Penjualan
1. Ubah status order menjadi "selesai" di database
2. Dashboard akan menampilkan revenue terbaru
3. Grafik akan update otomatis

### Scenario 2: Test Stok Rendah
1. Obat dengan stok 1 dan min_stock 10
2. Di medicines list, akan muncul badge "Stok Rendah"

### Scenario 3: Test Diskon Berlaku
1. Diskon dengan start_date hari ini dan end_date besok
2. Status harus "Aktif"
3. Diskon dengan end_date kemarin harus "Tidak Aktif"

## ⚙️ Database Inspection

Untuk inspect database langsung:

```bash
# Masuk ke MySQL
mysql -u root siapoteker

# Lihat data
SELECT * FROM medicines;
SELECT * FROM suppliers;
SELECT * FROM discounts;
SELECT * FROM orders;
SELECT * FROM users WHERE role = 'admin';
```

## 🔗 Endpoint Testing

Dengan Postman/Curl (jika API diimplementasikan):

```bash
# Get all medicines
curl http://localhost:8000/api/medicines

# Create order
curl -X POST http://localhost:8000/api/orders \
  -H "Content-Type: application/json" \
  -d '{"user_id": 1, "items": [...]}'
```

## 📸 Screenshots untuk Dokumentasi

Capture screenshots untuk:
1. Dashboard main page
2. Medicines list
3. Medicines create form
4. Suppliers list
5. Discounts list
6. Customer detail dengan order history
7. Transaction detail

## ✅ Performance Testing

### Load Test
```
Test dengan 1000 medicines:
- List page harus muncul < 2 detik
- Pagination harus smooth
- Search harus responsif
```

### Memory Test
```
Chart.js dengan 1000 data points
- Dashboard harus muncul < 3 detik
- Browser memory < 100MB
```

## 🚨 Common Issues & Solutions

### 1. Halaman Blank Setelah Login
**Solution**: Pastikan migration dan seeder sudah jalan
```bash
php artisan migrate --force
php artisan db:seed --force
```

### 2. Grafik Tidak Muncul
**Solution**: Cek apakah Chart.js CDN accessible
```html
<!-- Pastikan ini ada di dashboard -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
```

### 3. 404 Not Found di Admin Routes
**Solution**: Pastikan routes sudah di-register
```bash
php artisan route:list | grep admin
```

### 4. Middleware Error
**Solution**: Jika error 403 Unauthorized, check auth
```bash
php artisan tinker
>>> User::first()
```

### 5. Database Error
**Solution**: Reset database dan seed ulang
```bash
php artisan migrate:refresh --seed
```

## 📝 Sign-off Checklist

Sebelum production, pastikan:

- [ ] Semua CRUD berfungsi sempurna
- [ ] Validasi form bekerja
- [ ] Error handling sudah baik
- [ ] Database relasi benar
- [ ] UI responsive di mobile
- [ ] Chart menampilkan data dengan benar
- [ ] Pagination bekerja
- [ ] Delete confirmation muncul
- [ ] Success message muncul
- [ ] Sidebar navigation aktif dengan benar
- [ ] Sorting/filtering jika ada
- [ ] Audit logs tercatat (jika diimplementasikan)

---

**Happy Testing! 🎉**

Jika ada pertanyaan atau issues, silakan check error logs:
```bash
tail -f storage/logs/laravel.log
```
