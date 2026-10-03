<?php

namespace Database\Seeders;

use App\Models\project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
     //
        $projects = [
            [
                'title' => 'Sistem Informasi Akademik',
                'description' =>'Aplikasi berbasis web untuk mengelola data akademik mahasiswa, termasuk pendaftaran mata kuliah.',
                'teknologi' => 'Laravel Mysql',
                'image' => 'project1.jpg',
                'status' => 'Selesai',
            ],
            [
                'title' => 'E-Commerce SEO Optimization',
                'description' =>'Aplikasi optimalisasi struktur heading dan indexing halaman web toko online.',
                'teknologi' => 'PHP & Google Search Console',
                'image' => 'project2.jpg',
                'status' => 'in progress',
            ],
            [
                'title' => 'Redesign Cover dan Branding',
                'description' =>'Perancangan element grafis personal branding dan desain sampul rekayasa web.',
                'teknologi' => 'Figma & Canva',
                'image' => 'project3.jpg',
                'status' => 'Selesai',
            ],
            [
                'title' => 'Aplikasi E-Perpustakaan',
                'description' =>'Sistem manajemen peminjaman buku digital dan pengarsipan katalog online.',
                'teknologi' => 'CodeIgniter & Boostrap',
                'image' => 'project4.jpg',
                'status' => 'Selesai',
            ],
            [
                'title' => 'Gaming Recomendation',
                'description' =>'Aplikasi bermain.',
                'teknologi' => 'Roblox',
                'image' => 'project5.jpg',
                'status' => 'Selesai',
            ],
        ];
        foreach ($projects as $project) {
            project::create($project);
        }
    }
}

