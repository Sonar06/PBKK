<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Category Management - ShopEase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-0">Category Management</h3>
            <p class="text-muted mb-0">Kelola kategori produk ShopEase</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= site_url('admin/products') ?>" class="btn btn-outline-secondary">Kelola Produk</a>
            <a href="<?= site_url('admin/categories/create') ?>" class="btn btn-primary">+ Tambah Kategori</a>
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
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $i => $cat): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><strong><?= esc($cat['name']) ?></strong></td>
                            <td><code><?= esc($cat['slug']) ?></code></td>
                            <td><?= esc($cat['description'] ?? '-') ?></td>
                            <td>
                                <a href="<?= site_url('admin/categories/edit/' . $cat['id_category']) ?>" class="btn btn-warning btn-sm">Edit</a>
                                <form method="POST" action="<?= site_url('admin/categories/delete/' . $cat['id_category']) ?>" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($categories)): ?>
                        <tr><td colspan="5" class="text-center text-muted">Belum ada data kategori.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>