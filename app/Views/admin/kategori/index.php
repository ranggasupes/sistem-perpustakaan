
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Kategori</h3>
            <p class="text-muted mb-0">
                Kelola kategori buku perpustakaan.
            </p>
        </div>

        <button class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg"></i> Tambah Kategori
        </button>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="<?= site_url('admin/kategori') ?>"
                  method="get"
                  class="row g-2 mb-4">

                <div class="col-md-5">
                    <input type="text"
                           name="keyword"
                           class="form-control"
                           placeholder="Cari nama kategori..."
                           value="<?= esc($keyword ?? '') ?>">
                </div>

                <div class="col-auto">
                    <button class="btn btn-dark">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    <a href="<?= site_url('admin/kategori') ?>"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="70">No.</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($kategori)): ?>

                            <?php foreach ($kategori as $i => $item): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>

                                    <td class="fw-semibold">
                                        <?= esc($item['nama_kategori']) ?>
                                    </td>

                                    <td>
                                        <?= esc($item['deskripsi'] ?: '-') ?>
                                    </td>

                                    <td class="text-center">

                                        <button
                                            class="btn btn-sm btn-warning"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEdit<?= $item['id'] ?>">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <button
                                            class="btn btn-sm btn-danger"
                                            onclick="hapusKategori(<?= $item['id'] ?>)">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </td>
                                </tr>

                                <!-- Modal Edit -->
                                <div class="modal fade"
                                     id="modalEdit<?= $item['id'] ?>"
                                     tabindex="-1">

                                    <div class="modal-dialog">
                                        <div class="modal-content">

                                            <form action="<?= site_url('admin/kategori/update/' . $item['id']) ?>"
                                                  method="post">

                                                <?= csrf_field() ?>

                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        Edit Kategori
                                                    </h5>

                                                    <button type="button"
                                                            class="btn-close"
                                                            data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">

                                                    <div class="mb-3">
                                                        <label class="form-label">
                                                            Nama Kategori
                                                        </label>

                                                        <input type="text"
                                                               name="nama_kategori"
                                                               class="form-control"
                                                               value="<?= esc($item['nama_kategori']) ?>"
                                                               required>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label">
                                                            Deskripsi
                                                        </label>

                                                        <textarea name="deskripsi"
                                                                  class="form-control"
                                                                  rows="3"><?= esc($item['deskripsi']) ?></textarea>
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
                                                        Simpan Perubahan
                                                    </button>
                                                </div>

                                            </form>

                                        </div>
                                    </div>
                                </div>

                            <?php endforeach ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="4"
                                    class="text-center text-muted py-4">
                                    Belum ada data kategori.
                                </td>
                            </tr>

                        <?php endif ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="<?= site_url('admin/kategori/simpan') ?>"
                  method="post">

                <?= csrf_field() ?>

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kategori</h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>

                        <input type="text"
                               name="nama_kategori"
                               class="form-control"
                               placeholder="Contoh: Teknologi"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>

                        <textarea name="deskripsi"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Deskripsi kategori..."></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Tambahkan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- Form Hapus -->
<form id="formHapus" method="post">
    <?= csrf_field() ?>
</form>

<script>
function hapusKategori(id) {
    Swal.fire({
        title: 'Hapus kategori?',
        text: 'Kategori yang masih digunakan buku tidak dapat dihapus.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById('formHapus');
            form.action = '<?= site_url('admin/kategori/hapus') ?>/' + id;
            form.submit();
        }
    });
}
</script>

<?php if (session()->getFlashdata('success')): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: <?= json_encode(session()->getFlashdata('success')) ?>,
    timer: 2000,
    showConfirmButton: false
});
</script>
<?php endif ?>

<?php if (session()->getFlashdata('error')): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal!',
    text: <?= json_encode(session()->getFlashdata('error')) ?>,
    confirmButtonText: 'Mengerti'
});
</script>
<?php endif ?>

<?= $this->endSection() ?>
