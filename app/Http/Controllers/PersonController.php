<?php

namespace App\Http\Controllers;
use App\Models\Project;
use Illuminate\Http\Request;

class PersonController extends Controller
{
    public function index()
    {
        $projects = Project::all(); // get all project records from DB
        return view('person.index', compact('projects'));
    }
}
