<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table            = 'peminjaman';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useAutoIncrement = true;
    protected $protectFields    = true;

    protected $allowedFields = [
        'user_id',
        'buku_id',
        'tanggal_pinjam',
        'tanggal_jatuh_tempo',
        'tanggal_kembali',
        'status',
        'denda'
    ];

    protected $useTimestamps = false;

    public function getDataPeminjaman()
    {
        return $this->select(
            'peminjaman.*, users.nama, buku.judul'
        )
        ->join('users', 'users.id = peminjaman.user_id')
        ->join('buku', 'buku.id = peminjaman.buku_id')
        ->orderBy('peminjaman.id', 'DESC')
        ->findAll();
    }

    public function getPeminjamanAnggota($userId)
    {
        return $this->select(
            'peminjaman.*, buku.judul, buku.penulis'
        )
        ->join('buku', 'buku.id = peminjaman.buku_id')
        ->where('peminjaman.user_id', $userId)
        ->orderBy('peminjaman.id', 'DESC')
        ->findAll();
    }
}
