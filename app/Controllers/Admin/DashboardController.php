<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BukuModel;
use App\Models\KategoriModel;
use App\Models\UserModel;
use App\Models\PeminjamanModel;
use App\Models\LogAktivitasModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $bukuModel = new BukuModel();
        $kategoriModel = new KategoriModel();
        $userModel = new UserModel();
        $peminjamanModel = new PeminjamanModel();
        $logModel = new LogAktivitasModel();

        $data = [
            'totalBuku' => $bukuModel->countAllResults(),
            'totalKategori' => $kategoriModel->countAllResults(),
            'totalAnggota' => $userModel->where('role', 'anggota')->countAllResults(),
            'totalPeminjaman' => $peminjamanModel->countAllResults(),

            'menunggu' => $peminjamanModel
                ->where('status', 'menunggu')
                ->countAllResults(),

            'sedangDipinjam' => $peminjamanModel
                ->where('status', 'dipinjam')
                ->countAllResults(),

            'terlambat' => $peminjamanModel
                ->where('status', 'dipinjam')
                ->where('tanggal_jatuh_tempo <', date('Y-m-d'))
                ->countAllResults(),

            'aktivitas' => $logModel
                ->getLogAktivitas(),

            'peminjamanTerbaru' => $peminjamanModel
                ->getDataPeminjaman(),
        ];

        $data['aktivitas'] = array_slice($data['aktivitas'], 0, 5);
        $data['peminjamanTerbaru'] = array_slice($data['peminjamanTerbaru'], 0, 5);

        return view('admin/dashboard', $data);
    }
}
