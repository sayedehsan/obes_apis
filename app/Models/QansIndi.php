<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class QansIndi extends Model
{
    /** @use HasFactory<\Database\Factories\QansIndiFactory> */
    use HasFactory,HasApiTokens, Notifiable;
    protected $fillable = [
        'id',
        'user_id',
        'ansjsonid',
        'qid',
        'qans',
        'langtype',
        'ansby'        
    ];

    public function qansjosn(){
        return $this->belongsTo(Qansjson::class, 'ansjsonid', 'id');
    }
}
