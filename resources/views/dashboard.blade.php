@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Mes Projets</h2>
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
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="{{ route('projects.show', $project) }}" class="text-decoration-none">
                                        {{ $project->name }}
                                    </a>
                                </h5>
                                <p class="card-text">{{ Str::limit($project->description, 100) }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-info">
                                        <i class="bi bi-kanban"></i> {{ $project->boards_count }} tableaux
                                    </span>
                                    <small class="text-muted">
                                        Créé le {{ $project->created_at->format('d/m/Y') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Tâches récentes</h5>
            </div>
            <div class="card-body">
                @if($recentTasks->isEmpty())
                    <p class="text-muted">Aucune tâche récente</p>
                @else
                    <div class="list-group">
                        @foreach($recentTasks as $task)
                            <a href="{{ route('tasks.show', $task) }}" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">{{ $task->title }}</h6>
                                    <small class="text-muted">{{ $task->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-1 small">
                                    Projet: {{ $task->board->project->name }}
                                </p>
                                <small>
                                    @if($task->status == 'todo')
                                        <span class="badge bg-secondary">À faire</span>
                                    @elseif($task->status == 'in_progress')
                                        <span class="badge bg-warning">En cours</span>
                                    @else
                                        <span class="badge bg-success">Terminé</span>
                                    @endif
                                </small>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection