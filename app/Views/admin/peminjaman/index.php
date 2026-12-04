
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php
    $modePengembalian = ($mode ?? 'peminjaman') === 'pengembalian';
    $daftar = $peminjaman ?? [];
    $stats = $statistik ?? [];

    $formatTanggal = static fn ($tanggal) => !empty($tanggal)
        ? date('d M Y', strtotime($tanggal))
        : '-';

    $formatUang = static fn ($nilai) => 'Rp' . number_format((float) $nilai, 0, ',', '.');

    $statusInfo = static function (array $row): array {
        $status = $row['status'] ?? 'menunggu';
        $jatuhTempo = $row['tanggal_jatuh_tempo'] ?? null;

        if ($status === 'dipinjam' && !empty($jatuhTempo) && $jatuhTempo < date('Y-m-d')) {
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
    .loan-stat-card {
        background: #fffefa;
        border: 1px solid #e9e4d9;
        padding: 16px 18px;
        height: 100%;
    }

    .loan-stat-card .label {
        color: #85877f;
        font-size: 10px;
        margin-bottom: 8px;
    }

    .loan-stat-card .value {
        font-family: Georgia, serif;
        font-size: 28px;
        line-height: 1;
        color: #263b40;
    }

    .loan-stat-card .value.red {
        color: #b45d4d;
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
        background: #e6eff0;
        color: #426b77;
    }

    .status-pill.late {
        background: #f5e7e3;
        color: #a65348;
    }

    .status-pill.rejected {
        background: #f5e7e3;
        color: #a65348;
    }

    .status-pill.done {
        background: #e8efe6;
        color: #52745d;
    }

    .loan-table th {
        color: #85877f;
        font-size: 9px;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        font-weight: 700;
        white-space: nowrap;
    }

    .loan-table td {
        font-size: 12px;
        vertical-align: middle;
    }

    .loan-book {
        font-family: Georgia, serif;
        font-size: 13px;
        color: #34433f;
    }

    .loan-muted {
        color: #85877f;
        font-size: 10px;
    }

    .loan-action {
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .4px;
        padding: 6px 10px;
        border-radius: 2px;
        border: 1px solid transparent;
        transition: .2s;
        white-space: nowrap;
    }

    .loan-action.approve {
        background: #526d65;
        border-color: #526d65;
        color: #fff;
    }

    .loan-action.approve:hover {
        background: #3b595c;
        border-color: #3b595c;
    }

    .loan-action.reject {
        background: transparent;
        border-color: #e5cfc7;
        color: #a65348;
    }

    .loan-action.reject:hover {
        background: #f5e7e3;
    }

    .loan-action.return {
        background: #293f43;
        border-color: #293f43;
        color: #fff;
    }

    .loan-action.return:hover {
        background: #3b595c;
        border-color: #3b595c;
    }

    /* SweetAlert */
    .loan-swal-popup {
        border-radius: 8px !important;
        padding: 28px !important;
        font-family: inherit !important;
    }

    .loan-swal-title {
        font-family: Georgia, serif !important;
        color: #293f43 !important;
        font-size: 23px !important;
        font-weight: 400 !important;
    }

    .loan-swal-confirm {
        background: #293f43 !important;
        color: #fffefa !important;
        border-radius: 3px !important;
        padding: 10px 22px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
    }

    .loan-swal-cancel {
        background: #f4f0e7 !important;
        color: #526d65 !important;
        border-radius: 3px !important;
        padding: 10px 22px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
    }

    @media print {
        .no-print {
            display: none !important;
        }
    }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="text-secondary small mb-1">
            <?= $modePengembalian ? 'Transaksi · Pengembalian' : 'Transaksi · Peminjaman' ?>
        </div>

        <h3 class="fw-bold mb-1">
            <?= $modePengembalian ? 'Pengembalian Buku' : 'Manajemen Peminjaman' ?>
        </h3>

        <p class="text-secondary mb-0 small">
            <?= $modePengembalian
                ? 'Daftar buku yang sedang dipinjam dan siap dikembalikan.'
                : 'Kelola pengajuan dan transaksi peminjaman buku perpustakaan.' ?>
        </p>
    </div>

    <span class="badge rounded-pill px-3 py-2" style="background:#f4f0e7;color:#a87854">
        <i class="bi bi-arrow-left-right me-1"></i>
        <?= number_format(count($daftar)) ?> transaksi
    </span>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success d-none" id="loan-success-message">
        <?= esc(session()->getFlashdata('success')) ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger d-none" id="loan-error-message">
        <?= esc(session()->getFlashdata('error')) ?>
    </div>
<?php endif; ?>

<div class="row g-3 mb-4">

    <div class="col-6 col-xl-3">
        <div class="loan-stat-card">
            <div class="label">Menunggu Persetujuan</div>
            <div class="value"><?= number_format((int) ($stats['menunggu'] ?? 0)) ?></div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="loan-stat-card">
            <div class="label">Sedang Dipinjam</div>
            <div class="value"><?= number_format((int) ($stats['dipinjam'] ?? 0)) ?></div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="loan-stat-card">
            <div class="label">Terlambat</div>
            <div class="value red"><?= number_format((int) ($stats['terlambat'] ?? 0)) ?></div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="loan-stat-card">
            <div class="label">Sudah Dikembalikan</div>
            <div class="value"><?= number_format((int) ($stats['dikembalikan'] ?? 0)) ?></div>
        </div>
    </div>

</div>

<!-- FILTER -->
<div class="card mb-4 no-print">
    <div class="card-body">

        <form action="<?= site_url($modePengembalian ? 'admin/pengembalian' : 'admin/peminjaman') ?>"
              method="get"
              class="row g-2 align-items-end">

            <?php if (!$modePengembalian): ?>
                <div class="col-md-3">
                    <label class="form-label small text-secondary mb-1">Status</label>

                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua status</option>

                        <?php
                        $opsiStatus = [
                            'menunggu' => 'Menunggu',
                            'dipinjam' => 'Dipinjam',
                            'ditolak' => 'Ditolak',
                            'dikembalikan' => 'Dikembalikan',
                        ];
                        ?>

                        <?php foreach ($opsiStatus as $nilai => $label): ?>
                            <option value="<?= $nilai ?>" <?= ($status ?? '') === $nilai ? 'selected' : '' ?>>
                                <?= $label ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <div class="col-md-5">
                <label class="form-label small text-secondary mb-1">Pencarian</label>

                <input type="text"
                       name="keyword"
                       class="form-control form-control-sm"
                       placeholder="Cari nama anggota, email, atau judul buku..."
                       value="<?= esc($keyword ?? '') ?>">
            </div>

            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm px-3">
                    <i class="bi bi-search me-1"></i> Cari
                </button>

                <a href="<?= site_url($modePengembalian ? 'admin/pengembalian' : 'admin/peminjaman') ?>"
                   class="btn btn-outline-secondary btn-sm px-3">
                    Reset
                </a>
            </div>

        </form>

    </div>
</div>

<!-- TABLE -->
<div class="card">
    <div class="card-body">

        <?php if (!empty($daftar)): ?>

            <div class="table-responsive">
                <table class="table loan-table align-middle mb-0">

                    <thead>
                        <tr>
                            <th>Anggota</th>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                            <th>Denda</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($daftar as $row): ?>

                            <?php
                                [$labelStatus, $kelasStatus] = $statusInfo($row);
                                $rowStatus = $row['status'] ?? '';
                            ?>

                            <tr>

                                <td>
                                    <div class="fw-semibold" style="font-size:12px">
                                        <?= esc($row['nama'] ?? 'Anggota') ?>
                                    </div>

                                    <div class="loan-muted">
                                        <?= esc($row['email'] ?? '-') ?>
                                    </div>
                                </td>

                                <td>
                                    <div class="loan-book">
                                        <?= esc($row['judul'] ?? 'Buku') ?>
                                    </div>

                                    <div class="loan-muted">
                                        <?= esc($row['penulis'] ?? '-') ?>
                                    </div>
                                </td>

                                <td class="loan-muted">
                                    <?= $formatTanggal($row['tanggal_pinjam'] ?? null) ?>
                                </td>

                                <td class="loan-muted">
                                    <?= $formatTanggal($row['tanggal_jatuh_tempo'] ?? null) ?>
                                </td>

                                <td>
                                    <span class="status-pill <?= esc($kelasStatus) ?>">
                                        <?= esc($labelStatus) ?>
                                    </span>
                                </td>

                                <td class="loan-muted">
                                    <?= (float) ($row['denda'] ?? 0) > 0
                                        ? $formatUang($row['denda'])
                                        : '-' ?>
                                </td>

                                <td class="text-end">

                                    <div class="d-inline-flex gap-1 flex-wrap justify-content-end">

                                        <?php if ($rowStatus === 'menunggu'): ?>

                                            <!-- SETUJUI -->
                                            <form action="<?= site_url('admin/peminjaman/setujui/' . $row['id']) ?>"
                                                  method="post"
                                                  class="loan-confirm-form"
                                                  data-action="approve"
                                                  data-book="<?= esc($row['judul'] ?? 'buku ini', 'attr') ?>">

                                                <?= csrf_field() ?>

                                                <button type="submit" class="loan-action approve">
                                                    SETUJUI
                                                </button>
                                            </form>

                                            <!-- TOLAK -->
                                            <form action="<?= site_url('admin/peminjaman/tolak/' . $row['id']) ?>"
                                                  method="post"
                                                  class="loan-confirm-form"
                                                  data-action="reject"
                                                  data-book="<?= esc($row['judul'] ?? 'buku ini', 'attr') ?>">

                                                <?= csrf_field() ?>

                                                <button type="submit" class="loan-action reject">
                                                    TOLAK
                                                </button>
                                            </form>

                                        <?php elseif ($rowStatus === 'dipinjam'): ?>

                                            <!-- KEMBALIKAN -->
                                            <form action="<?= site_url('admin/peminjaman/kembalikan/' . $row['id']) ?>"
                                                  method="post"
                                                  class="loan-confirm-form"
                                                  data-action="return"
                                                  data-book="<?= esc($row['judul'] ?? 'buku ini', 'attr') ?>">

                                                <?= csrf_field() ?>

                                                <button type="submit" class="loan-action return">
                                                    KEMBALIKAN
                                                </button>
                                            </form>

                                        <?php else: ?>

                                            <span class="loan-muted">—</span>

                                        <?php endif; ?>

                                    </div>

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
                    Tidak ada transaksi yang sesuai dengan filter.
                </p>
            </div>

        <?php endif; ?>

    </div>
</div>

<!-- SWEETALERT2 -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Notifikasi flashdata
    const successMessage = document.getElementById('loan-success-message');
    const errorMessage = document.getElementById('loan-error-message');

    if (typeof Swal !== 'undefined') {

        if (successMessage && successMessage.textContent.trim()) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: successMessage.textContent.trim(),
                confirmButtonText: 'Mengerti',
                customClass: {
                    popup: 'loan-swal-popup',
                    title: 'loan-swal-title',
                    confirmButton: 'loan-swal-confirm'
                },
                buttonsStyling: false
            });
        }

        if (errorMessage && errorMessage.textContent.trim()) {
            Swal.fire({
                icon: 'error',
                title: 'Transaksi Gagal',
                text: errorMessage.textContent.trim(),
                confirmButtonText: 'Mengerti',
                customClass: {
                    popup: 'loan-swal-popup',
                    title: 'loan-swal-title',
                    confirmButton: 'loan-swal-confirm'
                },
                buttonsStyling: false
            });
        }

        // Konfirmasi tindakan transaksi
        document.querySelectorAll('.loan-confirm-form').forEach(function (form) {

            form.addEventListener('submit', function (event) {

                event.preventDefault();

                const action = form.dataset.action;
                const book = form.dataset.book || 'buku ini';

                let config = {};

                if (action === 'approve') {
                    config = {
                        icon: 'question',
                        title: 'Setujui Peminjaman?',
                        text: 'Pengajuan peminjaman "' + book + '" akan disetujui.',
                        confirmButtonText: 'Ya, Setujui',
                        confirmButtonColor: '#526d65'
                    };
                } else if (action === 'reject') {
                    config = {
                        icon: 'warning',
                        title: 'Tolak Peminjaman?',
                        text: 'Pengajuan peminjaman "' + book + '" akan ditolak.',
                        confirmButtonText: 'Ya, Tolak',
                        confirmButtonColor: '#a65348'
                    };
                } else if (action === 'return') {
                    config = {
                        icon: 'question',
                        title: 'Proses Pengembalian?',
                        text: 'Pastikan buku "' + book + '" sudah diterima dari anggota.',
                        confirmButtonText: 'Ya, Kembalikan',
                        confirmButtonColor: '#293f43'
                    };
                }

                Swal.fire({
                    ...config,
                    showCancelButton: true,
                    cancelButtonText: 'Batal',
                    customClass: {
                        popup: 'loan-swal-popup',
                        title: 'loan-swal-title',
                        confirmButton: 'loan-swal-confirm',
                        cancelButton: 'loan-swal-cancel'
                    },
                    buttonsStyling: false,
                    reverseButtons: true,
                    focusCancel: true
                }).then(function (result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });

            });

        });

    } else {

        // Fallback jika SweetAlert2 belum dimuat.
        document.querySelectorAll('.loan-confirm-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                const action = form.dataset.action;
                const messages = {
                    approve: 'Setujui pengajuan peminjaman ini?',
                    reject: 'Tolak pengajuan peminjaman ini?',
                    return: 'Proses pengembalian buku ini?'
                };

                if (!confirm(messages[action] || 'Lanjutkan tindakan ini?')) {
                    event.preventDefault();
                }
            });
        });

    }

});
</script>

<?= $this->endSection() ?>
