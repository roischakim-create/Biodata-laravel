<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->get();

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'teknologi' => 'required',
            'gambar' => 'nullable|image'
        ]);

        $gambar = null;
        $uploadPath = 'uploads/projects';

        if ($request->hasFile('gambar')) {
            $gambar = $uploadPath . '/' . time() . '.' . $request->gambar->extension();

            $destination = public_path($uploadPath);
            if (! is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $request->gambar->move($destination, basename($gambar));
        }

        Project::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'teknologi' => $request->teknologi,
            'github' => $request->github,
            'gambar' => $gambar
        ]);

        return redirect('/projects')
            ->with('success', 'Project berhasil ditambahkan');
    }

    public function edit($id)
    {
        $project = Project::findOrFail($id);

        return view(
            'projects.form',
            compact('project')
        );
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'teknologi' => 'required'
        ]);

        $project = Project::findOrFail($id);

        $gambar = $project->gambar;
        $uploadPath = 'uploads/projects';

        if ($request->hasFile('gambar')) {
            $gambar = $uploadPath . '/' . time() . '.' . $request->gambar->extension();

            $destination = public_path($uploadPath);
            if (! is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $request->gambar->move($destination, basename($gambar));
        }

        $project->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'teknologi' => $request->teknologi,
            'github' => $request->github,
            'gambar' => $gambar
        ]);

        return redirect('/projects')
            ->with('success', 'Project berhasil diubah');
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);

        if ($project->gambar) {
            $file = public_path($project->gambar);
            if (! file_exists($file) && ! str_contains($project->gambar, '/')) {
                $file = public_path('uploads/projects/' . $project->gambar);
            }

            if (file_exists($file)) {
                unlink($file);
            }
        }

        $project->delete();

        return redirect('/projects')
            ->with('success', 'Project berhasil dihapus');
    }
}