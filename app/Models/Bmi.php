<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Bmi extends Model
{
    /** @use HasFactory<\Database\Factories\BmiFactory> */
    use HasFactory, HasApiTokens, Notifiable;
    /**
     * The table associated with the model.
     */
    protected $table = 'bmis';
    protected $fillable = [
        'user_id',
        'weight',
        'height',
        'bmi',
        'category',
        'calory'
        //'recorded_at', //auto date
    ];
    /**
     * The attributes that should be cast to native types.
     */

}
