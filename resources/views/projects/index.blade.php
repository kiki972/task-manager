@extends('layouts.app')

@section('title', 'Mes projets')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Mes projets</h1>
    <a href="{{ route('projects.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nouveau projet
    </a>
</div>

@if($projects->isEmpty())
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> Vous n'avez pas encore de projet.
        <a href="{{ route('projects.create') }}" class="alert-link">Créez votre premier projet</a>
    </div>
@else
    <div class="row">
        @foreach($projects as $project)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $project->name }}</h5>
                        <p class="card-text">{{ Str::limit($project->description, 100) }}</p>
                        <div class="mb-2">
                            <span class="badge bg-info">
                                <i class="bi bi-kanban"></i> {{ $project->boards_count }} tableaux
                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-eye"></i> Voir
                            </a>
                            <div>
                                <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" 
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce projet ?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection