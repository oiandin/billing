<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Daftar Pelanggan</h2>
    <a href="<?php echo BASE_URL; ?>/customer/create" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Pelanggan
    </a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customers as $customer): ?>
                <tr>
                    <td><?php echo htmlspecialchars($customer['name']); ?></td>
                    <td><?php echo htmlspecialchars($customer['email']); ?></td>
                    <td><?php echo htmlspecialchars($customer['phone']); ?></td>
                    <td><?php echo htmlspecialchars($customer['address']); ?></td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>/customer/edit/<?php echo $customer['id']; ?>" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil-fill"></i> Edit
                        </a>
                        <a href="<?php echo BASE_URL; ?>/customer/delete/<?php echo $customer['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?');">
                            <i class="bi bi-trash-fill"></i> Hapus
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
