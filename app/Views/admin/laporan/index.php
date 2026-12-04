
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php
    $daftar = $peminjaman ?? [];
    $ringkasan = $ringkasan ?? [];

    $formatTanggal = static fn ($tanggal) => !empty($tanggal)
        ? date('d M Y', strtotime($tanggal))
        : '-';

    $formatUang = static fn ($nilai) => 'Rp' . number_format((float) $nilai, 0, ',', '.');

    $statusInfo = static function (array $row): array {
        $status = $row['status'] ?? 'menunggu';
        $jatuhTempo = $row['tanggal_jatuh_tempo'] ?? null;

        if (
            $status === 'dipinjam' &&
            !empty($jatuhTempo) &&
            $jatuhTempo < date('Y-m-d')
        ) {
            return ['Terlambat', 'late'];
        }

        return match ($status) {
            'menunggu' => ['Menunggu', 'waiting'],
            'disetujui' => ['Disetujui', 'active'],
            'dipinjam' => ['Dipinjam', 'active'],
            'ditolak' => ['Ditolak', 'rejected'],
            'dikembalikan' => ['Dikembalikan', 'done'],
            default => [ucfirst($status), 'waiting'],
        };
    };
?>

<style>
    .report-stat {
        background: #fffefa;
        border: 1px solid #e9e4d9;
        padding: 16px 18px;
        height: 100%;
    }

    .report-stat .label {
        color: #85877f;
        font-size: 10px;
        margin-bottom: 8px;
    }

    .report-stat .value {
        font-family: Georgia, serif;
        font-size: 28px;
        line-height: 1;
        color: #263b40;
    }

    .report-stat .value.red {
        color: #b45d4d;
    }

    .report-stat .value.brown {
        color: #a87854;
    }

    .status-pill {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 2px;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .3px;
        white-space: nowrap;
    }

    .status-pill.waiting {
        background: #f5eddc;
        color: #92713d;
    }

    .status-pill.active {
        background: #e8efe6;
        color: #526d65;
    }

    .status-pill.late,
    .status-pill.rejected {
        background: #f5e7e3;
        color: #a65348;
    }

    .status-pill.done {
        background: #e8efe6;
        color: #52745d;
    }

    .report-table th {
        color: #85877f;
        font-size: 9px;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        font-weight: 700;
        white-space: nowrap;
    }

    .report-table td {
        font-size: 12px;
        vertical-align: middle;
    }

    .report-book {
        font-family: Georgia, serif;
        font-size: 13px;
        color: #34433f;
    }

    .report-muted {
        color: #85877f;
        font-size: 10px;
    }

    .report-filter input {
        border-color: #e9e4d9;
    }

    .report-filter input:focus {
        border-color: #526d65;
        box-shadow: 0 0 0 .15rem rgba(82, 109, 101, .12);
    }

    .btn-report {
        background: #293f43;
        color: #fffefa;
        border: 1px solid #293f43;
    }

    .btn-report:hover {
        background: #526d65;
        border-color: #526d65;
        color: #fff;
    }

    .report-swal-popup {
        border-radius: 8px !important;
        font-family: inherit !important;
    }

    .report-swal-title {
        font-family: Georgia, serif !important;
        color: #293f43 !important;
    }

    @media print {
        .admin-sidebar,
        .admin-topbar,
        .admin-footer,
        .no-print {
            display: none !important;
        }

        .admin-main {
            margin-left: 0 !important;
        }

        .admin-content {
            padding: 0 !important;
            max-width: none !important;
        }

        body {
            background: #fff !important;
        }

        .report-table td,
        .report-table th {
            border-color: #ddd !important;
        }
    }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="text-secondary small mb-1">Laporan · Peminjaman</div>
        <h3 class="fw-bold mb-1">Laporan Peminjaman</h3>
        <p class="text-secondary mb-0 small">
            Periode <?= date('d M Y', strtotime($dari)) ?>
            — <?= date('d M Y', strtotime($sampai)) ?>
        </p>
    </div>

    <div class="d-flex gap-2 no-print">
        <button type="button"
                class="btn btn-outline-secondary btn-sm px-3"
                id="btnExport">
            <i class="bi bi-download me-1"></i> Ekspor CSV
        </button>

        <button type="button"
                class="btn btn-report btn-sm px-3"
                id="btnCetak">
            <i class="bi bi-printer me-1"></i> Cetak
        </button>
    </div>
</div>

