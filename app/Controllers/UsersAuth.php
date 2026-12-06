<?php

namespace App\Controllers;

use App\Models\UsersModel;

class UsersAuth extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new UsersModel();
    }

    public function index()
    {
        if (session()->get('isLogin')) {
            return redirect()->to('/dashboard');
        }

        if ($this->model->countAllResults() == 0) {
            $this->model->insert([
                'username' => 'admin',
                'password' => password_hash('123456', PASSWORD_DEFAULT),
                'nama'     => 'Dizza',
                'role'     => 'admin'
            ]);
        }

        return view('login');
    }

    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $this->model->where('username', $username)->first();
        if (!is_null($user)) {
            if (password_verify($password, $user->password)) {
                $set = [
                    'uid'     => $user->id_user,
                    'nama'    => $user->nama,
                    'role'    => $user->role,
                    'isLogin' => true
                ];
                session()->set($set);
                return redirect()->to('/dashboard');
            } else {
                return redirect()->back()->with('error', 'Password salah.');
            }
        } else {
            return redirect()->back()->with('error', 'Username tidak ditemukan.');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}