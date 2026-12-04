
<?= $this->extend('layouts/anggota') ?>

<?= $this->section('content') ?>

<style>
    .catalog-page {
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

    .catalog-page a {
        text-decoration: none;
    }

    .catalog-kicker {
        color: var(--brown);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .catalog-title {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 38px;
        font-weight: 400;
        color: var(--navy);
        letter-spacing: -1px;
    }

    .catalog-description {
        color: var(--muted);
        font-size: 12px;
        line-height: 1.8;
    }

    .catalog-count {
        color: var(--brown);
        font-family: Georgia, serif;
        font-size: 24px;
    }

    .catalog-filter {
        background: var(--paper);
        border: 1px solid var(--line);
        padding: 22px;
        margin-top: 28px;
        margin-bottom: 35px;
    }

    .catalog-label {
        color: #74776f;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 8px;
        text-transform: uppercase;
    }

    .catalog-control {
        background: #f8f6f0;
        border: 1px solid #e9e4d9;
        border-radius: 2px;
        min-height: 43px;
        font-size: 12px;
        color: var(--ink);
    }

    .catalog-control:focus {
        background: white;
        border-color: var(--green);
        box-shadow: 0 0 0 3px rgba(82,109,101,.10);
    }

    .catalog-search-icon {
        background: #f8f6f0;
        border: 1px solid var(--line);
        border-right: 0;
        border-radius: 2px 0 0 2px;
        color: var(--green);
    }

    .catalog-search-input {
        border-left: 0;
        border-radius: 0 2px 2px 0;
    }

    .catalog-button {
        min-height: 43px;
        background: var(--navy);
        color: white;
        border: 1px solid var(--navy);
        border-radius: 2px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .catalog-button:hover {
        background: var(--green);
        border-color: var(--green);
        color: white;
    }

    .catalog-reset {
        font-size: 11px;
        color: #a36c56;
    }

    .catalog-section-title {
        font-family: Georgia, serif;
        font-size: 24px;
        color: var(--navy);
        font-weight: 400;
    }

    .book-card {
        height: 100%;
        background: var(--paper);
        border: 1px solid var(--line);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .book-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(41,63,67,.08);
    }

    .book-cover {
        height: 245px;
        background: #e9e3d6;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }

    .book-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .3s ease;
    }

    .book-card:hover .book-cover img {
        transform: scale(1.035);
    }

    .book-placeholder {
        text-align: center;
        color: #7d887c;
    }

    .book-placeholder i {
        font-size: 55px;
    }

    .book-placeholder div {
        font-family: Georgia, serif;
        font-size: 13px;
        margin-top: 8px;
    }

    .book-availability {
        position: absolute;
        top: 12px;
        right: 12px;
        padding: 6px 9px;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .4px;
        background: #fffefa;
        color: var(--green);
    }

    .book-availability.empty {
        color: #a65348;
    }

    .book-content {
        padding: 17px;
    }

    .book-category {
        color: var(--brown);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        margin-bottom: 9px;
    }

    .book-title {
        font-family: Georgia, serif;
        font-size: 17px;
        line-height: 1.4;
        color: var(--navy);
        min-height: 48px;
        margin-bottom: 9px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .book-author {
        font-size: 11px;
        color: var(--muted);
        min-height: 17px;
        margin-bottom: 13px;
    }

    .book-stock {
        font-size: 10px;
        color: #898b82;
        border-top: 1px solid var(--line);
        padding-top: 12px;
        margin-bottom: 13px;
    }

    .book-detail-button {
        display: block;
        text-align: center;
        padding: 11px;
        background: transparent;
        border: 1px solid var(--navy);
        color: var(--navy);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .7px;
        transition: .2s;
    }

    .book-detail-button:hover {
        background: var(--navy);
        color: white;
    }

    .catalog-empty {
        background: var(--paper);
        border: 1px solid var(--line);
        text-align: center;
        padding: 65px 20px;
    }

    .catalog-empty i {
        font-size: 45px;
        color: #a7a596;
    }

    .catalog-empty h4 {
        font-family: Georgia, serif;
        color: var(--navy);
        font-weight: 400;
        margin-top: 17px;
    }

    @media(max-width: 767px) {
        .catalog-title {
            font-size: 32px;
        }

        .book-cover {
            height: 190px;
        }

        .book-content {
            padding: 12px;
        }

        .book-title {
            font-size: 15px;
        }
    }
</style>

<div class="catalog-page">

    <!-- HEADER -->
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <div class="catalog-kicker">
                PustakaPro · Library Collection
            </div>

            <h1 class="catalog-title mb-2">
                Katalog Buku
            </h1>

            <p class="catalog-description mb-0">
                Temukan bacaan berikutnya dan jelajahi dunia melalui koleksi perpustakaan.
            </p>
        </div>

        <div class="text-end">
            <div class="catalog-count"><?= count($buku) ?></div>
            <div class="catalog-description">Buku ditemukan</div>
        </div>
    </div>

    <!-- FILTER -->
    <div class="catalog-filter">

        <form action="<?= site_url('anggota/katalog') ?>" method="get">

            <div class="row g-3 align-items-end">

                <div class="col-lg-7">
                    <label class="catalog-label">Cari koleksi</label>

                    <div class="input-group">
                        <span class="input-group-text catalog-search-icon">
                            <i class="bi bi-search"></i>
                        </span>

                        <input
                            type="text"
                            name="cari"
                            class="form-control catalog-control catalog-search-input"
                            placeholder="Judul, penulis, penerbit, atau ISBN..."
                            value="<?= esc($keyword ?? '') ?>">
                    </div>
                </div>

                <div class="col-lg-3">
                    <label class="catalog-label">Kategori buku</label>

                    <select name="kategori" class="form-select catalog-control">
                        <option value="">Semua Kategori</option>

                        <?php foreach ($kategori as $item): ?>
                            <option
                                value="<?= esc($item['id']) ?>"
                                <?= (string) ($kategoriTerpilih ?? '') === (string) $item['id'] ? 'selected' : '' ?>>

                                <?= esc($item['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-lg-2">
                    <button type="submit" class="btn catalog-button w-100">
                        <i class="bi bi-search me-1"></i>
                        CARI BUKU
                    </button>
                </div>

            </div>

            <?php if (($keyword ?? '') !== '' || !empty($kategoriTerpilih)): ?>
                <div class="mt-3">
                    <a href="<?= site_url('anggota/katalog') ?>" class="catalog-reset">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset pencarian
                    </a>
                </div>
            <?php endif; ?>

        </form>
    </div>

    <!-- BOOK COLLECTION -->
    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <div class="catalog-kicker mb-1">Explore our collection</div>
            <h2 class="catalog-section-title mb-0">Koleksi Pilihan</h2>
        </div>

        <div class="catalog-description">
            PUSTAKAPRO LIBRARY
        </div>
    </div>

    <?php if (!empty($buku)): ?>

        <div class="row g-3 g-lg-4">

            <?php foreach ($buku as $item): ?>

                <div class="col-6 col-md-4 col-xl-3">

                    <article class="book-card">

                        <div class="book-cover">

                            <?php if (!empty($item['gambar']) &&
                                is_file(FCPATH . 'uploads/buku/' . $item['gambar'])): ?>

                                <img
                                    src="<?= base_url('uploads/buku/' . $item['gambar']) ?>"
                                    alt="<?= esc($item['judul']) ?>">

                            <?php else: ?>

                                <div class="book-placeholder">
                                    <i class="bi bi-book-half"></i>
                                    <div>Cover buku</div>
                                </div>

                            <?php endif; ?>

                            <span class="book-availability <?= (int) $item['stok_tersedia'] > 0 ? '' : 'empty' ?>">
                                <?= (int) $item['stok_tersedia'] > 0 ? 'TERSEDIA' : 'STOK HABIS' ?>
                            </span>

                        </div>

                        <div class="book-content">

                            <div class="book-category">
                                <?= esc($item['nama_kategori'] ?? 'Tanpa kategori') ?>
                            </div>

                            <h3 class="book-title">
                                <?= esc($item['judul']) ?>
                            </h3>

                            <div class="book-author">
                                <i class="bi bi-person me-1"></i>
                                <?= esc($item['penulis'] ?: 'Penulis tidak diketahui') ?>
                            </div>

                            <div class="book-stock">
                                <i class="bi bi-bookshelf me-1"></i>
                                Stok tersedia: <?= (int) $item['stok_tersedia'] ?>
                            </div>

                            <a
                                href="<?= site_url('anggota/katalog/' . $item['id']) ?>"
                                class="book-detail-button">

                                LIHAT DETAIL
                                <i class="bi bi-arrow-up-right ms-1"></i>
                            </a>

                        </div>

                    </article>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="catalog-empty">
            <i class="bi bi-journal-x"></i>

            <h4>Buku belum ditemukan</h4>

            <p class="catalog-description mt-2 mb-3">
                Coba kata kunci atau kategori pencarian lainnya.
            </p>

            <a href="<?= site_url('anggota/katalog') ?>" class="btn catalog-button px-4">
                TAMPILKAN SEMUA BUKU
            </a>
        </div>

    <?php endif; ?>

</div>

<?= $this->endSection() ?>
