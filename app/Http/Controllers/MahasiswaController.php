<?php

namespace App\Http\Controllers;

class MahasiswaController
{
    public function index()
    {
        $mahasiswa = [
            'nim' => '1234567890',
            'nama' => 'Pipit Aulia',
            'prodi' => 'Sistem Informasi',
            'kampus' => 'Universitas Pamulang',
            'email' => 'pipitaulia@gmail.com',
            'status' => 'Aktif',
        ];

        return view('mahasiswa', compact('mahasiswa'));
    }
}