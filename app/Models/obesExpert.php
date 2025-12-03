<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class obesExpert extends Model
{
    //
    protected $table = 'obes_experts'; // Specify the table name if it doesn't follow Laravel's naming convention
    protected $fillable = [
        'drname',
        'drimg',
        'hospital',
        'designation',
        'add_desig',
        'add_org',
        'email',
        'mobile',
        'status', // Assuming status is a string, you can change it to an enum if needed
    ];
}
