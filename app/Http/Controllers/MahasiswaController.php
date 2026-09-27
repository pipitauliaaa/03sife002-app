<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController
{
    public function index()
    {
        $mahasiswa = [
            'nim' => '251011619938',
            'nama' => 'Pipit Aulia',
            'prodi' => 'Sistem Informasi',
            'kampus' => 'Universitas Pamulang',
            'email' => 'pipitauliaaa166@gmail.com',
            'status' => 'Aktif',
        ];

        return view('page.profile', compact('mahasiswa'));
    }
}