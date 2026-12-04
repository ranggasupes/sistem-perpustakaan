<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;
use App\Models\LogAktivitasModel;

class KategoriController extends BaseController
{
    protected $kategoriModel;
    protected $logModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriModel();
        $this->logModel = new LogAktivitasModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');

        $builder = $this->kategoriModel;

        if ($keyword) {
            $builder = $builder
                ->like('nama_kategori', $keyword);
        }

        return view('admin/kategori/index', [
            'kategori' => $builder
                ->orderBy('id', 'DESC')
                ->findAll(),
            'keyword' => $keyword
        ]);
    }

    public function simpan()
    {
        $nama = trim($this->request->getPost('nama_kategori'));
        $deskripsi = trim($this->request->getPost('deskripsi'));

        if (!$nama) {
            return redirect()->back()
                ->with('error', 'Nama kategori wajib diisi.');
        }

        $this->kategoriModel->insert([
            'nama_kategori' => $nama,
            'deskripsi' => $deskripsi
        ]);

        $this->catatAktivitas('Menambahkan kategori: ' . $nama);

        return redirect()->to('/admin/kategori')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update($id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (!$kategori) {
            return redirect()->back()
                ->with('error', 'Kategori tidak ditemukan.');
        }

        $nama = trim($this->request->getPost('nama_kategori'));
        $deskripsi = trim($this->request->getPost('deskripsi'));

        if (!$nama) {
            return redirect()->back()
                ->with('error', 'Nama kategori wajib diisi.');
        }

        $this->kategoriModel->update($id, [
            'nama_kategori' => $nama,
            'deskripsi' => $deskripsi
        ]);

        $this->catatAktivitas('Mengubah kategori: ' . $nama);

        return redirect()->to('/admin/kategori')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function hapus($id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (!$kategori) {
            return redirect()->back()
                ->with('error', 'Kategori tidak ditemukan.');
        }

        $jumlahBuku = model('BukuModel')
            ->where('kategori_id', $id)
            ->countAllResults();

        if ($jumlahBuku > 0) {
            return redirect()->to('/admin/kategori')
                ->with('error', 'Kategori masih digunakan oleh buku.');
        }

        $this->kategoriModel->delete($id);

        $this->catatAktivitas(
            'Menghapus kategori: ' . $kategori['nama_kategori']
        );

        return redirect()->to('/admin/kategori')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    private function catatAktivitas($aktivitas)
    {
        $this->logModel->insert([
            'user_id' => session()->get('user_id'),
            'aktivitas' => $aktivitas,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
}
