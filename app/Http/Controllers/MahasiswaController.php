<?php

namespace App\Http\Controllers;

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
            'status' => 'Akti f',
        ];

        return view('mahasiswa', compact('mahasiswa'));
    }
}