<h2>Tambah Produk/Jasa Baru</h2>

<div class="card">
    <div class="card-body">
        <form action="<?php echo BASE_URL; ?>/product/store" method="post">
            <div class="mb-3">
                <label for="name" class="form-label">Nama Produk/Jasa</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Harga</label>
                <input type="number" class="form-control" id="price" name="price" step="0.01" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?php echo BASE_URL; ?>/product" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
