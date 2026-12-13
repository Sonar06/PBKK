<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container">

    <!-- 1. Banner Promosi -->
    <section class="hero-banner text-white p-4 p-md-5 mb-5 shadow-sm">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark mb-2 px-3 py-2 fw-semibold">Promo Spesial Pengguna Baru</span>
                <h1 class="display-5 fw-bold mb-3">Belanja Kebutuhan Harian Lebih Mudah di ShopEase</h1>
                <p class="lead mb-4 text-white-50">
                    Temukan ribuan produk pilihan dengan harga terbaik, proses pemesanan cepat, dan pengiriman aman ke seluruh Indonesia.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= base_url('catalog') ?>" class="btn btn-light btn-lg fw-semibold text-primary">
                        Jelajahi Katalog <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="#produk-terlaris" class="btn btn-outline-light btn-lg">
                        Lihat Produk Terlaris
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center">
                <i class="bi bi-shop display-1 opacity-75" style="font-size: 9rem;"></i>
            </div>
        </div>
    </section>

    <!-- 2. Kategori Produk -->
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Kategori Produk</h4>
            <a href="<?= base_url('catalog') ?>" class="text-decoration-none small fw-semibold">
                Lihat Semua Kategori <i class="bi bi-chevron-right"></i>
            </a>
        </div>
        <div class="row g-3">
            <?php foreach ($categories as $cat): ?>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="<?= base_url('catalog?category=' . esc($cat['slug'])) ?>" class="text-decoration-none text-dark">
                        <div class="card category-card h-100 text-center border shadow-sm py-3">
                            <div class="card-body p-2">
                                <div class="text-primary fs-2 mb-2">
                                    <i class="bi <?= esc($cat['icon']) ?>"></i>
                                </div>
                                <h6 class="card-title fw-semibold mb-1"><?= esc($cat['name']) ?></h6>
                                <small class="text-muted"><?= esc($cat['count']) ?> Produk</small>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 3. Produk Terbaru -->
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-0">Produk Terbaru</h4>
                <small class="text-muted">Koleksi terbaru yang baru saja tiba di toko kami</small>
            </div>
            <a href="<?= base_url('catalog?sort=latest') ?>" class="btn btn-outline-primary btn-sm">
                Lihat Semua
            </a>
        </div>
        <div class="row g-4">
            <?php foreach ($latest_products as $product): ?>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card card-product h-100 border-0 shadow-sm">
                        <img src="<?= esc($product['image']) ?>" class="card-img-top" alt="<?= esc($product['name']) ?>">
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-light text-primary border align-self-start mb-2">
                                <?= esc($product['category']) ?>
                            </span>
                            <h6 class="card-title fw-semibold">
                                <a href="<?= base_url('product/' . esc($product['slug'])) ?>" class="text-decoration-none text-dark">
                                    <?= esc($product['name']) ?>
                                </a>
                            </h6>
                            <p class="text-primary fw-bold fs-5 mt-auto mb-2">
                                Rp <?= number_format($product['price'], 0, ',', '.') ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Stok: <?= esc($product['stock']) ?></small>
                                <a href="<?= base_url('product/' . esc($product['slug'])) ?>" class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye me-1"></i>Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 4. Produk Terlaris -->
    <section id="produk-terlaris" class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-0">Produk Terlaris</h4>
                <small class="text-muted">Produk paling diminati pelanggan minggu ini</small>
            </div>
            <a href="<?= base_url('catalog?sort=bestseller') ?>" class="btn btn-outline-primary btn-sm">
                Lihat Semua
            </a>
        </div>
        <div class="row g-4">
            <?php foreach ($best_sellers as $item): ?>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card card-product h-100 border-0 shadow-sm">
                        <div class="position-relative">
                            <img src="<?= esc($item['image']) ?>" class="card-img-top" alt="<?= esc($item['name']) ?>">
                            <span class="badge bg-danger position-absolute top-0 end-0 m-2">
                                Terlaris
                            </span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <span class="badge bg-light text-secondary border align-self-start mb-2">
                                <?= esc($item['category']) ?>
                            </span>
                            <h6 class="card-title fw-semibold">
                                <a href="<?= base_url('product/' . esc($item['slug'])) ?>" class="text-decoration-none text-dark">
                                    <?= esc($item['name']) ?>
                                </a>
                            </h6>
                            <p class="text-primary fw-bold fs-5 mt-auto mb-2">
                                Rp <?= number_format($item['price'], 0, ',', '.') ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-success fw-semibold">
                                    <i class="bi bi-fire"></i> Terjual <?= esc($item['sold']) ?>
                                </small>
                                <a href="<?= base_url('product/' . esc($item['slug'])) ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-cart-plus me-1"></i>Beli
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

</div>
<?= $this->endSection() ?>