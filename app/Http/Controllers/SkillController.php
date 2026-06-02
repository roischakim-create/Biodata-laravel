<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Skill::latest()->get();

        return view(
            'skills.index',
            compact('skills')
        );
    }

    public function create()
    {
        return view('skills.form');
    }

    public function store(Request $request)
    {
        Skill::create([
            'nama_skill' => $request->nama_skill
        ]);

        return redirect('/skills');
    }

    public function edit($id)
    {
        $skill = Skill::findOrFail($id);

        return view(
            'skills.form',
            compact('skill')
        );
    }

    public function update(Request $request, $id)
    {
        Skill::findOrFail($id)
            ->update([
                'nama_skill' => $request->nama_skill
            ]);

        return redirect('/skills');
    }

    public function destroy($id)
    {
        Skill::destroy($id);

        return redirect('/skills');
    }
}