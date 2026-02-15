# MediCare+ - Sistem Informasi Apotek

Sistem informasi apotek berbasis web yang dibangun menggunakan Laravel 10 dengan fitur manajemen obat, stok, pembelian, penjualan, dan role-based access control.

## 🚀 Fitur Utama

### Role-Based Access Control (3 Role)
- **Admin**: Full access untuk semua fitur manajemen
- **Apoteker**: Akses terbatas untuk manajemen stok dan pelanggan
- **Customer**: Akses untuk belanja online dan melihat riwayat pesanan

### Fitur Admin
- Dashboard dengan statistik dan laporan
- Manajemen obat dengan tracking kadaluarsa
- Manajemen kategori obat
- Manajemen supplier
- Manajemen stok dengan batch tracking
- Manajemen diskon
- Kelola akun apoteker
- Kelola akun pelanggan
- Laporan penjualan dan keuangan

### Fitur Apoteker
- Manajemen stok obat
- Tambah pelanggan baru
- Lihat data obat dan supplier
- Tracking obat kadaluarsa

### Fitur Customer
- Registrasi dan login
- Browse produk dengan filter kategori
- Search obat berdasarkan nama, kode, atau komposisi
- Keranjang belanja dengan update quantity real-time
- Checkout dan pembayaran
- Riwayat pesanan

### Fitur Tambahan
- **Expiry Date Tracking**: Sistem tracking kadaluarsa per batch stok
- **Multi-Category Filter**: Filter produk dengan multiple kategori sekaligus
- **Real-time Cart**: Update quantity di keranjang tanpa reload halaman
- **Batch Management**: Kelola stok dengan tanggal kadaluarsa berbeda
- **Dashboard Alert**: Notifikasi obat yang mendekati kadaluarsa (90 hari)

---

## 📋 Persyaratan Sistem

Sebelum menginstall, pastikan sistem Anda memiliki:

- **PHP**: >= 8.1
- **Composer**: >= 2.0
- **MySQL**: >= 5.7 atau MariaDB >= 10.3
- **Node.js**: >= 16.x (opsional, untuk compile assets)
- **Web Server**: Apache/Nginx (XAMPP/Laragon untuk Windows)

### Extension PHP yang Diperlukan:
- OpenSSL
- PDO
- Mbstring
- Tokenizer
- XML
- Ctype
- JSON
- BCMath

---

## 🛠️ Instalasi

### 1. Clone atau Download Project

```bash
# Clone dari repository (jika menggunakan Git)
git clone https://github.com/yourusername/siapoteker-ujikom.git
cd siapoteker-ujikom

# Atau extract file ZIP ke folder htdocs/www
# Contoh: C:\xampp\htdocs\siapoteker-ujikom
```

### 2. Install Dependencies

```bash
# Install PHP dependencies menggunakan Composer
composer install

# Install Node dependencies (opsional, jika ingin compile assets)
npm install
```

### 3. Konfigurasi Environment

```bash
# Copy file .env.example menjadi .env
copy .env.example .env
# Untuk Linux/Mac: cp .env.example .env
```

Edit file `.env` dan sesuaikan konfigurasi database:

```env
APP_NAME="MediCare+"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost/siapoteker-ujikom/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=siapoteker_db
DB_USERNAME=root
DB_PASSWORD=
```

**Catatan untuk XAMPP:**
- Pastikan Apache dan MySQL sudah running
- Database name bisa disesuaikan (contoh: `siapoteker_db`)
- Username default: `root`
- Password default: kosong (biarkan kosong jika tidak ada password)

### 4. Generate Application Key

```bash
php artisan key:generate
```

Command ini akan menggenerate `APP_KEY` di file `.env` secara otomatis.

### 5. Buat Database

Buat database baru melalui phpMyAdmin atau MySQL CLI:

**Via phpMyAdmin:**
1. Buka `http://localhost/phpmyadmin`
2. Klik tab "Databases"
3. Masukkan nama database: `siapoteker_db`
4. Klik "Create"

