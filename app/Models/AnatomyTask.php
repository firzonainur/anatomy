<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnatomyTask extends Model
{
    protected $fillable = [
        'user_id',
        'task',
        'completed',
        'due_date',
    ];

    protected $casts = [
        'completed' => 'boolean',
        'due_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subtasks()
    {
        return $this->hasMany(AnatomySubtask::class, 'task_id')->orderBy('order');
    }
}
