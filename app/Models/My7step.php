<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class My7step extends Model
{
    //
    protected $table = 'my7steps';
    protected $fillable = [
        'user_id',
        'sugary_drinks',
        'exercise',
        'screentime',
        'meals',
        'treatment',
        'fruitveg',
        'sleep'
        //'recorded_at'  // auto date
    ];
}
