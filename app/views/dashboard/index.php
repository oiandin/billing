<?php require_once APPROOT . '/views/templates/header.php'; ?>

    <div class="container mt-2">
        <h2 class="mb-2">Selamat Datang, <?= htmlspecialchars($_SESSION['user_name']); ?>!</h2>
        <p class="lead mb-2">Ini adalah pusat kendali Anda. Kelola pelanggan, produk, dan invoice dengan mudah.</p>

        <div class="row g-3 justify-content-center">
            <div class="col-md-6 col-lg-3">
                <div class="card bg-primary text-white h-100 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-people-fill fs-1 mb-2"></i>
                        <h5 class="card-title"><?= $total_customers; ?></h5>
                        <p class="card-text">Total Pelanggan</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card bg-info text-white h-100 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-box-seam-fill fs-1 mb-2"></i>
                        <h5 class="card-title"><?= $total_products; ?></h5>
                        <p class="card-text">Total Produk</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card bg-success text-white h-100 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-check-circle-fill fs-1 mb-2"></i>
                        <h5 class="card-title">Rp <?= number_format($invoice_stats['total_paid'] ?? 0, 0, ',', '.'); ?></h5>
                        <p class="card-text">Total Lunas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card bg-warning text-dark h-100 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-hourglass-split fs-1 mb-2"></i>
                        <h5 class="card-title">Rp <?= number_format($invoice_stats['total_unpaid'] ?? 0, 0, ',', '.'); ?></h5>
                        <p class="card-text">Belum Lunas</p>
                    </div>
                </div>
            </div>
        </div>

    <div class="card mt-4">

        <div class="p-4 rounded-3">
            <h4>Fitur Utama Aplikasi</h4>
            <p>Aplikasi ini dirancang untuk membantu Anda mengelola bisnis dengan efisien. Berikut adalah beberapa fitur yang bisa Anda gunakan:</p>
            <ul>
                <li><strong>Manajemen Pelanggan:</strong> Tambah, lihat, ubah, dan hapus data pelanggan Anda.</li>
                <li><strong>Manajemen Produk/Jasa:</strong> Kelola semua produk atau jasa yang Anda tawarkan.</li>
                <li><strong>Pembuatan Invoice:</strong> Buat invoice profesional untuk pelanggan Anda dengan mudah dan cepat.</li>
                <li><strong>Pelaporan:</strong> Lihat laporan penjualan berdasarkan pelanggan atau status pembayaran dan ekspor ke format CSV.</li>
            </ul>
            <a href="<?= BASE_URL ?>/invoice/create" class="btn btn-primary btn-lg">Buat Invoice Baru &raquo;</a>
        </div>

    </div>
</div>