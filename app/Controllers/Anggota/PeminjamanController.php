<?php

namespace App\Controllers\Anggota;

use App\Controllers\BaseController;
use App\Models\BukuModel;
use App\Models\PeminjamanModel;

class PeminjamanController extends BaseController
{
    protected $peminjamanModel;
    protected $bukuModel;

    public function __construct()
    {
        $this->peminjamanModel = new PeminjamanModel();
        $this->bukuModel = new BukuModel();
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
            // Periksa buku dan ketersediaan stok.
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

            // Cegah anggota mengajukan buku yang sama
            // selama peminjaman sebelumnya masih aktif.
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

            // Simpan pengajuan.
            $tanggalPinjam = date('Y-m-d');
            $tanggalJatuhTempo = date(
                'Y-m-d',
                strtotime('+7 days')
            );

            $this->peminjamanModel->insert([
                'user_id' => $userId,
                'buku_id' => (int) $bukuId,
                'tanggal_pinjam' => $tanggalPinjam,
                'tanggal_jatuh_tempo' => $tanggalJatuhTempo,
                'tanggal_kembali' => null,
                'status' => 'menunggu',
                'denda' => 0,
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Gagal menyimpan pengajuan peminjaman.'
                );
            }

            $db->transCommit();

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

        $this->peminjamanModel->delete($id);

        return redirect()->to('/anggota/peminjaman')
            ->with('success', 'Pengajuan peminjaman berhasil dibatalkan.');
    }
}
