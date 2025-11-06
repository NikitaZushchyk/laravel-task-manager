<?php

namespace App\Models;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'project_id',
        'status',
        'priority',
    ];
    public function users()
    {
        return $this->belongsToMany(User::class);
    }
    public function project(){
        return $this->belongsTo(Project::class);
    }
    public function comments(){
        return $this->hasMany(Comment::class);
    }
    protected $casts = [
        'status' => TaskStatus::class,
        'priority' => TaskPriority::class,
    ];
}
