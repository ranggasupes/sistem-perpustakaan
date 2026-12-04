<?php

namespace App\Controllers\Anggota;

use App\Controllers\BaseController;
use App\Models\BukuModel;
use App\Models\LogAktivitasModel;
use App\Models\PeminjamanModel;

class PeminjamanController extends BaseController
{
    protected $peminjamanModel;
    protected $bukuModel;
    protected $logModel;

    /**
     * Lama peminjaman (hari) dan denda per hari keterlambatan.
     */
    private const LAMA_PINJAM = 7;
    private const DENDA_PER_HARI = 1000;

    public function __construct()
    {
        $this->peminjamanModel = new PeminjamanModel();
        $this->bukuModel = new BukuModel();
        $this->logModel = new LogAktivitasModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');

        $data = [
            'title' => 'Peminjaman Saya',
            'peminjaman' => $this->peminjamanModel->getPeminjamanAnggota($userId),
            'sedangDipinjam' => $this->peminjamanModel
                ->where('user_id', $userId)
                ->where('status', 'dipinjam')
                ->countAllResults(),
            'menunggu' => $this->peminjamanModel
                ->where('user_id', $userId)
                ->where('status', 'menunggu')
                ->countAllResults(),
            'dikembalikan' => $this->peminjamanModel
                ->where('user_id', $userId)
                ->where('status', 'dikembalikan')
                ->countAllResults(),
            'terlambat' => $this->peminjamanModel
                ->where('user_id', $userId)
                ->where('status', 'dipinjam')
                ->where('tanggal_jatuh_tempo <', date('Y-m-d'))
                ->countAllResults(),
        ];

        return view('anggota/peminjaman/index', $data);
    }

    public function ajukan($bukuId)
    {
        $userId = session()->get('user_id');
        $buku = $this->bukuModel->find($bukuId);

        if (!$buku) {
            return redirect()->to('/anggota/katalog')
                ->with('error', 'Buku tidak ditemukan.');
        }

        if ((int) $buku['stok_tersedia'] < 1) {
            return redirect()->to('/anggota/katalog/' . $bukuId)
                ->with('error', 'Stok buku ini sedang tidak tersedia.');
        }

        $aktif = $this->peminjamanModel
            ->where('user_id', $userId)
            ->where('buku_id', $bukuId)
            ->whereIn('status', ['menunggu', 'dipinjam'])
            ->countAllResults();

        if ($aktif > 0) {
            return redirect()->to('/anggota/katalog/' . $bukuId)
                ->with('error', 'Kamu masih memiliki pengajuan atau peminjaman aktif untuk buku ini.');
        }

        $this->peminjamanModel->insert([
            'user_id' => $userId,
            'buku_id' => $bukuId,
            'tanggal_pinjam' => date('Y-m-d'),
            'tanggal_jatuh_tempo' => date('Y-m-d', strtotime('+' . self::LAMA_PINJAM . ' days')),
            'status' => 'menunggu',
            'denda' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $this->catatAktivitas('Mengajukan peminjaman buku: ' . $buku['judul']);

        return redirect()->to('/anggota/peminjaman')
            ->with('success', 'Pengajuan peminjaman "' . $buku['judul'] . '" berhasil dikirim. Menunggu persetujuan admin.');
    }

    public function batal($id)
    {
        $userId = session()->get('user_id');

        $pinjam = $this->peminjamanModel
            ->where('user_id', $userId)
            ->find($id);

        if (!$pinjam) {
            return redirect()->to('/anggota/peminjaman')
                ->with('error', 'Data peminjaman tidak ditemukan.');
        }

        if ($pinjam['status'] !== 'menunggu') {
            return redirect()->to('/anggota/peminjaman')
                ->with('error', 'Hanya pengajuan yang masih menunggu yang dapat dibatalkan.');
        }

        $buku = $this->bukuModel->find($pinjam['buku_id']);
        $this->peminjamanModel->delete($id);

        $this->catatAktivitas(
            'Membatalkan pengajuan peminjaman: ' . ($buku['judul'] ?? 'Buku')
        );

        return redirect()->to('/anggota/peminjaman')
            ->with('success', 'Pengajuan peminjaman berhasil dibatalkan.');
    }

    private function catatAktivitas($aktivitas)
    {
        try {
            $this->logModel->insert([
                'user_id' => session()->get('user_id'),
                'aktivitas' => $aktivitas,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Gagal mencatat aktivitas: ' . $e->getMessage());
        }
    }
}
