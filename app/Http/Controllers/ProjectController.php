<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller; // <-- Tambahkan baris ini

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::paginate(6);
        
        return view('page.project', compact('projects'));
    }

    public function show($id)
    {
        $project = Project::findOrFail($id); // Catatan: perbaiki huruf 'f' kecil pada findOrFail jika diperlukan

        return view('page.project-detail', compact('project'));
    }
}