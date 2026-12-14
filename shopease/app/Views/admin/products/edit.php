<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Produk - ShopEase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-warning text-dark p-3">
            <h4 class="mb-0">Edit Produk</h4>
        </div>
        <div class="card-body p-4">
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= site_url('admin/products/update/' . $product['id_product']) ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="name" class="form-control" value="<?= old('name', $product['name']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="id_category" class="form-select" required>
                        <option value="">Pilih Kategori</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id_category'] ?>" <?= old('id_category', $product['id_category']) == $category['id_category'] ? 'selected' : '' ?>>
                                <?= esc($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="4"><?= old('description', $product['description']) ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="price" class="form-control" min="0" step="0.01" value="<?= old('price', $product['price']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stock" class="form-control" min="0" value="<?= old('stock', $product['stock']) ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status Produk</label>
                    <select name="status" class="form-select">
                        <option value="tersedia" <?= old('status', $product['status']) === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                        <option value="tidak_tersedia" <?= old('status', $product['status']) === 'tidak_tersedia' ? 'selected' : '' ?>>Tidak Tersedia</option>
                    </select>
                </div>

                <?php if (!empty($images)): ?>
                    <div class="mb-3">
                        <label class="form-label d-block">Gambar Tersimpan</label>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($images as $img): ?>
                                <img src="<?= base_url('uploads/products/' . esc($img['image'])) ?>" alt="Produk" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="mb-4">
                    <label class="form-label">Tambah Gambar Baru</label>
                    <input type="file" name="images[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple>
                    <small class="text-muted">Format JPG, PNG, WEBP. Maksimal 2 MB per gambar.</small>
                </div>

                <button type="submit" class="btn btn-primary">Update Produk</button>
                <a href="<?= site_url('admin/products') ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>