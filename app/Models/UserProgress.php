<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProgress extends Model
{
    protected $fillable = [
        'user_id',
        'organ_id',
        'completion_percentage',
        'completed',
        'last_viewed_at'
    ];

    protected $casts = [
        'completed' => 'boolean',
        'last_viewed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function organ()
    {
        return $this->belongsTo(Organ::class);
    }
}
