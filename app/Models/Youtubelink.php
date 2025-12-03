<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class Youtubelink extends Model
{
    use HasFactory, HasApiTokens;
    protected $fillable = [
        'title',
        'link',
        'description',
        'upby',
    ];
}
