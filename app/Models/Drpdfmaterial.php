<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Drpdfmaterial extends Model
{
    //
    protected $table = 'drpdfmaterials';
    protected $fillable = [
        'coverimage',
        'title',
        'short_summary',
        'pdflink',
        'upby',
        'published_date',
        'status', // Assuming status is a string, you can change it to an enum if needed
    ];
}
