
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Perpustakaan') ?> | PustakaPro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --blue: #4263eb;
            --dark: #1e293b;
            --muted: #8792a5;
            --bg: #f7f8fc;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--dark);
            font-family: 'DM Sans', sans-serif;
        }

        .member-navbar {
            background: white;
            border-bottom: 1px solid #edf0f5;
            padding: 14px 0;
        }

        .member-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--dark);
            font-weight: 800;
            font-size: 21px;
        }

        .member-brand-icon {
            height: 40px;
            width: 40px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: #e9efff;
            color: var(--blue);
            font-size: 21px;
        }

        .member-nav-link {
            color: #68758b;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            padding: 10px 13px;
            border-radius: 9px;
        }

        .member-nav-link:hover,
        .member-nav-link.active {
            color: var(--blue);
            background: #eff3ff;
        }

        .member-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--blue);
            color: white;
            display: grid;
            place-items: center;
            font-weight: 800;
        }

        .member-container {
            max-width: 1200px;
            margin: auto;
            padding: 35px 22px 60px;
        }

        .member-footer {
            background: white;
            border-top: 1px solid #edf0f5;
            padding: 22px;
            color: var(--muted);
            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 767px) {
            .member-container { padding: 25px 15px 45px; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg member-navbar sticky-top">
    <div class="container">
        <a href="<?= site_url('anggota/dashboard') ?>" class="member-brand">
            <span class="member-brand-icon"><i class="bi bi-book-half"></i></span>
            PustakaPro
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#memberNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="memberNav">
            <div class="navbar-nav ms-lg-5 me-auto mt-3 mt-lg-0">
                <a class="member-nav-link active" href="<?= site_url('anggota/dashboard') ?>">
                    <i class="bi bi-house-door me-1"></i> Beranda
                </a>
                <span class="member-nav-link text-secondary">
                    <i class="bi bi-collection me-1"></i> Katalog Buku
                </span>
                <span class="member-nav-link text-secondary">
                    <i class="bi bi-journal-bookmark me-1"></i> Peminjaman Saya
                </span>
            </div>

            <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                <div class="member-avatar">
                    <?= strtoupper(substr(session()->get('nama') ?? 'A', 0, 1)) ?>
                </div>
                <div class="me-2">
                    <div class="fw-bold small"><?= esc(session()->get('nama') ?? 'Anggota') ?></div>
                    <div class="text-secondary" style="font-size:11px">Anggota Perpustakaan</div>
                </div>

                <form action="<?= site_url('logout') ?>" method="post" id="logoutAnggota">
                    <?= csrf_field() ?>
                    <button class="btn btn-outline-danger btn-sm rounded-3" type="submit" title="Keluar">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<main class="member-container">
    <?= $this->renderSection('content') ?>
</main>

<footer class="member-footer">
    © <?= date('Y') ?> PustakaPro · Sistem Informasi Perpustakaan
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('logoutAnggota')?.addEventListener('submit', function (event) {
        event.preventDefault();
        const form = this;

        Swal.fire({
            title: 'Keluar dari akun?',
            text: 'Pastikan aktivitas peminjamanmu sudah selesai.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, keluar',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#4263eb'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
