<?php

namespace App\Models;

use App\Models\Ouser;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Qansjson extends Model
{
    /** @use HasFactory<\Database\Factories\QansjsonFactory> */
    use HasFactory, HasApiTokens, Notifiable;
    protected $table = 'qansjsons';
    // protected $primaryKey = 'qaid';
    protected $fillable = [
        'id',
        'user_id',
        'mobile', // Added to store user's mobile number
        'email', // Added to store user's email address
        'age',
        'gender',
        'weight',
        'height',
        'bmi',
        'obesity_category', // Added to store the obesity category
        'calory', // Added to store daily calorie intake
        'ansjson',
        'langtype', // Added to store the type of answer (bangla, english)
        'ansby'
    ];
     public function user() {

        return $this->belongsTo(Ouser::class, 'user_id');
    }
}
