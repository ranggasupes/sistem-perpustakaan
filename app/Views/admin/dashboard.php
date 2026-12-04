
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="text-secondary small mb-1"><?= date('l, d F Y') ?></div>
        <h3 class="fw-bold mb-1">Dashboard Overview</h3>
        <p class="text-secondary mb-0 small">Pantau seluruh aktivitas perpustakaan dari satu tempat.</p>
    </div>
    <span class="badge rounded-pill px-3 py-2" style="background:#f4f0e7;color:#a87854">
        <i class="bi bi-shield-check me-1"></i> Admin Panel
    </span>
</div>

<div class="p-4 p-lg-5 mb-4"
     style="background:#f4f0e7;border:1px solid #e9e4d9;border-radius:4px">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <div class="mb-2" style="color:#a87854;font-size:10px;letter-spacing:2px;font-weight:700">
                SELAMAT DATANG KEMBALI
            </div>
            <h2 class="mb-2" style="font-size:clamp(28px,3.4vw,40px);letter-spacing:-1px">
                Halo, <?= esc(session()->get('nama') ?? 'Administrator') ?>!
            </h2>
            <p class="mb-0" style="color:#74776f;font-size:13px;line-height:1.9;max-width:470px">
                Kelola koleksi buku, anggota, dan transaksi perpustakaan dengan lebih mudah.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
            <i class="bi bi-journal-richtext" style="font-size:90px;color:#293f43;opacity:.12"></i>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php
    $stats = [
        ['label' => 'Total Buku', 'value' => $totalBuku ?? 0, 'icon' => 'bi-book-half', 'color' => '#526d65', 'bg' => '#eef1ea'],
        ['label' => 'Kategori Buku', 'value' => $totalKategori ?? 0, 'icon' => 'bi-bookmarks', 'color' => '#a87854', 'bg' => '#f5eddc'],
        ['label' => 'Total Anggota', 'value' => $totalAnggota ?? 0, 'icon' => 'bi-people', 'color' => '#426b77', 'bg' => '#e6eff0'],
        ['label' => 'Total Peminjaman', 'value' => $totalPeminjaman ?? 0, 'icon' => 'bi-arrow-left-right', 'color' => '#293f43', 'bg' => '#ece8df'],
    ];
    ?>

    <?php foreach ($stats as $stat): ?>
        <div class="col-6 col-xl-3">
            <div class="p-3 p-lg-4 h-100"
                 style="background:#fffefa;border:1px solid #e9e4d9;border-radius:4px">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-secondary small fw-semibold"><?= esc($stat['label']) ?></span>
                    <span class="rounded-3 d-grid place-items-center"
                          style="width:42px;height:42px;background:<?= $stat['bg'] ?>;color:<?= $stat['color'] ?>;display:grid;place-items:center;border-radius:3px !important">
                        <i class="bi <?= esc($stat['icon']) ?> fs-5"></i>
                    </span>
                </div>
                <h2 class="mb-0"><?= number_format((int) $stat['value']) ?></h2>
                <div class="text-secondary mt-2" style="font-size:11px">Data keseluruhan sistem</div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="p-3 p-lg-4 h-100" style="background:#fffefa;border:1px solid #e9e4d9;border-radius:4px">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-secondary small">Menunggu Persetujuan</div>
                    <h3 class="mt-2 mb-0"><?= number_format((int) ($menunggu ?? 0)) ?></h3>
                </div>
                <div class="p-3" style="background:#f5eddc;color:#92713d;border-radius:3px">
                    <i class="bi bi-hourglass-split fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="p-3 p-lg-4 h-100" style="background:#fffefa;border:1px solid #e9e4d9;border-radius:4px">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-secondary small">Sedang Dipinjam</div>
                    <h3 class="mt-2 mb-0"><?= number_format((int) ($sedangDipinjam ?? 0)) ?></h3>
                </div>
                <div class="p-3" style="background:#e8efe6;color:#52745d;border-radius:3px">
                    <i class="bi bi-journal-arrow-up fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="p-4 h-100" style="background:#fffefa;border:1px solid #e9e4d9;border-radius:4px">
            <h6 class="mb-1">Ringkasan Peminjaman</h6>
            <p class="text-secondary small mb-3">Perbandingan status transaksi saat ini</p>
            <div style="height:235px">
                <canvas id="loanChart"></canvas>
            </div>
            <div class="mt-3 d-flex justify-content-between small">
                <span class="text-secondary">Terlambat</span>
                <strong style="color:#b45d4d"><?= number_format((int) ($terlambat ?? 0)) ?> transaksi</strong>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="p-4 h-100" style="background:#fffefa;border:1px solid #e9e4d9;border-radius:4px">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="mb-1">Peminjaman Terbaru</h6>
                    <p class="text-secondary small mb-0">Aktivitas transaksi terakhir</p>
                </div>
                <i class="bi bi-arrow-up-right text-primary fs-5"></i>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr class="text-secondary" style="font-size:11px">
                            <th>ANGGOTA</th>
                            <th>BUKU</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($peminjamanTerbaru)): ?>
                        <?php foreach ($peminjamanTerbaru as $pinjam): ?>
                            <?php
                            $status = $pinjam['status'] ?? 'menunggu';
                            $badgeClass = match ($status) {
                                'menunggu' => 'text-bg-warning',
                                'disetujui', 'dipinjam' => 'text-bg-primary',
                                'ditolak' => 'text-bg-danger',
                                'dikembalikan' => 'text-bg-success',
                                default => 'text-bg-secondary',
                            };
                            ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold small"><?= esc($pinjam['nama'] ?? 'Anggota') ?></div>
                                    <div class="text-secondary" style="font-size:10px">
                                        <?= esc($pinjam['tanggal_pinjam'] ?? '-') ?>
                                    </div>
                                </td>
                                <td class="small"><?= esc($pinjam['judul'] ?? 'Buku') ?></td>
                                <td><span class="badge <?= $badgeClass ?>"><?= esc(ucfirst($status)) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3" class="text-center text-secondary py-4">Belum ada transaksi peminjaman.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="p-4" style="background:#fffefa;border:1px solid #e9e4d9;border-radius:4px">
    <div class="mb-3">
        <h6 class="mb-1">Log Aktivitas Terbaru</h6>
        <p class="text-secondary small mb-0">Catatan aktivitas pengguna dalam sistem</p>
    </div>

    <?php if (!empty($aktivitas)): ?>
        <?php foreach ($aktivitas as $log): ?>
            <div class="d-flex gap-3 align-items-start py-3 border-bottom">
                <div class="rounded-circle d-grid flex-shrink-0"
                     style="width:38px;height:38px;background:#eef1ea;color:#526d65;place-items:center">
                    <i class="bi bi-activity"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-semibold small"><?= esc($log['nama'] ?? 'Pengguna') ?></div>
                    <div class="text-secondary small"><?= esc($log['aktivitas'] ?? '-') ?></div>
                </div>
                <div class="text-secondary text-end" style="font-size:10px">
                    <?= esc($log['created_at'] ?? '-') ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="text-center text-secondary py-4">Belum ada aktivitas yang tercatat.</div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const loanCanvas = document.getElementById('loanChart');

    new Chart(loanCanvas, {
        type: 'doughnut',
        data: {
            labels: ['Menunggu', 'Sedang Dipinjam', 'Terlambat', 'Dikembalikan'],
            datasets: [{
                data: [
                    <?= (int) ($menunggu ?? 0) ?>,
                    <?= (int) ($sedangDipinjam ?? 0) ?>,
                    <?= (int) ($terlambat ?? 0) ?>,
                    <?= (int) (($totalPeminjaman ?? 0) - ($menunggu ?? 0) - ($sedangDipinjam ?? 0) - ($terlambat ?? 0)) ?>
                ],
                backgroundColor: ['#a87854', '#526d65', '#b45d4d', '#8a9a7b'],
                borderWidth: 0,
                hoverOffset: 7
            }]
        },
        options: {
            maintainAspectRatio: false,
            cutout: '72%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { usePointStyle: true, padding: 17, boxWidth: 8, font: { size: 10 } }
                }
            }
        }
    });
</script>
<?= $this->endSection() ?>
