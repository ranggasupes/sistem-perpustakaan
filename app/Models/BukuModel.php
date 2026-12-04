<?php

namespace App\Models;

use CodeIgniter\Model;

class BukuModel extends Model
{
    protected $table            = 'buku';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useAutoIncrement = true;
    protected $protectFields    = true;

    protected $allowedFields = [
        'kategori_id',
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'isbn',
        'stok_total',
        'stok_tersedia',
        'deskripsi',
        'gambar'
    ];

    protected $useTimestamps = false;

    public function getBukuDenganKategori()
    {
        return $this->select('buku.*, kategori.nama_kategori')
                    ->join(
                        'kategori',
                        'kategori.id = buku.kategori_id',
                        'left'
                    )
                    ->findAll();
    }

    public function getBukuTersedia()
    {
        return $this->where('stok_tersedia >', 0)->findAll();
    }
}
