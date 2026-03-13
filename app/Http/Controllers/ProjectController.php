<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ProjectController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $projects = auth()->user()->projects()->withCount('boards')->get();
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $project = auth()->user()->projects()->create($request->all());

        // Créer les boards par défaut
        $defaultBoards = ['À faire', 'En cours', 'Terminé'];
        foreach ($defaultBoards as $index => $boardName) {
            $project->boards()->create([
                'name' => $boardName,
                'order' => $index
            ]);
        }

        return redirect()->route('projects.show', $project)
            ->with('success', 'Projet créé avec succès!');
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);
        $project->load('boards.tasks.assignedUser');
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $this->authorize('update', $project);
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $this->authorize('update', $project);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $project->update($request->all());

        return redirect()->route('projects.show', $project)
            ->with('success', 'Projet mis à jour avec succès!');
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);
        $project->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Projet supprimé avec succès!');
    }
}