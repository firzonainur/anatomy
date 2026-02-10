<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnatomySubtask extends Model
{
    use HasFactory;

    protected $fillable = ['task_id', 'subtask', 'completed', 'order'];

    protected $casts = [
        'completed' => 'boolean',
    ];

    public function task()
    {
        return $this->belongsTo(AnatomyTask::class, 'task_id');
    }
}
