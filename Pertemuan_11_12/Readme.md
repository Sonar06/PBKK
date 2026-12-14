# ShopEase — Authentication System & Product Management (CodeIgniter 4) Week 11 & 12

**Nama**: Khairan Cherokee Musthofa  
**NRP**: 5025241215  
**Mata Kuliah**: PBKK C  

Laporan implementasi gabungan untuk modul **Authentication System** (Registrasi, Login, Session, Role-Based Access Control, & Logout) dan **Product Management** (CRUD Kategori, CRUD Produk, & Upload Gambar) pada aplikasi **ShopEase – Online Store** menggunakan **CodeIgniter 4 (MVC)**, **MySQL**, dan **Bootstrap 5**.

## Struktur Utama

```
shopease/
├── app/
│   ├── Config/
│   │   ├── Filters.php                                 # Registrasi alias AuthFilter
│   │   └── Routes.php                                  # Rute Auth (GET/POST) & grup rute Admin/Operator
│   ├── Controllers/
│   │   ├── BaseController.php                          # Aktifkan helper url & form
│   │   ├── AuthController.php                          # Proses register, store, login, authenticate, logout
│   │   └── Admin/
│   │       ├── CategoryController.php                  # CRUD Kategori produk
│   │       └── ProductController.php                   # CRUD Produk & upload multi-gambar
│   ├── Database/
│   │   ├── Migrations/
│   │   │   ├── 2026-12-14-000001_CreateUsersTable.php
│   │   │   ├── 2026-12-14-000002_CreateCategoriesTable.php
│   │   │   ├── 2026-12-14-000003_CreateProductsTable.php
│   │   │   └── 2026-12-14-000004_CreateProductImagesTable.php
│   │   └── Seeds/
│   │       └── DatabaseSeeder.php                      # Data awal akun (admin, operator, customer), kategori, & produk
│   ├── Filters/
│   │   └── AuthFilter.php                              # Proteksi halaman berdasarkan status login & role
│   ├── Models/
│   │   ├── UserModel.php                               # Akses tabel users
│   │   ├── CategoryModel.php                           # Akses tabel categories
│   │   ├── ProductModel.php                            # Akses tabel products
│   │   └── ProductImageModel.php                       # Akses tabel product_images
│   └── Views/
│       ├── layouts/
│       │   └── main.php                                # Navbar dinamis (status login & form POST Logout)
│       ├── auth/
│       │   ├── login.php                               # Form login pengguna
│       │   └── register.php                            # Form registrasi customer (nama, email, telepon, alamat, password)
│       └── admin/
│           ├── categories/
│           │   ├── index.php                           # Daftar kategori
│           │   ├── create.php                          # Form tambah kategori
│           │   └── edit.php                            # Form ubah kategori
│           └── products/
│               ├── index.php                           # Daftar produk & status stok
│               ├── create.php                          # Form tambah produk & upload gambar
│               └── edit.php                            # Form ubah produk & galeri gambar tersimpan
└── public/
    └── uploads/
        └── products/                                   # Direktori penyimpanan file gambar produk
```

## Detail Fungsi & Objek Komponen

### 1. Database Migrations & Seeder
* **Migrations (`app/Database/Migrations/`)**: Membangun skema database `db_shopease` secara terprogram melalui *Forge* (`$this->forge`):
  * `users`: Menyimpan `id_user`, `name`, `email` (unik), `password` (hash), `role` (`customer`, `admin`, `operator`), `phone`, `address`, serta timestamps.
  * `categories`: Menyimpan data kategori produk (`id_category`, `name`, `slug`, `description`).
  * `products`: Menyimpan data produk (`id_product`, `id_category` sebagai *Foreign Key*, `name`, `slug`, `description`, `price`, `stock`, `status`).
  * `product_images`: Menyimpan daftar gambar produk (`id_image`, `id_product` dengan relasi `ON DELETE CASCADE`, `image`, `is_primary`).
* **DatabaseSeeder (`app/Database/Seeds/DatabaseSeeder.php`)**: Mengisi data awal secara aman tanpa duplikasi untuk akun uji coba (`admin@shopease.id`, `operator@shopease.id`, `customer@shopease.id`), kategori awal, dan contoh produk beserta gambar utama.

