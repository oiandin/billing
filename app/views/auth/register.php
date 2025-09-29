<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Billing App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center" style="margin-top: 60px;">
            <div class="col-md-6">
                 <div class="text-center mb-4">
                    <h3><i class="bi bi-receipt-cutoff"></i> Billing App</h3>
                </div>
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="card-title text-center mb-4">Buat Akun Baru</h4>
                        <form action="<?= BASE_URL ?>/auth/register" method="post">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama</label>
                                <input type="text" name="name" class="form-control <?= (!empty($data['name_err'])) ? 'is-invalid' : ''; ?>" value="<?= $data['name']; ?>" required>
                                <div class="invalid-feedback"><?= $data['name_err']; ?></div>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" class="form-control <?= (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" value="<?= $data['email']; ?>" required>
                                <div class="invalid-feedback"><?= $data['email_err']; ?></div>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" name="password" class="form-control <?= (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" required>
                                <div class="invalid-feedback"><?= $data['password_err']; ?></div>
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Konfirmasi Password</label>
                                <input type="password" name="confirm_password" class="form-control <?= (!empty($data['confirm_password_err'])) ? 'is-invalid' : ''; ?>" required>
                                <div class="invalid-feedback"><?= $data['confirm_password_err']; ?></div>
                            </div>
                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-success">Register</button>
                            </div>
                             <div class="mt-3 text-center">
                                <small>Sudah punya akun? <a href="<?= BASE_URL ?>/auth/login">Login di sini</a></small>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>