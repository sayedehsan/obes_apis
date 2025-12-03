<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    // Table name matches existing migration: `webcontact`
    protected $table = 'webcontact';

    // Only allow these attributes to be mass assigned
    protected $fillable = [
        'name',
        'email',
        'details',
        'status',
    ];
}
