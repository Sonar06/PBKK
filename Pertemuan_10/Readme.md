# ShopEase — E-Commerce Landing Page (CodeIgniter 4)

Landing page E-Commerce untuk studi kasus **ShopEase – Online Store** yang dibangun menggunakan **CodeIgniter 4 (MVC)**, **Bootstrap 5**, dan **Bootstrap Icons**. Tahap pertama ini berfokus pada modifikasi *Routing*, *Controller*, dan *View* untuk menyajikan antarmuka halaman utama pelanggan (banner promosi, kategori, produk terbaru, produk terlaris, dan navigasi).

---

## Struktur Utama

```text
shopease/
├── app/
│   ├── Config/
│   │   ├── App.php
│   │   ├── Paths.php
│   │   └── Routes.php          # Pemetaan URL ke Controller
│   ├── Controllers/
│   │   ├── BaseController.php
│   │   └── HomeController.php  # Penyedia data & pengendali Landing Page
│   └── Views/
│       ├── layouts/
│       │   └── main.php        # Template utama (Navbar, Footer, Bootstrap 5)
│       └── frontend/
│           └── home.php        # Konten utama Landing Page
├── public/
│   ├── index.php
│   └── .htaccess
├── composer.json
├── env
└── README.md
```

---

## Detail Fungsi & Objek Komponen (MVC)

### 1. Routing (`app/Config/Routes.php`)
Mengatur arah akses URL menggunakan objek `$routes` dengan metode `GET`:
* **`/` (`HomeController::index`)**: Rute akar untuk menampilkan halaman *Landing Page*.
* **`catalog` (`ProductController::index`)**: Rute *placeholder* untuk halaman katalog produk dan hasil pencarian (`?q=`) atau filter kategori (`?category=`).
* **`product/(:segment)` (`ProductController::detail/$1`)**: Rute dinamis menggunakan *segment* untuk menangkap `slug` produk menuju halaman detail.
* **`cart`, `login`, `register`**: Rute *placeholder* navigasi agar tombol pada *navbar* dapat diakses tanpa *error 404*.

### 2. Controller (`app/Controllers/HomeController.php`)
Kelas turunan `BaseController` yang menyiapkan struktur data (*dummy data*) melalui method `index()` sebelum diintegrasikan ke database MySQL:
* **`$data['title']`**: String judul halaman dinamis untuk tag `<title>` pada peramban.
* **`$data['categories']`**: Array asosiatif berisi daftar kategori produk (`name`, `slug`, `icon`, `count`) untuk dirender menjadi kartu kategori.
* **`$data['latest_products']`**: Array daftar produk terbaru (`name`, `slug`, `category`, `price`, `stock`, `image`).
* **`$data['best_sellers']`**: Array daftar produk terlaris (`name`, `slug`, `category`, `price`, `sold`, `image`) dengan indikator jumlah terjual.
* **`view('frontend/home', $data)`**: Fungsi bawaan CI4 untuk mengirim seluruh objek data ke lapisan tampilan.

### 3. View (`layouts/main.php` & `frontend/home.php`)
Menerapkan sistem *View Layouts* CodeIgniter 4 agar struktur HTML modular dan mudah dikembangkan ke tahap berikutnya:
* **`layouts/main.php` (Master Layout)**:
  * Memuat aset **Bootstrap 5.3** & **Bootstrap Icons**.
  * **Navbar**: Berisi logo merek (`base_url()`), menu navigasi, form pencarian produk, ikon keranjang belanja dengan *badge* jumlah item, serta tombol *Masuk* & *Daftar*.
  * **`renderSection('content')`**: Area dinamis tempat halaman anak dirender.
  * **Footer**: Informasi deskripsi toko, tautan cepat, dan kontak layanan pelanggan.
* **`frontend/home.php` (Landing Page)**:
  * **Hero Banner**: Bagian promosi utama dengan tombol *Call-to-Action* (CTA) menuju katalog dan produk terlaris.
  * **Kategori Produk**: Iterasi (`foreach`) objek `$categories` menjadi kartu interaktif dengan tautan terfilter ke katalog.
  * **Produk Terbaru & Terlaris**: Grid kartu produk responsif (4 kolom di desktop, 1–2 kolom di mobile) dengan format harga Rupiah (`number_format()`) serta proteksi XSS menggunakan helper `esc()`.

---

## Cara Menjalankan Project

1. Pastikan **PHP >= 8.1** dan **Composer** (atau XAMPP/Laragon) sudah terpasang.
2. Instal dependensi CodeIgniter 4:
   ```bash
   composer install
   ```
3. Salin file `env` menjadi `.env` dan sesuaikan `app.baseURL`:
   ```bash
   cp env .env
   ```
4. Jalankan server pengembangan CodeIgniter 4:
   ```bash
   php spark serve
   ```
5. Buka browser dan akses `http://localhost:8080`.

---

## Dokumentasi Tangkapan Layar 

![screenshot](Screenshot.png)


[source code](../shopease/)