@extends('layouts.app')

@section('title', $task->title)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">{{ $task->title }}</h4>
                <div>
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-pencil"></i> Modifier
                    </a>
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?')">
                            <i class="bi bi-trash"></i> Supprimer
                        </button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h5>Description</h5>
                    <p>{{ $task->description ?: 'Aucune description' }}</p>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Projet:</strong> 
                            <a href="{{ route('projects.show', $task->board->project) }}">
                                {{ $task->board->project->name }}
                            </a>
                        </p>
                        <p><strong>Tableau:</strong> {{ $task->board->name }}</p>
                        <p><strong>Assigné à:</strong> 
                            {{ $task->assignedUser ? $task->assignedUser->name : 'Non assigné' }}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Statut:</strong>
                            @if($task->status == 'todo')
                                <span class="badge bg-secondary">À faire</span>
                            @elseif($task->status == 'in_progress')
                                <span class="badge bg-warning">En cours</span>
                            @else
                                <span class="badge bg-success">Terminé</span>
                            @endif
                        </p>
                        <p><strong>Priorité:</strong>
                            @if($task->priority == 'high')
                                <span class="badge bg-danger">Haute</span>
                            @elseif($task->priority == 'medium')
                                <span class="badge bg-warning">Moyenne</span>
                            @else
                                <span class="badge bg-success">Basse</span>
                            @endif
                        </p>
                        @if($task->due_date)
                            <p><strong>Date d'échéance:</strong> 
                                {{ $task->due_date->format('d/m/Y') }}
                                @if($task->due_date->isPast())
                                    <span class="badge bg-danger">En retard</span>
                                @endif
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Commentaires</h5>
            </div>
            <div class="card-body">
                @foreach($task->comments as $comment)
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $comment->user->name }}</strong>
                            <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="mb-0">{{ $comment->content }}</p>
                    </div>
                @endforeach

                <form action="{{ route('tasks.comment', $task) }}" method="POST" class="mt-3">
                    @csrf
                    <div class="mb-3">
                        <label for="content" class="form-label">Ajouter un commentaire</label>
                        <textarea class="form-control" id="content" name="content" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-chat"></i> Commenter
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Actions</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('projects.show', $task->board->project) }}" class="btn btn-outline-secondary w-100 mb-2">
                    <i class="bi bi-arrow-left"></i> Retour au projet
                </a>
            </div>
        </div>
    </div>
</div>
@endsection