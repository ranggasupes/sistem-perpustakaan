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
        'denda',
        'created_at'
    ];

    protected $useTimestamps = false;

    public function getDataPeminjaman(?string $status = null, ?string $keyword = null)
    {
        $builder = $this->select(
            'peminjaman.*, users.nama, users.email, buku.judul, buku.penulis'
        )
        ->join('users', 'users.id = peminjaman.user_id')
        ->join('buku', 'buku.id = peminjaman.buku_id');

        if ($status !== null && $status !== '') {
            $builder->where('peminjaman.status', $status);
        }

        if ($keyword !== null && $keyword !== '') {
            $builder->groupStart()
                ->like('users.nama', $keyword)
                ->orLike('users.email', $keyword)
                ->orLike('buku.judul', $keyword)
                ->orLike('buku.penulis', $keyword)
                ->groupEnd();
        }

        return $builder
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
