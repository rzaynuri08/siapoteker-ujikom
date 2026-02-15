# Dashboard Admin MediCare+

Dashboard admin telah berhasil dibuat dengan fitur lengkap sesuai dengan gambar referensi.

## Kredensial Login Admin

```
Email: admin@medicare.com
Password: password
```

## Fitur yang Tersedia

### 1. Dashboard
- **Total Penjualan** - Menampilkan total revenue dari transaksi yang selesai
- **Total Obat** - Jumlah obat yang terdaftar di sistem
- **Total Supplier** - Jumlah supplier aktif
- **Total Pelanggan** - Jumlah customer yang terdaftar
- **Grafik Penjualan** - Chart penjualan 7 hari terakhir (bisa filter)
- **Obat Terlaris** - Top 5 obat berdasarkan jumlah penjualan
- **Transaksi Terbaru** - Daftar transaksi terbaru dengan status

### 2. CRUD Obat (Medicines)
- **Index** - Lihat daftar semua obat dengan informasi stok
- **Create** - Tambah obat baru dengan validasi
- **Edit** - Ubah data obat
- **Delete** - Hapus obat dari sistem

Fitur:
- Notifikasi stok rendah (ketika stok ≤ minimum stok)
- Filter berdasarkan kategori
- Pagination

### 3. CRUD Supplier
- **Index** - Lihat daftar semua supplier
- **Create** - Tambah supplier baru
- **Edit** - Ubah data supplier
- **Delete** - Hapus supplier

Fitur:
- Kelola status aktif/tidak aktif
- Simpan informasi kontak dan bank
- Pagination

### 4. CRUD Diskon (Promotions)
- **Index** - Lihat daftar diskon aktif dan non-aktif
- **Create** - Buat diskon baru untuk promosi
- **Edit** - Ubah parameter diskon
- **Delete** - Hapus diskon

Fitur:
- Atur persentase diskon (0-100%)
- Batasi maksimal potongan harga
- Atur tanggal berlaku diskon
- Lacak penggunaan diskon
- Aktivasi/deaktifkan diskon

### 5. Akun Pelanggan (View Only)
- **Index** - Lihat daftar semua pelanggan dengan informasi kontak
- **Show** - Lihat detail pelanggan dan riwayat pembelian mereka

### 6. Riwayat Penjualan (View Only)
- **Index** - Lihat daftar semua transaksi
- **Show** - Lihat detail transaksi lengkap termasuk item yang dibeli

## Database Schema

### Tables yang Dibuat

1. **users** - User/pelanggan (kolom baru: role, phone, address)
2. **categories** - Kategori obat
3. **medicines** - Data obat
4. **suppliers** - Data supplier
5. **orders** - Data pesanan
6. **order_items** - Item dalam pesanan
7. **discounts** - Data diskon

## Data Dummy

System sudah dilengkapi dengan data dummy untuk testing:

- **1 Admin User** 
  - Email: admin@medicare.com
  - Password: password

- **10 Customer Users** - Untuk testing relasi pesanan

- **5 Categories** - Kategori obat (Flu, Vitamin, Anak, Herbal, Pencernaan)

- **8 Medicines** - Data obat dengan stok dan harga

- **4 Suppliers** - Data supplier dengan berbagai informasi

- **4 Discounts** - Diskon dengan tanggal dan persentase berbeda

- **3 Orders** - Pesanan dengan items dan berbagai status

## Menu Navigation

Sidebar Admin:
```
├── Dashboard
├── Obat (CRUD)
├── Supplier (CRUD)
├── Diskon (CRUD)
├── Akun Pelanggan (View Only)
└── Riwayat Penjualan (View Only)
```

## Styling & UI

- **Color Scheme**: Green (#10B981) sebagai primary color
- **Layout**: 2-column (Sidebar + Main Content)
- **Responsive**: Support untuk tablet dan mobile
- **Icons**: FontAwesome 6.4.0
- **Charts**: Chart.js untuk grafik penjualan

## Routes Admin

```
GET /admin/dashboard - Dashboard
GET /admin/medicines - List obat
GET /admin/medicines/create - Tambah obat
POST /admin/medicines - Simpan obat
GET /admin/medicines/{id}/edit - Edit obat
PUT /admin/medicines/{id} - Update obat
DELETE /admin/medicines/{id} - Hapus obat

GET /admin/suppliers - List supplier
POST /admin/suppliers - Simpan supplier
GET /admin/suppliers/create - Tambah supplier
GET /admin/suppliers/{id}/edit - Edit supplier
PUT /admin/suppliers/{id} - Update supplier
DELETE /admin/suppliers/{id} - Hapus supplier

GET /admin/discounts - List diskon
POST /admin/discounts - Simpan diskon
GET /admin/discounts/create - Tambah diskon
GET /admin/discounts/{id}/edit - Edit diskon
PUT /admin/discounts/{id} - Update diskon
DELETE /admin/discounts/{id} - Hapus diskon

GET /admin/customers - List pelanggan
GET /admin/customers/{id} - Detail pelanggan

GET /admin/sales-history - Riwayat penjualan
GET /admin/sales-history/{id} - Detail transaksi
```

## Cara Mengakses Dashboard

1. Jalankan Laravel development server:
   ```bash
   php artisan serve
   ```

2. Buka di browser:
   ```
   http://localhost:8000/admin/dashboard
   ```

3. Login dengan kredensial:
   - Email: `admin@medicare.com`
   - Password: `password`

## Validasi Form

Semua form dilengkapi dengan validasi server-side:
- Required fields
- Email format
- Unique constraints (untuk code, name, email)
- Numeric validation
- Date validation (end_date > start_date)

## Fitur Keamanan

- Authentication middleware untuk melindungi routes admin
- CSRF protection pada semua form
- SQL injection protection (parameterized queries)
- XSS protection dengan output escaping

## Customization

Untuk menambah/mengubah fitur:

1. **Tambah Controller** - `app/Http/Controllers/NamaController.php`
2. **Tambah Model** - `app/Models/Nama.php`
3. **Tambah Migration** - `php artisan make:migration`
4. **Tambah Seeder** - `php artisan make:seeder`
5. **Tambah Views** - `resources/views/admin/`
6. **Update Routes** - `routes/web.php`

## Notes

- Middleware `auth` sudah diterapkan pada semua admin routes
- Pagination default 10 items per halaman
- Timestamp otomatis pada created_at dan updated_at
- Soft delete bisa ditambahkan di models jika diperlukan
