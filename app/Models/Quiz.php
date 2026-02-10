<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $fillable = ['organ_id', 'title', 'description'];

    public function organ()
    {
        return $this->belongsTo(Organ::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}
