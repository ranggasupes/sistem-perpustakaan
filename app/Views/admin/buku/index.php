<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<style>
    .book-page {
        color: #293F43;
    }

    .book-page .page-title {
        font-family: Georgia, serif;
        font-weight: 700;
        letter-spacing: -.5px;
    }

    .book-page .page-subtitle {
        color: #85877F;
        font-size: 14px;
    }

    .book-page .btn-primary {
        background: #526D65;
        border-color: #526D65;
    }

    .book-page .btn-primary:hover {
        background: #40584F;
        border-color: #40584F;
    }

    .book-page .card {
        border: 1px solid #E9E4D9 !important;
        border-radius: 14px;
    }

    .book-page .form-control,
    .book-page .form-select {
        border-color: #E9E4D9;
        border-radius: 9px;
        min-height: 42px;
    }

    .book-page .form-control:focus,
    .book-page .form-select:focus {
        border-color: #526D65;
        box-shadow: 0 0 0 3px rgba(82,109,101,.12);
    }

    .book-page .table thead th {
        background: #F4F0E7;
        color: #526D65;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .5px;
        font-weight: 700;
        padding: 14px 12px;
        border-bottom: 1px solid #E9E4D9;
    }

    .book-page .table tbody td {
        padding: 14px 12px;
        border-color: #F0EDE5;
    }

    .book-page .book-cover {
        width: 55px;
        height: 75px;
        object-fit: cover;
        border-radius: 7px;
        background: #F4F0E7;
    }

    .book-page .genre-badge {
        display: inline-block;
        padding: 5px 9px;
        margin: 2px 2px 3px 0;
        border-radius: 6px;
        background: #E8EEE9;
        color: #526D65;
        font-size: 11px;
        font-weight: 600;
    }

    .book-page .stock-badge {
        background: #E8EEE9;
        color: #526D65;
        padding: 6px 9px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
    }

    .book-page .genre-option {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 10px 12px;
        height: 100%;
        border: 1px solid #E9E4D9;
        border-radius: 9px;
        cursor: pointer;
        transition: .2s;
        background: #FFFEFA;
    }

    .book-page .genre-option:hover {
        border-color: #526D65;
        background: #F4F0E7;
    }

    .book-page .genre-option:has(input:checked) {
        border-color: #526D65;
        background: #E8EEE9;
    }

    .book-page .genre-option input {
        accent-color: #526D65;
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .book-page .genre-option span {
        font-size: 13px;
        color: #293F43;
        font-weight: 500;
    }

    .book-page .genre-selection {
        background: #F8F6F0;
        border: 1px solid #E9E4D9;
        border-radius: 11px;
        padding: 14px;
    }

    /* SCROLL MODAL TAMBAH DAN EDIT */
    #modalTambah,
    [id^="modalEdit"] {
        overflow-y: auto !important;
    }

    #modalTambah .modal-dialog,
    [id^="modalEdit"] .modal-dialog {
        max-width: 850px;
        margin: 20px auto;
    }

    #modalTambah .modal-content,
    [id^="modalEdit"] .modal-content {
        display: block !important;
        height: auto !important;
        max-height: none !important;
        overflow: visible !important;
        border: none;
        border-radius: 15px;
    }

    #modalTambah .modal-content form,
    [id^="modalEdit"] .modal-content form {
        display: block !important;
        height: auto !important;
        overflow: visible !important;
    }

    #modalTambah .modal-body,
    [id^="modalEdit"] .modal-body {
        display: block !important;
        height: auto !important;
        max-height: calc(100vh - 230px) !important;
        overflow-y: scroll !important;
        overflow-x: hidden !important;
        padding: 22px;
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
    }

    #modalTambah .modal-header,
    #modalTambah .modal-footer,
    [id^="modalEdit"] .modal-header,
    [id^="modalEdit"] .modal-footer {
        position: relative;
        z-index: 2;
        background: #F8F6F0;
    }

    .book-page .modal-header {
        border-bottom: 1px solid #E9E4D9;
        padding: 18px 22px;
    }

    .book-page .modal-footer {
        border-top: 1px solid #E9E4D9;
        padding: 15px 22px;
    }

    .book-page .btn-outline-secondary {
        border-color: #D8D3C8;
        color: #526D65;
    }

    .book-page .btn-outline-secondary:hover {
        background: #F4F0E7;
        color: #293F43;
    }

    .book-page .empty-state {
        padding: 55px 20px;
        text-align: center;
        color: #85877F;
    }

    .book-page .empty-state i {
        font-size: 42px;
        color: #A87854;
    }

    .book-page .section-label {
        font-size: 12px;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: .6px;
        color: #526D65;
    }

    .book-page .btn-warning {
        background: #F2E5D8;
        border-color: #F2E5D8;
        color: #A87854;
    }

    .book-page .btn-danger {
        background: #F8E9E5;
        border-color: #F8E9E5;
        color: #A34E42;
    }

    .book-page .btn-warning:hover,
    .book-page .btn-danger:hover {
        filter: brightness(.96);
    }

    /* PAGINATION MODERN */
    .book-pagination {
        display: flex;
        justify-content: flex-end;
        align-items: center;
    }

    .book-pagination .pagination {
        display: flex;
        align-items: center;
        gap: 6px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .book-pagination .page-item {
        margin: 0;
    }

    .book-pagination .page-link {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 38px;
        height: 38px;
        padding: 0 11px;
        border: 1px solid #E9E4D9;
        border-radius: 9px !important;
        background: #FFFEFA;
        color: #526D65;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        box-shadow: none;
        transition: all .2s ease;
    }

    .book-pagination .page-link:hover {
        background: #E8EEE9;
        border-color: #526D65;
        color: #293F43;
    }

    .book-pagination .page-item.active .page-link {
        background: #526D65;
        border-color: #526D65;
        color: #FFFFFF;
        box-shadow: 0 3px 8px rgba(82,109,101,.18);
    }

    .book-pagination .page-item.disabled .page-link {
        background: #F8F6F0;
        border-color: #E9E4D9;
        color: #B9B7AE;
        pointer-events: none;
    }

    .pagination-info {
        color: #85877F;
        font-size: 13px;
    }

    .pagination-info strong {
        color: #293F43;
        font-weight: 700;
    }

    .pagination-ellipsis {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 24px;
        color: #85877F;
    }

    @media (max-width: 576px) {
        #modalTambah .modal-dialog,
        [id^="modalEdit"] .modal-dialog {
            margin: 10px;
        }

        #modalTambah .modal-body,
        [id^="modalEdit"] .modal-body {
            max-height: calc(100vh - 200px) !important;
            padding: 16px;
        }

        .book-page .modal-header,
        .book-page .modal-footer {
            padding: 14px 16px;
        }

        .book-pagination {
            width: 100%;
            justify-content: center;
        }

        .book-pagination .pagination {
            gap: 4px;
        }

        .book-pagination .page-link {
            min-width: 34px;
            height: 34px;
            padding: 0 8px;
            font-size: 12px;
        }
    }
</style>

<div class="container-fluid book-page">

    <!-- HEADER -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="page-title mb-1">Manajemen Buku</h3>
            <p class="page-subtitle mb-0">
                Kelola koleksi buku dan genre perpustakaan.
            </p>
        </div>

        <button
            class="btn btn-primary px-3 py-2"
            data-bs-toggle="modal"
            data-bs-target="#modalTambah"
            <?= empty($kategori) ? 'disabled' : '' ?>
        >
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Buku
        </button>
    </div>

    <!-- PERINGATAN GENRE -->
    <?php if (empty($kategori)): ?>
        <div class="alert alert-warning border-0 rounded-3">
            Belum ada genre. Tambahkan genre terlebih dahulu.
            <a href="<?= site_url('admin/kategori') ?>" class="fw-semibold">
                Kelola genre
            </a>
        </div>
    <?php endif ?>

    <!-- DAFTAR BUKU -->
    <div class="card shadow-sm">
        <div class="card-body p-3 p-lg-4">

            <!-- PENCARIAN DAN FILTER -->
            <form
                action="<?= site_url('admin/buku') ?>"
                method="get"
                class="row g-2 mb-4"
            >
                <div class="col-md-5">
                    <input
                        type="text"
                        name="keyword"
                        class="form-control"
                        placeholder="Cari judul, penulis, ISBN..."
                        value="<?= esc($keyword) ?>"
                    >
                </div>

                <div class="col-md-3">
                    <select name="kategori_id" class="form-select">
                        <option value="">Semua Genre</option>

                        <?php foreach ($kategori as $kat): ?>
                            <option
                                value="<?= $kat['id'] ?>"
                                <?= (string) $kategoriId === (string) $kat['id'] ? 'selected' : '' ?>
                            >
                                <?= esc($kat['nama_kategori']) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-primary px-3">
                        <i class="bi bi-search me-1"></i>
                        Cari
                    </button>

                    <a
                        href="<?= site_url('admin/buku') ?>"
                        class="btn btn-outline-secondary"
                    >
                        Reset
                    </a>
                </div>
            </form>

            <!-- TABEL BUKU -->
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Sampul</th>
                            <th>Informasi Buku</th>
                            <th>Genre</th>
                            <th>Stok</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (!empty($buku)): ?>

                        <?php
                        $halamanAktif = $pager->getCurrentPage('buku');
                        $nomorAwal = (($halamanAktif - 1) * 10) + 1;
                        ?>

                        <?php foreach ($buku as $i => $item): ?>
                            <tr>
                                <td class="text-muted">
                                    <?= $nomorAwal + $i ?>
                                </td>

                                <!-- SAMPUL -->
                                <td>
                                    <?php
                                    $gambarPath = FCPATH . 'uploads/buku/' . ($item['gambar'] ?? '');
                                    ?>

                                    <?php if (!empty($item['gambar']) && is_file($gambarPath)): ?>
                                        <img
                                            src="<?= base_url('uploads/buku/' . $item['gambar']) ?>"
                                            alt="Sampul buku"
                                            class="book-cover"
                                        >
                                    <?php else: ?>
                                        <div class="book-cover d-flex align-items-center justify-content-center">
                                            <i class="bi bi-book fs-3 text-secondary"></i>
                                        </div>
                                    <?php endif ?>
                                </td>

                                <!-- INFORMASI BUKU -->
                                <td>
                                    <div class="fw-semibold mb-1">
                                        <?= esc($item['judul']) ?>
                                    </div>

                                    <small class="text-muted">
                                        <?= esc($item['penulis']) ?>
                                    </small>

                                    <div class="mt-1">
                                        <small class="text-muted">
                                            ISBN: <?= esc($item['isbn'] ?: '-') ?>
                                            &nbsp;·&nbsp;
                                            <?= esc($item['tahun_terbit']) ?>
                                        </small>
                                    </div>
                                </td>

                                <!-- GENRE -->
                                <td style="min-width: 150px;">
                                    <?php if (!empty($item['nama_kategori'])): ?>
                                        <?php $genreList = explode(',', $item['nama_kategori']); ?>

                                        <?php foreach ($genreList as $genre): ?>
                                            <span class="genre-badge">
                                                <?= esc(trim($genre)) ?>
                                            </span>
                                        <?php endforeach ?>
                                    <?php else: ?>
                                        <span class="text-muted small">
                                            Belum ada genre
                                        </span>
                                    <?php endif ?>
                                </td>

                                <!-- STOK -->
                                <td>
                                    <span class="stock-badge">
                                        <?= esc($item['stok_tersedia']) ?> tersedia
                                    </span>

                                    <div class="mt-2">
                                        <small class="text-muted">
                                            Total: <?= esc($item['stok_total']) ?>
                                        </small>
                                    </div>
                                </td>

                                <!-- AKSI -->
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-warning"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEdit<?= $item['id'] ?>"
                                            title="Edit buku"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-danger"
                                            onclick="hapusBuku(<?= $item['id'] ?>)"
                                            title="Hapus buku"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="bi bi-journal-bookmark"></i>
                                    <h6 class="fw-bold mt-3 mb-1">
                                        Belum ada data buku
                                    </h6>
                                    <p class="small mb-0">
                                        Buku yang ditambahkan akan muncul di sini.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    <?php endif ?>
                    </tbody>
                </table>
            </div>

            <!-- INFORMASI DAN PAGINATION -->
            <?php
            $totalBuku = $pager->getTotal('buku');
            $totalHalaman = $pager->getPageCount('buku');
            $halamanAktif = $pager->getCurrentPage('buku');
            $perHalaman = 10;

            $awalData = $totalBuku > 0
                ? (($halamanAktif - 1) * $perHalaman) + 1
                : 0;

            $akhirData = min($halamanAktif * $perHalaman, $totalBuku);

            // Menjaga keyword dan filter genre ketika berpindah halaman.
            $parameterDasar = [];

            if ($keyword !== '') {
                $parameterDasar['keyword'] = $keyword;
            }

            if ($kategoriId !== null && $kategoriId !== '') {
                $parameterDasar['kategori_id'] = $kategoriId;
            }

            // CI4 menggunakan page_nama_group untuk named pagination group.
            $buatUrlHalaman = static function ($halaman) use ($parameterDasar) {
                $parameter = $parameterDasar;
                $parameter['page_buku'] = $halaman;

                return site_url('admin/buku') . '?' . http_build_query($parameter);
            };

            $rentangAwal = max(1, $halamanAktif - 2);
            $rentangAkhir = min($totalHalaman, $halamanAktif + 2);
            ?>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-4 pt-3 border-top">

                <!-- INFORMASI JUMLAH DATA -->
                <div class="pagination-info">
                    Menampilkan
                    <strong><?= $awalData ?>–<?= $akhirData ?></strong>
                    dari
                    <strong><?= $totalBuku ?></strong>
                    buku
                </div>

                <!-- NAVIGASI HALAMAN -->
                <?php if ($totalHalaman > 1): ?>
                    <nav class="book-pagination" aria-label="Navigasi halaman buku">
                        <ul class="pagination">

                            <!-- HALAMAN SEBELUMNYA -->
                            <li class="page-item <?= $halamanAktif <= 1 ? 'disabled' : '' ?>">
                                <?php if ($halamanAktif > 1): ?>
                                    <a
                                        class="page-link"
                                        href="<?= esc($buatUrlHalaman($halamanAktif - 1)) ?>"
                                        aria-label="Halaman sebelumnya"
                                        title="Sebelumnya"
                                    >
                                        <i class="bi bi-chevron-left"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="page-link">
                                        <i class="bi bi-chevron-left"></i>
                                    </span>
                                <?php endif ?>
                            </li>

                            <!-- HALAMAN PERTAMA -->
                            <?php if ($rentangAwal > 1): ?>
                                <li class="page-item">
                                    <a
                                        class="page-link"
                                        href="<?= esc($buatUrlHalaman(1)) ?>"
                                    >
                                        1
                                    </a>
                                </li>

                                <?php if ($rentangAwal > 2): ?>
                                    <li class="pagination-ellipsis">
                                        ...
                                    </li>
                                <?php endif ?>
                            <?php endif ?>

                            <!-- NOMOR HALAMAN -->
                            <?php for ($halaman = $rentangAwal; $halaman <= $rentangAkhir; $halaman++): ?>
                                <li class="page-item <?= $halaman === $halamanAktif ? 'active' : '' ?>">
                                    <a
                                        class="page-link"
                                        href="<?= esc($buatUrlHalaman($halaman)) ?>"
                                        <?= $halaman === $halamanAktif ? 'aria-current="page"' : '' ?>
                                    >
                                        <?= $halaman ?>
                                    </a>
                                </li>
                            <?php endfor ?>

                            <!-- HALAMAN TERAKHIR -->
                            <?php if ($rentangAkhir < $totalHalaman): ?>
                                <?php if ($rentangAkhir < $totalHalaman - 1): ?>
                                    <li class="pagination-ellipsis">
                                        ...
                                    </li>
                                <?php endif ?>

                                <li class="page-item">
                                    <a
                                        class="page-link"
                                        href="<?= esc($buatUrlHalaman($totalHalaman)) ?>"
                                    >
                                        <?= $totalHalaman ?>
                                    </a>
                                </li>
                            <?php endif ?>

                            <!-- HALAMAN BERIKUTNYA -->
                            <li class="page-item <?= $halamanAktif >= $totalHalaman ? 'disabled' : '' ?>">
                                <?php if ($halamanAktif < $totalHalaman): ?>
                                    <a
                                        class="page-link"
                                        href="<?= esc($buatUrlHalaman($halamanAktif + 1)) ?>"
                                        aria-label="Halaman berikutnya"
                                        title="Berikutnya"
                                    >
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="page-link">
                                        <i class="bi bi-chevron-right"></i>
                                    </span>
                                <?php endif ?>
                            </li>

                        </ul>
                    </nav>
                <?php endif ?>

            </div>

        </div>
    </div>
</div>

<!-- MODAL TAMBAH BUKU -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form
                action="<?= site_url('admin/buku/simpan') ?>"
                method="post"
                enctype="multipart/form-data"
            >
                <?= csrf_field() ?>

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold mb-1">
                            Tambah Buku Baru
                        </h5>
                        <small class="text-muted">
                            Lengkapi informasi buku dan pilih genre-nya.
                        </small>
                    </div>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Tutup"
                    ></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-12">
                            <label class="form-label fw-semibold">
                                Judul Buku *
                            </label>
                            <input
                                type="text"
                                name="judul"
                                class="form-control"
                                placeholder="Masukkan judul buku"
                                required
                            >
                        </div>

                        <!-- MULTI GENRE -->
                        <div class="col-12">
                            <div class="genre-selection">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <label class="form-label fw-semibold mb-1">
                                            Genre Buku *
                                        </label>
                                        <div class="small text-muted">
                                            Pilih satu atau beberapa genre.
                                        </div>
                                    </div>

                                    <span class="badge rounded-pill text-bg-light">
                                        Multi pilihan
                                    </span>
                                </div>

                                <div class="row g-2">
                                    <?php foreach ($kategori as $kat): ?>
                                        <div class="col-sm-6 col-md-4">
                                            <label class="genre-option">
                                                <input
                                                    type="checkbox"
                                                    name="kategori_ids[]"
                                                    value="<?= $kat['id'] ?>"
                                                >
                                                <span>
                                                    <?= esc($kat['nama_kategori']) ?>
                                                </span>
                                            </label>
                                        </div>
                                    <?php endforeach ?>
                                </div>

                                <small class="text-muted d-block mt-3">
                                    Minimal pilih satu genre sebelum menyimpan.
                                </small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Penulis *
                            </label>
                            <input
                                type="text"
                                name="penulis"
                                class="form-control"
                                placeholder="Nama penulis"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Penerbit
                            </label>
                            <input
                                type="text"
                                name="penerbit"
                                class="form-control"
                                placeholder="Nama penerbit"
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                Tahun Terbit *
                            </label>
                            <input
                                type="number"
                                name="tahun_terbit"
                                class="form-control"
                                min="1000"
                                max="9999"
                                placeholder="2024"
                                required
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                ISBN
                            </label>
                            <input
                                type="text"
                                name="isbn"
                                class="form-control"
                                placeholder="Nomor ISBN"
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                Stok Total *
                            </label>
                            <input
                                type="number"
                                name="stok_total"
                                class="form-control"
                                min="0"
                                value="1"
                                required
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                Stok Tersedia *
                            </label>
                            <input
                                type="number"
                                name="stok_tersedia"
                                class="form-control"
                                min="0"
                                value="1"
                                required
                            >
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-semibold">
                                Gambar Sampul
                            </label>
                            <input
                                type="file"
                                name="gambar"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp"
                            >
                            <small class="text-muted">
                                JPG, PNG, atau WebP. Maksimal 5 MB.
                            </small>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">
                                Deskripsi
                            </label>
                            <textarea
                                name="deskripsi"
                                class="form-control"
                                rows="4"
                                placeholder="Deskripsi singkat buku..."
                            ></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        data-bs-dismiss="modal"
                    >
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i>
                        Simpan Buku
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT BUKU -->
<?php foreach ($buku as $item): ?>
<div
    class="modal fade"
    id="modalEdit<?= $item['id'] ?>"
    tabindex="-1"
    aria-hidden="true"
>
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form
                action="<?= site_url('admin/buku/update/' . $item['id']) ?>"
                method="post"
                enctype="multipart/form-data"
            >
                <?= csrf_field() ?>

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold mb-1">
                            Edit Data Buku
                        </h5>
                        <small class="text-muted">
                            Perbarui informasi dan genre buku.
                        </small>
                    </div>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Tutup"
                    ></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-12">
                            <label class="form-label fw-semibold">
                                Judul Buku *
                            </label>
                            <input
                                type="text"
                                name="judul"
                                class="form-control"
                                value="<?= esc($item['judul']) ?>"
                                required
                            >
                        </div>

                        <!-- MULTI GENRE EDIT -->
                        <div class="col-12">
                            <div class="genre-selection">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold mb-1">
                                        Genre Buku *
                                    </label>
                                    <div class="small text-muted">
                                        Centang semua genre yang sesuai.
                                    </div>
                                </div>

                                <div class="row g-2">
                                    <?php
                                    $genreTerpilih = array_map(
                                        'intval',
                                        $item['genre_ids'] ?? []
                                    );
                                    ?>

                                    <?php foreach ($kategori as $kat): ?>
                                        <div class="col-sm-6 col-md-4">
                                            <label class="genre-option">
                                                <input
                                                    type="checkbox"
                                                    name="kategori_ids[]"
                                                    value="<?= $kat['id'] ?>"
                                                    <?= in_array((int) $kat['id'], $genreTerpilih, true) ? 'checked' : '' ?>
                                                >
                                                <span>
                                                    <?= esc($kat['nama_kategori']) ?>
                                                </span>
                                            </label>
                                        </div>
                                    <?php endforeach ?>
                                </div>

                                <small class="text-muted d-block mt-3">
                                    Minimal pilih satu genre.
                                </small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Penulis *
                            </label>
                            <input
                                type="text"
                                name="penulis"
                                class="form-control"
                                value="<?= esc($item['penulis']) ?>"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Penerbit
                            </label>
                            <input
                                type="text"
                                name="penerbit"
                                class="form-control"
                                value="<?= esc($item['penerbit']) ?>"
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                Tahun Terbit *
                            </label>
                            <input
                                type="number"
                                name="tahun_terbit"
                                class="form-control"
                                value="<?= esc($item['tahun_terbit']) ?>"
                                min="1000"
                                max="9999"
                                required
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                ISBN
                            </label>
                            <input
                                type="text"
                                name="isbn"
                                class="form-control"
                                value="<?= esc($item['isbn'] ?? '') ?>"
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                Stok Total *
                            </label>
                            <input
                                type="number"
                                name="stok_total"
                                class="form-control"
                                value="<?= esc($item['stok_total']) ?>"
                                min="0"
                                required
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                Stok Tersedia *
                            </label>
                            <input
                                type="number"
                                name="stok_tersedia"
                                class="form-control"
                                value="<?= esc($item['stok_tersedia']) ?>"
                                min="0"
                                required
                            >
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-semibold">
                                Ganti Gambar Sampul
                            </label>
                            <input
                                type="file"
                                name="gambar"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp"
                            >
                            <small class="text-muted">
                                Kosongkan jika tidak ingin mengganti gambar.
                                Maksimal 5 MB.
                            </small>
                        </div>

                        <!-- PREVIEW GAMBAR -->
                        <div class="col-12">
                            <?php
                            $gambarEditPath = FCPATH . 'uploads/buku/' . ($item['gambar'] ?? '');
                            ?>

                            <?php if (!empty($item['gambar']) && is_file($gambarEditPath)): ?>
                                <div class="mt-2">
                                    <small class="text-muted d-block mb-2">
                                        Sampul saat ini
                                    </small>
                                    <img
                                        src="<?= base_url('uploads/buku/' . $item['gambar']) ?>"
                                        alt="Sampul buku"
                                        class="book-cover"
                                        style="width:75px;height:100px;"
                                    >
                                </div>
                            <?php endif ?>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">
                                Deskripsi
                            </label>
                            <textarea
                                name="deskripsi"
                                class="form-control"
                                rows="4"
                            ><?= esc($item['deskripsi'] ?? '') ?></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        data-bs-dismiss="modal"
                    >
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach ?>

<!-- FORM HAPUS BUKU -->
<form id="formHapusBuku" method="post">
    <?= csrf_field() ?>
</form>

<!-- SWEETALERT2 -->
<script>
function hapusBuku(id) {
    Swal.fire({
        title: 'Hapus buku?',
        text: 'Buku yang memiliki riwayat peminjaman tidak dapat dihapus.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#A34E42',
        cancelButtonColor: '#85877F',
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById('formHapusBuku');
            form.action = '<?= site_url('admin/buku/hapus') ?>/' + id;
            form.submit();
        }
    });
}

// NOTIFIKASI BERHASIL
<?php if (session()->getFlashdata('success')): ?>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: <?= json_encode(session()->getFlashdata('success')) ?>,
    timer: 2000,
    showConfirmButton: false
});
<?php endif ?>

// NOTIFIKASI GAGAL
<?php if (session()->getFlashdata('error')): ?>
Swal.fire({
    icon: 'error',
    title: 'Gagal!',
    text: <?= json_encode(session()->getFlashdata('error')) ?>,
    confirmButtonText: 'Mengerti'
});
<?php endif ?>

// NOTIFIKASI VALIDASI
<?php if (session()->getFlashdata('errors')): ?>
Swal.fire({
    icon: 'error',
    title: 'Periksa kembali data!',
    html: <?= json_encode(implode('<br>', session()->getFlashdata('errors'))) ?>,
    confirmButtonText: 'Mengerti'
});
<?php endif ?>
</script>

<?= $this->endSection() ?>