
<?= $this->extend('layouts/anggota') ?>

<?= $this->section('content') ?>

<?php
    $riwayat = $peminjaman ?? [];

    $statusLabel = static function (array $row): array {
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
            'dikembalikan' => ['Selesai', 'done'],
            default => [ucfirst($status), 'waiting'],
        };
    };

    $formatTanggal = static fn ($tanggal) => !empty($tanggal)
        ? date('d M Y', strtotime($tanggal))
        : '-';

    $formatUang = static fn ($nilai) => 'Rp' . number_format((float) $nilai, 0, ',', '.');
?>

<style>
    .loan-page {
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

    .loan-kicker {
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 2px;
        color: var(--brown);
        text-transform: uppercase;
        margin-bottom: 7px;
    }

    .loan-title {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 30px;
        font-weight: 600;
        letter-spacing: -.8px;
        margin-bottom: 6px;
    }

    .loan-subtitle {
        color: var(--muted);
        font-size: 12px;
        margin: 0;
    }

    .loan-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        background: var(--paper);
        border: 1px solid var(--line);
        margin: 24px 0;
    }

    .loan-stat {
        padding: 19px 22px;
        border-right: 1px solid var(--line);
    }

    .loan-stat:last-child {
        border-right: 0;
    }

    .loan-stat-label {
        font-size: 10px;
        color: var(--muted);
        margin-bottom: 9px;
    }

    .loan-stat-value {
        font-family: Georgia, serif;
        font-size: 30px;
        line-height: 1;
    }

    .loan-stat.late .loan-stat-value {
        color: #b45d4d;
    }

    .loan-panel {
        background: var(--paper);
        border: 1px solid var(--line);
        padding: 22px;
    }

    .loan-panel-title {
        font-family: Georgia, serif;
        font-size: 21px;
        font-weight: 400;
        margin: 0 0 18px;
        padding-bottom: 15px;
        border-bottom: 1px solid var(--line);
    }

    .loan-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .loan-table th {
        text-align: left;
        color: var(--muted);
        font-size: 9px;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        font-weight: 700;
        padding: 0 12px 12px;
        border-bottom: 1px solid var(--line);
        white-space: nowrap;
    }

    .loan-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #eeeae2;
        vertical-align: middle;
    }

    .loan-table tr:last-child td {
        border-bottom: 0;
    }

    .loan-book {
        font-family: Georgia, serif;
        font-size: 14px;
        color: #34433f;
    }

    .loan-author {
        color: var(--muted);
        font-size: 10px;
        margin-top: 3px;
    }

    .loan-date {
        color: #6f7269;
        font-size: 11px;
        white-space: nowrap;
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

    .status-pill.waiting { background: #f5eddc; color: #92713d; }
    .status-pill.active { background: #e6eff0; color: #426b77; }
    .status-pill.late { background: #f5e7e3; color: #a65348; }
    .status-pill.rejected { background: #f5e7e3; color: #a65348; }
    .status-pill.done { background: #e8efe6; color: #52745d; }

    .loan-cancel {
        border: 1px solid #e5cfc7;
        background: transparent;
        color: #a65348;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .4px;
        padding: 6px 10px;
        border-radius: 2px;
        transition: .2s;
        white-space: nowrap;
    }

    .loan-cancel:hover {
        background: #f5e7e3;
    }

    .loan-empty {
        text-align: center;
        padding: 48px 16px;
    }

    .loan-empty i {
        font-size: 34px;
        color: #b5b1a5;
    }

    .loan-empty h3 {
        font-family: Georgia, serif;
        font-size: 21px;
        font-weight: 400;
        margin: 16px 0 7px;
    }

    .loan-empty p {
        color: var(--muted);
        font-size: 12px;
        margin-bottom: 18px;
    }

    @media (max-width: 767px) {
        .loan-stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .loan-stat:nth-child(2) {
            border-right: 0;
        }

        .loan-stat:nth-child(-n+2) {
            border-bottom: 1px solid var(--line);
        }
    }
</style>

<div class="loan-page">

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <div class="loan-kicker">Your reading record</div>
            <h1 class="loan-title">Peminjaman Saya</h1>
            <p class="loan-subtitle">Pantau status pengajuan dan peminjaman bukumu di sini.</p>
        </div>

        <a href="<?= site_url('anggota/katalog') ?>"
           class="btn btn-sm"
           style="background:#293f43;color:white;border-radius:2px;padding:10px 16px;font-size:10px;letter-spacing:.5px">
            <i class="bi bi-search me-1"></i> CARI BUKU
        </a>
    </div>

    <div class="loan-stats">
        <div class="loan-stat">
            <div class="loan-stat-label">Sedang dipinjam</div>
            <div class="loan-stat-value"><?= number_format((int) ($sedangDipinjam ?? 0)) ?></div>
        </div>
        <div class="loan-stat">
            <div class="loan-stat-label">Menunggu persetujuan</div>
            <div class="loan-stat-value"><?= number_format((int) ($menunggu ?? 0)) ?></div>
        </div>
        <div class="loan-stat">
            <div class="loan-stat-label">Sudah dikembalikan</div>
            <div class="loan-stat-value"><?= number_format((int) ($dikembalikan ?? 0)) ?></div>
        </div>
        <div class="loan-stat late">
            <div class="loan-stat-label">Terlambat</div>
            <div class="loan-stat-value"><?= number_format((int) ($terlambat ?? 0)) ?></div>
        </div>
    </div>

    <div class="loan-panel">
        <h2 class="loan-panel-title">Daftar Peminjaman</h2>

        <?php if (!empty($riwayat)): ?>
            <div class="table-responsive">
                <table class="loan-table">
                    <thead>
                        <tr>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                            <th>Denda</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($riwayat as $row): ?>
                            <?php [$label, $kelas] = $statusLabel($row); ?>
                            <tr>
                                <td>
                                    <div class="loan-book"><?= esc($row['judul'] ?? 'Buku') ?></div>
                                    <div class="loan-author"><?= esc($row['penulis'] ?? '-') ?></div>
                                </td>
                                <td class="loan-date"><?= $formatTanggal($row['tanggal_pinjam'] ?? null) ?></td>
                                <td class="loan-date"><?= $formatTanggal($row['tanggal_jatuh_tempo'] ?? null) ?></td>
                                <td><span class="status-pill <?= $kelas ?>"><?= esc($label) ?></span></td>
                                <td class="loan-date">
                                    <?= (float) ($row['denda'] ?? 0) > 0
                                        ? $formatUang($row['denda'])
                                        : '-' ?>
                                </td>
                                <td class="text-end">
                                    <?php if (($row['status'] ?? '') === 'menunggu'): ?>
                                        <form action="<?= site_url('anggota/peminjaman/batal/' . $row['id']) ?>"
                                              method="post"
                                              onsubmit="return confirm('Batalkan pengajuan peminjaman ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="loan-cancel">
                                                BATALKAN
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <a href="<?= site_url('anggota/katalog/' . $row['buku_id']) ?>"
                                           class="loan-cancel"
                                           style="text-decoration:none;display:inline-block;border-color:#e9e4d9;color:#526d65">
                                            LIHAT
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="loan-empty">
                <i class="bi bi-journal-bookmark"></i>
                <h3>Belum ada peminjaman</h3>
                <p>Kamu belum pernah mengajukan peminjaman buku.</p>
                <a href="<?= site_url('anggota/katalog') ?>"
                   class="btn btn-sm"
                   style="background:#293f43;color:white;border-radius:2px;padding:10px 18px;font-size:10px">
                    TEMUKAN BUKU
                </a>
            </div>
        <?php endif; ?>
    </div>

</div>

<?= $this->endSection() ?>
