<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModelAsset extends Model
{
    use HasFactory;

    protected $fillable = [
        'organ_id',
        'file_path',
        'file_type',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function organ()
    {
        return $this->belongsTo(Organ::class);
    }
}
