<?php

namespace App\Http\Controllers;

//use App\Models\Project;
//use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $projects = auth()->user()->projects()->with('boards.tasks')->get();
        $recentTasks = auth()->user()->assignedTasks()
            ->with('board.project')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('projects', 'recentTasks'));
    }
}