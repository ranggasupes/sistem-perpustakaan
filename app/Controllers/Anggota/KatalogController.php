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
            ->select('buku.*, GROUP_CONCAT(DISTINCT kategori.nama_kategori ORDER BY kategori.nama_kategori SEPARATOR ", ") AS nama_kategori')
            ->join('buku_kategori', 'buku_kategori.buku_id = buku.id', 'left')
            ->join('kategori', 'kategori.id = buku_kategori.kategori_id', 'left');

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('buku.judul', $keyword)
                ->orLike('buku.penulis', $keyword)
                ->orLike('buku.penerbit', $keyword)
                ->orLike('buku.isbn', $keyword)
                ->groupEnd();
        }

        if ($kategoriId !== null && ctype_digit((string) $kategoriId)) {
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

        $builder->groupBy('buku.id');
        $builder->orderBy('buku.id', 'DESC');

        $perPage = 12;

        $data = [
            'title' => 'Katalog Buku',
            'buku' => $builder->paginate($perPage, 'buku'),
            'pager' => $bukuModel->pager,
            'kategori' => $kategoriModel->orderBy('nama_kategori', 'ASC')->findAll(),
            'keyword' => $keyword,
            'kategoriTerpilih' => $kategoriId,
            'totalBuku' => $bukuModel->pager->getTotal('buku'),
        ];

        return view('anggota/katalog/index', $data);
    }

    public function detail($id)
    {
        $bukuModel = new BukuModel();

        $buku = $bukuModel
            ->select('buku.*, GROUP_CONCAT(DISTINCT kategori.nama_kategori ORDER BY kategori.nama_kategori SEPARATOR ", ") AS nama_kategori')
            ->join('buku_kategori', 'buku_kategori.buku_id = buku.id', 'left')
            ->join('kategori', 'kategori.id = buku_kategori.kategori_id', 'left')
            ->where('buku.id', $id)
            ->groupBy('buku.id')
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
