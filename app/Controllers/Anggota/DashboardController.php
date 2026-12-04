<?php

namespace App\Controllers\Anggota;

use App\Controllers\BaseController;
use App\Models\PeminjamanModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $peminjamanModel = new PeminjamanModel();

        $userId = session()->get('user_id');

        $data = [
            'sedangDipinjam' => $peminjamanModel
                ->where('user_id', $userId)
                ->where('status', 'dipinjam')
                ->countAllResults(),

            'menunggu' => $peminjamanModel
                ->where('user_id', $userId)
                ->where('status', 'menunggu')
                ->countAllResults(),

            'dikembalikan' => $peminjamanModel
                ->where('user_id', $userId)
                ->where('status', 'dikembalikan')
                ->countAllResults(),

            'terlambat' => $peminjamanModel
                ->where('user_id', $userId)
                ->where('status', 'dipinjam')
                ->where('tanggal_jatuh_tempo <', date('Y-m-d'))
                ->countAllResults(),

            'peminjamanTerbaru' => $peminjamanModel
                ->getPeminjamanAnggota($userId),
        ];

        $data['peminjamanTerbaru'] = array_slice(
            $data['peminjamanTerbaru'],
            0,
            5
        );

        return view('anggota/dashboard', $data);
    }
}
