
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Dashboard Admin') ?> | PustakaPro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --ink: #263b40;
            --navy: #293f43;
            --green: #526d65;
            --brown: #a87854;
            --cream: #f4f0e7;
            --paper: #fffefa;
            --muted: #85877f;
            --line: #e9e4d9;
            --page: #f8f6f0;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--page);
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
        }

        /* SIDEBAR */

        .admin-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 260px;
            background: var(--paper);
            border-right: 1px solid var(--line);
            color: var(--ink);
            padding: 27px 18px;
            z-index: 1000;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 12px 30px;
            color: var(--ink);
            text-decoration: none;
        }

        .brand:hover {
            color: var(--green);
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 3px;
            display: grid;
            place-items: center;
            background: var(--navy);
            color: #f4eee0;
            font-size: 21px;
        }

        .brand-name {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 23px;
            font-weight: 600;
            letter-spacing: -.6px;
            line-height: 1.1;
        }

        .brand-sub {
            font-size: 9px;
            color: var(--muted);
            letter-spacing: 1.6px;
        }

        .sidebar-label {
            color: var(--brown);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 2px;
            padding: 16px 13px 9px;
            text-transform: uppercase;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 13px;
            margin: 3px 0;
            border-radius: 2px;
            color: #777a71;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .sidebar-link i { font-size: 14px; width: 18px; }

        .sidebar-link:hover {
            color: var(--navy);
            background: var(--cream);
        }

        .sidebar-link.active {
            color: var(--navy);
            background: var(--cream);
            box-shadow: inset 2px 0 var(--brown);
        }

        .sidebar-link.disabled {
            color: #b0ada3;
            cursor: not-allowed;
        }

        .sidebar-link.disabled:hover {
            color: #b0ada3;
            background: transparent;
        }

        .sidebar-bottom {
            border-top: 1px solid var(--line);
            margin-top: 30px;
            padding-top: 18px;
        }

        .sidebar-logout {
            display: flex;
            align-items: center;
            gap: 11px;
            width: 100%;
            padding: 11px 13px;
            border: 0;
            border-radius: 2px;
            background: transparent;
            color: #8c6256;
            font-size: 12px;
            font-weight: 600;
            text-align: left;
            transition: .2s;
        }

        .sidebar-logout i { font-size: 14px; width: 18px; }

        .sidebar-logout:hover {
            background: #f3e8e2;
            color: #7a5045;
        }

        /* MAIN */

        .admin-main {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .admin-topbar {
            height: 78px;
            background: var(--paper);
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 36px;
        }

        .topbar-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 18px;
            font-weight: 600;
            letter-spacing: -.4px;
        }

        .topbar-subtitle {
            color: var(--muted);
            font-size: 10px;
            letter-spacing: .4px;
        }

        .admin-content {
            padding: 32px 36px 45px;
            max-width: 1320px;
            width: 100%;
            margin: 0 auto;
            flex: 1;
        }

        .admin-footer {
            background: var(--paper);
            border-top: 1px solid var(--line);
            padding: 20px;
            color: #96958a;
            font-size: 10px;
            letter-spacing: .5px;
            text-align: center;
        }

        /* PROFILE */

        .profile-box {
            border-left: 1px solid var(--line);
            padding-left: 20px;
        }

        .profile-avatar {
            width: 37px;
            height: 37px;
            min-width: 37px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #e9e3d6;
            color: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: 16px;
        }

        .profile-name {
            max-width: 145px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            color: var(--ink);
            font-size: 12px;
            font-weight: 700;
        }

        .profile-role {
            font-size: 10px;
            color: var(--muted);
        }

        .mobile-toggle { display: none; }

        /* TYPOGRAPHY */

        .admin-main h1,
        .admin-main h2,
        .admin-main h3,
        .admin-main h4,
        .admin-main h5,
        .admin-main h6 {
            font-family: 'Playfair Display', Georgia, serif;
            font-weight: 600;
            letter-spacing: -.4px;
            color: var(--ink);
        }

        .admin-main .text-secondary,
        .admin-main .text-muted {
            color: var(--muted) !important;
        }

        /* BOOTSTRAP THEME OVERRIDES */

        .btn-primary {
            --bs-btn-bg: var(--navy);
            --bs-btn-border-color: var(--navy);
            --bs-btn-hover-bg: #3b595c;
            --bs-btn-hover-border-color: #3b595c;
            --bs-btn-active-bg: #3b595c;
            --bs-btn-active-border-color: #3b595c;
            --bs-btn-disabled-bg: var(--navy);
            --bs-btn-disabled-border-color: var(--navy);
            border-radius: 2px;
        }

        .btn-outline-primary {
            --bs-btn-color: var(--navy);
            --bs-btn-border-color: var(--navy);
            --bs-btn-hover-bg: var(--navy);
            --bs-btn-hover-border-color: var(--navy);
            --bs-btn-active-bg: var(--navy);
            --bs-btn-active-border-color: var(--navy);
            border-radius: 2px;
        }

        .btn-light {
            background: var(--paper);
            border-color: var(--line);
            color: var(--ink);
        }

        .text-primary { color: var(--green) !important; }
        .bg-primary { background-color: var(--green) !important; }
        .border-primary { border-color: var(--green) !important; }

        .card {
            background: var(--paper);
            border: 1px solid var(--line) !important;
            border-radius: 4px;
            box-shadow: none !important;
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--line);
        }

        .table {
            --bs-table-color: var(--ink);
            --bs-table-hover-color: var(--ink);
            --bs-table-hover-bg: #faf8f2;
        }

        .table > :not(caption) > * > * {
            border-bottom-color: var(--line);
        }

        .table thead th {
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .form-control,
        .form-select {
            border-color: var(--line);
            border-radius: 2px;
            color: var(--ink);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(82, 109, 101, .12);
        }

        .modal-content {
            border: 1px solid var(--line);
            border-radius: 4px;
        }

        .modal-header,
        .modal-footer {
            border-color: var(--line);
        }

        .alert {
            border-radius: 3px;
        }

        .alert-success {
            background: #e8efe6;
            border-color: #cfdcc9;
            color: #52745d;
        }

        .alert-danger {
            background: #f5e7e3;
            border-color: #e5cfc7;
            color: #a65348;
        }

        .alert-warning {
            background: #f5eddc;
            border-color: #e6d8ba;
            color: #92713d;
        }

        .badge.text-bg-warning {
            background: #f5eddc !important;
            color: #92713d !important;
        }

        .badge.text-bg-primary {
            background: #e6eff0 !important;
            color: #426b77 !important;
        }

        .badge.text-bg-danger {
            background: #f5e7e3 !important;
            color: #a65348 !important;
        }

        .badge.text-bg-success {
            background: #e8efe6 !important;
            color: #52745d !important;
        }

        .badge.text-bg-secondary {
            background: #efede6 !important;
            color: #85877f !important;
        }

        .pagination {
            --bs-pagination-color: var(--navy);
            --bs-pagination-active-bg: var(--navy);
            --bs-pagination-active-border-color: var(--navy);
            --bs-pagination-hover-color: var(--green);
        }

        @media (max-width: 991px) {
            .admin-sidebar { transform: translateX(-100%); transition: .25s; }
            .admin-sidebar.show { transform: translateX(0); }
            .admin-main { margin-left: 0; }
            .admin-topbar { padding: 0 20px; }
            .admin-content { padding: 25px 18px; }
            .mobile-toggle { display: inline-block; }
            .profile-box { padding-left: 14px; }
        }
    </style>
</head>
<body>

<?php
    $currentUrl = trim(uri_string(), '/');

    $isDashboard = $currentUrl === 'admin/dashboard';
    $isBuku = str_starts_with($currentUrl, 'admin/buku');
    $isKategori = str_starts_with($currentUrl, 'admin/kategori');
    $isDataAnggota = str_starts_with($currentUrl, 'admin/anggota');
    $isPeminjaman = $currentUrl === 'admin/peminjaman';
    $isPengembalian = $currentUrl === 'admin/pengembalian';
    $isLaporan = str_starts_with($currentUrl, 'admin/laporan');
    $isLog = str_starts_with($currentUrl, 'admin/log');
?>

<aside class="admin-sidebar" id="adminSidebar">
    <a href="<?= site_url('admin/dashboard') ?>" class="brand">
        <div class="brand-icon"><i class="bi bi-book-half"></i></div>
        <div>
            <div class="brand-name">PustakaPro</div>
            <div class="brand-sub">LIBRARY MANAGEMENT</div>
        </div>
    </a>

    <div class="sidebar-label">Menu Utama</div>
    <a href="<?= site_url('admin/dashboard') ?>"
       class="sidebar-link <?= $isDashboard ? 'active' : '' ?>">
        <i class="bi bi-grid-1x2-fill"></i> Dashboard
    </a>

    <div class="sidebar-label">Manajemen Perpustakaan</div>
    <a href="<?= site_url('admin/buku') ?>"
       class="sidebar-link <?= $isBuku ? 'active' : '' ?>">
        <i class="bi bi-book"></i> Data Buku
    </a>
    <a href="<?= site_url('admin/kategori') ?>"
       class="sidebar-link <?= $isKategori ? 'active' : '' ?>">
        <i class="bi bi-tags"></i> Kategori Buku
    </a>
    <a href="<?= site_url('admin/anggota') ?>"
       class="sidebar-link <?= $isDataAnggota ? 'active' : '' ?>">
        <i class="bi bi-people"></i> Data Anggota
    </a>

    <div class="sidebar-label">Transaksi</div>
    <a href="<?= site_url('admin/peminjaman') ?>"
       class="sidebar-link <?= $isPeminjaman ? 'active' : '' ?>">
        <i class="bi bi-arrow-left-right"></i> Peminjaman
    </a>
    <a href="<?= site_url('admin/pengembalian') ?>"
       class="sidebar-link <?= $isPengembalian ? 'active' : '' ?>">
        <i class="bi bi-journal-check"></i> Pengembalian
    </a>

    <div class="sidebar-label">Lainnya</div>
    <a href="<?= site_url('admin/laporan') ?>"
       class="sidebar-link <?= $isLaporan ? 'active' : '' ?>">
        <i class="bi bi-file-earmark-bar-graph"></i> Laporan
    </a>
    <a href="<?= site_url('admin/log') ?>"
       class="sidebar-link <?= $isLog ? 'active' : '' ?>">
        <i class="bi bi-clock-history"></i> Log Aktivitas
    </a>

    <div class="sidebar-bottom">
        <form action="<?= site_url('logout') ?>" method="post" id="logoutAdmin">
            <?= csrf_field() ?>
            <button type="submit" class="sidebar-logout">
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
                <div class="topbar-subtitle">PANEL ADMINISTRASI PERPUSTAKAAN</div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <div class="text-end d-none d-sm-block">
                <div class="profile-name"><?= esc(session()->get('nama') ?? 'Administrator') ?></div>
                <div class="profile-role">Administrator</div>
            </div>
            <div class="profile-avatar">
                <?= esc(strtoupper(substr(session()->get('nama') ?? 'A', 0, 1))) ?>
            </div>
        </div>
    </header>

    <main class="admin-content">
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="admin-footer">
        © <?= date('Y') ?> PUSTAKAPRO · SISTEM INFORMASI PERPUSTAKAAN
    </footer>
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
            confirmButtonColor: '#293f43',
            cancelButtonColor: '#a87854',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-3',
                confirmButton: 'rounded-2 px-4',
                cancelButton: 'rounded-2 px-4'
            }
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
