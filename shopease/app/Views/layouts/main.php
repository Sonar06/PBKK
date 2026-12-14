<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'ShopEase - Online Store') ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .hero-banner {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            border-radius: 1rem;
        }
        .card-product {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-product:hover {
            transform: translateY(-4px);
            box-shadow: 0 .5rem 1rem rgba(0,0,0,.1) !important;
        }
        .category-card:hover {
            border-color: #0d6efd !important;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary fs-4" href="<?= base_url('/') ?>">
                <i class="bi bi-bag-check-fill me-1"></i>ShopEase
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarShopEase">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarShopEase">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active fw-semibold" href="<?= base_url('/') ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('catalog') ?>">Katalog Produk</a>
                    </li>
                </ul>

                <!-- Form Pencarian -->
                <form class="d-flex me-3 my-2 my-lg-0" action="<?= base_url('catalog') ?>" method="get">
                    <div class="input-group">
                        <input class="form-control" type="search" name="q" placeholder="Cari produk..." aria-label="Search">
                        <button class="btn btn-outline-primary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>

                <!-- Keranjang & Auth -->
                <div class="d-flex align-items-center gap-2">
                    <a href="<?= base_url('cart') ?>" class="btn btn-outline-secondary position-relative">
                        <i class="bi bi-cart3"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            0
                        </span>
                    </a>

                    <?php if (session()->get('isLoggedIn')): ?>
                        <?php if (in_array(session()->get('role'), ['admin', 'operator'], true)): ?>
                            <a href="<?= site_url('admin/products') ?>" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-speedometer2 me-1"></i>Panel Admin
                            </a>
                        <?php endif; ?>

                        <span class="small text-muted d-none d-md-inline">
                            Halo, <strong><?= esc(session()->get('name') ?? 'User') ?></strong>
                        </span>

                        <form action="<?= site_url('logout') ?>" method="POST" class="d-inline">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-box-arrow-right me-1"></i>Logout
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="<?= site_url('login') ?>" class="btn btn-outline-primary">Masuk</a>
                        <a href="<?= site_url('register') ?>" class="btn btn-primary">Daftar</a>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="flex-grow-1 py-4">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white pt-5 pb-3 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="fw-bold"><i class="bi bi-bag-check-fill me-2"></i>ShopEase</h5>
                    <p class="text-secondary small">
                        Platform belanja online terpercaya untuk berbagai kebutuhan digital, elektronik, dan gaya hidup Anda.
                    </p>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold">Navigasi Cepat</h6>
                    <ul class="list-unstyled small">
                        <li><a href="<?= base_url('/') ?>" class="text-secondary text-decoration-none">Beranda</a></li>
                        <li><a href="<?= base_url('catalog') ?>" class="text-secondary text-decoration-none">Katalog Produk</a></li>
                        <li><a href="<?= base_url('cart') ?>" class="text-secondary text-decoration-none">Keranjang Belanja</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold">Layanan Pelanggan</h6>
                    <p class="text-secondary small mb-1"><i class="bi bi-envelope me-2"></i>support@shopease.id</p>
                    <p class="text-secondary small"><i class="bi bi-clock me-2"></i>Senin - Minggu, 08.00 - 21.00 WIB</p>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="text-center text-secondary small">
                &copy; <?= date('Y') ?> ShopEase Online Store. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>