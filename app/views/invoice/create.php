<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Buat Invoice Baru</h2>
        <a href="<?= BASE_URL ?>/invoice" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="<?= BASE_URL ?>/invoice/store" method="post">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="customer_id" class="form-label">Pelanggan</label>
                        <select id="customer_id" name="customer_id" class="form-select" required>
                            <option value="" disabled selected>Pilih Pelanggan</option>
                            <?php foreach ($data['customers'] as $customer) : ?>
                                <option value="<?= $customer['id'] ?>"><?= htmlspecialchars($customer['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="invoice_date" class="form-label">Tanggal Invoice</label>
                        <input type="date" id="invoice_date" name="invoice_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label for="invoice_date" class="form-label">Tanggal Tenggat Waktu</label>
                        <input type="date" id="due_date" name="due_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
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
                    </tbody>
                </table>

                <button type="button" id="add-item-btn" class="btn btn-primary mb-3">
                    <i class="bi bi-plus-lg"></i> Tambah Item
                </button>

                <div class="row justify-content-end">
                    <div class="col-md-4">
                        <div class="d-flex justify-content-between">
                            <h5>Total:</h5>
                            <h5 id="total-display">Rp 0</h5>
                            <input type="hidden" name="total_amount" id="total_amount_input" value="0">
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="bi bi-save"></i> Simpan Invoice
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const products = <?= json_encode($data['products']) ?>;
        const itemsContainer = document.getElementById('invoice-items-container');
        const addItemBtn = document.getElementById('add-item-btn');
        const totalDisplay = document.getElementById('total-display');
        const totalAmountInput = document.getElementById('total_amount_input');

        const createProductOptions = (selectedProductId = null) => {
            let options = '<option value="" disabled selected>Pilih Produk</option>';
            products.forEach(product => {
                const isSelected = selectedProductId == product.id ? 'selected' : '';
                options += `<option value="${product.id}" data-price="${product.price}" ${isSelected}>${product.name}</option>`;
            });
            return options;
        };
        
        const addItemRow = () => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>
                    <select class="form-select product-select" name="product_id[]" required>
                        ${createProductOptions()}
                    </select>
                </td>
                <td>
                    <input type="number" class="form-control quantity" name="quantity[]" value="1" min="1" required>
                    <input type="hidden" class="price" name="price[]" value="0">
                </td>
                <td class="price-display">Rp 0</td>
                <td class="subtotal-display">Rp 0</td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-item"><i class="bi bi-x-lg"></i></button>
                </td>
            `;
            itemsContainer.appendChild(row);
        };

        const formatRupiah = (angka) => {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(angka);
        };
    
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
            totalAmountInput.value = total;
        };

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

        addItemBtn.addEventListener('click', addItemRow);
        addItemRow();
    });
</script>


