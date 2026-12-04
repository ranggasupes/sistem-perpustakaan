<?php

namespace App\Controllers\Admin;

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
    private const DENDA_PER_HARI = 1000;

    public function __construct()
    {
        $this->peminjamanModel = new PeminjamanModel();
        $this->bukuModel = new BukuModel();
        $this->logModel = new LogAktivitasModel();
    }

    public function index()
    {
        return $this->daftar('peminjaman');
    }

    public function pengembalian()
    {
        return $this->daftar('pengembalian');
    }

    private function daftar(string $mode)
    {
        $status = $mode === 'pengembalian'
            ? 'dipinjam'
            : trim((string) $this->request->getGet('status'));

        $keyword = trim((string) $this->request->getGet('keyword'));

        $data = [
            'title' => $mode === 'pengembalian'
                ? 'Pengembalian Buku'
                : 'Manajemen Peminjaman',
            'mode' => $mode,
            'status' => $status,
            'keyword' => $keyword,
            'peminjaman' => $this->peminjamanModel->getDataPeminjaman(
                $status !== '' ? $status : null,
                $keyword !== '' ? $keyword : null
            ),
            'statistik' => $this->statistik(),
        ];

        return view('admin/peminjaman/index', $data);
    }

    private function statistik(): array
    {
        $db = db_connect();

        return [
            'menunggu' => $db->table('peminjaman')
                ->where('status', 'menunggu')
                ->countAllResults(),
            'dipinjam' => $db->table('peminjaman')
                ->where('status', 'dipinjam')
                ->countAllResults(),
            'terlambat' => $db->table('peminjaman')
                ->where('status', 'dipinjam')
                ->where('tanggal_jatuh_tempo <', date('Y-m-d'))
                ->countAllResults(),
            'dikembalikan' => $db->table('peminjaman')
                ->where('status', 'dikembalikan')
                ->countAllResults(),
        ];
    }

    public function setujui($id)
    {
        $pinjam = $this->peminjamanModel->find($id);

        if (!$pinjam) {
            return redirect()->to('/admin/peminjaman')
                ->with('error', 'Data peminjaman tidak ditemukan.');
        }

        if ($pinjam['status'] !== 'menunggu') {
            return redirect()->to('/admin/peminjaman')
                ->with('error', 'Hanya pengajuan berstatus menunggu yang dapat disetujui.');
        }

        $buku = $this->bukuModel->find($pinjam['buku_id']);

        if (!$buku) {
            return redirect()->to('/admin/peminjaman')
                ->with('error', 'Buku tidak ditemukan.');
        }

        if ((int) $buku['stok_tersedia'] < 1) {
            return redirect()->to('/admin/peminjaman')
                ->with('error', 'Stok buku "' . $buku['judul'] . '" tidak tersedia. Pengajuan tidak dapat disetujui.');
        }

        $db = db_connect();
        $db->transStart();

        $db->table('peminjaman')->where('id', $id)->update([
            'status' => 'dipinjam',
            'tanggal_pinjam' => date('Y-m-d'),
            'tanggal_jatuh_tempo' => date('Y-m-d', strtotime('+' . self::LAMA_PINJAM . ' days')),
        ]);

        $db->table('buku')
            ->set('stok_tersedia', 'stok_tersedia - 1', false)
            ->where('id', $pinjam['buku_id'])
            ->where('stok_tersedia >', 0)
            ->update();

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to('/admin/peminjaman')
                ->with('error', 'Gagal menyetujui peminjaman. Silakan coba lagi.');
        }

        $this->catatAktivitas('Menyetujui peminjaman: ' . $buku['judul']);

        return redirect()->to('/admin/peminjaman')
            ->with('success', 'Peminjaman "' . $buku['judul'] . '" disetujui.');
    }

    public function tolak($id)
    {
        $pinjam = $this->peminjamanModel->find($id);

        if (!$pinjam) {
            return redirect()->to('/admin/peminjaman')
                ->with('error', 'Data peminjaman tidak ditemukan.');
        }

        if ($pinjam['status'] !== 'menunggu') {
            return redirect()->to('/admin/peminjaman')
                ->with('error', 'Hanya pengajuan berstatus menunggu yang dapat ditolak.');
        }

        $buku = $this->bukuModel->find($pinjam['buku_id']);

        $this->peminjamanModel->update($id, [
            'status' => 'ditolak',
        ]);

        $this->catatAktivitas('Menolak peminjaman: ' . ($buku['judul'] ?? 'Buku'));

        return redirect()->to('/admin/peminjaman')
            ->with('success', 'Pengajuan peminjaman ditolak.');
    }

    public function kembalikan($id)
    {
        $pinjam = $this->peminjamanModel->find($id);

        if (!$pinjam) {
            return redirect()->to('/admin/pengembalian')
                ->with('error', 'Data peminjaman tidak ditemukan.');
        }

        if ($pinjam['status'] !== 'dipinjam') {
            return redirect()->to('/admin/pengembalian')
                ->with('error', 'Hanya peminjaman yang sedang berjalan yang dapat dikembalikan.');
        }

        $hariIni = date('Y-m-d');
        $hariTerlambat = 0;

        if (!empty($pinjam['tanggal_jatuh_tempo']) && $hariIni > $pinjam['tanggal_jatuh_tempo']) {
            $selisih = strtotime($hariIni) - strtotime($pinjam['tanggal_jatuh_tempo']);
            $hariTerlambat = max(0, (int) floor($selisih / 86400));
        }

        $denda = $hariTerlambat * self::DENDA_PER_HARI;

        $db = db_connect();
        $db->transStart();

        $db->table('peminjaman')->where('id', $id)->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => $hariIni,
            'denda' => $denda,
        ]);

        $db->table('buku')
            ->set('stok_tersedia', 'LEAST(stok_tersedia + 1, stok_total)', false)
            ->where('id', $pinjam['buku_id'])
            ->update();

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to('/admin/pengembalian')
                ->with('error', 'Gagal memproses pengembalian. Silakan coba lagi.');
        }

        $buku = $this->bukuModel->find($pinjam['buku_id']);

        $this->catatAktivitas(
            'Menerima pengembalian: ' . ($buku['judul'] ?? 'Buku')
            . ($hariTerlambat > 0 ? ' (terlambat ' . $hariTerlambat . ' hari)' : '')
        );

        $pesan = 'Buku "' . ($buku['judul'] ?? 'Buku') . '" telah dikembalikan.';

        if ($denda > 0) {
            $pesan .= ' Denda keterlambatan: Rp' . number_format($denda, 0, ',', '.') . '.';
        }

        return redirect()->to('/admin/pengembalian')
            ->with('success', $pesan);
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