**Via MySQL CLI:**
```sql
CREATE DATABASE siapoteker_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Jalankan Migration

Migration akan membuat semua tabel yang diperlukan:

```bash
php artisan migrate
```

**Tabel yang dibuat:**
- `users` - Data pengguna (admin, apoteker, customer)
- `categories` - Kategori obat
- `medicines` - Data obat
- `suppliers` - Data supplier
- `pembelian` - Data pembelian/stok dengan tanggal kadaluarsa
- `carts` & `cart_items` - Keranjang belanja
- `orders` & `order_items` - Data pesanan
- `discounts` - Data diskon
- `password_reset_tokens` - Token reset password
- `failed_jobs` - Log failed jobs
- `personal_access_tokens` - Token API

### 7. Jalankan Seeder

Seeder akan mengisi database dengan data dummy untuk testing:

```bash
php artisan db:seed
```

**Data yang di-generate:**

**User Accounts:**
- **Admin**
  - Email: `admin@medicare.com`
  - Password: `password`
  - Role: admin
  
- **Apoteker**
  - Email: `apoteker@medicare.com`
  - Password: `password`
  - Role: apoteker

- **10 Customer Dummy**
  - Random data menggunakan Faker
  - Password: `password`
  - Role: customer

**Master Data:**
- 10 Kategori obat (Analgesik, Antibiotik, Antihistamin, dll)
- 50 Data obat dengan stok dan harga
- 10 Supplier
- 15 Data diskon
- 20 Data pesanan dummy

### 8. Create Storage Link (Opsional)

Jika menggunakan file upload untuk foto obat:

```bash
php artisan storage:link
```

### 9. Set Permissions (Linux/Mac)

Jika menggunakan Linux/Mac, set permission untuk folder storage dan cache:

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 10. Jalankan Development Server

**Menggunakan PHP Built-in Server:**
```bash
php artisan serve
```
Akses aplikasi di: `http://localhost:8000`

**Menggunakan XAMPP:**
- Pastikan Apache sudah running
- Akses aplikasi di: `http://localhost/siapoteker-ujikom/public`

**Catatan:** Jika menggunakan XAMPP dan ingin URL tanpa `/public`, setup virtual host atau gunakan symlink.

---

## 🔐 Akun Default untuk Testing

Setelah seeder berhasil dijalankan, gunakan akun berikut untuk login:

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@medicare.com | password |
| Apoteker | apoteker@medicare.com | password |
| Customer | (gunakan registrasi atau akun faker) | password |

---

## 📁 Struktur Database

### Tabel Utama

**users**
- User accounts dengan 3 role: admin, apoteker, customer
- Field: id, name, email, password, role, phone, address

**medicines**
- Data obat lengkap dengan stok dan harga
- Field: id, code, name, category_id, composition, price, stock, description

**pembelian**
- History pembelian/stok dengan tracking kadaluarsa
- Field: id, medicine_id, supplier_id, jumlah_stok, harga_satuan, tanggal_pembelian, **tanggal_kadaluarsa**, keterangan

**categories**
- Kategori obat (Analgesik, Antibiotik, Vitamin, dll)

**suppliers**
- Data supplier dengan kontak lengkap

**orders & order_items**
- Data pesanan customer dengan detail item

**carts & cart_items**
- Keranjang belanja dengan multiple items

**discounts**
- Data diskon untuk obat tertentu

---

## 🎯 Penggunaan

### Login Pertama Kali

1. Buka aplikasi di browser
2. Klik "Login" atau langsung akses `/login`
3. Gunakan akun admin atau apoteker untuk testing fitur admin panel
4. Gunakan akun customer atau registrasi baru untuk testing fitur shopping

### Menu Admin

**Dashboard**: `/admin/dashboard`
- Statistik total obat, kategori, supplier
- Alert obat yang mendekati kadaluarsa (90 hari)
- Grafik dan laporan

**Master Data**:
- Kategori Obat: `/admin/categories`
- Master Obat: `/admin/medicines`
- Supplier: `/admin/suppliers`
- Diskon: `/admin/discounts`

**Manajemen Stok**:
- Kelola Stok: `/admin/pembelian`
- Detail Stock per Obat: `/admin/medicines/{id}/stock-detail`
- Hapus Batch Kadaluarsa dengan auto-reduce stock

**Manajemen User**:
- Akun Apoteker: `/admin/apoteker` (Admin only)
- Akun Pelanggan: `/admin/customers` (Admin + Apoteker)

### Menu Customer

**Shopping**:
- Browse Produk: `/products`
- Filter by Category (multiple selection)
- Search by name/code/composition
- Add to Cart dengan update quantity real-time
- Checkout: `/checkout`

**Account**:
- Profile: `/profile`
- Order History: `/orders`

---

## 🔧 Troubleshooting

### Error: "No application encryption key has been specified"
**Solusi:**
```bash
php artisan key:generate
```

### Error: "SQLSTATE[HY000] [1045] Access denied for user"
**Solusi:**
- Cek konfigurasi database di file `.env`
- Pastikan username dan password MySQL sudah benar
- Pastikan MySQL service sudah running