### 2. Models & BaseController
* **`BaseController`**: Mengaktifkan helper `['url', 'form']` secara global agar fungsi `site_url()`, `old()`, dan `csrf_field()` tersedia di seluruh view.
* **`UserModel`**: Mengelola akses ke tabel `users` (`id_user`) dengan `$allowedFields` mencakup `name`, `email`, `password`, `role`, `phone`, dan `address`.
* **`CategoryModel`, `ProductModel`, `ProductImageModel`**: Mengelola akses data masing-masing entitas katalog produk beserta pencatatan waktu (`$useTimestamps`).

### 3. Authentication System & Otorisasi
* **`AuthController`**:
  * `register()` & `store()`: Menampilkan form registrasi publik dengan role bawaan `customer`, memvalidasi input (email unik, password minimal 8 karakter, konfirmasi password cocok), dan mengenkripsi password menggunakan `password_hash(..., PASSWORD_DEFAULT)`.
  * `login()` & `authenticate()`: Memvalidasi kredensial, memverifikasi password menggunakan `password_verify()`, meregenerasi session ID (`session()->regenerate(true)`), menyimpan data sesi (`isLoggedIn`, `user_id`, `name`, `email`, `role`), dan mengarahkan pengguna sesuai peran (`admin`/`operator` ke `/admin/products`, `customer` ke `/`).
  * `logout()`: Menghancurkan sesi aktif (`session()->destroy()`) dan mengarahkan pengguna kembali ke halaman `/login`.
* **`AuthFilter`**: Memeriksa status `isLoggedIn` serta peran pengguna (`admin` / `operator`) sebelum mengizinkan akses ke rute terlindungi.

### 4. Product & Category Management (`app/Controllers/Admin/`)
* **`CategoryController`**: Menangani CRUD kategori (`index`, `create`, `store`, `edit`, `update`, `delete`) dan mencegah penghapusan kategori yang masih memiliki produk terkait.
* **`ProductController`**:
  * `index()`: Menampilkan daftar produk beserta nama kategorinya menggunakan operasi `join()`.
  * `store()` & `update()`: Memvalidasi input produk, membentuk `slug` otomatis dengan `url_title()`, dan menyimpan perubahan.
  * `saveImages()`: Memvalidasi tipe MIME (`image/jpeg`, `image/png`, `image/webp`) serta ukuran maksimal 2 MB, menghasilkan nama file acak (`getRandomName()`), dan menyimpannya ke `public/uploads/products/`.
  * `delete()`: Menghapus file gambar fisik dari direktori server (`unlink()`) sebelum menghapus data produk dari database.

### 5. Routing (`app/Config/Routes.php`)
* **Rute Autentikasi**: `GET/POST register`, `GET/POST login`, dan `POST logout` (dilengkapi proteksi CSRF).
* **Grup Rute Admin & Operator**: Seluruh endpoint CRUD `products` dan `categories` dikelompokkan dalam `$routes->group('admin', ['filter' => 'auth:admin,operator'])`.

## Cara Menjalankan Project

1. Pastikan database `db_shopease` sudah dibuat di MySQL dan konfigurasi `.env` telah disesuaikan.
2. Jalankan migrasi tabel untuk membuat seluruh struktur database:
   ```bash
   php spark migrate
   ```
3. Isi data awal akun, kategori, dan produk menggunakan seeder:
   ```bash
   php spark db:seed DatabaseSeeder
   ```
4. Jalankan server pengembangan CodeIgniter 4:
   ```bash
   php spark serve
   ```
5. Buka `http://localhost:8080` di browser dan uji dengan akun berikut:
   * **Admin**: `admin@shopease.id` / `admin123`
   * **Operator**: `operator@shopease.id` / `operator123`
   * **Customer**: `customer@shopease.id` / `customer123`

## Dokumentasi Tangkapan Layar (Screenshot)

### 1. Halaman Registrasi & Login

- Register
![ss1](src/Screenshot1.png)

- Login
![ss2](src/Screenshot2.png)

### 2. Tampilan admin dan customer

- admin

![ss3](src/Screenshot3.png)

- customer
![ss4](src/Screenshot4.png)