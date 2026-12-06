<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $role = session()->get('role');

        // Jika tidak ada aturan role
        if (!$arguments || empty($arguments)) {
            return;
        }

        // contoh: ['admin'] atau ['petugas']
        $allowedRoles = $arguments;

        if (!in_array($role, $allowedRoles)) {
            // Jika role salah, arahkan ke login
            return redirect()->to('/login')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak dipakai
    }
}