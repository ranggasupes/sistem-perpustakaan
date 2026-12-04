
<?= $this->extend('layouts/anggota') ?>

<?= $this->section('content') ?>

<?php
    $statusInfo = [
        'menunggu' => ['label' => 'Menunggu Persetujuan', 'class' => 'waiting'],
        'disetujui' => ['label' => 'Disetujui', 'class' => 'approved'],
        'ditolak' => ['label' => 'Ditolak', 'class' => 'rejected'],
        'dipinjam' => ['label' => 'Sedang Dipinjam', 'class' => 'borrowed'],
        'dikembalikan' => ['label' => 'Dikembalikan', 'class' => 'returned'],
    ];
?>

<style>
    .history-page {
        color: #293F43;
    }

    .history-eyebrow {
        color: #A87854;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.8px;
    }

    .history-title {
        font-family: Georgia, serif;
        color: #293F43;
        font-size: 32px;
        font-weight: 600;
        letter-spacing: -.7px;
    }

    .history-subtitle {
        color: #85877F;
        font-size: 13px;
        line-height: 1.7;
    }

    .history-summary {
        background: #FFFEFA;
        border: 1px solid #EAE5DA;
        border-radius: 5px;
        padding: 20px 23px;
        margin: 27px 0;
    }

    .history-summary-label {
        color: #85877F;
        font-size: 11px;
        margin-bottom: 7px;
    }

    .history-summary-number {
        font-family: Georgia, serif;
        color: #293F43;
        font-size: 30px;
    }

    .history-summary-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #EDF0E9;
        color: #526D65;
        font-size: 19px;
    }

    .history-section-title {
        font-family: Georgia, serif;
        font-size: 20px;
        color: #293F43;
    }

    .history-section-caption {
        color: #85877F;
        font-size: 12px;
    }

    .history-card {
        background: #FFFEFA;
        border: 1px solid #EAE5DA;
        border-radius: 5px;
        padding: 21px;
        margin-bottom: 13px;
    }

    .history-book-icon {
        width: 49px;
        height: 62px;
        background: #EDF0E9;
        color: #526D65;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .history-book-title {
        color: #293F43;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.5;
    }

    .history-author {
        color: #85877F;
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
        background: #F5EBDD;
        color: #956B3E;
    }

    .history-status.approved {
        background: #E8EEE9;
        color: #526D65;
    }

    .history-status.rejected {
        background: #F3E5E0;
        color: #A35D4B;
    }

    .history-status.borrowed {
        background: #E7EDE9;
        color: #3F6659;
    }

    .history-status.returned {
        background: #ECEBE5;
        color: #73766D;
    }

    .history-divider {
        border-top: 1px solid #EEEAE1;
        margin: 18px 0;
    }

    .history-meta {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
    }

    .history-meta-label {
        color: #99998F;
        font-size: 10px;
        margin-bottom: 7px;
    }

    .history-meta-value {
        color: #394D49;
        font-size: 12px;
        font-weight: 600;
    }

    .history-fine {
        color: #85877F;
        font-size: 11px;
    }

    .history-fine strong {
        color: #A87854;
        font-size: 12px;
    }

    .history-cancel {
        border: 1px solid #E5CFC6;
        color: #A35D4B;
        background: transparent;
        padding: 8px 12px;
        font-size: 11px;
        border-radius: 3px;
    }

    .history-cancel:hover {
        background: #F3E5E0;
    }

    .history-empty {
        text-align: center;
        padding: 65px 20px;
        background: #FFFEFA;
        border: 1px solid #EAE5DA;
    }

    .history-empty-icon {
        width: 65px;
        height: 65px;
        background: #EDF0E9;
        color: #526D65;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
        font-size: 25px;
    }

    .history-empty h5 {
        font-family: Georgia, serif;
        color: #293F43;
        font-size: 20px;
    }

    .history-empty p {
        color: #85877F;
        font-size: 12px;
        max-width: 370px;
        margin: 8px auto 18px;
        line-height: 1.8;
    }

    .history-link {
        display: inline-block;
        background: #293F43;
        color: #FFFEFA;
        padding: 11px 17px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 600;
        border-radius: 3px;
    }

    .history-link:hover {
        background: #526D65;
        color: white;
    }

    .history-note {
        background: #EDF0E9;
        border-left: 3px solid #526D65;
        padding: 15px 17px;
        margin-top: 23px;
        color: #526D65;
        font-size: 11px;
        line-height: 1.8;
    }

    @media(max-width: 700px) {
        .history-title {
            font-size: 27px;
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

    <div class="mb-4">
        <div class="history-eyebrow mb-2">AKTIVITAS ANGGOTA</div>

        <h2 class="history-title mb-2">
            Riwayat Peminjaman
        </h2>

        <p class="history-subtitle mb-0">
            Lihat perjalanan peminjaman dan pantau status buku yang pernah kamu pinjam.
        </p>
    </div>

    <div class="history-summary">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <div class="history-summary-label">
                    Total Transaksi Peminjaman
                </div>

                <div class="history-summary-number">
                    <?= count($peminjaman) ?>
                </div>

                <div class="history-summary-label mb-0">
                    Seluruh aktivitas peminjaman akun kamu
                </div>
            </div>

            <div class="history-summary-icon">
                <i class="bi bi-journal-bookmark"></i>
            </div>
        </div>
    </div>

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
            <?= count($peminjaman) ?> transaksi
        </span>
    </div>

    <?php if (!empty($peminjaman)): ?>

        <?php foreach ($peminjaman as $item): ?>

            <?php
                $status = $item['status'];

                $info = $statusInfo[$status] ?? [
                    'label' => ucfirst($status),
                    'class' => 'returned'
                ];
            ?>

            <div class="history-card">

                <div class="history-card-top d-flex justify-content-between align-items-start gap-3">

                    <div class="d-flex align-items-center gap-3">
                        <div class="history-book-icon">
                            <i class="bi bi-book"></i>
                        </div>

                        <div>
                            <div class="history-book-title">
                                <?= esc($item['judul']) ?>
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

                <div class="history-meta">

                    <div>
                        <div class="history-meta-label">
                            Tanggal Pinjam
                        </div>

                        <div class="history-meta-value">
                            <?= !empty($item['tanggal_pinjam'])
                                ? date('d M Y', strtotime($item['tanggal_pinjam']))
                                : '-' ?>
                        </div>
                    </div>

                    <div>
                        <div class="history-meta-label">
                            Jatuh Tempo
                        </div>

                        <div class="history-meta-value">
                            <?= !empty($item['tanggal_jatuh_tempo'])
                                ? date('d M Y', strtotime($item['tanggal_jatuh_tempo']))
                                : '-' ?>
                        </div>
                    </div>

                    <div>
                        <div class="history-meta-label">
                            Tanggal Kembali
                        </div>

                        <div class="history-meta-value">
                            <?= !empty($item['tanggal_kembali'])
                                ? date('d M Y', strtotime($item['tanggal_kembali']))
                                : 'Belum kembali' ?>
                        </div>
                    </div>

                    <div>
                        <div class="history-meta-label">
                            Denda
                        </div>

                        <div class="history-meta-value">
                            Rp <?= number_format((float) $item['denda'], 0, ',', '.') ?>
                        </div>
                    </div>

                </div>

                <?php if ($status === 'menunggu'): ?>
                    <div class="history-divider"></div>

                    <div class="history-card-bottom d-flex justify-content-between align-items-center">
                        <div class="history-fine">
                            <i class="bi bi-info-circle me-1"></i>
                            Pengajuan sedang menunggu pemeriksaan admin.
                        </div>

                        <form
                            action="<?= base_url('anggota/peminjaman/batalkan/' . $item['id']) ?>"
                            method="post"
                            class="form-batalkan"
                        >
                            <?= csrf_field() ?>

                            <button type="submit" class="history-cancel">
                                Batalkan Pengajuan
                            </button>
                        </form>
                    </div>
                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="history-empty">
            <div class="history-empty-icon">
                <i class="bi bi-journal-bookmark"></i>
            </div>

            <h5>Belum Ada Riwayat</h5>

            <p>
                Kamu belum memiliki transaksi peminjaman buku.
                Riwayat pengajuan dan peminjaman akan ditampilkan di halaman ini.
            </p>

            <a href="<?= base_url('anggota/katalog') ?>" class="history-link">
                <i class="bi bi-search me-1"></i>
                Lihat Katalog Buku
            </a>
        </div>

    <?php endif; ?>

    <div class="history-note">
        <i class="bi bi-info-circle me-1"></i>
        Pastikan buku dikembalikan sesuai tanggal jatuh tempo.
        Informasi status peminjaman akan diperbarui setelah admin memproses transaksi.
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.form-batalkan').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            Swal.fire({
                title: 'Batalkan pengajuan?',
                text: 'Pengajuan peminjaman ini akan dibatalkan.',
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

    <?php if (session()->getFlashdata('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: <?= json_encode(session()->getFlashdata('success')) ?>,
            confirmButtonColor: '#526D65'
        });
    <?php endif; ?>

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
