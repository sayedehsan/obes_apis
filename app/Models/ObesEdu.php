<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ObesEdu extends Model
{
    //
    protected $table = 'obes_edus';
    protected $fillable = [
        'category',
        'modnum',
        'modtype',
        'modtype_bangla',
        'topic',
        'topic_bangla',
        'mimage',
        'modinfo',
        'modinfo_bangla'
    ];
}
