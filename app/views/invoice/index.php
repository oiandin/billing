<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Daftar Invoice</h2>
    <a href="<?php echo BASE_URL; ?>/invoice/create" class="btn btn-primary">
         <i class="bi bi-plus-lg"></i> Buat Invoice Baru
    </a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>No. Invoice</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($invoices as $invoice): ?>
                <tr>
                    <td><?php echo htmlspecialchars($invoice['invoice_number']); ?></td>
                    <td><?php echo htmlspecialchars($invoice['customer_name']); ?></td>
                    <td><?php echo date('d M Y', strtotime($invoice['invoice_date'])); ?></td>
                    <td>Rp <?php echo number_format($invoice['total_amount'], 0, ',', '.'); ?></td>
                    <td>
                        <span class="badge <?php echo $invoice['status'] == 'Lunas' ? 'bg-success' : 'bg-warning'; ?>">
                            <?php echo $invoice['status']; ?>
                        </span>
                    </td>
                    <td>
                    <a href="<?= BASE_URL ?>/invoice/show/<?= $invoice['id']; ?>" class="btn btn-info btn-sm" title="Lihat Detail">
                        <i class="bi bi-eye-fill"></i>
                    </a>
                    <a href="<?= BASE_URL ?>/invoice/edit/<?= $invoice['id']; ?>" class="btn btn-warning btn-sm" title="Edit Invoice">
                        <i class="bi bi-pencil-fill"></i>
                    </a>
                    <a href="<?= BASE_URL ?>/invoice/delete/<?= $invoice['id']; ?>" class="btn btn-danger btn-sm" title="Hapus Invoice" onclick="return confirm('Apakah Anda yakin?');">
                        <i class="bi bi-trash-fill"></i>
                    </a>
                </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
