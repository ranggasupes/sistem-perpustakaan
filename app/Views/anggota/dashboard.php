
<?= $this->extend('layouts/anggota') ?>

<?= $this->section('content') ?>

<div class="rounded-4 p-4 p-lg-5 mb-4 text-white position-relative overflow-hidden"
     style="background:linear-gradient(115deg,#3159c9,#6687f1)">
    <div class="row align-items-center position-relative" style="z-index:1">
        <div class="col-lg-8">
            <span class="badge rounded-pill mb-3 px-3 py-2"
                  style="background:rgba(255,255,255,.18);color:white">
                <i class="bi bi-stars me-1"></i> MEMBER AREA
            </span>
            <h2 class="fw-bold mb-2">Hai, <?= esc(session()->get('nama') ?? 'Anggota') ?>!</h2>
            <p class="mb-0" style="color:#e4eaff">
                Selamat datang di PustakaPro. Pantau peminjaman dan aktivitas membaca kamu di sini.
            </p>
        </div>
        <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
            <i class="bi bi-book-half" style="font-size:100px;opacity:.25"></i>
        </div>
    </div>
    <div class="position-absolute rounded-circle"
         style="width:220px;height:220px;background:rgba(255,255,255,.07);right:8%;top:-100px"></div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-1">Aktivitas Peminjaman</h5>
        <p class="text-secondary small mb-0">Ringkasan aktivitas akun perpustakaanmu.</p>
    </div>
    <span class="badge rounded-pill px-3 py-2" style="background:#eaf0ff;color:#4263eb">
        <i class="bi bi-person-check me-1"></i> Akun Anggota
    </span>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="bg-white p-3 p-lg-4 rounded-4 h-100" style="border:1px solid #edf0f5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-secondary small fw-semibold">Sedang Dipinjam</span>
                <i class="bi bi-book-half fs-4" style="color:#4263eb"></i>
            </div>
            <h2 class="fw-bold mb-0"><?= number_format((int) ($sedangDipinjam ?? 0)) ?></h2>
            <div class="text-secondary mt-2" style="font-size:11px">Buku dalam peminjaman</div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="bg-white p-3 p-lg-4 rounded-4 h-100" style="border:1px solid #edf0f5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-secondary small fw-semibold">Menunggu</span>
                <i class="bi bi-hourglass-split fs-4" style="color:#d99719"></i>
            </div>
            <h2 class="fw-bold mb-0"><?= number_format((int) ($menunggu ?? 0)) ?></h2>
            <div class="text-secondary mt-2" style="font-size:11px">Menunggu persetujuan</div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="bg-white p-3 p-lg-4 rounded-4 h-100" style="border:1px solid #edf0f5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-secondary small fw-semibold">Dikembalikan</span>
                <i class="bi bi-check-circle fs-4" style="color:#15945b"></i>
            </div>
            <h2 class="fw-bold mb-0"><?= number_format((int) ($dikembalikan ?? 0)) ?></h2>
            <div class="text-secondary mt-2" style="font-size:11px">Transaksi selesai</div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="bg-white p-3 p-lg-4 rounded-4 h-100" style="border:1px solid #edf0f5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-secondary small fw-semibold">Terlambat</span>
                <i class="bi bi-exclamation-circle fs-4" style="color:#e05252"></i>
            </div>
            <h2 class="fw-bold mb-0"><?= number_format((int) ($terlambat ?? 0)) ?></h2>
            <div class="text-secondary mt-2" style="font-size:11px">Perlu segera dikembalikan</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="bg-white rounded-4 p-4 h-100" style="border:1px solid #edf0f5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-1">Riwayat Peminjaman</h5>
                    <p class="text-secondary small mb-0">Daftar transaksi peminjaman terakhirmu.</p>
                </div>
                <i class="bi bi-journal-text fs-4 text-primary"></i>
            </div>

            <?php if (!empty($peminjamanTerbaru)): ?>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-secondary" style="font-size:11px">
                                <th>BUKU</th>
                                <th>TANGGAL PINJAM</th>
                                <th>JATUH TEMPO</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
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
                                    <div class="fw-semibold small"><?= esc($pinjam['judul'] ?? 'Buku') ?></div>
                                </td>
                                <td class="small text-secondary"><?= esc($pinjam['tanggal_pinjam'] ?? '-') ?></td>
                                <td class="small text-secondary"><?= esc($pinjam['tanggal_jatuh_tempo'] ?? '-') ?></td>
                                <td><span class="badge <?= $badgeClass ?>"><?= esc(ucfirst($status)) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <div class="mb-3" style="font-size:48px;color:#c4cee0">
                        <i class="bi bi-journal-x"></i>
                    </div>
                    <h6 class="fw-bold">Belum ada peminjaman</h6>
                    <p class="text-secondary small mb-0">Riwayat peminjamanmu akan muncul di halaman ini.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="rounded-4 p-4 h-100 text-white"
             style="background:linear-gradient(145deg,#1d3157,#3458a6)">
            <div class="mb-4" style="font-size:35px">
                <i class="bi bi-lightbulb"></i>
            </div>
            <h5 class="fw-bold">Jadilah pembaca yang bijak</h5>
            <p class="small mb-4" style="color:#dbe5ff;line-height:1.8">
                Perhatikan tanggal jatuh tempo buku dan kembalikan tepat waktu agar koleksi dapat dinikmati anggota lainnya.
            </p>
            <div class="rounded-3 p-3" style="background:rgba(255,255,255,.12)">
                <div class="small" style="color:#dbe5ff">Jumlah buku yang sedang kamu pinjam</div>
                <div class="display-6 fw-bold"><?= number_format((int) ($sedangDipinjam ?? 0)) ?></div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
