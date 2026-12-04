
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #123b70, #3478c5);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 18px;
            box-shadow: 0 15px 45px rgba(0,0,0,.18);
        }

        .login-icon {
            width: 65px;
            height: 65px;
            border-radius: 18px;
            background: #e8f1ff;
            color: #1761b0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: 0 auto 18px;
        }
    </style>
</head>
<body>

<div class="card login-card">
    <div class="card-body p-4 p-md-5">

        <div class="text-center">
            <div class="login-icon">📚</div>
            <h3 class="fw-bold">Perpustakaan</h3>
            <p class="text-secondary mb-4">
                Silakan login untuk melanjutkan
            </p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('login') ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control form-control-lg"
                    placeholder="Masukkan email"
                    value="<?= esc(old('email') ?? '') ?>"
                    required
                    autocomplete="username"
                >
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control form-control-lg"
                    placeholder="Masukkan password"
                    required
                    autocomplete="current-password"
                >
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100">
                Login
            </button>
        </form>

        <p class="text-center text-secondary small mt-4 mb-0">
            Sistem Informasi Perpustakaan
        </p>

    </div>
</div>

</body>
</html>
