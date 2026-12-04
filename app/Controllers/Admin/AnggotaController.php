<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\LogAktivitasModel;

class AnggotaController extends BaseController
{
    protected $userModel;
    protected $logModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->logModel = new LogAktivitasModel();
    }

    // MENAMPILKAN DATA ANGGOTA
    public function index()
    {
        $keyword = trim($this->request->getGet('keyword') ?? '');

        $builder = $this->userModel
            ->where('role', 'anggota');

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('nama', $keyword)
                ->orLike('email', $keyword)
                ->orLike('no_telepon', $keyword)
                ->groupEnd();
        }

        $data = [
            'anggota' => $builder
                ->orderBy('id', 'DESC')
                ->findAll(),
            'keyword' => $keyword
        ];

        return view('admin/anggota/index', $data);
    }

    // MENAMBAHKAN ANGGOTA
    public function simpan()
    {
        $rules = [
            'nama' => 'required|min_length[2]|max_length[255]',
            'email' => 'required|valid_email|max_length[255]|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'no_telepon' => 'permit_empty|max_length[20]',
            'alamat' => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost();

        try {
            $hasil = $this->userModel->insert([
                'nama' => trim($data['nama']),
                'email' => strtolower(trim($data['email'])),
                'password' => password_hash(
                    $data['password'],
                    PASSWORD_DEFAULT
                ),
                'role' => 'anggota',
                'no_telepon' => trim($data['no_telepon'] ?? ''),
                'alamat' => trim($data['alamat'] ?? '')
            ]);

            if ($hasil === false) {
                $errors = $this->userModel->errors();

                return redirect()->back()->withInput()
                    ->with('error', !empty($errors)
                        ? implode(', ', $errors)
                        : 'Anggota gagal ditambahkan.');
            }

            $this->catatAktivitas(
                'Menambahkan anggota: ' . trim($data['nama'])
            );

            return redirect()->to('/admin/anggota')
                ->with('success', 'Anggota berhasil ditambahkan.');

        } catch (\Throwable $e) {
            log_message('error', 'Gagal menambahkan anggota: ' . $e->getMessage());

            return redirect()->back()->withInput()
                ->with('error', 'Terjadi kesalahan saat menambahkan anggota.');
        }
    }

    // MENGEDIT ANGGOTA
    public function update($id)
    {
        $anggota = $this->userModel
            ->where('role', 'anggota')
            ->find($id);

        if (!$anggota) {
            return redirect()->to('/admin/anggota')
                ->with('error', 'Data anggota tidak ditemukan.');
        }

        $rules = [
            'nama' => 'required|min_length[2]|max_length[255]',
            'email' => "required|valid_email|max_length[255]|is_unique[users.email,id,{$id}]",
            'no_telepon' => 'permit_empty|max_length[20]',
            'alamat' => 'permit_empty',
            'password' => 'permit_empty|min_length[8]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost();

        $dataUpdate = [
            'nama' => trim($data['nama']),
            'email' => strtolower(trim($data['email'])),
            'no_telepon' => trim($data['no_telepon'] ?? ''),
            'alamat' => trim($data['alamat'] ?? '')
        ];

        // PASSWORD HANYA DIUBAH JIKA DIISI
        if (!empty($data['password'])) {
            $dataUpdate['password'] = password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            );
        }

        try {
            $hasil = $this->userModel->update($id, $dataUpdate);

            if ($hasil === false) {
                $errors = $this->userModel->errors();

                return redirect()->back()->withInput()
                    ->with('error', !empty($errors)
                        ? implode(', ', $errors)
                        : 'Data anggota gagal diperbarui.');
            }

            $this->catatAktivitas(
                'Mengubah data anggota: ' . trim($data['nama'])
            );

            return redirect()->to('/admin/anggota')
                ->with('success', 'Data anggota berhasil diperbarui.');

        } catch (\Throwable $e) {
            log_message('error', 'Gagal memperbarui anggota: ' . $e->getMessage());

            return redirect()->back()->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui anggota.');
        }
    }

    // MENGHAPUS ANGGOTA
    public function hapus($id)
    {
        $anggota = $this->userModel
            ->where('role', 'anggota')
            ->find($id);

        if (!$anggota) {
            return redirect()->to('/admin/anggota')
                ->with('error', 'Data anggota tidak ditemukan.');
        }

        // CEK RIWAYAT PEMINJAMAN
        $jumlahPeminjaman = db_connect()
            ->table('peminjaman')
            ->where('user_id', $id)
            ->countAllResults();

        if ($jumlahPeminjaman > 0) {
            return redirect()->to('/admin/anggota')
                ->with('error', 'Anggota tidak dapat dihapus karena memiliki riwayat peminjaman.');
        }

        try {
            $hasil = $this->userModel->delete($id);

            if ($hasil === false) {
                return redirect()->to('/admin/anggota')
                    ->with('error', 'Anggota gagal dihapus.');
            }

            $this->catatAktivitas(
                'Menghapus anggota: ' . $anggota['nama']
            );

            return redirect()->to('/admin/anggota')
                ->with('success', 'Anggota berhasil dihapus.');

        } catch (\Throwable $e) {
            log_message('error', 'Gagal menghapus anggota: ' . $e->getMessage());

            return redirect()->to('/admin/anggota')
                ->with('error', 'Terjadi kesalahan saat menghapus anggota.');
        }
    }

    // MENCATAT AKTIVITAS ADMIN
    private function catatAktivitas($aktivitas)
    {
        try {
            $this->logModel->insert([
                'user_id' => session()->get('user_id'),
                'aktivitas' => $aktivitas,
                'created_at' => date('Y-m-d H:i:s')
            ]);

        } catch (\Throwable $e) {
            log_message('error', 'Gagal mencatat aktivitas: ' . $e->getMessage());
        }
    }
}
