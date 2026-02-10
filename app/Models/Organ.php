<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organ extends Model
{
    use HasFactory;

    protected $fillable = [
        'system_id',
        'name',
        'slug',
        'description',
        'model_path',
        'thumnail_path',
        'is_premium',
    ];

    public function system()
    {
        return $this->belongsTo(AnatomySystem::class, 'system_id');
    }

    public function assets()
    {
        return $this->hasMany(ModelAsset::class);
    }

    public function quiz()
    {
        return $this->hasOne(Quiz::class);
    }
}
