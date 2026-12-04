<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BukuModel;
use App\Models\KategoriModel;
use App\Models\LogAktivitasModel;

class BukuController extends BaseController
{
    protected $bukuModel;
    protected $kategoriModel;
    protected $logModel;

    public function __construct()
    {
        $this->bukuModel = new BukuModel();
        $this->kategoriModel = new KategoriModel();
        $this->logModel = new LogAktivitasModel();
    }

    // MENAMPILKAN DATA BUKU DENGAN PAGINATION
    public function index()
    {
        $keyword = trim($this->request->getGet('keyword') ?? '');
        $kategoriId = $this->request->getGet('kategori_id');

        $builder = $this->bukuModel
            ->select("
                buku.*,
                GROUP_CONCAT(
                    DISTINCT kategori.nama_kategori
                    ORDER BY kategori.nama_kategori
                    SEPARATOR ', '
                ) AS nama_kategori
            ")
            ->join(
                'buku_kategori',
                'buku_kategori.buku_id = buku.id',
                'left'
            )
            ->join(
                'kategori',
                'kategori.id = buku_kategori.kategori_id',
                'left'
            );

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('buku.judul', $keyword)
                ->orLike('buku.penulis', $keyword)
                ->orLike('buku.isbn', $keyword)
                ->groupEnd();
        }

        if ($kategoriId !== null && $kategoriId !== '') {
            $builder->where(
                'buku.id IN (
                    SELECT bk.buku_id
                    FROM buku_kategori bk
                    WHERE bk.kategori_id = ' . (int) $kategoriId . '
                )',
                null,
                false
            );
        }

        // Maksimal 10 buku dalam satu halaman.
        $buku = $builder
            ->groupBy('buku.id')
            ->orderBy('buku.id', 'DESC')
            ->paginate(10, 'buku');

        // Mengambil genre setiap buku untuk modal edit.
        $db = db_connect();

        foreach ($buku as &$item) {
            $genre = $db->table('buku_kategori')
                ->select('kategori_id')
                ->where('buku_id', $item['id'])
                ->get()
                ->getResultArray();

            $item['genre_ids'] = array_map(
                'intval',
                array_column($genre, 'kategori_id')
            );
        }

        unset($item);

        $data = [
            'buku' => $buku,
            'pager' => $this->bukuModel->pager,
            'kategori' => $this->kategoriModel
                ->orderBy('nama_kategori', 'ASC')
                ->findAll(),
            'keyword' => $keyword,
            'kategoriId' => $kategoriId
        ];

