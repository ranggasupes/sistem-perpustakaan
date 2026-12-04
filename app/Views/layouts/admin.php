
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Dashboard Admin') ?> | PustakaPro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #14213d;
            --navy-light: #1d3157;
            --blue: #4263eb;
            --bg: #f4f6fb;
            --text: #202b40;
            --muted: #8993a7;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        .admin-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 260px;
            background: var(--navy);
            color: white;
            padding: 27px 18px;
            z-index: 1000;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 12px 30px;
            color: white;
            text-decoration: none;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            background: #4263eb;
            font-size: 22px;
        }

        .brand-name { font-size: 19px; font-weight: 800; letter-spacing: -.5px; }
        .brand-sub { font-size: 10px; color: #aebbd3; letter-spacing: 1.3px; }

        .sidebar-label {
            color: #8291ad;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 16px 13px 9px;
            text-transform: uppercase;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            margin: 4px 0;
            border-radius: 10px;
            color: #c3cde0;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .sidebar-link i { font-size: 17px; width: 20px; }

        .sidebar-link:hover,
        .sidebar-link.active {
            color: white;
            background: var(--navy-light);
        }

        .sidebar-link.active {
            box-shadow: inset 3px 0 #6685ff;
        }

        .sidebar-bottom {
            border-top: 1px solid #2c3b58;
            margin-top: 30px;
            padding-top: 18px;
        }

        .admin-main {
            margin-left: 260px;
            min-height: 100vh;
        }

        .admin-topbar {
            height: 78px;
            background: white;
            border-bottom: 1px solid #e9edf4;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 36px;
        }

        .topbar-title { font-size: 14px; font-weight: 700; }
        .topbar-subtitle { color: var(--muted); font-size: 11px; }

        .admin-content {
            padding: 32px 36px 45px;
            max-width: 1600px;
            margin: auto;
        }

        .profile-avatar {
            width: 39px;
            height: 39px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            color: white;
            background: #4263eb;
            font-weight: 800;
        }

        .mobile-toggle { display: none; }

        @media (max-width: 991px) {
            .admin-sidebar { transform: translateX(-100%); transition: .25s; }
            .admin-sidebar.show { transform: translateX(0); }
            .admin-main { margin-left: 0; }
            .admin-topbar { padding: 0 20px; }
            .admin-content { padding: 25px 18px; }
            .mobile-toggle { display: inline-block; }
        }
    </style>
</head>
<body>

<aside class="admin-sidebar" id="adminSidebar">
    <a href="<?= site_url('admin/dashboard') ?>" class="brand">
        <div class="brand-icon"><i class="bi bi-book-half"></i></div>
        <div>
            <div class="brand-name">PustakaPro</div>
            <div class="brand-sub">LIBRARY MANAGEMENT</div>
        </div>
    </a>

    <div class="sidebar-label">Menu Utama</div>
    <a href="<?= site_url('admin/dashboard') ?>" class="sidebar-link active">
        <i class="bi bi-grid-1x2-fill"></i> Dashboard
    </a>

    <div class="sidebar-label">Manajemen Perpustakaan</div>
    <div class="sidebar-link text-white-50">
        <i class="bi bi-book"></i> Data Buku
        <span class="ms-auto small">Segera</span>
    </div>
    <div class="sidebar-link text-white-50">
        <i class="bi bi-tags"></i> Kategori Buku
        <span class="ms-auto small">Segera</span>
    </div>
    <div class="sidebar-link text-white-50">
        <i class="bi bi-people"></i> Data Anggota
        <span class="ms-auto small">Segera</span>
    </div>

    <div class="sidebar-label">Transaksi</div>
    <div class="sidebar-link text-white-50">
        <i class="bi bi-arrow-left-right"></i> Peminjaman
        <span class="ms-auto small">Segera</span>
    </div>
    <div class="sidebar-link text-white-50">
        <i class="bi bi-journal-check"></i> Pengembalian
        <span class="ms-auto small">Segera</span>
    </div>

    <div class="sidebar-label">Lainnya</div>
    <div class="sidebar-link text-white-50">
        <i class="bi bi-file-earmark-bar-graph"></i> Laporan
        <span class="ms-auto small">Segera</span>
    </div>
    <div class="sidebar-link text-white-50">
        <i class="bi bi-clock-history"></i> Log Aktivitas
        <span class="ms-auto small">Segera</span>
    </div>

    <div class="sidebar-bottom">
        <form action="<?= site_url('logout') ?>" method="post" id="logoutAdmin">
            <?= csrf_field() ?>
            <button type="submit" class="sidebar-link border-0 bg-transparent w-100 text-start">
                <i class="bi bi-box-arrow-left"></i> Keluar dari Sistem
            </button>
        </form>
    </div>
</aside>

<div class="admin-main">
    <header class="admin-topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-light mobile-toggle" id="sidebarToggle" type="button">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div>
                <div class="topbar-title"><?= esc($title ?? 'Dashboard') ?></div>
                <div class="topbar-subtitle">Panel Administrasi Perpustakaan</div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="text-end d-none d-sm-block">
                <div class="fw-bold small"><?= esc(session()->get('nama') ?? 'Administrator') ?></div>
                <div class="text-secondary" style="font-size:11px">Administrator</div>
            </div>
            <div class="profile-avatar">
                <?= strtoupper(substr(session()->get('nama') ?? 'A', 0, 1)) ?>
            </div>
        </div>
    </header>

    <main class="admin-content">
        <?= $this->renderSection('content') ?>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('sidebarToggle')?.addEventListener('click', function () {
        document.getElementById('adminSidebar').classList.toggle('show');
    });

    document.getElementById('logoutAdmin')?.addEventListener('submit', function (event) {
        event.preventDefault();
        const form = this;

        Swal.fire({
            title: 'Keluar dari akun?',
            text: 'Kamu akan mengakhiri sesi administrator.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, keluar',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#4263eb',
            cancelButtonColor: '#8993a7'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
