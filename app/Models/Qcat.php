<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Qcat extends Model
{
    /** @use HasFactory<\Database\Factories\QcatFactory> */
    use HasFactory,HasApiTokens,Notifiable;
    protected $primaryKey = 'catid';
    protected $fillable = [
        'catname',
        'catbangla',
        'catby'
        
    ];
}

           