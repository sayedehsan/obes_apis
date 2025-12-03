<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class YoutubeMaterials extends Model
{
    use hasFactory, hasApiTokens;
    // The table associated with the model.
    protected $fillable = [
        'title',
        'link',
        'description',
        'status',
        'upby'
    ];
}
