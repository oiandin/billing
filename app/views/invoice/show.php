<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3>Detail Invoice: <?php echo htmlspecialchars($invoice['invoice_number']); ?></h3>
        <a href="<?php echo BASE_URL; ?>/invoice" class="btn btn-secondary">
             <i class="bi bi-arrow-left"></i> Kembali ke Daftar Invoice
        </a>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <h4>Ditagihkan Kepada:</h4>
                <p>
                    <strong><?php echo htmlspecialchars($invoice['customer_name']); ?></strong><br>
                    <?php echo nl2br(htmlspecialchars($invoice['customer_address'])); ?><br>
                    <?php echo htmlspecialchars($invoice['customer_email']); ?><br>
                    <?php echo htmlspecialchars($invoice['customer_phone']); ?>
                </p>
            </div>
            <div class="col-md-6 text-md-end">
                <h4>Detail:</h4>
                <p>
                    <strong>No. Invoice:</strong> <?php echo htmlspecialchars($invoice['invoice_number']); ?><br>
                    <strong>Tanggal Invoice:</strong> <?php echo date('d M Y', strtotime($invoice['invoice_date'])); ?><br>
                    <strong>Jatuh Tempo:</strong> <?php echo date('d M Y', strtotime($invoice['due_date'])); ?><br>
                    <strong>Status:</strong> 
                    <span class="badge <?php echo $invoice['status'] == 'Lunas' ? 'bg-success' : 'bg-warning'; ?>">
                        <?php echo $invoice['status']; ?>
                    </span>
                </p>
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Produk/Jasa</th>
                    <th class="text-end">Jumlah</th>
                    <th class="text-end">Harga</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                    <td class="text-end"><?php echo $item['quantity']; ?></td>
                    <td class="text-end">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                    <td class="text-end">Rp <?php echo number_format($item['total'], 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="fw-bold">
                 <tr>
                    <td colspan="3" class="text-end">Total</td>
                    <td class="text-end">Rp <?php echo number_format($invoice['total_amount'], 0, ',', '.'); ?></td>
                </tr>
            </tfoot>
        </table>
        
        <?php if ($invoice['status'] == 'Belum Lunas'): ?>
        <hr>
        <div class="mt-4">
            <h4>Pembayaran</h4>
             <p>Klik tombol di bawah ini untuk menandai invoice ini sebagai "Lunas".</p>
            <form action="<?php echo BASE_URL; ?>/invoice/markAsPaid/<?php echo $invoice['id']; ?>" method="post" class="d-inline">
                 <button type="submit" class="btn btn-success">
                     <i class="bi bi-check-circle-fill"></i> Tandai Sudah Lunas
                 </button>
            </form>
            <!-- Contoh form pembayaran parsial sederhana -->
            <!-- 
            <form action="<?php echo BASE_URL; ?>/invoice/pay/<?php echo $invoice['id']; ?>" method="post" class="d-inline ms-2">
                <input type="number" name="amount" placeholder="Jumlah Bayar" required>
                <button type="submit" class="btn btn-info">Bayar Sebagian</button>
            </form>
            -->
        </div>
        <?php endif; ?>
    </div>
</div>
