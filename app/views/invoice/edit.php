<?php require_once APPROOT . '/views/templates/header.php'; ?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Invoice #<?= htmlspecialchars($invoice['invoice_number']) ?></h2>
        <a href="<?= BASE_URL ?>/invoice/show/<?= $invoice['id'] ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Detail
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="<?= BASE_URL ?>/invoice/update/<?= $invoice['id'] ?>" method="post">
                <!-- Data Utama Invoice -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="customer_id" class="form-label">Pelanggan</label>
                        <select id="customer_id" name="customer_id" class="form-select" required>
                            <?php foreach ($customers as $customer) : ?>
                                <option value="<?= $customer['id'] ?>" <?= ($customer['id'] == $invoice['customer_id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($customer['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="invoice_date" class="form-label">Tanggal Invoice</label>
                        <input type="date" id="invoice_date" name="invoice_date" class="form-control" value="<?= $invoice['invoice_date'] ?>" required>
                    </div>
                </div>

                <hr>
                <h4 class="mb-3">Item Invoice</h4>
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 35%;">Produk / Jasa</th>
                            <th style="width: 15%;">Jumlah</th>
                            <th style="width: 20%;">Harga Satuan</th>
                            <th style="width: 20%;">Subtotal</th>
                            <th style="width: 10%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="invoice-items-container">
                        <!-- Item invoice akan dimuat di sini oleh JavaScript -->
                    </tbody>
                </table>
                <button type="button" id="add-item-btn" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Item</button>

                <div class="row justify-content-end mt-3">
                    <div class="col-md-4">
                        <div class="d-flex justify-content-between">
                            <h5>Total:</h5>
                            <h5 id="total-display">Rp 0</h5>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                    <a href="<?= BASE_URL ?>/invoice/show/<?= $invoice['id'] ?>" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Konversi data PHP ke JavaScript
        const products = <?= json_encode($products) ?>;
        const existingItems = <?= json_encode($items) ?>;

        // Ambil elemen DOM
        const itemsContainer = document.getElementById('invoice-items-container');
        const addItemBtn = document.getElementById('add-item-btn');
        const totalDisplay = document.getElementById('total-display');

        // Fungsi untuk membuat opsi dropdown produk
        const createProductOptions = (selectedProductId = null) => {
            let options = '<option value="" disabled>Pilih Produk</option>';
            products.forEach(product => {
                const isSelected = selectedProductId == product.id ? 'selected' : '';
                options += `<option value="${product.id}" data-price="${product.price}" ${isSelected}>${product.name}</option>`;
            });
            return options;
        };

        // Fungsi untuk memformat angka menjadi Rupiah
        const formatRupiah = (angka) => {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka);
        };

        // Fungsi untuk menambah baris item, baik kosong maupun yang sudah terisi
        const addItemRow = (item = null) => {
            const row = document.createElement('tr');
            const selectedProductId = item ? item.product_id : null;
            const quantity = item ? item.quantity : 1;
            const price = item ? item.price : 0;

            row.innerHTML = `
                <td>
                    <select class="form-select product-select" name="product_id[]" required>
                        ${createProductOptions(selectedProductId)}
                    </select>
                </td>
                <td>
                    <input type="number" class="form-control quantity" name="quantity[]" value="${quantity}" min="1" required>
                    <input type="hidden" class="price" name="price[]" value="${price}">
                </td>
                <td class="price-display">Rp 0</td>
                <td class="subtotal-display">Rp 0</td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-item"><i class="bi bi-x-lg"></i></button>
                </td>
            `;
            itemsContainer.appendChild(row);

            // Update tampilan harga & subtotal untuk baris ini
            const priceDisplay = row.querySelector('.price-display');
            const subtotalDisplay = row.querySelector('.subtotal-display');
            priceDisplay.textContent = formatRupiah(price);
            subtotalDisplay.textContent = formatRupiah(price * quantity);
        };

        // Fungsi untuk menghitung ulang semua total
        const updateCalculations = () => {
            let total = 0;
            itemsContainer.querySelectorAll('tr').forEach(row => {
                const price = parseFloat(row.querySelector('.price').value) || 0;
                const quantity = parseInt(row.querySelector('.quantity').value) || 0;
                const subtotal = price * quantity;
                row.querySelector('.subtotal-display').textContent = formatRupiah(subtotal);
                total += subtotal;
            });
            totalDisplay.textContent = formatRupiah(total);
        };

        // Event Delegation
        itemsContainer.addEventListener('input', function(e) {
            if (e.target.matches('.quantity')) {
                updateCalculations();
            }
        });

        itemsContainer.addEventListener('change', function(e) {
            if (e.target.matches('.product-select')) {
                const selectedOption = e.target.options[e.target.selectedIndex];
                const price = selectedOption.dataset.price || 0;
                const row = e.target.closest('tr');
                
                row.querySelector('.price').value = price;
                row.querySelector('.price-display').textContent = formatRupiah(price);
                updateCalculations();
            }
        });

        itemsContainer.addEventListener('click', function(e) {
            if (e.target.closest('.remove-item')) {
                e.target.closest('tr').remove();
                updateCalculations();
            }
        });

        // Event listener untuk tombol "Tambah Item"
        addItemBtn.addEventListener('click', () => addItemRow());

        // --- Logika Inti untuk Edit ---
        // Muat semua item yang sudah ada saat halaman dibuka
        if (existingItems && existingItems.length > 0) {
            existingItems.forEach(item => addItemRow(item));
        } else {
            // Jika tidak ada item sama sekali, tambahkan satu baris kosong
            addItemRow();
        }

        // Hitung total akhir setelah semua dimuat
        updateCalculations();
    });
</script>

<?php require_once APPROOT . '/views/templates/footer.php'; ?>
