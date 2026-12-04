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

    /**
     * Mengambil semua buku beserta seluruh genre.
     */
    public function getBukuDenganKategori()
    {
        return $this->select("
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
            )
            ->groupBy('buku.id')
            ->orderBy('buku.id', 'DESC')
            ->findAll();
    }

    /**
     * Mengambil buku yang tersedia beserta genre-nya.
     */
    public function getBukuTersedia()
    {
        return $this->select("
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
            )
            ->where('buku.stok_tersedia >', 0)
            ->groupBy('buku.id')
            ->orderBy('buku.id', 'DESC')
            ->findAll();
    }

    /**
     * Mengambil ID genre yang dimiliki sebuah buku.
     */
    public function getGenreIds($bukuId)
    {
        $data = db_connect()
            ->table('buku_kategori')
            ->select('kategori_id')
            ->where('buku_id', $bukuId)
            ->get()
            ->getResultArray();

        return array_map(
            'intval',
            array_column($data, 'kategori_id')
        );
    }

    /**
     * Mengganti seluruh genre sebuah buku.
     */
    public function syncGenre($bukuId, array $kategoriIds)
    {
        $db = db_connect();

        $db->table('buku_kategori')
            ->where('buku_id', $bukuId)
            ->delete();

        $kategoriIds = array_unique(
            array_map('intval', $kategoriIds)
        );

        foreach ($kategoriIds as $kategoriId) {
            $db->table('buku_kategori')->insert([
                'buku_id' => $bukuId,
                'kategori_id' => $kategoriId
            ]);
        }

        return $db->transStatus();
    }
}
