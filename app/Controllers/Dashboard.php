<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('isLogin')) {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Dashboard - Rekam Medis Hewan',
            'nama'  => session()->get('nama') ?? 'Administrator',
            'role'  => session()->get('role') ?? 'Admin',
        ];

        return view('dashboard/index', $data);
    }
}