<div class="card mb-4 no-print">
    <div class="card-body">
        <form action="<?= site_url('admin/laporan') ?>"
              method="get"
              class="row g-2 align-items-end report-filter"
              id="formFilter">

            <div class="col-md-3">
                <label class="form-label small text-secondary mb-1">
                    Dari Tanggal
                </label>
                <input type="date"
                       name="dari"
                       id="tanggalDari"
                       class="form-control form-control-sm"
                       value="<?= esc($dari) ?>"
                       required>
            </div>

            <div class="col-md-3">
                <label class="form-label small text-secondary mb-1">
                    Sampai Tanggal
                </label>
                <input type="date"
                       name="sampai"
                       id="tanggalSampai"
                       class="form-control form-control-sm"
                       value="<?= esc($sampai) ?>"
                       required>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-report btn-sm px-3">
                    <i class="bi bi-funnel me-1"></i> Terapkan
                </button>

                <a href="<?= site_url('admin/laporan') ?>"
                   class="btn btn-outline-secondary btn-sm px-3">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="report-stat">
            <div class="label">Total Transaksi</div>
            <div class="value">
                <?= number_format((int) ($ringkasan['total'] ?? 0)) ?>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="report-stat">
            <div class="label">Masih Dipinjam</div>
            <div class="value">
                <?= number_format((int) ($ringkasan['dipinjam'] ?? 0)) ?>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="report-stat">
            <div class="label">Terlambat</div>
            <div class="value red">
                <?= number_format((int) ($ringkasan['terlambat'] ?? 0)) ?>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="report-stat">
            <div class="label">Total Denda</div>
            <div class="value brown">
                <?= $formatUang($ringkasan['denda'] ?? 0) ?>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (!empty($daftar)): ?>
            <div class="table-responsive">
                <table class="table report-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal Pinjam</th>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Jatuh Tempo</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Denda</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($daftar as $row): ?>
                            <?php [$labelStatus, $kelasStatus] = $statusInfo($row); ?>

                            <tr>
                                <td class="report-muted">
                                    <?= $formatTanggal($row['tanggal_pinjam'] ?? null) ?>
                                </td>

                                <td>
                                    <div class="fw-semibold" style="font-size:12px">
                                        <?= esc($row['nama'] ?? 'Anggota') ?>
                                    </div>
                                    <div class="report-muted">
                                        <?= esc($row['email'] ?? '-') ?>
                                    </div>
                                </td>

                                <td>
                                    <div class="report-book">
                                        <?= esc($row['judul'] ?? 'Buku') ?>
                                    </div>
                                    <div class="report-muted">
                                        <?= esc($row['penulis'] ?? '-') ?>
                                    </div>
                                </td>

                                <td class="report-muted">
                                    <?= $formatTanggal($row['tanggal_jatuh_tempo'] ?? null) ?>
                                </td>

                                <td class="report-muted">
                                    <?= $formatTanggal($row['tanggal_kembali'] ?? null) ?>
                                </td>

                                <td>
                                    <span class="status-pill <?= esc($kelasStatus) ?>">
                                        <?= esc($labelStatus) ?>
                                    </span>
                                </td>

                                <td class="report-muted">
                                    <?= (float) ($row['denda'] ?? 0) > 0
                                        ? $formatUang($row['denda'])
                                        : '-' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1" style="color:#b5b1a5"></i>
                <p class="text-secondary mt-3 mb-0">
                    Belum ada transaksi peminjaman pada periode ini.
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const formFilter = document.getElementById('formFilter');
    const tanggalDari = document.getElementById('tanggalDari');
    const tanggalSampai = document.getElementById('tanggalSampai');
    const btnExport = document.getElementById('btnExport');
    const btnCetak = document.getElementById('btnCetak');

    function tampilkanPeringatan(pesan) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: 'Periksa Periode Tanggal',
                text: pesan,
                confirmButtonText: 'Mengerti',
                confirmButtonColor: '#293f43'
            });
        } else {
            window.alert(pesan);
        }
    }

    function periodeValid() {
        if (!tanggalDari.value || !tanggalSampai.value) {
            tampilkanPeringatan(
                'Silakan lengkapi tanggal awal dan tanggal akhir.'
            );
            return false;
        }

        if (tanggalDari.value > tanggalSampai.value) {
            tampilkanPeringatan(
                'Tanggal awal tidak boleh melebihi tanggal akhir.'
            );
            tanggalDari.focus();
            return false;
        }

        return true;
    }

    formFilter.addEventListener('submit', function (event) {
        if (!periodeValid()) {
            event.preventDefault();
        }
    });

    btnExport.addEventListener('click', function () {
        if (!periodeValid()) {
            return;
        }

        const url = <?= json_encode(site_url('admin/laporan/export')) ?>
            + '?dari=' + encodeURIComponent(tanggalDari.value)
            + '&sampai=' + encodeURIComponent(tanggalSampai.value);

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'question',
                title: 'Ekspor Laporan?',
                text: 'Laporan peminjaman pada periode yang dipilih akan diunduh dalam format CSV.',
                showCancelButton: true,
                confirmButtonText: 'Ya, Ekspor',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#293f43',
                cancelButtonColor: '#85877f',
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        } else {
            window.location.href = url;
        }
    });

    btnCetak.addEventListener('click', function () {
        window.print();
    });
});
</script>

<?= $this->endSection() ?>
