<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useAutoIncrement = true;
    protected $protectFields    = true;

    protected $allowedFields = [
        'nama',
        'email',
        'password',
        'role',
        'no_telepon',
        'alamat'
    ];

    protected $useTimestamps = false;

    public function getAdmin()
    {
        return $this->where('role', 'admin')->findAll();
    }

    public function getAnggota()
    {
        return $this->where('role', 'anggota')->findAll();
    }
}
