# E-Commerce Sederhana (UTS Sistem Informasi Web)

Aplikasi E-Commerce berbasis **Laravel 11** yang dibangun untuk memenuhi Tugas Ujian Tengah Semester (UTS) mata kuliah Sistem Informasi Web. Aplikasi ini memisahkan hak akses antara pengguna biasa (User) dan pengelola (Admin), serta dilengkapi dengan fitur keranjang belanja berbasis _session_.

---

## Gambaran Umum (Project Overview)

Proyek ini mengimplementasikan konsep _Model-View-Controller_ (MVC) secara penuh dengan sistem autentikasi bawaan yang dimodifikasi. Aplikasi ini memungkinkan Admin untuk mengelola data produk beserta kategorinya melalui relasi _Many-to-Many_, sementara User dapat melihat katalog produk dan menyimpannya ke dalam keranjang belanja tanpa perlu login terlebih dahulu (menggunakan manajemen memori _Session_).

Desain antarmuka dibangun menggunakan **Bootstrap 5** dengan sistem _templating_ Blade (Master Layout).

---

## Fitur Utama (Features)

### 1. Autentikasi & Otorisasi

- **Register & Login:** Autentikasi manual dengan enkripsi _password_.
- **Role-Based Redirect:** Pemisahan halaman setelah login (Admin ke Dashboard, User ke Landing Page).
- **Middleware Protection:** Rute manajemen produk dilindungi ketat oleh _custom middleware_ `IsAdmin`.

### 2. Fitur Admin (Dashboard)

- **CRUD Produk:** Create, Read, Update, Delete data produk.
- **Manajemen Kategori:** Setiap produk dapat ditandai dengan lebih dari satu kategori (_Multiple Select_).
- **Sync & Attach:** Pembaruan relasi tabel pivot otomatis saat produk diedit.

### 3. Fitur User (Landing Page)

- **Katalog Produk:** Menampilkan daftar seluruh produk yang tersedia beserta harganya.
- **Label Kategori:** Menampilkan _badge_ kategori untuk masing-masing produk.

### 4. Keranjang Belanja (Cart)

- **Session-Based Cart:** Keranjang belanja disimpan di dalam _Session_ (tanpa membebani _database_).
- **Dynamic Quantity:** Menambahkan produk yang sama akan menambah kuantitasnya, bukan membuat baris baru.
- **Kalkulasi Total:** Perhitungan subtotal per produk dan total akhir pembayaran.
- **Hapus Item:** Kemampuan untuk mengeluarkan produk dari dalam keranjang.

---

## Struktur Direktori Penting (Directory Structure)

Fokus pengerjaan proyek ini berada pada beberapa direktori utama berikut:

```text
e-commerce
 ┣ app
 ┃ ┣ Http
 ┃ ┃ ┣ Controllers   # Logika bisnis (AuthController, ProductController, FrontController, CartController)
 ┃ ┃ ┗ Middleware    # Satpam aplikasi (IsAdmin.php)
 ┃ ┗ Models          # ORM & Relasi Antar Tabel (User, Product, Category)
 ┣ database
 ┃ ┣ migrations      # Skema tabel (users, products, categories, category_product)
 ┃ ┗ seeders         # Data awal (Akun Admin, User biasa, dan daftar Kategori)
 ┣ resources
 ┃ ┗ views
 ┃   ┣ admin         # Tampilan halaman CRUD khusus Admin
 ┃   ┣ auth          # Tampilan halaman Login & Register
 ┃   ┣ cart          # Tampilan isi keranjang belanja
 ┃   ┣ layouts       # Master Layout Bootstrap (app.blade.php)
 ┃   ┗ welcome.blade.php # Halaman utama (Katalog Produk)
 ┗ routes
   ┗ web.php         # Pendaftaran seluruh rute aplikasi
```
