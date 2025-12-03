<?php
namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailable;


class VerifyEmail extends Mailable
{
    public $user;
    public $token;

    public function __construct(User $user, string $token)
    {
        $this->user = $user;
        $this->token = $token;
    }

    public function build()
    {
        $url = url("/verify-email/{$this->token}");
        return $this->subject('Verify Your Email Address')
                    ->view('emails.verify-email', ['url' => $url, 'user' => $this->user]);
    }
}
