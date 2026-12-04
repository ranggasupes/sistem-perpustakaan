<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('user_id')) {
            return $this->redirectByRole();
        }

        return view('auth/login');
    }

    public function prosesLogin()
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/login')
                ->withInput()
                ->with('error', 'Email atau password belum diisi dengan benar.');
        }

        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->where('email', $email)->first();

        if (
            !$user ||
            !password_verify($password, $user['password']) ||
            !in_array($user['role'], ['admin', 'anggota'], true)
        ) {
            return redirect()->to('/login')
                ->withInput()
                ->with('error', 'Email atau password salah.');
        }

        session()->regenerate();

        session()->set([
            'user_id' => $user['id'],
            'nama'    => $user['nama'],
            'email'   => $user['email'],
            'role'    => $user['role'],
            'isLoggedIn' => true,
        ]);

        return $this->redirectByRole();
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')
            ->with('success', 'Kamu berhasil logout.');
    }

    private function redirectByRole()
    {
        $role = session()->get('role');

        if ($role === 'admin') {
            return redirect()->to('/admin/dashboard');
        }

        if ($role === 'anggota') {
            return redirect()->to('/anggota/dashboard');
        }

        session()->destroy();

        return redirect()->to('/login')
            ->with('error', 'Role akun tidak valid.');
    }
}
