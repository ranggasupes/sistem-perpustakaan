
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'Perpustakaan') ?> | PustakaPro</title>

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

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--page);
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
        }

        /* NAVBAR */

        .member-navbar {
            background: var(--paper);
            border-bottom: 1px solid var(--line);
            padding: 13px 0;
            z-index: 1000;
        }

        .member-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: var(--ink);
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 24px;
            font-weight: 600;
            letter-spacing: -.6px;
        }

        .member-brand:hover {
            color: var(--green);
        }

        .member-brand-icon {
            width: 39px;
            height: 39px;
            display: grid;
            place-items: center;
            background: var(--navy);
            color: #f4eee0;
            border-radius: 3px;
            font-size: 19px;
        }

        .member-nav-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 11px 13px;
            color: #777a71;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s ease;
            position: relative;
            white-space: nowrap;
        }

        .member-nav-link:hover {
            color: var(--green);
        }

        .member-nav-link.active {
            color: var(--navy);
        }

        .member-nav-link.active::after {
            content: "";
            height: 2px;
            position: absolute;
            bottom: 2px;
            left: 13px;
            right: 13px;
            background: var(--brown);
        }

        .member-nav-link i {
            font-size: 14px;
        }

        /* PROFILE */

        .member-profile {
            border-left: 1px solid var(--line);
            padding-left: 20px;
        }

        .member-avatar {
            width: 37px;
            height: 37px;
            min-width: 37px;
            display: grid;
            place-items: center;
            background: #e9e3d6;
            color: var(--navy);
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            border-radius: 50%;
        }

        .member-profile-name {
            max-width: 145px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            color: var(--ink);
            font-size: 12px;
        }

        .member-profile-role {
            font-size: 10px;
            color: var(--muted);
        }

        .member-logout {
            width: 35px;
            height: 35px;
            display: grid;
            place-items: center;
            background: transparent;
            border: 1px solid var(--line);
            color: #8c6256;
            border-radius: 3px;
            transition: .2s;
        }

        .member-logout:hover {
            background: #f3e8e2;
            border-color: #e5d2c7;
        }

        /* CONTENT */

        .member-container {
            width: 100%;
            max-width: 1320px;
            margin: 0 auto;
            padding: 38px 28px 55px;
            flex: 1;
        }

        /* FOOTER */

        .member-footer {
            background: var(--paper);
            border-top: 1px solid var(--line);
            padding: 20px;
            color: #96958a;
            font-size: 10px;
            letter-spacing: .5px;
            text-align: center;
        }

        /* BUTTONS */

        .btn-library {
            background: var(--navy);
            color: white;
            border: 1px solid var(--navy);
            border-radius: 2px;
        }

        .btn-library:hover {
            background: #3b595c;
            border-color: #3b595c;
            color: white;
        }

        /* ALERTS */

        .member-alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 16px;
            margin-bottom: 22px;
            border: 1px solid var(--line);
            border-radius: 3px;
            background: var(--paper);
            color: var(--ink);
            font-size: 12px;
            line-height: 1.7;
        }

        .member-alert i {
            font-size: 15px;
            margin-top: 1px;
        }

        .member-alert.success {
            background: #e8efe6;
            border-color: #cfdcc9;
            color: #52745d;
        }

        .member-alert.error {
            background: #f5e7e3;
            border-color: #e5cfc7;
            color: #a65348;
        }

        /* MOBILE */

        .navbar-toggler {
            border: 1px solid var(--line);
            border-radius: 3px;
            padding: 7px 10px;
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 3px rgba(82,109,101,.12);
        }

        .navbar-toggler-icon {
            filter: sepia(.5);
        }

        @media(max-width: 991px) {
            .member-navbar .navbar-nav {
                padding-top: 12px;
                border-top: 1px solid var(--line);
                margin-top: 14px !important;
            }

            .member-nav-link {
                width: 100%;
                padding: 12px 5px;
            }

            .member-nav-link.active::after {
                display: none;
            }

            .member-profile {
                padding: 15px 0 0;
                border-left: 0;
                border-top: 1px solid var(--line);
            }
        }

        @media(max-width: 767px) {
            .member-container {
                padding: 25px 15px 40px;
            }

            .member-brand {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<?php
    $currentUrl = trim(uri_string(), '/');
    $namaAnggota = session()->get('nama') ?? 'Anggota';

    $isDashboard = $currentUrl === 'anggota/dashboard';

    $isKatalog = $currentUrl === 'anggota/katalog'
        || str_starts_with($currentUrl, 'anggota/katalog/');

    $isPeminjaman = str_starts_with($currentUrl, 'anggota/peminjaman');
?>

<nav class="navbar navbar-expand-lg member-navbar sticky-top">
    <div class="container">

        <a href="<?= site_url('anggota/dashboard') ?>" class="member-brand">
            <span class="member-brand-icon">
                <i class="bi bi-book-half"></i>
            </span>
            PustakaPro
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#memberNav"
            aria-controls="memberNav"
            aria-expanded="false"
            aria-label="Buka navigasi">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="memberNav">

            <div class="navbar-nav ms-lg-5 me-auto mt-3 mt-lg-0">

                <a
                    class="member-nav-link <?= $isDashboard ? 'active' : '' ?>"
                    href="<?= site_url('anggota/dashboard') ?>">

                    <i class="bi bi-house-door"></i>
                    Beranda
                </a>

                <a
                    class="member-nav-link <?= $isKatalog ? 'active' : '' ?>"
                    href="<?= site_url('anggota/katalog') ?>">

                    <i class="bi bi-book"></i>
                    Katalog Buku
                </a>

                <a
                    class="member-nav-link <?= $isPeminjaman ? 'active' : '' ?>"
                    href="<?= site_url('anggota/peminjaman') ?>">

                    <i class="bi bi-journal-bookmark"></i>
                    Peminjaman Saya
                </a>

            </div>

            <div class="member-profile d-flex align-items-center gap-2 mt-3 mt-lg-0">

                <div class="member-avatar">
                    <?= esc(strtoupper(substr($namaAnggota, 0, 1))) ?>
                </div>

                <div class="me-2">
                    <div class="fw-bold member-profile-name">
                        <?= esc($namaAnggota) ?>
                    </div>

                    <div class="member-profile-role">
                        Anggota Perpustakaan
                    </div>
                </div>

                <form
                    action="<?= site_url('logout') ?>"
                    method="post"
                    id="logoutAnggota">

                    <?= csrf_field() ?>

                    <button
                        class="member-logout"
                        type="submit"
                        title="Keluar dari akun">

                        <i class="bi bi-box-arrow-right"></i>
                    </button>

                </form>

            </div>
        </div>
    </div>
</nav>

<main class="member-container">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="member-alert success">
            <i class="bi bi-check-circle"></i>
            <div><?= esc(session()->getFlashdata('success')) ?></div>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="member-alert error">
            <i class="bi bi-exclamation-circle"></i>
            <div><?= esc(session()->getFlashdata('error')) ?></div>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<footer class="member-footer">
    © <?= date('Y') ?> PUSTAKAPRO · SISTEM INFORMASI PERPUSTAKAAN
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.getElementById('logoutAnggota')?.addEventListener('submit', function (event) {
        event.preventDefault();

        const form = this;

        Swal.fire({
            title: 'Keluar dari akun?',
            text: 'Apakah kamu yakin ingin keluar dari PustakaPro?',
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
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
</script>

<?= $this->renderSection('scripts') ?>

</body>
</html>
