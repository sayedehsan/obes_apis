<?php

/*
 namespace App\Models;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Http\Middleware\IsAdmin;

class Ouser extends Authenticatable implements MustVerifyEmail, CanResetPassword //why not working?
//class Ouser extends Model
*/


namespace App\Models;

use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;

//class Ouser extends Model implements MustVerifyEmail, CanResetPassword //, Authenticatable
class Ouser extends Authenticatable implements MustVerifyEmail, CanResetPassword
{
    use HasFactory,HasApiTokens, Notifiable;
    protected $table = 'ousers';
    protected $fillable = [
        'fulname',
        'role',
        'bmdc',
        'ogender',
        'dob',
        'myhight',
        'myweight',
        'mybmi',
        'bmicat',
        'mycalory',
        'ccode',
        'smsmobile',
        'logmobile',
        'logemail',
        'password',
        'profile_image',
        'remember_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }

    public function isDoctor()
    {
        return $this->role === 'doctor';
    }

    // Implementing MustVerifyEmail methods
    public function sendEmailVerificationNotification()
    {
        $this->notify(new VerifyEmail);
    }

    public function markEmailAsVerified()
    {
        $this->email_verified_at = now();
        $this->save();
    }

    public function hasVerifiedEmail()
    {
        return !is_null($this->email_verified_at);
    }

    public function getEmailForVerification()
    {
        return $this->logemail;
    }

// Implementing CanResetPassword methods
    public function getEmailForPasswordReset()
    {
        return $this->logemail;
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPassword($token));
    }



}
