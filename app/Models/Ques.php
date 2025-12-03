<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class Ques extends Model
{
    /** @use HasFactory<\Database\Factories\QuesFactory> */

    use HasFactory,HasApiTokens, Notifiable;
    protected $primaryKey = 'qid';
    protected $fillable = [
        'catid',
        'qeng',
        'qbang',
        'qatype',
        'qaoptionbng',
        'qaoptioneng',
        'qstatus',
        'qby'
    ];
}
