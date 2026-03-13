@extends('layouts.app')

@section('title', $project->name)

@section('styles')
<style>
    .board-column {
        min-width: 300px;
        max-width: 300px;
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 1rem;
    }
    
    .board-column .tasks-container {
        min-height: 100px;
    }
    
    .task-card {
        cursor: move;
        margin-bottom: 0.5rem;
    }
    
    .task-card.dragging {
        opacity: 0.5;
    }
    
    .priority-high {
        border-left: 4px solid #dc3545;
    }
    
    .priority-medium {
        border-left: 4px solid #ffc107;
    }
    
    .priority-low {
        border-left: 4px solid #28a745;
    }
</style>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1>{{ $project->name }}</h1>
        @if($project->description)
            <p class="text-muted">{{ $project->description }}</p>
        @endif
    </div>
    <div>
        <a href="{{ route('projects.edit', $project) }}" class="btn btn-outline-secondary">
            <i class="bi bi-pencil"></i> Modifier
        </a>
    </div>
</div>

<div class="d-flex gap-3 overflow-auto pb-3">
    @foreach($project->boards as $board)
        <div class="board-column" data-board-id="{{ $board->id }}">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">{{ $board->name }}</h5>
                <a href="{{ route('boards.tasks.create', $board) }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-plus"></i>
                </a>
            </div>
            
            <div class="tasks-container" data-board-id="{{ $board->id }}">
                @foreach($board->tasks as $task)
                    <div class="card task-card priority-{{ $task->priority }}" 
                         data-task-id="{{ $task->id }}"
                         draggable="true">
                        <div class="card-body">
                            <h6 class="card-title">{{ $task->title }}</h6>
                            
                            @if($task->description)
                                <p class="card-text small">{{ Str::limit($task->description, 50) }}</p>
                            @endif
                            
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <div>
                                    @if($task->priority == 'high')
                                        <span class="badge bg-danger">Haute</span>
                                    @elseif($task->priority == 'medium')
                                        <span class="badge bg-warning">Moyenne</span>
                                    @else
                                        <span class="badge bg-success">Basse</span>
                                    @endif
                                    
                                    @if($task->assignedUser)
                                        <span class="badge bg-info">
                                            <i class="bi bi-person"></i> {{ $task->assignedUser->name }}
                                        </span>
                                    @endif
                                </div>
                                
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('tasks.show', $task) }}" class="btn btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-outline-secondary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </div>
                            </div>
                            
                            @if($task->due_date)
                                <small class="text-muted">
                                    <i class="bi bi-calendar"></i> 
                                    {{ $task->due_date->format('d/m/Y') }}
                                </small>
                            @endif
                            
                            @if($task->comments_count > 0)
                                <small class="text-muted ms-2">
                                    <i class="bi bi-chat"></i> {{ $task->comments_count }}
                                </small>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>

<form action="{{ route('projects.destroy', $project) }}" method="POST" class="mt-4">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger" 
            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce projet ? Cette action est irréversible.')">
        <i class="bi bi-trash"></i> Supprimer le projet
    </button>
</form>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let draggedTask = null;

    $('.task-card').on('dragstart', function(e) {
        draggedTask = this;
        $(this).addClass('dragging');
        e.originalEvent.dataTransfer.setData('text/plain', $(this).data('task-id'));
    });

    $('.task-card').on('dragend', function() {
        $(this).removeClass('dragging');
    });

    $('.tasks-container').on('dragover', function(e) {
        e.preventDefault();
    });

    $('.tasks-container').on('drop', function(e) {
        e.preventDefault();
        
        const taskId = e.originalEvent.dataTransfer.getData('text/plain');
        const newBoardId = $(this).data('board-id');
        const taskElement = $(`.task-card[data-task-id="${taskId}"]`);
        
        if (taskElement.length && newBoardId) {
            $.ajax({
                url: `/tasks/${taskId}/move`,
                method: 'POST',
                data: {
                    board_id: newBoardId,
                    order: $(this).children().length,
                    _token: '{{ csrf_token() }}'
                },
                success: function() {
                    $(this).append(taskElement);
                }.bind(this)
            });
        }
    });
});
</script>
@endpush