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

    private const LAMA_PINJAM = 7;

    public function __construct()
    {
        $this->peminjamanModel = new PeminjamanModel();
        $this->bukuModel = new BukuModel();
        $this->logModel = new LogAktivitasModel();
    }

    /**
     * Menampilkan daftar peminjaman anggota.
     */
    public function index()
    {
        $userId = session()->get('user_id');

        $data = [
            'title' => 'Peminjaman Saya',
            'peminjaman' => $this->peminjamanModel
                ->getPeminjamanAnggota($userId),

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

    /**
     * Mengajukan peminjaman buku.
     */
    public function ajukan()
    {
        $userId = session()->get('user_id');
        $bukuId = $this->request->getPost('buku_id');

        if (!$bukuId || !ctype_digit((string) $bukuId)) {
            return redirect()->back()
                ->with('error', 'Buku yang dipilih tidak valid.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $buku = $this->bukuModel
                ->where('id', (int) $bukuId)
                ->first();

            if (!$buku) {
                $db->transRollback();

                return redirect()->back()
                    ->with('error', 'Buku tidak ditemukan.');
            }

            if ((int) $buku['stok_tersedia'] < 1) {
                $db->transRollback();

                return redirect()->back()
                    ->with('error', 'Maaf, stok buku sedang habis.');
            }

            $peminjamanAktif = $this->peminjamanModel
                ->where('user_id', $userId)
                ->where('buku_id', (int) $bukuId)
                ->whereIn('status', [
                    'menunggu',
                    'disetujui',
                    'dipinjam'
                ])
                ->countAllResults();

            if ($peminjamanAktif > 0) {
                $db->transRollback();

                return redirect()->back()
                    ->with(
                        'error',
                        'Kamu masih memiliki pengajuan atau peminjaman aktif untuk buku ini.'
                    );
            }

            $tanggalPinjam = date('Y-m-d');
            $tanggalJatuhTempo = date(
                'Y-m-d',
                strtotime('+' . self::LAMA_PINJAM . ' days')
            );

            $this->peminjamanModel->insert([
                'user_id' => $userId,
                'buku_id' => (int) $bukuId,
                'tanggal_pinjam' => $tanggalPinjam,
                'tanggal_jatuh_tempo' => $tanggalJatuhTempo,
                'tanggal_kembali' => null,
                'status' => 'menunggu',
                'denda' => 0,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Gagal menyimpan pengajuan peminjaman.'
                );
            }

            $db->transCommit();

            $this->catatAktivitas(
                'Mengajukan peminjaman buku: ' . $buku['judul']
            );

            return redirect()->to('/anggota/peminjaman')
                ->with(
                    'success',
                    'Pengajuan peminjaman berhasil dikirim dan sedang menunggu persetujuan admin.'
                );

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message(
                'error',
                'Pengajuan peminjaman gagal: ' . $e->getMessage()
            );

            return redirect()->back()
                ->with(
                    'error',
                    'Terjadi kesalahan saat mengajukan peminjaman.'
                );
        }
    }

    /**
     * Membatalkan pengajuan yang masih menunggu.
     */
    public function batalkan($id)
    {
        $userId = session()->get('user_id');

        $peminjaman = $this->peminjamanModel
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$peminjaman) {
            return redirect()->to('/anggota/peminjaman')
                ->with('error', 'Data peminjaman tidak ditemukan.');
        }

        if ($peminjaman['status'] !== 'menunggu') {
            return redirect()->to('/anggota/peminjaman')
                ->with(
                    'error',
                    'Hanya pengajuan yang masih menunggu yang dapat dibatalkan.'
                );
        }

        $buku = $this->bukuModel->find($peminjaman['buku_id']);

        $this->peminjamanModel->delete($id);

        $this->catatAktivitas(
            'Membatalkan pengajuan peminjaman: ' .
            ($buku['judul'] ?? 'Buku')
        );

        return redirect()->to('/anggota/peminjaman')
            ->with('success', 'Pengajuan peminjaman berhasil dibatalkan.');
    }

    /**
     * Mencatat aktivitas anggota.
     */
    private function catatAktivitas($aktivitas)
    {
        try {
            $this->logModel->insert([
                'user_id' => session()->get('user_id'),
                'aktivitas' => $aktivitas,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message(
                'error',
                'Gagal mencatat aktivitas: ' . $e->getMessage()
            );
        }
    }
}