        return view('admin/buku/index', $data);
    }

    // MENAMBAHKAN BUKU
    public function simpan()
    {
        $rules = [
            'judul' => 'required|min_length[2]|max_length[255]',
            'penulis' => 'required|max_length[255]',
            'penerbit' => 'permit_empty|max_length[255]',
            'tahun_terbit' => 'required|exact_length[4]|numeric',
            'isbn' => 'permit_empty|max_length[30]',
            'stok_total' => 'required|is_natural',
            'stok_tersedia' => 'required|is_natural',
            'deskripsi' => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost();
        $kategoriIds = $this->ambilGenreValid();

        if (empty($kategoriIds)) {
            return redirect()->back()->withInput()
                ->with('error', 'Pilih minimal satu genre untuk buku.');
        }

        if (!$this->semuaGenreValid($kategoriIds)) {
            return redirect()->back()->withInput()
                ->with('error', 'Terdapat genre yang tidak valid.');
        }

        if ((int) $data['stok_tersedia'] > (int) $data['stok_total']) {
            return redirect()->back()->withInput()
                ->with('error', 'Stok tersedia tidak boleh melebihi stok total.');
        }

        $file = $this->request->getFile('gambar');
        $namaGambar = null;

        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$this->validasiGambar($file)) {
                return redirect()->back()->withInput()
                    ->with('error', 'Gambar harus JPG, PNG, atau WebP dengan ukuran maksimal 5 MB.');
            }

            $namaGambar = $this->uploadGambar($file);

            if (!$namaGambar) {
                return redirect()->back()->withInput()
                    ->with('error', 'Gagal mengunggah gambar. Periksa folder uploads/buku.');
            }
        }

        $db = db_connect();
        $db->transBegin();

        try {
            $dataBuku = [
                'kategori_id' => $kategoriIds[0],
                'judul' => trim($data['judul']),
                'penulis' => trim($data['penulis']),
                'penerbit' => trim($data['penerbit'] ?? ''),
                'tahun_terbit' => (int) $data['tahun_terbit'],
                'isbn' => trim($data['isbn'] ?? '') ?: null,
                'stok_total' => (int) $data['stok_total'],
                'stok_tersedia' => (int) $data['stok_tersedia'],
                'deskripsi' => trim($data['deskripsi'] ?? ''),
                'gambar' => $namaGambar
            ];

            $idBuku = $this->bukuModel->insert($dataBuku);

            if (!$idBuku) {
                throw new \RuntimeException(
                    $this->pesanErrorDatabase('Buku gagal disimpan.')
                );
            }

            foreach ($kategoriIds as $kategoriId) {
                $db->table('buku_kategori')->insert([
                    'buku_id' => $idBuku,
                    'kategori_id' => $kategoriId
                ]);
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyimpan relasi genre buku.');
            }

            $db->transCommit();

            $this->catatAktivitas('Menambahkan buku: ' . $data['judul']);

            return redirect()->to('/admin/buku')
                ->with('success', 'Buku berhasil ditambahkan.');

        } catch (\Throwable $e) {
            $db->transRollback();

            if ($namaGambar) {
                $this->hapusFileGambar($namaGambar);
            }

            log_message('error', 'Gagal menyimpan buku: ' . $e->getMessage());

            return redirect()->back()->withInput()
                ->with('error', 'Buku gagal disimpan: ' . $e->getMessage());
        }
    }

    // MENGEDIT DATA BUKU
    public function update($id)
    {
        $buku = $this->bukuModel->find($id);

        if (!$buku) {
            return redirect()->to('/admin/buku')
                ->with('error', 'Data buku tidak ditemukan.');
        }

        $rules = [
            'judul' => 'required|min_length[2]|max_length[255]',
            'penulis' => 'required|max_length[255]',
            'penerbit' => 'permit_empty|max_length[255]',
            'tahun_terbit' => 'required|exact_length[4]|numeric',
            'isbn' => 'permit_empty|max_length[30]',
            'stok_total' => 'required|is_natural',
            'stok_tersedia' => 'required|is_natural',
            'deskripsi' => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost();
        $kategoriIds = $this->ambilGenreValid();

        if (empty($kategoriIds)) {
            return redirect()->back()->withInput()
                ->with('error', 'Pilih minimal satu genre untuk buku.');
        }

        if (!$this->semuaGenreValid($kategoriIds)) {
            return redirect()->back()->withInput()
                ->with('error', 'Terdapat genre yang tidak valid.');
        }

        $stokDipinjam = (int) $buku['stok_total']
            - (int) $buku['stok_tersedia'];

        $stokTotalBaru = (int) $data['stok_total'];
        $stokTersediaBaru = (int) $data['stok_tersedia'];

        if ($stokTotalBaru < $stokDipinjam) {
            return redirect()->back()->withInput()
                ->with('error', 'Stok total tidak boleh lebih kecil dari jumlah buku yang sedang dipinjam.');
        }

        if ($stokTersediaBaru > ($stokTotalBaru - $stokDipinjam)) {
            return redirect()->back()->withInput()
                ->with('error', 'Stok tersedia tidak sesuai dengan jumlah stok yang sedang dipinjam.');
        }

        $namaGambar = $buku['gambar'];
        $gambarBaru = null;

        $file = $this->request->getFile('gambar');

        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$this->validasiGambar($file)) {
                return redirect()->back()->withInput()
                    ->with('error', 'Gambar harus JPG, PNG, atau WebP dengan ukuran maksimal 5 MB.');
            }

            $gambarBaru = $this->uploadGambar($file);

            if (!$gambarBaru) {
                return redirect()->back()->withInput()
                    ->with('error', 'Gagal mengunggah gambar. Periksa folder uploads/buku.');
            }

            $namaGambar = $gambarBaru;
        }

        $db = db_connect();
        $db->transBegin();

        try {
            $hasil = $this->bukuModel->update($id, [
                'kategori_id' => $kategoriIds[0],
                'judul' => trim($data['judul']),
                'penulis' => trim($data['penulis']),
                'penerbit' => trim($data['penerbit'] ?? ''),
                'tahun_terbit' => (int) $data['tahun_terbit'],
                'isbn' => trim($data['isbn'] ?? '') ?: null,
                'stok_total' => $stokTotalBaru,
                'stok_tersedia' => $stokTersediaBaru,
                'deskripsi' => trim($data['deskripsi'] ?? ''),
                'gambar' => $namaGambar
            ]);

            if ($hasil === false) {
                throw new \RuntimeException(
                    $this->pesanErrorDatabase('Data buku gagal diperbarui.')
                );
            }

            $db->table('buku_kategori')
                ->where('buku_id', $id)
                ->delete();

            foreach ($kategoriIds as $kategoriId) {
                $db->table('buku_kategori')->insert([
                    'buku_id' => $id,
                    'kategori_id' => $kategoriId
                ]);
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Gagal memperbarui genre buku.');
            }

            $db->transCommit();

            if ($gambarBaru) {
                $this->hapusFileGambar($buku['gambar']);
            }

            $this->catatAktivitas('Mengubah buku: ' . $data['judul']);

            return redirect()->to('/admin/buku')
                ->with('success', 'Data buku berhasil diperbarui.');

        } catch (\Throwable $e) {
            $db->transRollback();

            if ($gambarBaru) {
                $this->hapusFileGambar($gambarBaru);
            }

            log_message('error', 'Gagal memperbarui buku: ' . $e->getMessage());

            return redirect()->back()->withInput()
                ->with('error', 'Data buku gagal diperbarui: ' . $e->getMessage());
        }
    }

    // MENGHAPUS BUKU
    public function hapus($id)
    {
        $buku = $this->bukuModel->find($id);

        if (!$buku) {
            return redirect()->to('/admin/buku')
                ->with('error', 'Data buku tidak ditemukan.');
        }

        $jumlahPeminjaman = db_connect()
            ->table('peminjaman')
            ->where('buku_id', $id)
            ->countAllResults();

        if ($jumlahPeminjaman > 0) {
            return redirect()->to('/admin/buku')
                ->with('error', 'Buku tidak dapat dihapus karena memiliki riwayat peminjaman.');
        }

        try {
            $hasil = $this->bukuModel->delete($id);

            if ($hasil === false) {
                return redirect()->to('/admin/buku')
                    ->with('error', $this->pesanErrorDatabase('Buku gagal dihapus.'));
            }

            $this->hapusFileGambar($buku['gambar']);
            $this->catatAktivitas('Menghapus buku: ' . $buku['judul']);

            return redirect()->to('/admin/buku')
                ->with('success', 'Buku berhasil dihapus.');

        } catch (\Throwable $e) {
            log_message('error', 'Gagal menghapus buku: ' . $e->getMessage());

            return redirect()->to('/admin/buku')
                ->with('error', 'Terjadi kesalahan saat menghapus buku.');
        }
    }

    // MENGAMBIL DAN MEMVALIDASI GENRE
    private function ambilGenreValid(): array
    {
        $kategoriIds = $this->request->getPost('kategori_ids');

        if (!is_array($kategoriIds)) {
            return [];
        }

        $hasil = [];

        foreach ($kategoriIds as $id) {
            if (
                filter_var($id, FILTER_VALIDATE_INT) !== false
                && (int) $id > 0
            ) {
                $hasil[] = (int) $id;
            }
        }

        return array_values(array_unique($hasil));
    }

    private function semuaGenreValid(array $kategoriIds): bool
    {
        if (empty($kategoriIds)) {
            return false;
        }

        $jumlahValid = $this->kategoriModel
            ->whereIn('id', $kategoriIds)
            ->countAllResults();

        return $jumlahValid === count($kategoriIds);
    }

    // PESAN ERROR DATABASE
    private function pesanErrorDatabase($pesanDefault)
    {
        $errorModel = $this->bukuModel->errors();
        $errorDB = db_connect()->error();

        if (!empty($errorModel)) {
            return implode(', ', $errorModel);
        }

        return $errorDB['message'] ?? $pesanDefault;
    }

    // VALIDASI GAMBAR
    private function validasiGambar($file)
    {
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return false;
        }

        $mimeDiizinkan = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        return in_array($file->getMimeType(), $mimeDiizinkan, true)
            && $file->getSize() <= (5 * 1024 * 1024);
    }

    // UPLOAD GAMBAR
    private function uploadGambar($file)
    {
        $path = FCPATH . 'uploads/buku/';

        if (!is_dir($path)) {
            if (!mkdir($path, 0777, true) && !is_dir($path)) {
                log_message('error', 'Gagal membuat folder upload: ' . $path);
                return false;
            }
        }

        if (!is_writable($path)) {
            log_message('error', 'Folder upload tidak dapat ditulisi: ' . $path);
            return false;
        }

        $namaFile = $file->getRandomName();

        try {
            $file->move($path, $namaFile);

            if (is_file($path . $namaFile)) {
                return $namaFile;
            }

        } catch (\Throwable $e) {
            log_message('error', 'Gagal upload gambar: ' . $e->getMessage());
        }

        return false;
    }

    // MENGHAPUS FILE GAMBAR
    private function hapusFileGambar($namaFile)
    {
        if (empty($namaFile)) {
            return;
        }

        $path = FCPATH . 'uploads/buku/' . basename($namaFile);

        if (is_file($path)) {
            unlink($path);
        }
    }

    // MENCATAT AKTIVITAS
    private function catatAktivitas($aktivitas)
    {
        try {
            $this->logModel->insert([
                'user_id' => session()->get('user_id'),
                'aktivitas' => $aktivitas,
                'created_at' => date('Y-m-d H:i:s')
            ]);

        } catch (\Throwable $e) {
            log_message('error', 'Gagal mencatat aktivitas: ' . $e->getMessage());
        }
    }
}