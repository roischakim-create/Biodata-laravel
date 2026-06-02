<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\Profile;
use App\Models\Project;

class HomeController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $skills = Skill::all();
        $projects = Project::all();

        return view(
            'home.index',
            compact(
                'profile',
                'skills',
                'projects'
            )
        );
    }
}