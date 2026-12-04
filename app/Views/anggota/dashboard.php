
<?= $this->extend('layouts/anggota') ?>

<?= $this->section('content') ?>

<?php
    $nama = session()->get('nama') ?? 'Anggota';
    $namaDepan = explode(' ', trim($nama))[0];

    $sedangDipinjam = (int) ($sedangDipinjam ?? 0);
    $menunggu = (int) ($menunggu ?? 0);
    $dikembalikan = (int) ($dikembalikan ?? 0);
    $terlambat = (int) ($terlambat ?? 0);
?>

<style>
    .library-home {
        --ink: #222c35;
        --muted: #85877f;
        --navy: #243c43;
        --cream: #f4f0e7;
        --paper: #fffefa;
        --line: #e9e4d9;
        color: var(--ink);
        font-family: inherit;
    }

    .library-home * {
        box-sizing: border-box;
    }

    .library-home a {
        text-decoration: none;
    }

    /* HERO */
    .library-hero {
        background: var(--cream);
        border-radius: 5px;
        min-height: 350px;
        overflow: hidden;
        position: relative;
        display: flex;
        align-items: center;
        padding: 45px 48px;
    }

    .hero-content {
        width: 58%;
        position: relative;
        z-index: 2;
    }

    .hero-eyebrow {
        font-size: 10px;
        letter-spacing: 3px;
        color: #788078;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 23px;
    }

    .hero-title {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(37px, 5vw, 58px);
        line-height: 1.08;
        letter-spacing: -2px;
        color: #263b40;
        font-weight: 400;
        max-width: 510px;
        margin-bottom: 17px;
    }

    .hero-title em {
        color: #a2764e;
        font-weight: 400;
    }

    .hero-description {
        color: #74776f;
        font-size: 13px;
        line-height: 1.9;
        max-width: 390px;
        margin-bottom: 25px;
    }

    .hero-search {
        display: flex;
        max-width: 440px;
        background: #fffefa;
        padding: 5px;
        border: 1px solid #e6e0d4;
        border-radius: 3px;
    }

    .hero-search input {
        min-width: 0;
        flex: 1;
        border: 0;
        outline: none;
        background: transparent;
        padding: 10px 12px;
        font-size: 12px;
        color: var(--ink);
    }

    .hero-search button {
        background: var(--navy);
        border: 0;
        color: white;
        padding: 0 17px;
        font-size: 11px;
        letter-spacing: .5px;
        border-radius: 2px;
    }

    .hero-search button:hover {
        background: #36565c;
    }

    /* CSS BOOK ILLUSTRATION */
    .hero-art {
        position: absolute;
        width: 42%;
        height: 100%;
        right: 0;
        top: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #e9e3d6;
        overflow: hidden;
    }

    .art-circle {
        position: absolute;
        width: 290px;
        height: 290px;
        border: 1px solid rgba(36,60,67,.17);
        border-radius: 50%;
    }

    .art-circle::before {
        content: "";
        position: absolute;
        inset: 20px;
        border: 1px solid rgba(36,60,67,.12);
        border-radius: 50%;
    }

    .book-stack {
        position: relative;
        width: 230px;
        height: 235px;
        transform: rotate(-5deg);
    }

    .art-book {
        position: absolute;
        border-radius: 3px 7px 7px 3px;
        box-shadow: 8px 12px 18px rgba(40,45,38,.17);
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        overflow: hidden;
    }

    .art-book::before {
        content: "";
        position: absolute;
        left: 9px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: rgba(255,255,255,.25);
    }

    .art-book span {
        font-family: Georgia, serif;
        font-size: 17px;
        line-height: 1.35;
        padding: 12px;
        color: rgba(255,255,255,.9);
    }

    .book-one {
        width: 135px;
        height: 190px;
        background: #526d65;
        left: 12px;
        top: 26px;
        transform: rotate(-13deg);
    }

    .book-two {
        width: 135px;
        height: 195px;
        background: #a87854;
        left: 85px;
        top: 18px;
        transform: rotate(10deg);
    }

    .book-three {
        width: 132px;
        height: 190px;
        background: #344b56;
        left: 47px;
        top: 38px;
        transform: rotate(1deg);
    }

    .book-three span {
        font-size: 19px;
    }

    .art-caption {
        position: absolute;
        bottom: 23px;
        right: 25px;
        color: #74766e;
        font-size: 9px;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    /* SECTION */
    .library-section {
        margin-top: 37px;
    }

    .section-heading {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 25px;
        font-weight: 400;
        color: #293d40;
        letter-spacing: -.5px;
    }

    .section-subtitle {
        font-size: 11px;
        color: var(--muted);
    }

    .section-kicker {
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 2px;
        color: #a17a55;
        text-transform: uppercase;
        margin-bottom: 7px;
    }

    /* STATISTICS */
    .stats-panel {
        background: var(--paper);
        border: 1px solid var(--line);
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        margin-top: 17px;
    }

    .stat-item {
        padding: 21px 23px;
        border-right: 1px solid var(--line);
    }

    .stat-item:last-child {
        border-right: 0;
    }

    .stat-label {
        color: #85877f;
        font-size: 10px;
        margin-bottom: 10px;
    }

    .stat-number {
        font-family: Georgia, serif;
        font-size: 34px;
        line-height: 1;
        color: #293e42;
    }

    .stat-caption {
        color: #a0a096;
        font-size: 10px;
        margin-top: 8px;
    }

    .stat-item.late .stat-number {
        color: #b45d4d;
    }

    /* CONTENT PANELS */
    .library-panel {
        background: var(--paper);
        border: 1px solid var(--line);
        padding: 23px;
        height: 100%;
    }

    .panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 17px;
        border-bottom: 1px solid var(--line);
    }

    .panel-title {
        font-family: Georgia, serif;
        font-size: 21px;
        font-weight: 400;
        color: #293e42;
        margin: 0;
    }

    .panel-link {
        color: #8c765c;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .panel-link:hover {
        color: #293e42;
    }

    /* LOAN LIST */
    .loan-row {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 17px 0;
        border-bottom: 1px solid #eeeae2;
    }

    .loan-row:last-child {
        border-bottom: 0;
    }

    .loan-symbol {
        width: 42px;
        height: 48px;
        background: #e9e5da;
        color: #586b62;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 18px;
    }

    .loan-info {
        min-width: 0;
        flex: 1;
    }

    .loan-name {
        font-family: Georgia, serif;
        font-size: 14px;
        color: #34433f;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .loan-date {
        color: #9a9b91;
        font-size: 10px;
        margin-top: 6px;
    }

    .loan-status {
        flex-shrink: 0;
        font-size: 9px;
        letter-spacing: .3px;
        padding: 6px 9px;
        border-radius: 2px;
        font-weight: 700;
    }

    .status-menunggu {
        color: #92713d;
        background: #f5eddc;
    }

    .status-dipinjam {
        color: #426b77;
        background: #e6eff0;
    }

    .status-selesai {
        color: #52745d;
        background: #e8efe6;
    }

    .status-ditolak {
        color: #a65348;
        background: #f5e7e3;
    }

    .empty-state {
        padding: 42px 10px;
        text-align: center;
    }

    .empty-state i {
        font-size: 32px;
        color: #b5b1a5;
    }

    .empty-state h6 {
        font-family: Georgia, serif;
        font-size: 19px;
        font-weight: 400;
        margin-top: 15px;
    }

    .empty-state p {
        color: #929187;
        font-size: 11px;
    }

    /* SIDE PANEL */
    .side-feature {
        background: #293f43;
        color: #fff;
        padding: 25px;
        position: relative;
        overflow: hidden;
        min-height: 195px;
    }

    .side-feature::after {
        content: "P";
        position: absolute;
        right: 4px;
        bottom: -66px;
        font-family: Georgia, serif;
        font-size: 190px;
        line-height: 1;
        color: rgba(255,255,255,.045);
    }

    .side-feature > * {
        position: relative;
        z-index: 1;
    }

    .side-feature-label {
        color: #c6b89d;
        font-size: 9px;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .side-feature h4 {
        font-family: Georgia, serif;
        font-size: 25px;
        line-height: 1.3;
        font-weight: 400;
        margin: 17px 0 10px;
    }

    .side-feature p {
        color: #d0d7d0;
        font-size: 11px;
        line-height: 1.8;
        margin-bottom: 19px;
    }

    .side-feature a {
        display: inline-block;
        color: #293f43;
        background: #e8dfce;
        padding: 10px 15px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .side-reminder {
        margin-top: 15px;
        padding: 19px;
        border: 1px solid var(--line);
        background: #f0ede5;
    }

    .reminder-title {
        color: #34443e;
        font-family: Georgia, serif;
        font-size: 17px;
        margin-bottom: 8px;
    }

    .reminder-text {
        color: #818178;
        font-size: 11px;
        line-height: 1.8;
        margin: 0;
    }

    .library-footer {
        margin-top: 32px;
        padding-top: 17px;
        border-top: 1px solid var(--line);
        display: flex;
        justify-content: space-between;
        color: #a09f94;
        font-size: 10px;
        letter-spacing: .3px;
    }

    @media(max-width: 991px) {
        .hero-content {
            width: 65%;
        }

        .hero-art {
            width: 37%;
        }

        .book-stack {
            transform: scale(.8) rotate(-5deg);
        }
    }

    @media(max-width: 767px) {
        .library-hero {
            padding: 30px 23px;
            min-height: 0;
        }

        .hero-content {
            width: 100%;
        }

        .hero-title {
            font-size: 39px;
        }

        .hero-art {
            display: none;
        }

        .hero-search {
            max-width: none;
        }

        .stats-panel {
            grid-template-columns: repeat(2, 1fr);
        }

        .stat-item:nth-child(2) {
            border-right: 0;
        }

        .stat-item:nth-child(-n+2) {
            border-bottom: 1px solid var(--line);
        }

        .stat-item {
            padding: 17px;
        }

        .stat-number {
            font-size: 30px;
        }

        .library-panel {
            padding: 17px;
        }

        .library-footer {
            flex-direction: column;
            gap: 7px;
        }
    }
</style>

<div class="library-home">

    <!-- HERO -->
    <section class="library-hero">

        <div class="hero-content">
            <div class="hero-eyebrow">
                PustakaPro · Ruang Literasi
            </div>

            <h1 class="hero-title">
                Selamat datang,<br>
                <?= esc($namaDepan) ?>.
                <br>
                Mari temukan <em>cerita baru.</em>
            </h1>

            <p class="hero-description">
                Setiap buku menyimpan dunia yang berbeda.
                Temukan pengetahuan, inspirasi, dan bacaan
                berikutnya melalui koleksi perpustakaan kami.
            </p>

            <form action="<?= site_url('anggota/katalog') ?>"
                  method="get"
                  class="hero-search">

                <input type="text"
                       name="cari"
                       placeholder="Cari judul buku atau penulis..."
                       aria-label="Cari buku">

                <button type="submit">
                    <i class="bi bi-search me-1"></i>
                    CARI BUKU
                </button>
            </form>
        </div>

        <div class="hero-art">
            <div class="art-circle"></div>

            <div class="book-stack">
                <div class="art-book book-one">
                    <span>THE<br>ART OF<br>READING</span>
                </div>

                <div class="art-book book-two">
                    <span>KNOWLEDGE<br>&amp;<br>WISDOM</span>
                </div>

                <div class="art-book book-three">
                    <span>THE<br>WORLD OF<br>BOOKS</span>
                </div>
            </div>

            <div class="art-caption">A world within pages</div>
        </div>

    </section>

    <!-- STATISTICS -->
    <section class="library-section">

        <div class="d-flex justify-content-between align-items-end flex-wrap gap-2">
            <div>
                <div class="section-kicker">Personal overview</div>
                <h2 class="section-heading mb-1">Aktivitas perpustakaan</h2>
                <p class="section-subtitle mb-0">
                    Ringkasan aktivitas peminjaman akunmu.
                </p>
            </div>

            <span class="section-subtitle">
                <i class="bi bi-calendar3 me-1"></i>
                <?= date('d F Y') ?>
            </span>
        </div>

        <div class="stats-panel">

            <div class="stat-item">
                <div class="stat-label">Sedang dipinjam</div>
                <div class="stat-number">
                    <?= number_format($sedangDipinjam) ?>
                </div>
                <div class="stat-caption">Buku aktif</div>
            </div>

            <div class="stat-item">
                <div class="stat-label">Menunggu persetujuan</div>
                <div class="stat-number">
                    <?= number_format($menunggu) ?>
                </div>
                <div class="stat-caption">Pengajuan diproses</div>
            </div>

            <div class="stat-item">
                <div class="stat-label">Sudah dikembalikan</div>
                <div class="stat-number">
                    <?= number_format($dikembalikan) ?>
                </div>
                <div class="stat-caption">Transaksi selesai</div>
            </div>

            <div class="stat-item late">
                <div class="stat-label">Terlambat</div>
                <div class="stat-number">
                    <?= number_format($terlambat) ?>
                </div>
                <div class="stat-caption">Perlu diperhatikan</div>
            </div>

        </div>
    </section>

    <!-- MAIN CONTENT -->
    <section class="library-section">
        <div class="row g-4">

            <!-- RECENT ACTIVITY -->
            <div class="col-lg-8">
                <div class="library-panel">

                    <div class="panel-heading">
                        <div>
                            <div class="section-kicker mb-1">Your reading record</div>
                            <h3 class="panel-title">Peminjaman Terbaru</h3>
                        </div>

                        <a href="<?= site_url('anggota/katalog') ?>"
                           class="panel-link">
                            JELAJAHI BUKU
                            <i class="bi bi-arrow-up-right ms-1"></i>
                        </a>
                    </div>

                    <?php if (!empty($peminjamanTerbaru)): ?>

                        <?php foreach ($peminjamanTerbaru as $pinjam): ?>
                            <?php
                                $status = $pinjam['status'] ?? 'menunggu';
                                $jatuhTempo = $pinjam['tanggal_jatuh_tempo'] ?? null;

                                $sudahTerlambat = (
                                    $status === 'dipinjam' &&
                                    !empty($jatuhTempo) &&
                                    $jatuhTempo < date('Y-m-d')
                                );

                                if ($sudahTerlambat) {
                                    $statusLabel = 'Terlambat';
                                    $statusClass = 'status-ditolak';
                                } else {
                                    $statusLabel = match ($status) {
                                        'menunggu' => 'Menunggu',
                                        'disetujui' => 'Disetujui',
                                        'dipinjam' => 'Dipinjam',
                                        'ditolak' => 'Ditolak',
                                        'dikembalikan' => 'Selesai',
                                        default => ucfirst($status),
                                    };

                                    $statusClass = match ($status) {
                                        'menunggu' => 'status-menunggu',
                                        'disetujui', 'dipinjam' => 'status-dipinjam',
                                        'ditolak' => 'status-ditolak',
                                        'dikembalikan' => 'status-selesai',
                                        default => 'status-menunggu',
                                    };
                                }

                                $tanggalPinjam = $pinjam['tanggal_pinjam'] ?? null;
                            ?>

                            <div class="loan-row">

                                <div class="loan-symbol">
                                    <i class="bi bi-book"></i>
                                </div>

                                <div class="loan-info">
                                    <div class="loan-name">
                                        <?= esc($pinjam['judul'] ?? 'Buku') ?>
                                    </div>

                                    <div class="loan-date">
                                        Dipinjam:
                                        <?= !empty($tanggalPinjam)
                                            ? date('d M Y', strtotime($tanggalPinjam))
                                            : '-' ?>

                                        <span class="mx-1">·</span>

                                        Jatuh tempo:
                                        <?= !empty($jatuhTempo)
                                            ? date('d M Y', strtotime($jatuhTempo))
                                            : '-' ?>
                                    </div>
                                </div>

                                <span class="loan-status <?= $statusClass ?>">
                                    <?= esc($statusLabel) ?>
                                </span>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="empty-state">
                            <i class="bi bi-journal-bookmark"></i>

                            <h6>Belum ada catatan peminjaman</h6>

                            <p>
                                Aktivitas peminjamanmu akan ditampilkan di sini.
                            </p>

                            <a href="<?= site_url('anggota/katalog') ?>"
                               class="btn btn-sm mt-2"
                               style="background:#293f43;color:white;border-radius:2px;padding:10px 18px;font-size:10px">
                                TEMUKAN BUKU
                            </a>
                        </div>

                    <?php endif; ?>

                </div>
            </div>

            <!-- SIDEBAR CONTENT -->
            <div class="col-lg-4">

                <div class="side-feature">
                    <div class="side-feature-label">
                        Discover something new
                    </div>

                    <h4>
                        Ada banyak cerita yang belum kamu temukan.
                    </h4>

                    <p>
                        Jelajahi berbagai koleksi buku dan temukan
                        bacaan yang sesuai dengan minatmu.
                    </p>

                    <a href="<?= site_url('anggota/katalog') ?>">
                        LIHAT KOLEKSI
                        <i class="bi bi-arrow-up-right ms-1"></i>
                    </a>
                </div>

                <div class="side-reminder">
                    <div class="section-kicker mb-2">
                        Library reminder
                    </div>

                    <h4 class="reminder-title">
                        Informasi Peminjaman
                    </h4>

                    <?php if ($terlambat > 0): ?>

                        <p class="reminder-text">
                            Kamu memiliki <?= $terlambat ?> peminjaman
                            yang melewati tanggal jatuh tempo.
                            Segera perhatikan pengembalian bukumu.
                        </p>

                    <?php elseif ($menunggu > 0): ?>

                        <p class="reminder-text">
                            Ada <?= $menunggu ?> pengajuan yang masih
                            menunggu persetujuan admin perpustakaan.
                        </p>

                    <?php else: ?>

                        <p class="reminder-text">
                            Jaga buku yang kamu pinjam dan kembalikan
                            sesuai tanggal yang telah ditentukan.
                            Berbagi buku berarti berbagi pengetahuan.
                        </p>

                    <?php endif; ?>
                </div>

            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="library-footer">
        <span>PUSTAKAPRO · SISTEM INFORMASI PERPUSTAKAAN</span>
        <span>Ruang untuk menemukan pengetahuan.</span>
    </footer>

</div>

<?= $this->endSection() ?>
