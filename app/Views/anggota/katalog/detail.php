
<?= $this->extend('layouts/anggota') ?>

<?= $this->section('content') ?>

<?php
    $stok = (int) ($buku['stok_tersedia'] ?? 0);
    $totalStok = (int) ($buku['stok_total'] ?? 0);
    $tersedia = $stok > 0;

    $gambarAda = !empty($buku['gambar']) &&
        is_file(FCPATH . 'uploads/buku/' . $buku['gambar']);

    $persentaseStok = $totalStok > 0
        ? min(100, max(0, ($stok / $totalStok) * 100))
        : 0;
?>

<style>
    .book-detail-page {
        --ink: #263b40;
        --navy: #293f43;
        --green: #526d65;
        --brown: #a87854;
        --cream: #f4f0e7;
        --paper: #fffefa;
        --muted: #85877f;
        --line: #e9e4d9;

        color: var(--ink);
    }

    .book-detail-page a {
        text-decoration: none;
    }

    .detail-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        font-size: 11px;
        color: var(--muted);
        margin-bottom: 28px;
    }

    .detail-breadcrumb a {
        color: var(--green);
    }

    .detail-breadcrumb a:hover {
        color: var(--brown);
    }

    .detail-kicker {
        font-size: 10px;
        color: var(--brown);
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .detail-heading {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 34px;
        font-weight: 400;
        color: var(--navy);
        margin-bottom: 8px;
    }

    .detail-subheading {
        font-size: 12px;
        color: var(--muted);
        line-height: 1.8;
    }

    .detail-main {
        margin-top: 27px;
    }

    .detail-cover-wrap {
        background: #e9e3d6;
        min-height: 420px;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 25px;
        border: 1px solid #ded8ca;
    }

    .detail-cover-wrap img {
        max-width: 100%;
        width: 100%;
        height: 370px;
        object-fit: contain;
        filter: drop-shadow(8px 12px 12px rgba(0,0,0,.16));
    }

    .detail-cover-placeholder {
        color: #748078;
        text-align: center;
    }

    .detail-cover-placeholder i {
        font-size: 85px;
    }

    .detail-cover-placeholder div {
        font-family: Georgia, serif;
        font-size: 15px;
        margin-top: 13px;
    }

    .detail-cover-caption {
        background: var(--paper);
        border: 1px solid var(--line);
        border-top: 0;
        padding: 13px;
        text-align: center;
        font-size: 9px;
        color: var(--muted);
        letter-spacing: 1.2px;
    }

    .detail-information {
        background: var(--paper);
        border: 1px solid var(--line);
        padding: 28px;
        height: 100%;
    }

    .detail-category {
        display: inline-block;
        background: var(--cream);
        color: var(--brown);
        padding: 7px 10px;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .detail-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 10px;
        font-weight: 700;
        padding: 7px 10px;
    }

    .detail-status.available {
        color: #4c705b;
        background: #e9efe6;
    }

    .detail-status.unavailable {
        color: #a65348;
        background: #f5e7e3;
    }

    .detail-book-title {
        font-family: Georgia, 'Times New Roman', serif;
        color: var(--navy);
        font-size: clamp(27px, 3vw, 39px);
        font-weight: 400;
        line-height: 1.25;
        margin: 21px 0 15px;
    }

    .detail-author {
        font-size: 12px;
        color: var(--muted);
        padding-bottom: 22px;
        border-bottom: 1px solid var(--line);
    }

    .detail-author strong {
        display: block;
        color: var(--ink);
        font-size: 13px;
        margin-top: 5px;
    }

    .detail-description-heading {
        font-family: Georgia, serif;
        font-size: 19px;
        font-weight: 400;
        color: var(--navy);
        margin: 23px 0 10px;
    }

    .detail-description {
        color: #777b72;
        font-size: 12px;
        line-height: 1.9;
        white-space: pre-line;
    }

    .stock-box {
        margin-top: 25px;
        padding: 18px;
        background: #f5f2e9;
        border: 1px solid var(--line);
    }

    .stock-label {
        color: var(--muted);
        font-size: 10px;
        margin-bottom: 7px;
    }

    .stock-value {
        color: var(--green);
        font-family: Georgia, serif;
        font-size: 34px;
    }

    .stock-value.empty {
        color: #a65348;
    }

    .stock-progress {
        height: 5px;
        background: #e3dfd4;
        margin-top: 15px;
        overflow: hidden;
    }

    .stock-progress div {
        height: 100%;
        background: var(--green);
        transition: width .3s ease;
    }

    .detail-actions {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }

    .detail-back-button,
    .detail-borrow-button,
    .detail-disabled-button {
        padding: 13px 15px;
        text-align: center;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .5px;
        border-radius: 3px;
        flex: 1;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        transition: .2s;
        font-family: inherit;
    }

    .detail-back-button {
        border: 1px solid var(--line);
        color: var(--ink);
        background: var(--paper);
    }

    .detail-back-button:hover {
        background: var(--cream);
        color: var(--navy);
    }

    .detail-borrow-button {
        background: var(--navy);
        color: white;
        border: 1px solid var(--navy);
        cursor: pointer;
    }

    .detail-borrow-button:hover {
        background: var(--green);
        border-color: var(--green);
        color: white;
    }

    .detail-disabled-button {
        background: #e8e5dd;
        color: #929187;
        border: 1px solid #e8e5dd;
        cursor: not-allowed;
    }

    .bibliography-panel {
        margin-top: 25px;
        background: var(--paper);
        border: 1px solid var(--line);
        padding: 25px;
    }

    .bibliography-heading {
        font-family: Georgia, serif;
        font-size: 23px;
        font-weight: 400;
        color: var(--navy);
    }

    .bibliography-item {
        height: 100%;
        padding: 17px;
        background: #f8f6f0;
        border: 1px solid var(--line);
    }

    .bibliography-icon {
        color: var(--brown);
        font-size: 17px;
        margin-bottom: 13px;
    }

    .bibliography-label {
        color: var(--muted);
        font-size: 9px;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 7px;
    }

    .bibliography-value {
        color: var(--navy);
        font-family: Georgia, serif;
        font-size: 15px;
        overflow-wrap: anywhere;
    }

    .detail-reminder {
        margin-top: 20px;
        padding: 19px 22px;
        background: #e9e3d6;
        border-left: 3px solid var(--brown);
    }

    .detail-reminder h6 {
        font-family: Georgia, serif;
        color: var(--navy);
        font-size: 17px;
        font-weight: 400;
    }

    .detail-reminder p {
        color: #77796f;
        font-size: 11px;
        line-height: 1.8;
        margin: 0;
    }

    @media(max-width: 767px) {
        .detail-heading {
            font-size: 29px;
        }

        .detail-cover-wrap {
            min-height: 300px;
        }

        .detail-cover-wrap img {
            height: 260px;
        }

        .detail-information {
            padding: 20px;
        }

        .bibliography-panel {
            padding: 18px;
        }

        .detail-actions {
            flex-direction: column;
        }

        .detail-back-button,
        .detail-borrow-button,
        .detail-disabled-button {
            width: 100%;
            min-height: 43px;
        }
    }
</style>

<div class="book-detail-page">

    <!-- BREADCRUMB -->
    <div class="detail-breadcrumb">
        <a href="<?= site_url('anggota/dashboard') ?>">
            Beranda
        </a>

        <i class="bi bi-chevron-right"></i>

        <a href="<?= site_url('anggota/katalog') ?>">
            Katalog Buku
        </a>

        <i class="bi bi-chevron-right"></i>

        <span>Detail Koleksi</span>
    </div>

    <!-- HEADING -->
    <div>
        <div class="detail-kicker">
            PustakaPro · Library Collection
        </div>

        <h1 class="detail-heading">
            Detail Koleksi
        </h1>

        <p class="detail-subheading mb-0">
            Informasi lengkap mengenai buku yang tersedia di perpustakaan.
        </p>
    </div>

    <!-- MAIN INFORMATION -->
    <div class="row g-4 detail-main">

        <div class="col-lg-4">

            <div class="detail-cover-wrap">

                <?php if ($gambarAda): ?>

                    <img
                        src="<?= base_url('uploads/buku/' . $buku['gambar']) ?>"
                        alt="<?= esc($buku['judul']) ?>">

                <?php else: ?>

                    <div class="detail-cover-placeholder">
                        <i class="bi bi-book-half"></i>
                        <div>Sampul belum tersedia</div>
                    </div>

                <?php endif; ?>

            </div>

            <div class="detail-cover-caption">
                PUSTAKAPRO · BOOK COLLECTION
            </div>

        </div>

        <div class="col-lg-8">

            <div class="detail-information">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                    <span class="detail-category">
                        <?= esc($buku['nama_kategori'] ?? 'Tanpa Kategori') ?>
                    </span>

                    <?php if ($tersedia): ?>

                        <span class="detail-status available">
                            <i class="bi bi-check-circle"></i>
                            TERSEDIA
                        </span>

                    <?php else: ?>

                        <span class="detail-status unavailable">
                            <i class="bi bi-x-circle"></i>
                            STOK HABIS
                        </span>

                    <?php endif; ?>

                </div>

                <h2 class="detail-book-title">
                    <?= esc($buku['judul']) ?>
                </h2>

                <div class="detail-author">
                    <i class="bi bi-person me-1"></i>
                    Ditulis oleh

                    <strong>
                        <?= esc($buku['penulis'] ?: 'Penulis tidak diketahui') ?>
                    </strong>
                </div>

                <h3 class="detail-description-heading">
                    Tentang Buku
                </h3>

                <p class="detail-description">
                    <?= esc($buku['deskripsi'] ?: 'Belum ada deskripsi untuk buku ini.') ?>
                </p>

                <!-- STOCK -->
                <div class="stock-box">

                    <div class="d-flex justify-content-between align-items-end gap-3">

                        <div>
                            <div class="stock-label">
                                Ketersediaan koleksi
                            </div>

                            <div class="stock-value <?= $tersedia ? '' : 'empty' ?>">
                                <?= $stok ?>

                                <span style="font-family:inherit;font-size:12px;color:#85877f">
                                    dari <?= $totalStok ?> buku
                                </span>
                            </div>
                        </div>

                        <div class="text-end">
                            <div class="stock-label">
                                Status peminjaman
                            </div>

                            <strong style="font-size:11px;color:<?= $tersedia ? '#526d65' : '#a65348' ?>">
                                <?= $tersedia ? 'Dapat dipinjam' : 'Belum tersedia' ?>
                            </strong>
                        </div>

                    </div>

                    <div class="stock-progress">
                        <div style="width:<?= $persentaseStok ?>%"></div>
                    </div>

                </div>

                <!-- ACTIONS -->
                <div class="detail-actions">

                    <a href="<?= site_url('anggota/katalog') ?>"
                       class="detail-back-button">
                        <i class="bi bi-arrow-left"></i>
                        KEMBALI
                    </a>

                    <?php if ($tersedia): ?>

                        <form
                            action="<?= site_url('anggota/peminjaman/ajukan') ?>"
                            method="post"
                            id="formAjukanPeminjaman"
                            style="flex:1;"
                        >
                            <?= csrf_field() ?>

                            <input
                                type="hidden"
                                name="buku_id"
                                value="<?= esc($buku['id']) ?>"
                            >

                            <button
                                type="submit"
                                class="detail-borrow-button w-100"
                            >
                                <i class="bi bi-bookmark-plus"></i>
                                AJUKAN PEMINJAMAN
                            </button>
                        </form>

                    <?php else: ?>

                        <button
                            type="button"
                            class="detail-disabled-button"
                            disabled
                        >
                            <i class="bi bi-x-circle"></i>
                            STOK HABIS
                        </button>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

    <!-- BIBLIOGRAPHY -->
    <div class="bibliography-panel">

        <div class="detail-kicker mb-2">
            Book identification
        </div>

        <h3 class="bibliography-heading mb-4">
            Informasi Bibliografi
        </h3>

        <div class="row g-3">

            <div class="col-6 col-md-3">
                <div class="bibliography-item">
                    <div class="bibliography-icon">
                        <i class="bi bi-building"></i>
                    </div>

                    <div class="bibliography-label">Penerbit</div>

                    <div class="bibliography-value">
                        <?= esc($buku['penerbit'] ?: '-') ?>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="bibliography-item">
                    <div class="bibliography-icon">
                        <i class="bi bi-calendar3"></i>
                    </div>

                    <div class="bibliography-label">Tahun Terbit</div>

                    <div class="bibliography-value">
                        <?= esc($buku['tahun_terbit'] ?: '-') ?>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="bibliography-item">
                    <div class="bibliography-icon">
                        <i class="bi bi-upc-scan"></i>
                    </div>

                    <div class="bibliography-label">Nomor ISBN</div>

                    <div class="bibliography-value">
                        <?= esc($buku['isbn'] ?: '-') ?>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="bibliography-item">
                    <div class="bibliography-icon">
                        <i class="bi bi-bookmark"></i>
                    </div>

                    <div class="bibliography-label">Kategori</div>

                    <div class="bibliography-value">
                        <?= esc($buku['nama_kategori'] ?? 'Tanpa Kategori') ?>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- REMINDER -->
    <div class="detail-reminder">
        <h6>
            <i class="bi bi-info-circle me-2"></i>
            Informasi Peminjaman
        </h6>

        <p>
            Pastikan stok buku tersedia sebelum mengajukan peminjaman.
            Pengajuan akan diperiksa oleh admin perpustakaan.
            Jaga kondisi buku dan kembalikan sesuai tanggal jatuh tempo
            agar koleksi dapat dimanfaatkan anggota lainnya.
        </p>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('formAjukanPeminjaman');

    if (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            Swal.fire({
                title: 'Ajukan Peminjaman?',
                text: 'Kamu akan mengajukan peminjaman buku ini. Pengajuan akan diperiksa oleh admin perpustakaan.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Ajukan',
                cancelButtonText: 'Periksa Lagi',
                confirmButtonColor: '#526D65',
                cancelButtonColor: '#A87854',
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    }

});
</script>

<?= $this->endSection() ?>
