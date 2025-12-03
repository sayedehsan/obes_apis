<?php

namespace App\Models;

use App\Models\Ouser;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Drqansjsons extends Model
{
    use HasFactory, HasApiTokens, Notifiable;
    protected $table = 'drqansjsons';

    protected $fillable = [
        'id',
        'user_id',
        'mobile',
        'email',
        'age',
        'gender',
        'weight',
        'height',
        'bmi',
        'obesity_category',
        'calory',
        'ansjson',
        'langtype',
        'ansby'
    ];
    public function user() {

        return $this->belongsTo(Ouser::class, 'user_id');
    }
}
