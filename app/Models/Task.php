<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'board_id', 'assigned_to', 
        'order', 'due_date', 'priority', 'status'
    ];

    protected $casts = [
        'due_date' => 'date'
    ];

    public function board()
    {
        return $this->belongsTo(Board::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function comments()
    {
        return $this->hasMany(TaskComment::class);
    }
}