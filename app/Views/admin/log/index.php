
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php
    $daftarLog = $logs ?? [];

    $formatWaktu = static function ($waktu) {
        if (empty($waktu)) {
            return '-';
        }

        return date('d M Y · H:i', strtotime($waktu));
    };
?>

<style>
    .log-table th {
        color: #85877f;
        font-size: 9px;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        font-weight: 700;
        white-space: nowrap;
    }

    .log-table td {
        font-size: 12px;
        vertical-align: middle;
    }

    .log-time {
        color: #85877f;
        font-size: 10px;
        white-space: nowrap;
    }

    .log-user {
        font-weight: 600;
        font-size: 12px;
        color: #263b40;
    }

    .log-role {
        display: inline-block;
        margin-top: 3px;
        padding: 3px 7px;
        border-radius: 2px;
        font-size: 8px;
        font-weight: 700;
        letter-spacing: .5px;
        text-transform: uppercase;
        background: #efede6;
        color: #85877f;
    }

    .log-role.admin {
        background: #f5eddc;
        color: #92713d;
    }

    .log-role.anggota {
        background: #e8efe6;
        color: #52745d;
    }

    .log-activity {
        color: #34433f;
        font-size: 12px;
        line-height: 1.6;
    }

    .log-pager .pagination {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .log-pager .pagination li a,
    .log-pager .pagination li span {
        display: block;
        padding: 7px 12px;
        border: 1px solid #e9e4d9;
        border-radius: 2px;
        background: #fffefa;
        color: #293f43;
        font-size: 11px;
        text-decoration: none;
        transition: .2s;
    }

    .log-pager .pagination li a:hover {
        background: #f4f0e7;
    }

    .log-pager .pagination li.active a {
        background: #293f43;
        border-color: #293f43;
        color: #fff;
    }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="text-secondary small mb-1">Lainnya · Log</div>
        <h3 class="fw-bold mb-1">Log Aktivitas</h3>
        <p class="text-secondary mb-0 small">
            Catatan seluruh aktivitas pengguna di sistem perpustakaan.
        </p>
    </div>

    <span class="badge rounded-pill px-3 py-2" style="background:#f4f0e7;color:#a87854">
        <i class="bi bi-clock-history me-1"></i>
        <?= number_format($pager->getTotal('log')) ?> aktivitas
    </span>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="<?= site_url('admin/log') ?>" method="get" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label small text-secondary mb-1">Pencarian</label>
                <input type="text"
                       name="keyword"
                       class="form-control form-control-sm"
                       placeholder="Cari nama pengguna atau aktivitas..."
                       value="<?= esc($keyword ?? '') ?>">
            </div>

            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm px-3">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
                <a href="<?= site_url('admin/log') ?>"
                   class="btn btn-outline-secondary btn-sm px-3">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <?php if (!empty($daftarLog)): ?>
            <div class="table-responsive">
                <table class="table log-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width:140px">Waktu</th>
                            <th style="width:190px">Pengguna</th>
                            <th>Aktivitas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($daftarLog as $log): ?>
                            <tr>
                                <td class="log-time"><?= $formatWaktu($log['created_at'] ?? null) ?></td>
                                <td>
                                    <div class="log-user"><?= esc($log['nama'] ?? 'Sistem') ?></div>
                                    <?php if (!empty($log['role'])): ?>
                                        <span class="log-role <?= esc($log['role']) ?>">
                                            <?= esc($log['role']) ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="log-activity"><?= esc($log['aktivitas'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-4 log-pager">
                <?= $pager->links('log') ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-clock-history fs-1" style="color:#b5b1a5"></i>
                <p class="text-secondary mt-3 mb-0">
                    Belum ada aktivitas yang tercatat.
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
