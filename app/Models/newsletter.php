<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class newsletter extends Model
{
    //
    protected $table = 'newsletters'; // Specify the table name if it doesn't follow Laravel's naming convention
    protected $fillable = [
        'issuenumber',
        'coverimage',
        'title',
        'short_summary',
        'pdflink',
        'upby',
        'published_date',
        'status', // Assuming status is a string, you can change it to an enum if needed
    ];
}
