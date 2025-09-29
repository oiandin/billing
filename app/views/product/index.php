<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Daftar Produk/Jasa</h2>
    <a href="<?php echo BASE_URL; ?>/product/create" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Produk
    </a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Nama Produk/Jasa</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                <tr>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td><?php echo htmlspecialchars($product['description']); ?></td>
                    <td>Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>/product/edit/<?php echo $product['id']; ?>" class="btn btn-sm btn-warning">
                             <i class="bi bi-pencil-fill"></i> Edit
                        </a>
                        <a href="<?php echo BASE_URL; ?>/product/delete/<?php echo $product['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                            <i class="bi bi-trash-fill"></i> Hapus
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
