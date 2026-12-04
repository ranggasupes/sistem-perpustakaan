
<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Buku</h3>
            <p class="text-muted mb-0">Kelola koleksi buku perpustakaan.</p>
        </div>

        <button class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg"></i> Tambah Buku
        </button>
    </div>

    <!-- PERINGATAN KATEGORI -->
    <?php if (empty($kategori)): ?>
        <div class="alert alert-warning">
            Belum ada kategori. Tambahkan kategori terlebih dahulu.
            <a href="<?= site_url('admin/kategori') ?>">Kelola kategori</a>
        </div>
    <?php endif ?>

    <!-- DAFTAR BUKU -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <!-- PENCARIAN -->
            <form action="<?= site_url('admin/buku') ?>"
                  method="get"
                  class="row g-2 mb-4">

                <div class="col-md-5">
                    <input type="text"
                           name="keyword"
                           class="form-control"
                           placeholder="Cari judul, penulis, ISBN..."
                           value="<?= esc($keyword) ?>">
                </div>

                <div class="col-md-3">
                    <select name="kategori_id" class="form-select">
                        <option value="">Semua Kategori</option>

                        <?php foreach ($kategori as $kat): ?>
                            <option value="<?= $kat['id'] ?>"
                                <?= (string) $kategoriId === (string) $kat['id'] ? 'selected' : '' ?>>
                                <?= esc($kat['nama_kategori']) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-dark">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    <a href="<?= site_url('admin/buku') ?>"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </form>

            <!-- TABEL BUKU -->
            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Sampul</th>
                            <th>Informasi Buku</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($buku)): ?>

                        <?php foreach ($buku as $i => $item): ?>

                            <tr>
                                <td><?= $i + 1 ?></td>

                                <!-- SAMPUL -->
                                <td>
                                    <?php if (!empty($item['gambar'])): ?>

                                        <img src="<?= base_url('uploads/buku/' . $item['gambar']) ?>"
                                             alt="Sampul buku"
                                             style="width:55px;height:75px;object-fit:cover;border-radius:6px;">

                                    <?php else: ?>

                                        <div class="bg-light d-flex align-items-center justify-content-center"
                                             style="width:55px;height:75px;border-radius:6px;">
                                            <i class="bi bi-book fs-3 text-secondary"></i>
                                        </div>

                                    <?php endif ?>
                                </td>

                                <!-- INFORMASI BUKU -->
                                <td>
                                    <div class="fw-semibold">
                                        <?= esc($item['judul']) ?>
                                    </div>

                                    <small class="text-muted">
                                        <?= esc($item['penulis']) ?>
                                    </small>

                                    <br>

                                    <small class="text-muted">
                                        ISBN: <?= esc($item['isbn'] ?: '-') ?>
                                    </small>

                                    <br>

                                    <small class="text-muted">
                                        Tahun: <?= esc($item['tahun_terbit']) ?>
                                    </small>
                                </td>

                                <!-- KATEGORI -->
                                <td>
                                    <?= esc($item['nama_kategori'] ?? '-') ?>
                                </td>

                                <!-- STOK -->
                                <td>
                                    <span class="badge bg-primary">
                                        <?= esc($item['stok_tersedia']) ?> tersedia
                                    </span>

                                    <br>

                                    <small class="text-muted">
                                        Total: <?= esc($item['stok_total']) ?>
                                    </small>
                                </td>

                                <!-- AKSI -->
                                <td class="text-center">

                                    <button type="button"
                                            class="btn btn-sm btn-warning"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEdit<?= $item['id'] ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <button type="button"
                                            class="btn btn-sm btn-danger"
                                            onclick="hapusBuku(<?= $item['id'] ?>)">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </td>
                            </tr>

                        <?php endforeach ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6"
                                class="text-center text-muted py-4">
                                Belum ada data buku.
                            </td>
                        </tr>

                    <?php endif ?>

                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>


<!-- ================================================== -->
<!-- MODAL TAMBAH BUKU -->
<!-- ================================================== -->

