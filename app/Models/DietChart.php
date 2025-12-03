<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class DietChart extends Model
{
    // Treats the model as a table in the database
    use HasFactory, HasApiTokens, Notifiable;
    protected $table = 'diet_charts';
    // Specifies the fillable attributes for mass assignment
    protected $fillable = [
        'calorybn',
        'caloryen',
        'breakfastbn',
        'breakfasten',
        'morn_snacksbn',
        'morn_snacksen',
        'lunchbn',
        'lunchen',
        'anoon_snacksbn',
        'anoon_snacksen',
        'dinnerbn',
        'dinneren',
        'sleep_milkbn',
        'sleep_milken'
    ];
}
