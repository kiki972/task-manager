<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskComment;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Les attributs pouvant être assignés en masse
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Les attributs qui doivent rester cachés
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Les casts automatiques pour les attributs
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relation : un utilisateur peut avoir plusieurs projets
     */
    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    /**
     * Relation : un utilisateur peut se voir assigner plusieurs tâches
     */
    public function assignedTasks()
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    /**
     * Relation : un utilisateur peut faire plusieurs commentaires sur les tâches
     */
    public function comments()
    {
        return $this->hasMany(TaskComment::class);
    }
}
