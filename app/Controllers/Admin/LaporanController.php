<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class LaporanController extends BaseController
{
    public function index()
    {
        [$dari, $sampai] = $this->rentang();
        $peminjaman = $this->data($dari, $sampai);

        return view('admin/laporan/index', [
            'title' => 'Laporan Peminjaman',
            'dari' => $dari,
            'sampai' => $sampai,
            'peminjaman' => $peminjaman,
            'ringkasan' => $this->ringkasan($peminjaman),
        ]);
    }

    public function export()
    {
        [$dari, $sampai] = $this->rentang();
        $peminjaman = $this->data($dari, $sampai);

        $handle = fopen('php://temp', 'r+');

        fputcsv($handle, [
            'ID', 'Anggota', 'Email', 'Buku', 'Penulis',
            'Tanggal Pinjam', 'Jatuh Tempo', 'Tanggal Kembali', 'Status', 'Denda',
        ]);

        foreach ($peminjaman as $row) {
            fputcsv($handle, [
                $row['id'],
                $row['nama'] ?? '-',
                $row['email'] ?? '-',
                $row['judul'] ?? '-',
                $row['penulis'] ?? '-',
                $row['tanggal_pinjam'] ?? '-',
                $row['tanggal_jatuh_tempo'] ?? '-',
                $row['tanggal_kembali'] ?? '-',
                $row['status'] ?? '-',
                (float) ($row['denda'] ?? 0),
            ]);
        }

        rewind($handle);
        $csv = "\xEF\xBB\xBF" . stream_get_contents($handle);
        fclose($handle);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader(
                'Content-Disposition',
                'attachment; filename="laporan-peminjaman-' . $dari . '-sampai-' . $sampai . '.csv"'
            )
            ->setBody($csv);
    }

    private function rentang(): array
    {
        $dari = trim((string) $this->request->getGet('dari'));
        $sampai = trim((string) $this->request->getGet('sampai'));

        if (!$this->tanggalValid($dari)) {
            $dari = date('Y-m-01');
        }

        if (!$this->tanggalValid($sampai)) {
            $sampai = date('Y-m-d');
        }

        if ($dari > $sampai) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        return [$dari, $sampai];
    }

    private function tanggalValid(string $value): bool
    {
        return $value !== ''
            && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) === 1
            && strtotime($value) !== false;
    }

    private function data(string $dari, string $sampai): array
    {
        return db_connect()->table('peminjaman')
            ->select('peminjaman.*, users.nama, users.email, buku.judul, buku.penulis')
            ->join('users', 'users.id = peminjaman.user_id')
            ->join('buku', 'buku.id = peminjaman.buku_id')
            ->where('peminjaman.tanggal_pinjam >=', $dari)
            ->where('peminjaman.tanggal_pinjam <=', $sampai)
            ->orderBy('peminjaman.tanggal_pinjam', 'DESC')
            ->orderBy('peminjaman.id', 'DESC')
            ->get()
            ->getResultArray();
    }

    private function ringkasan(array $peminjaman): array
    {
        $hariIni = date('Y-m-d');

        $ringkasan = [
            'total' => count($peminjaman),
            'dipinjam' => 0,
            'dikembalikan' => 0,
            'terlambat' => 0,
            'denda' => 0.0,
        ];

        foreach ($peminjaman as $row) {
            $status = $row['status'] ?? '';

            if ($status === 'dipinjam') {
                $ringkasan['dipinjam']++;

                if (!empty($row['tanggal_jatuh_tempo']) && $row['tanggal_jatuh_tempo'] < $hariIni) {
                    $ringkasan['terlambat']++;
                }
            }

            if ($status === 'dikembalikan') {
                $ringkasan['dikembalikan']++;
            }

            $ringkasan['denda'] += (float) ($row['denda'] ?? 0);
        }

        return $ringkasan;
    }
}
