<?php

namespace App\Controllers\Anggota;

use App\Controllers\BaseController;
use App\Models\BukuModel;
use App\Models\KategoriModel;

class KatalogController extends BaseController
{
    public function index()
    {
        $bukuModel = new BukuModel();
        $kategoriModel = new KategoriModel();

        $keyword = trim((string) $this->request->getGet('cari'));
        $kategoriId = $this->request->getGet('kategori');

        $builder = $bukuModel
            ->select('buku.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = buku.kategori_id', 'left');

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('buku.judul', $keyword)
                ->orLike('buku.penulis', $keyword)
                ->orLike('buku.penerbit', $keyword)
                ->orLike('buku.isbn', $keyword)
                ->groupEnd();
        }

        if ($kategoriId !== null && ctype_digit((string) $kategoriId)) {
            $builder->where('buku.kategori_id', (int) $kategoriId);
        }

        $data = [
            'title' => 'Katalog Buku',
            'buku' => $builder->orderBy('buku.id', 'DESC')->findAll(),
            'kategori' => $kategoriModel->findAll(),
            'keyword' => $keyword,
            'kategoriTerpilih' => $kategoriId,
        ];

        return view('anggota/katalog/index', $data);
    }

    public function detail($id)
    {
        $bukuModel = new BukuModel();

        $buku = $bukuModel
            ->select('buku.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = buku.kategori_id', 'left')
            ->where('buku.id', $id)
            ->first();

        if (!$buku) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Buku tidak ditemukan.'
            );
        }

        return view('anggota/katalog/detail', [
            'title' => 'Detail Buku',
            'buku' => $buku,
        ]);
    }
}
