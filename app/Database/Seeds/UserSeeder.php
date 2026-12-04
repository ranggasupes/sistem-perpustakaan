<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $builder = $this->db->table('users');

        $users = [
            [
                'nama'       => 'Administrator',
                'email'      => 'admin@perpustakaan.com',
                'password'   => password_hash('Admin123!', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'no_telepon' => '081234567890',
                'alamat'     => 'Palu',
            ],
            [
                'nama'       => 'Anggota Perpustakaan',
                'email'      => 'anggota@perpustakaan.com',
                'password'   => password_hash('Anggota123!', PASSWORD_DEFAULT),
                'role'       => 'anggota',
                'no_telepon' => '081234567891',
                'alamat'     => 'Palu',
            ],
        ];

        foreach ($users as $user) {
            $existingUser = $builder
                ->where('email', $user['email'])
                ->get()
                ->getRowArray();

            if (!$existingUser) {
                $builder->insert($user);
            }
        }
    }
}
