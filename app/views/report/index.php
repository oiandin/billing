<h2>Laporan Invoice</h2>

<div class="card mb-4 mt-4">
    <div class="card-header">
        Filter Laporan
    </div>
    <div class="card-body">
        <form action="<?php echo BASE_URL; ?>/report/generate" method="post">
            <div class="row">
                <div class="col-md-4">
                    <label for="report_type" class="form-label">Jenis Laporan</label>
                    <select class="form-select" id="report_type" name="report_type" onchange="toggleFilter(this.value)">
                        <option value="customer" <?php echo (isset($report_type) && $report_type == 'customer') ? 'selected' : ''; ?>>Per Pelanggan</option>
                        <option value="status" <?php echo (isset($report_type) && $report_type == 'status') ? 'selected' : ''; ?>>Berdasarkan Status</option>
                    </select>
                </div>

                <div class="col-md-4" id="customer-filter">
                     <label for="customer_id" class="form-label">Pelanggan</label>
                     <select class="form-select" name="customer_id">
                         <option value="">Semua Pelanggan</option>
                         <?php foreach($customers as $customer): ?>
                            <option value="<?php echo $customer['id']; ?>"><?php echo htmlspecialchars($customer['name']); ?></option>
                         <?php endforeach; ?>
                     </select>
                </div>
                
                 <div class="col-md-4" id="status-filter" style="display: none;">
                     <label for="status" class="form-label">Status Invoice</label>
                     <select class="form-select" name="status">
                         <option value="Lunas">Lunas</option>
                         <option value="Belum Lunas">Belum Lunas</option>
                     </select>
                </div>
            </div>
            <div class="mt-3">
                 <button type="submit" class="btn btn-primary"><i class="bi bi-funnel-fill"></i> Tampilkan Laporan</button>
                 <button type="submit" name="export_csv" value="1" class="btn btn-success"><i class="bi bi-file-earmark-spreadsheet-fill"></i> Ekspor ke CSV</button>
            </div>
        </form>
    </div>
</div>


<?php if (isset($results) && !empty($results)): ?>
<div class="card">
    <div class="card-header">
        Hasil Laporan
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No Invoice</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Produk/Jasa</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['invoice_number']); ?></td>
                    <td><?php echo date('d M Y', strtotime($row['invoice_date'])); ?></td>
                    <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td>Rp <?php echo number_format($row['item_total'], 0, ',', '.'); ?></td>
                    <td>
                        <span class="badge <?php echo $row['status'] == 'Lunas' ? 'bg-success' : 'bg-warning'; ?>">
                            <?php echo $row['status']; ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php elseif (isset($results)): ?>
<div class="alert alert-info">
    Tidak ada data yang ditemukan untuk filter yang dipilih.
</div>
<?php endif; ?>


<script>
    function toggleFilter(value) {
        if (value === 'customer') {
            document.getElementById('customer-filter').style.display = 'block';
            document.getElementById('status-filter').style.display = 'none';
        } else {
            document.getElementById('customer-filter').style.display = 'none';
            document.getElementById('status-filter').style.display = 'block';
        }
    }
    // Initial call
    toggleFilter(document.getElementById('report_type').value);
</script>
