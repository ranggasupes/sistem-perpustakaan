
<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Anggota</h3>
            <p class="text-muted mb-0">
                Kelola akun dan data anggota perpustakaan.
            </p>
        </div>

        <button class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalTambah">
            <i class="bi bi-person-plus"></i> Tambah Anggota
        </button>
    </div>

    <!-- RINGKASAN -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 me-3">
                        <i class="bi bi-people fs-3"></i>
                    </div>
                    <div>
                        <small class="text-muted">Total Anggota</small>
                        <h4 class="fw-bold mb-0">
                            <?= count($anggota) ?>
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TABEL -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <!-- PENCARIAN -->
            <form action="<?= site_url('admin/anggota') ?>"
                  method="get"
                  class="row g-2 mb-4">

                <div class="col-md-5">
                    <input type="text"
                           name="keyword"
                           class="form-control"
                           placeholder="Cari nama, email, atau nomor telepon..."
                           value="<?= esc($keyword) ?>">
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-dark">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    <a href="<?= site_url('admin/anggota') ?>"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </form>

            <!-- DATA ANGGOTA -->
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Anggota</th>
                            <th>Email</th>
                            <th>Nomor Telepon</th>
                            <th>Alamat</th>
                            <th>Tanggal Daftar</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($anggota)): ?>

                        <?php foreach ($anggota as $i => $item): ?>

                            <tr>
                                <td><?= $i + 1 ?></td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-2"
                                             style="width:40px;height:40px;">
                                            <i class="bi bi-person fs-5"></i>
                                        </div>

                                        <div class="fw-semibold">
                                            <?= esc($item['nama']) ?>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <?= esc($item['email']) ?>
                                </td>

                                <td>
                                    <?= esc($item['no_telepon'] ?: '-') ?>
                                </td>

                                <td>
                                    <?= esc($item['alamat'] ?: '-') ?>
                                </td>

                                <td>
                                    <?= !empty($item['created_at'])
                                        ? esc(date('d-m-Y', strtotime($item['created_at'])))
                                        : '-' ?>
                                </td>

                                <td class="text-center">

                                    <button type="button"
                                            class="btn btn-sm btn-warning"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEdit<?= $item['id'] ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <button type="button"
                                            class="btn btn-sm btn-danger"
                                            onclick="hapusAnggota(<?= $item['id'] ?>)">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </td>
                            </tr>

                        <?php endforeach ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7"
                                class="text-center text-muted py-4">
                                Belum ada data anggota.
                            </td>
                        </tr>

                    <?php endif ?>

                    </tbody>

                </table>

            </div>
        </div>
    </div>

</div>


<!-- ====================================== -->
<!-- MODAL TAMBAH ANGGOTA -->
<!-- ====================================== -->

<div class="modal fade" id="modalTambah" tabindex="-1">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <form action="<?= site_url('admin/anggota/simpan') ?>"
                  method="post">

                <?= csrf_field() ?>

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-person-plus me-2"></i>
                        Tambah Anggota Baru
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap *</label>

                            <input type="text"
                                   name="nama"
                                   class="form-control"
                                   placeholder="Masukkan nama lengkap"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email *</label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   placeholder="contoh@email.com"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Password *</label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   minlength="8"
                                   placeholder="Minimal 8 karakter"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nomor Telepon</label>

                            <input type="text"
                                   name="no_telepon"
                                   class="form-control"
                                   placeholder="Masukkan nomor telepon">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Alamat</label>

                            <textarea name="alamat"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Masukkan alamat anggota"></textarea>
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
                        Simpan Anggota
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- ====================================== -->
<!-- MODAL EDIT ANGGOTA -->
<!-- ====================================== -->

<?php foreach ($anggota as $item): ?>

<div class="modal fade"
     id="modalEdit<?= $item['id'] ?>"
     tabindex="-1">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <form action="<?= site_url('admin/anggota/update/' . $item['id']) ?>"
                  method="post">

                <?= csrf_field() ?>

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-pencil-square me-2"></i>
                        Edit Data Anggota
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap *</label>

                            <input type="text"
                                   name="nama"
                                   class="form-control"
                                   value="<?= esc($item['nama']) ?>"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email *</label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="<?= esc($item['email']) ?>"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nomor Telepon</label>

                            <input type="text"
                                   name="no_telepon"
                                   class="form-control"
                                   value="<?= esc($item['no_telepon']) ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Password Baru</label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   minlength="8"
                                   placeholder="Kosongkan jika tidak diubah">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Alamat</label>

                            <textarea name="alamat"
                                      class="form-control"
                                      rows="3"><?= esc($item['alamat']) ?></textarea>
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


<!-- ====================================== -->
<!-- FORM HAPUS -->
<!-- ====================================== -->

<form id="formHapusAnggota" method="post">
    <?= csrf_field() ?>
</form>


<!-- ====================================== -->
<!-- SWEETALERT2 -->
<!-- ====================================== -->

<script>

function hapusAnggota(id) {

    Swal.fire({
        title: 'Hapus anggota?',
        text: 'Anggota yang memiliki riwayat peminjaman tidak dapat dihapus.',
        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',

        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal'

    }).then((result) => {

        if (result.isConfirmed) {

            const form = document.getElementById('formHapusAnggota');

            form.action = '<?= site_url('admin/anggota/hapus') ?>/' + id;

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