### Error: "Class 'App\Http\Controllers\...' not found"
**Solusi:**
```bash
composer dump-autoload
```

### Error: Storage link tidak work
**Solusi:**
```bash
# Hapus symlink lama jika ada
rm public/storage

# Buat ulang
php artisan storage:link
```

### Migration error: "Table already exists"
**Solusi:**
```bash
# Drop semua table dan migrate ulang
php artisan migrate:fresh

# Dengan seeder
php artisan migrate:fresh --seed
```

### XAMPP: 404 Not Found
**Solusi:**
- Pastikan `.htaccess` ada di folder `public/`
- Enable `mod_rewrite` di Apache
- Edit `httpd.conf`: `AllowOverride None` → `AllowOverride All`
- Restart Apache

### Tidak bisa login setelah seeder
**Solusi:**
- Pastikan seeder berhasil dengan cek tabel `users`
- Coba reset password via database:
```sql
UPDATE users SET password='$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE email='admin@medicare.com';
-- Password: password
```

---

## 📦 Reset Database (Fresh Install)

Jika ingin reset database dan mulai dari awal:

```bash
# Drop semua table, migrate ulang, dan jalankan seeder
php artisan migrate:fresh --seed
```

**Warning:** Command ini akan **menghapus semua data** di database!

---

## 🔄 Update Project

Jika ada update di project:

```bash
# Pull update dari repository
git pull origin main

# Update dependencies
composer update

# Jalankan migration baru (jika ada)
php artisan migrate

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

---

## 📝 Fitur Expiry Date Tracking

Sistem ini memiliki fitur tracking tanggal kadaluarsa per batch stok:

### Cara Kerja:
1. Saat tambah stok baru via menu "Kelola Stok"
2. Input tanggal kadaluarsa untuk batch tersebut
3. Sistem akan menampilkan alert di dashboard jika ada obat yang mendekati kadaluarsa (90 hari)
4. Admin dapat melihat detail batch di halaman "Detail Stok"
5. Batch yang kadaluarsa dapat dihapus dengan otomatis mengurangi stok total

### Color Code Status:
- 🔴 **Merah**: Sudah kadaluarsa
- 🟡 **Kuning**: Kurang dari 30 hari
- 🔵 **Biru**: 30-90 hari
- ✅ **Hijau**: Lebih dari 90 hari

---

## 🛒 Fitur Cart dengan Real-time Quantity Update

Customer dapat update quantity langsung di dropdown cart:
- Klik tombol **+** untuk tambah quantity
- Klik tombol **-** untuk kurangi quantity
- Minimum quantity: 1
- Subtotal otomatis update tanpa reload

---

## 👥 Role & Permission

| Fitur | Admin | Apoteker | Customer |
|-------|-------|----------|----------|
| Dashboard | ✅ | ✅ | ❌ |
| Master Obat (CRUD) | ✅ | ❌ (Read Only) | ❌ |
| Delete Obat | ✅ | ❌ | ❌ |
| Kategori (CRUD) | ✅ | ❌ | ❌ |
| Supplier (CRUD) | ✅ | ❌ | ❌ |
| Kelola Stok | ✅ | ✅ | ❌ |
| Diskon (CRUD) | ✅ | ❌ | ❌ |
| Kelola Apoteker | ✅ | ❌ | ❌ |
| Kelola Pelanggan | ✅ | ✅ | ❌ |
| Shopping | ✅ | ✅ | ✅ |
| Checkout | ✅ | ✅ | ✅ |

---

## 📚 Tech Stack

- **Backend**: Laravel 10.x
- **Database**: MySQL 8.0
- **Frontend**: Blade Templates, Vanilla JavaScript
- **CSS**: Custom CSS dengan responsive design
- **Icons**: Font Awesome 6.4.0
- **Authentication**: Laravel Auth dengan multi-role
- **Middleware**: Custom middleware untuk role-based access

---

## 📞 Support

Jika menemui kendala saat instalasi atau penggunaan:

1. Cek file log: `storage/logs/laravel.log`
2. Pastikan semua requirement terpenuhi
3. Pastikan migration dan seeder berhasil dijalankan
4. Cek konfigurasi `.env` sudah benar

---

## 📄 License

Project ini dibuat untuk keperluan ujikom/testing dan pembelajaran.

---

## 🎓 Credits

Developed with Laravel 10 Framework  
Built for Pharmacy Management System

---

**Selamat menggunakan MediCare+! 🎉**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
