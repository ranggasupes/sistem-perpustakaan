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

    // MENAMPILKAN DATA BUKU
    public function index()
    {
        $keyword = trim($this->request->getGet('keyword') ?? '');
        $kategoriId = $this->request->getGet('kategori_id');

        $builder = $this->bukuModel
            ->select('buku.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = buku.kategori_id', 'left');

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('buku.judul', $keyword)
                ->orLike('buku.penulis', $keyword)
                ->orLike('buku.isbn', $keyword)
                ->groupEnd();
        }

        if ($kategoriId !== null && $kategoriId !== '') {
            $builder->where('buku.kategori_id', $kategoriId);
        }

        $data = [
            'buku' => $builder->orderBy('buku.id', 'DESC')->findAll(),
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
        $file = $this->request->getFile('gambar');

        $rules = [
            'judul' => 'required|min_length[2]|max_length[255]',
            'kategori_id' => 'required|is_natural_no_zero',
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

        if (!$this->kategoriModel->find($data['kategori_id'])) {
            return redirect()->back()->withInput()
                ->with('error', 'Kategori tidak ditemukan.');
        }

        if ((int) $data['stok_tersedia'] > (int) $data['stok_total']) {
            return redirect()->back()->withInput()
                ->with('error', 'Stok tersedia tidak boleh melebihi stok total.');
        }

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

        $dataBuku = [
            'kategori_id' => (int) $data['kategori_id'],
            'judul' => trim($data['judul']),
            'penulis' => trim($data['penulis']),
            'penerbit' => trim($data['penerbit'] ?? ''),
            'tahun_terbit' => (int) $data['tahun_terbit'],
            'isbn' => trim($data['isbn'] ?? ''),
            'stok_total' => (int) $data['stok_total'],
            'stok_tersedia' => (int) $data['stok_tersedia'],
            'deskripsi' => trim($data['deskripsi'] ?? ''),
            'gambar' => $namaGambar
        ];

        try {
            $idBuku = $this->bukuModel->insert($dataBuku);

            if ($idBuku === false || $idBuku === null) {
                $errorModel = $this->bukuModel->errors();
                $errorDB = db_connect()->error();

                $pesan = !empty($errorModel)
                    ? implode(', ', $errorModel)
                    : ($errorDB['message'] ?? 'Penyimpanan database gagal.');

                if ($namaGambar) {
                    $this->hapusFileGambar($namaGambar);
                }

                return redirect()->back()->withInput()
                    ->with('error', 'Buku gagal disimpan: ' . $pesan);
            }

            $this->catatAktivitas('Menambahkan buku: ' . $data['judul']);

            return redirect()->to('/admin/buku')
                ->with('success', 'Buku berhasil ditambahkan.');

        } catch (\Throwable $e) {
            if ($namaGambar) {
                $this->hapusFileGambar($namaGambar);
            }

            log_message('error', 'Gagal menyimpan buku: ' . $e->getMessage());

            return redirect()->back()->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan buku: ' . $e->getMessage());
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
            'kategori_id' => 'required|is_natural_no_zero',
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

        if (!$this->kategoriModel->find($data['kategori_id'])) {
            return redirect()->back()->withInput()
                ->with('error', 'Kategori tidak ditemukan.');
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

        try {
            $hasil = $this->bukuModel->update($id, [
                'kategori_id' => (int) $data['kategori_id'],
                'judul' => trim($data['judul']),
                'penulis' => trim($data['penulis']),
                'penerbit' => trim($data['penerbit'] ?? ''),
                'tahun_terbit' => (int) $data['tahun_terbit'],
                'isbn' => trim($data['isbn'] ?? ''),
                'stok_total' => $stokTotalBaru,
                'stok_tersedia' => $stokTersediaBaru,
                'deskripsi' => trim($data['deskripsi'] ?? ''),
                'gambar' => $namaGambar
            ]);

            if ($hasil === false) {
                $errorModel = $this->bukuModel->errors();
                $errorDB = db_connect()->error();

                $pesan = !empty($errorModel)
                    ? implode(', ', $errorModel)
                    : ($errorDB['message'] ?? 'Pembaruan database gagal.');

                if ($gambarBaru) {
                    $this->hapusFileGambar($gambarBaru);
                }

                return redirect()->back()->withInput()
                    ->with('error', 'Data buku gagal diperbarui: ' . $pesan);
            }

            if ($gambarBaru) {
                $this->hapusFileGambar($buku['gambar']);
            }

            $this->catatAktivitas('Mengubah buku: ' . $data['judul']);

            return redirect()->to('/admin/buku')
                ->with('success', 'Data buku berhasil diperbarui.');

        } catch (\Throwable $e) {
            if ($gambarBaru) {
                $this->hapusFileGambar($gambarBaru);
            }

            log_message('error', 'Gagal memperbarui buku: ' . $e->getMessage());

            return redirect()->back()->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui buku: ' . $e->getMessage());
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
                $errorDB = db_connect()->error();

                return redirect()->to('/admin/buku')
                    ->with('error', 'Buku gagal dihapus: ' . ($errorDB['message'] ?? 'Kesalahan database.'));
            }

            $this->hapusFileGambar($buku['gambar']);
            $this->catatAktivitas('Menghapus buku: ' . $buku['judul']);

            return redirect()->to('/admin/buku')
                ->with('success', 'Buku berhasil dihapus.');

        } catch (\Throwable $e) {
            log_message('error', 'Gagal menghapus buku: ' . $e->getMessage());

            return redirect()->to('/admin/buku')
                ->with('error', 'Terjadi kesalahan saat menghapus buku: ' . $e->getMessage());
        }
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
