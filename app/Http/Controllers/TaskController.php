<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Board;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TaskController extends Controller
{
    use AuthorizesRequests;

    public function create(Board $board)
    {
        $this->authorize('view', $board->project);
        $users = User::all();
        return view('tasks.create', compact('board', 'users'));
    }

    public function store(Request $request, Board $board)
    {
        $this->authorize('view', $board->project);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:low,medium,high'
        ]);

        $maxOrder = $board->tasks()->max('order') ?? 0;
        
        $task = $board->tasks()->create([
            'title' => $request->title,
            'description' => $request->description,
            'assigned_to' => $request->assigned_to,
            'due_date' => $request->due_date,
            'priority' => $request->priority,
            'order' => $maxOrder + 1,
            'status' => 'todo'
        ]);

        return redirect()->route('projects.show', $board->project)
            ->with('success', 'Tâche créée avec succès!');
    }

    public function show(Task $task)
    {
        $this->authorize('view', $task->board->project);
        $task->load('comments.user', 'assignedUser');
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $this->authorize('update', $task->board->project);
        $users = User::all();
        return view('tasks.edit', compact('task', 'users'));
    }

    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task->board->project);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:todo,in_progress,done'
        ]);

        $task->update($request->all());

        return redirect()->route('projects.show', $task->board->project)
            ->with('success', 'Tâche mise à jour avec succès!');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task->board->project);
        $project = $task->board->project;
        $task->delete();

        return redirect()->route('projects.show', $project)
            ->with('success', 'Tâche supprimée avec succès!');
    }

    public function move(Request $request, Task $task)
    {
        $this->authorize('update', $task->board->project);

        $request->validate([
            'board_id' => 'required|exists:boards,id',
            'order' => 'required|integer'
        ]);

        $newBoard = Board::find($request->board_id);
        $this->authorize('view', $newBoard->project);

        $task->update([
            'board_id' => $request->board_id,
            'order' => $request->order
        ]);

        return response()->json(['success' => true]);
    }

    public function comment(Request $request, Task $task)
    {
        $this->authorize('view', $task->board->project);

        $request->validate([
            'content' => 'required|string'
        ]);

        $comment = $task->comments()->create([
            'content' => $request->content,
            'user_id' => auth()->id()
        ]);

        return redirect()->back()->with('success', 'Commentaire ajouté!');
    }
}