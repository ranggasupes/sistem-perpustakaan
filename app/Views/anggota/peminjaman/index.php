
<?= $this->extend('layouts/anggota') ?>

<?= $this->section('content') ?>

<?php
    $riwayat = $peminjaman ?? [];

    $statusInfo = [
        'menunggu' => ['label' => 'Menunggu Persetujuan', 'class' => 'waiting'],
        'disetujui' => ['label' => 'Disetujui', 'class' => 'approved'],
        'ditolak' => ['label' => 'Ditolak', 'class' => 'rejected'],
        'dipinjam' => ['label' => 'Sedang Dipinjam', 'class' => 'borrowed'],
        'dikembalikan' => ['label' => 'Dikembalikan', 'class' => 'returned'],
    ];

    $formatTanggal = static function ($tanggal) {
        return !empty($tanggal)
            ? date('d M Y', strtotime($tanggal))
            : '-';
    };

    $formatUang = static function ($nilai) {
        return 'Rp ' . number_format((float) $nilai, 0, ',', '.');
    };
?>

<style>
    .history-page {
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

    .history-eyebrow {
        color: var(--brown);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.8px;
    }

    .history-title {
        font-family: Georgia, serif;
        color: var(--navy);
        font-size: 32px;
        font-weight: 600;
        letter-spacing: -.7px;
    }

    .history-subtitle {
        color: var(--muted);
        font-size: 13px;
        line-height: 1.7;
    }

    .history-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        background: var(--paper);
        border: 1px solid var(--line);
        margin: 27px 0;
    }

    .history-stat {
        padding: 20px 22px;
        border-right: 1px solid var(--line);
    }

    .history-stat:last-child {
        border-right: 0;
    }

    .history-stat-label {
        color: var(--muted);
        font-size: 11px;
        margin-bottom: 8px;
    }

    .history-stat-number {
        font-family: Georgia, serif;
        color: var(--navy);
        font-size: 30px;
        line-height: 1;
    }

    .history-stat.late .history-stat-number {
        color: #a65348;
    }

    .history-section-title {
        font-family: Georgia, serif;
        font-size: 20px;
        color: var(--navy);
    }

    .history-section-caption {
        color: var(--muted);
        font-size: 12px;
    }

    .history-card {
        background: var(--paper);
        border: 1px solid var(--line);
        border-radius: 5px;
        padding: 21px;
        margin-bottom: 13px;
    }

    .history-book-icon {
        width: 49px;
        height: 62px;
        background: #edf0e9;
        color: var(--green);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .history-book-title {
        color: var(--navy);
        font-size: 14px;
        font-weight: 700;
        line-height: 1.5;
    }

    .history-author {
        color: var(--muted);
        font-size: 11px;
        margin-top: 5px;
    }

    .history-status {
        display: inline-flex;
        align-items: center;
        padding: 7px 10px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .2px;
        border-radius: 3px;
        white-space: nowrap;
    }

    .history-status.waiting {
        background: #f5ebdd;
        color: #956b3e;
    }

    .history-status.approved {
        background: #e8eee9;
        color: #526d65;
    }

    .history-status.rejected {
        background: #f3e5e0;
        color: #a35d4b;
    }

    .history-status.borrowed {
        background: #e7ede9;
        color: #3f6659;
    }

    .history-status.returned {
        background: #ecebe5;
        color: #73766d;
    }

    .history-status.late {
        background: #f5e7e3;
        color: #a65348;
    }

    .history-divider {
        border-top: 1px solid #eeeae1;
        margin: 18px 0;
    }

    .history-meta {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
    }

    .history-meta-label {
        color: #99998f;
        font-size: 10px;
        margin-bottom: 7px;
    }

    .history-meta-value {
        color: #394d49;
        font-size: 12px;
        font-weight: 600;
    }

    .history-fine {
        color: var(--muted);
        font-size: 11px;
    }

    .history-fine strong {
        color: var(--brown);
        font-size: 12px;
    }

    .history-cancel {
        border: 1px solid #e5cfc6;
        color: #a35d4b;
        background: transparent;
        padding: 8px 12px;
        font-size: 11px;
        border-radius: 3px;
        transition: .2s;
    }

    .history-cancel:hover {
        background: #f3e5e0;
    }

    .history-empty {
        text-align: center;
        padding: 65px 20px;
        background: var(--paper);
        border: 1px solid var(--line);
    }

    .history-empty-icon {
        width: 65px;
        height: 65px;
        background: #edf0e9;
        color: var(--green);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
        font-size: 25px;
    }

    .history-empty h5 {
        font-family: Georgia, serif;
        color: var(--navy);
        font-size: 20px;
    }

    .history-empty p {
        color: var(--muted);
        font-size: 12px;
        max-width: 370px;
        margin: 8px auto 18px;
        line-height: 1.8;
    }

    .history-link {
        display: inline-block;
        background: var(--navy);
        color: var(--paper);
        padding: 11px 17px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 600;
        border-radius: 3px;
        transition: .2s;
    }

    .history-link:hover {
        background: var(--green);
        color: white;
    }

    .history-note {
        background: #edf0e9;
        border-left: 3px solid var(--green);
        padding: 15px 17px;
        margin-top: 23px;
        color: var(--green);
        font-size: 11px;
        line-height: 1.8;
    }

    @media(max-width: 767px) {
        .history-title {
            font-size: 27px;
        }

        .history-stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .history-stat:nth-child(2) {
            border-right: 0;
        }

        .history-stat:nth-child(-n+2) {
            border-bottom: 1px solid var(--line);
        }

        .history-meta {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            row-gap: 17px;
        }

        .history-card {
            padding: 16px;
        }

        .history-card-top {
            flex-direction: column;
        }

        .history-card-bottom {
            align-items: flex-start !important;
            flex-direction: column;
            gap: 12px;
        }
    }
</style>

<div class="history-page">

    <!-- HEADER -->
    <div class="mb-4">
        <div class="history-eyebrow mb-2">
            AKTIVITAS ANGGOTA
        </div>

        <h2 class="history-title mb-2">
            Riwayat Peminjaman
        </h2>

        <p class="history-subtitle mb-0">
            Lihat perjalanan peminjaman dan pantau status buku yang pernah kamu pinjam.
        </p>
    </div>

    <!-- STATISTIK -->
    <div class="history-stats">

        <div class="history-stat">
            <div class="history-stat-label">
                Sedang Dipinjam
            </div>

            <div class="history-stat-number">
                <?= number_format((int) ($sedangDipinjam ?? 0)) ?>
            </div>
        </div>

        <div class="history-stat">
            <div class="history-stat-label">
                Menunggu Persetujuan
            </div>

            <div class="history-stat-number">
                <?= number_format((int) ($menunggu ?? 0)) ?>
            </div>
        </div>

        <div class="history-stat">
            <div class="history-stat-label">
                Sudah Dikembalikan
            </div>

            <div class="history-stat-number">
                <?= number_format((int) ($dikembalikan ?? 0)) ?>
            </div>
        </div>

        <div class="history-stat late">
            <div class="history-stat-label">
                Terlambat
            </div>

            <div class="history-stat-number">
                <?= number_format((int) ($terlambat ?? 0)) ?>
            </div>
        </div>

    </div>

    <!-- DAFTAR RIWAYAT -->
    <div class="d-flex align-items-center justify-content-between mb-3">

        <div>
            <h5 class="history-section-title mb-1">
                Daftar Transaksi
            </h5>

            <p class="history-section-caption mb-0">
                Riwayat pengajuan dan pengembalian buku.
            </p>
        </div>

        <span class="history-section-caption">
            <?= count($riwayat) ?> transaksi
        </span>

    </div>

    <?php if (!empty($riwayat)): ?>

        <?php foreach ($riwayat as $item): ?>

            <?php
                $status = $item['status'] ?? 'menunggu';

                $info = $statusInfo[$status] ?? [
                    'label' => ucfirst($status),
                    'class' => 'returned'
                ];

                if (
                    $status === 'dipinjam' &&
                    !empty($item['tanggal_jatuh_tempo']) &&
                    $item['tanggal_jatuh_tempo'] < date('Y-m-d')
                ) {
                    $info = [
                        'label' => 'Terlambat',
                        'class' => 'late'
                    ];
                }
            ?>

            <div class="history-card">

                <!-- INFORMASI BUKU -->
                <div class="history-card-top d-flex justify-content-between align-items-start gap-3">

                    <div class="d-flex align-items-center gap-3">

                        <div class="history-book-icon">
                            <i class="bi bi-book"></i>
                        </div>

                        <div>
                            <div class="history-book-title">
                                <?= esc($item['judul'] ?? 'Buku tidak diketahui') ?>
                            </div>

                            <div class="history-author">
                                <i class="bi bi-pen me-1"></i>
                                <?= esc($item['penulis'] ?? 'Penulis tidak diketahui') ?>
                            </div>
                        </div>

                    </div>

                    <span class="history-status <?= esc($info['class']) ?>">
                        <?= esc($info['label']) ?>
                    </span>

                </div>

                <div class="history-divider"></div>

                <!-- DETAIL TRANSAKSI -->
                <div class="history-meta">

                    <div>
                        <div class="history-meta-label">
                            Tanggal Pinjam
                        </div>

                        <div class="history-meta-value">
                            <?= $formatTanggal($item['tanggal_pinjam'] ?? null) ?>
                        </div>
                    </div>

                    <div>
                        <div class="history-meta-label">
                            Jatuh Tempo
                        </div>

                        <div class="history-meta-value">
                            <?= $formatTanggal($item['tanggal_jatuh_tempo'] ?? null) ?>
                        </div>
                    </div>

                    <div>
                        <div class="history-meta-label">
                            Tanggal Kembali
                        </div>

                        <div class="history-meta-value">
                            <?= $formatTanggal($item['tanggal_kembali'] ?? null) === '-'
                                ? 'Belum kembali'
                                : $formatTanggal($item['tanggal_kembali']) ?>
                        </div>
                    </div>

                    <div>
                        <div class="history-meta-label">
                            Denda
                        </div>

                        <div class="history-meta-value">
                            <?= $formatUang($item['denda'] ?? 0) ?>
                        </div>
                    </div>

                </div>

                <!-- AKSI PEMBATALAN -->
                <?php if ($status === 'menunggu'): ?>

                    <div class="history-divider"></div>

                    <div class="history-card-bottom d-flex justify-content-between align-items-center">

                        <div class="history-fine">
                            <i class="bi bi-info-circle me-1"></i>
                            Pengajuan sedang menunggu pemeriksaan admin.
                        </div>

                        <form
                            action="<?= site_url('anggota/peminjaman/batalkan/' . $item['id']) ?>"
                            method="post"
                            class="form-batalkan"
                        >
                            <?= csrf_field() ?>

                            <button type="submit" class="history-cancel">
                                <i class="bi bi-x-circle me-1"></i>
                                Batalkan Pengajuan
                            </button>
                        </form>

                    </div>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <!-- KONDISI KOSONG -->
        <div class="history-empty">

            <div class="history-empty-icon">
                <i class="bi bi-journal-bookmark"></i>
            </div>

            <h5>Belum Ada Riwayat</h5>

            <p>
                Kamu belum memiliki transaksi peminjaman buku.
                Riwayat pengajuan dan peminjaman akan ditampilkan di halaman ini.
            </p>

            <a href="<?= site_url('anggota/katalog') ?>" class="history-link">
                <i class="bi bi-search me-1"></i>
                Lihat Katalog Buku
            </a>

        </div>

    <?php endif; ?>

    <!-- CATATAN -->
    <div class="history-note">
        <i class="bi bi-info-circle me-1"></i>
        Pastikan buku dikembalikan sesuai tanggal jatuh tempo.
        Informasi status peminjaman akan diperbarui setelah admin memproses transaksi.
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Konfirmasi pembatalan peminjaman
    document.querySelectorAll('.form-batalkan').forEach(function (form) {

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            Swal.fire({
                title: 'Batalkan pengajuan?',
                text: 'Pengajuan peminjaman buku ini akan dibatalkan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, batalkan',
                cancelButtonText: 'Kembali',
                confirmButtonColor: '#A35D4B',
                cancelButtonColor: '#526D65',
                reverseButtons: true
            }).then(function (result) {

                if (result.isConfirmed) {
                    form.submit();
                }

            });
        });

    });

    // Notifikasi berhasil
    <?php if (session()->getFlashdata('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: <?= json_encode(session()->getFlashdata('success')) ?>,
            confirmButtonColor: '#526D65'
        });
    <?php endif; ?>

    // Notifikasi gagal
    <?php if (session()->getFlashdata('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: <?= json_encode(session()->getFlashdata('error')) ?>,
            confirmButtonColor: '#526D65'
        });
    <?php endif; ?>

});
</script>

<?= $this->endSection() ?>
