<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = Profile::first();

        if ($profile) {
            return redirect()->route('profile.edit', $profile->id);
        }

        return view('profile.form');
    }

    public function create()
    {
        if (Profile::exists()) {
            return redirect()->route('profile.edit', Profile::first()->id);
        }

        return view('profile.form');
    }

    public function store(Request $request)
    {
        if (Profile::exists()) {
            return redirect()->route('profile.edit', Profile::first()->id);
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'profesi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'email' => 'nullable|email|max:255',
            'github' => 'nullable|url|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $foto = null;
        $uploadPath = 'uploads/profile';

        if ($request->hasFile('foto')) {
            $foto = $uploadPath . '/' . time() . '.' . $request->foto->extension();

            $destination = public_path($uploadPath);
            if (! is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $request->foto->move($destination, basename($foto));
        }

        Profile::create([
            'nama' => $validated['nama'],
            'profesi' => $validated['profesi'],
            'deskripsi' => $validated['deskripsi'],
            'email' => $validated['email'] ?? null,
            'github' => $validated['github'] ?? null,
            'foto' => $foto
        ]);

        return redirect('/profile')->with('success', 'Profile berhasil dibuat');
    }

    public function edit($id)
    {
        $profile = Profile::findOrFail($id);

        return view(
            'profile.form',
            compact('profile')
        );
    }

    public function update(Request $request, $id)
    {
        $profile = Profile::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'profesi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'email' => 'nullable|email|max:255',
            'github' => 'nullable|url|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $foto = $profile->foto;
        $uploadPath = 'uploads/profile';

        if ($request->hasFile('foto')) {
            $foto = $uploadPath . '/' . time() . '.' . $request->foto->extension();

            $destination = public_path($uploadPath);
            if (! is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $request->foto->move($destination, basename($foto));
        }

        $profile->update([
            'nama' => $validated['nama'],
            'profesi' => $validated['profesi'],
            'deskripsi' => $validated['deskripsi'],
            'email' => $validated['email'] ?? null,
            'github' => $validated['github'] ?? null,
            'foto' => $foto
        ]);

        return redirect('/profile')->with('success', 'Profile berhasil diperbarui');
    }

    public function destroy($id)
    {
        $profile = Profile::findOrFail($id);

        if ($profile->foto) {
            $file = public_path($profile->foto);
            if (! file_exists($file) && ! str_contains($profile->foto, '/')) {
                $file = public_path('uploads/profile/' . $profile->foto);
            }

            if (file_exists($file)) {
                unlink($file);
            }
        }

        $profile->delete();

        return redirect('/profile');
    }
}