<div class="modal fade" id="modalTambah" tabindex="-1">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <form action="<?= site_url('admin/buku/simpan') ?>"
                  method="post"
                  enctype="multipart/form-data">

                <?= csrf_field() ?>

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-plus-circle me-2"></i>
                        Tambah Buku Baru
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-8">
                            <label class="form-label">Judul Buku *</label>

                            <input type="text"
                                   name="judul"
                                   class="form-control"
                                   placeholder="Masukkan judul buku"
                                   required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Kategori *</label>

                            <select name="kategori_id"
                                    class="form-select"
                                    required>

                                <option value="">Pilih kategori</option>

                                <?php foreach ($kategori as $kat): ?>
                                    <option value="<?= $kat['id'] ?>">
                                        <?= esc($kat['nama_kategori']) ?>
                                    </option>
                                <?php endforeach ?>

                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Penulis *</label>

                            <input type="text"
                                   name="penulis"
                                   class="form-control"
                                   placeholder="Nama penulis"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Penerbit</label>

                            <input type="text"
                                   name="penerbit"
                                   class="form-control"
                                   placeholder="Nama penerbit">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tahun Terbit *</label>

                            <input type="number"
                                   name="tahun_terbit"
                                   class="form-control"
                                   min="1000"
                                   max="9999"
                                   placeholder="2024"
                                   required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">ISBN</label>

                            <input type="text"
                                   name="isbn"
                                   class="form-control"
                                   placeholder="Nomor ISBN">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Stok Total *</label>

                            <input type="number"
                                   name="stok_total"
                                   class="form-control"
                                   min="0"
                                   value="1"
                                   required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Stok Tersedia *</label>

                            <input type="number"
                                   name="stok_tersedia"
                                   class="form-control"
                                   min="0"
                                   value="1"
                                   required>
                        </div>

                        <!-- UPLOAD GAMBAR -->
                        <div class="col-md-8">
                            <label class="form-label">Gambar Sampul</label>

                            <input type="file"
                                   name="gambar"
                                   class="form-control"
                                   accept=".jpg,.jpeg,.png,.webp">

                            <small class="text-muted">
                                Format JPG, PNG, atau WebP. Maksimal 5 MB.
                            </small>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>

                            <textarea name="deskripsi"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Deskripsi singkat buku..."></textarea>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                            class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Buku
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- ================================================== -->
<!-- MODAL EDIT BUKU -->
<!-- ================================================== -->

<?php foreach ($buku as $item): ?>

<div class="modal fade"
     id="modalEdit<?= $item['id'] ?>"
     tabindex="-1">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <form action="<?= site_url('admin/buku/update/' . $item['id']) ?>"
                  method="post"
                  enctype="multipart/form-data">

                <?= csrf_field() ?>

                <div class="modal-header">

                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-pencil-square me-2"></i>
                        Edit Data Buku
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-8">
                            <label class="form-label">Judul Buku *</label>

                            <input type="text"
                                   name="judul"
                                   class="form-control"
                                   value="<?= esc($item['judul']) ?>"
                                   required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Kategori *</label>

                            <select name="kategori_id"
                                    class="form-select"
                                    required>

                                <?php foreach ($kategori as $kat): ?>

                                    <option value="<?= $kat['id'] ?>"
                                        <?= $item['kategori_id'] == $kat['id'] ? 'selected' : '' ?>>

                                        <?= esc($kat['nama_kategori']) ?>

                                    </option>

                                <?php endforeach ?>

                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Penulis *</label>

                            <input type="text"
                                   name="penulis"
                                   class="form-control"
                                   value="<?= esc($item['penulis']) ?>"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Penerbit</label>

                            <input type="text"
                                   name="penerbit"
                                   class="form-control"
                                   value="<?= esc($item['penerbit']) ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Tahun Terbit *</label>

                            <input type="number"
                                   name="tahun_terbit"
                                   class="form-control"
                                   value="<?= esc($item['tahun_terbit']) ?>"
                                   min="1000"
                                   max="9999"
                                   required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">ISBN</label>

                            <input type="text"
                                   name="isbn"
                                   class="form-control"
                                   value="<?= esc($item['isbn']) ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Stok Total *</label>

                            <input type="number"
                                   name="stok_total"
                                   class="form-control"
                                   value="<?= esc($item['stok_total']) ?>"
                                   min="0"
                                   required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Stok Tersedia *</label>

                            <input type="number"
                                   name="stok_tersedia"
                                   class="form-control"
                                   value="<?= esc($item['stok_tersedia']) ?>"
                                   min="0"
                                   required>
                        </div>

                        <!-- GANTI GAMBAR -->
                        <div class="col-md-8">
                            <label class="form-label">Ganti Gambar Sampul</label>

                            <input type="file"
                                   name="gambar"
                                   class="form-control"
                                   accept=".jpg,.jpeg,.png,.webp">

                            <small class="text-muted">
                                Format JPG, PNG, atau WebP. Maksimal 5 MB.
                                Kosongkan jika tidak ingin mengganti gambar.
                            </small>
                        </div>

                        <!-- PREVIEW GAMBAR LAMA -->
                        <div class="col-12">

                            <?php if (!empty($item['gambar'])): ?>

                                <div class="mt-2">
                                    <small class="text-muted d-block mb-2">
                                        Sampul saat ini:
                                    </small>

                                    <img src="<?= base_url('uploads/buku/' . $item['gambar']) ?>"
                                         alt="Sampul buku"
                                         style="width:75px;height:100px;object-fit:cover;border-radius:6px;">
                                </div>

                            <?php endif ?>

                        </div>

                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>

                            <textarea name="deskripsi"
                                      class="form-control"
                                      rows="3"><?= esc($item['deskripsi']) ?></textarea>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                            class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php endforeach ?>


<!-- ================================================== -->
<!-- FORM HAPUS BUKU -->
<!-- ================================================== -->

<form id="formHapusBuku" method="post">
    <?= csrf_field() ?>
</form>


<!-- ================================================== -->
<!-- JAVASCRIPT DAN SWEETALERT2 -->
<!-- ================================================== -->

<script>

// KONFIRMASI HAPUS BUKU
function hapusBuku(id) {

    Swal.fire({
        title: 'Hapus buku?',
        text: 'Data buku yang memiliki riwayat peminjaman tidak dapat dihapus.',
        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',

        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal'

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
