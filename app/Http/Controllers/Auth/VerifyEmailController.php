<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Mail\VerifyEmail;
use Illuminate\Support\Facades\Mail;
use App\Helpers\EmailHelper;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class VerifyEmailController extends Controller
{
    //
    // public function __construct()
    // {
    //     $this->middleware('auth:sanctum');
    // }

    public function emailVerify($userId)
    {
        $user = User::find($userId);

        if ($user) {
            if ($user->email_verified_at) {
                return response()->json(['message' => 'Email already verified', 'status' => 200], 200);
            }
            $token = Str::random(60);

            $user->verification_token = $token;
            if ($user->save()) {
                $urlVerifyEmail = 'https://my.obesitybes.com/verify-email?token=' . $token;
                $sentEmail = EmailHelper::sentVerifyEmail($user->logemail, $user, $urlVerifyEmail);
                return response()->json(['message' => 'Verification email sent', 'status' => 200], 200);
            } else {
                return response()->json(['message' => 'Failed to update user verification token', 'status' => 500], 500);
            }
            return response()->json(['message' => 'Email verification required', 'status' => 200], 200);
        }

        return response()->json(['message' => 'Email verification failed', 'status' => 400], 400);
    }

    public function updateEmailVerify($token)
    {
        $user = User::where('verification_token', $token)->first();

        if ($user) {
            $user->email_verified_at = now();
            $user->verification_token = null; // Clear the token after verification
            $user->save();

            return response()->json(['message' => 'Email verified successfully', 'status' => 200], 200);
        }

        return response()->json(['message' => 'Invalid verification token', 'status' => 400], 400);
    }
}
