<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product Management - ShopEase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-0">Product Management</h3>
            <p class="text-muted mb-0">Kelola katalog produk ShopEase</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= site_url('admin/categories') ?>" class="btn btn-outline-secondary">Kelola Kategori</a>
            <a href="<?= site_url('admin/products/create') ?>" class="btn btn-primary">+ Tambah Produk</a>
            <a href="<?= site_url('logout') ?>" class="btn btn-outline-danger">Logout</a>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $i => $product): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><strong><?= esc($product['name']) ?></strong></td>
                            <td><?= esc($product['category_name']) ?></td>
                            <td>Rp <?= number_format($product['price'], 0, ',', '.') ?></td>
                            <td><?= esc($product['stock']) ?></td>
                            <td>
                                <?php if ($product['status'] === 'tersedia'): ?>
                                    <span class="badge bg-success">Tersedia</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Tidak Tersedia</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= site_url('admin/products/edit/' . $product['id_product']) ?>" class="btn btn-warning btn-sm">Edit</a>
                                <form method="POST" action="<?= site_url('admin/products/delete/' . $product['id_product']) ?>" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($products)): ?>
                        <tr><td colspan="7" class="text-center text-muted">Belum ada data produk.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>