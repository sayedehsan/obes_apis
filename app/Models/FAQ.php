<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FAQ extends Model
{
    protected  $table = 'faqs'; // Table name for FAQ Because i renamed the table to faqs from f_a_q_s
    protected $primaryKey = 'faqid';
    /** @use HasFactory<\Database\Factories\FAQFactory> */
    use HasFactory, HasApiTokens, Notifiable;


    protected $fillable = [
        'faqen',
        'fansen',
        'faqbn',
        'fansbn',
        'faqby',
    ];
    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}
