<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $role = session()->get('role');

        if ($arguments && !in_array($role, $arguments, true)) {
            if ($role === 'admin') {
                return redirect()->to('/admin/dashboard');
            }

            if ($role === 'anggota') {
                return redirect()->to('/anggota/dashboard');
            }

            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Akses tidak diizinkan.');
        }
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // Tidak memerlukan proses tambahan.
    }
}
