<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use App\Helpers\EmailHelper;
use Illuminate\Support\Facades\DB;

class ForgetPasswordController extends Controller
{
    // public function for sending the reset link
    public function sendResetLinkEmail(Request $request)
    {
        // Validate the request
        $request->validate(['email' => 'required|email']);
        $user = User::where('logemail', $request->email)->first();
        if (!$user) {
            return response()->json(['message' => 'User not found', 'status' => 404], 404);
        }

        $token = rand(111111, 999999);
        
        $tokenData = [
            'email' => $user->logemail,
            'token' => $token,
            'created_at' => now(),
        ];
        // Store the token in the password reset tokens table
        $tokenDataInsert = DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->logemail],
            $tokenData
        );
        
        if(!$tokenDataInsert) {
            return response()->json(['message' => 'Failed to create reset token', 'status' => 500], 500);
        }

        $sentEmail = EmailHelper::sentForgotPassword($user->logemail,$user, $token);

        if ($sentEmail) {
            return response()->json(['message' => 'Reset OTP sent to your email', 'status' => 200], 200);
        } else {
            return response()->json(['message' => 'Failed to send OTP', 'status' => 500], 500);
        }
    }

    public function otpmatch(){
        $request = request();
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|numeric'
        ]);

        $tokenData = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->otp)
            ->first();

            $user = User::where('logemail', $request->email)->first();
        if (!$user) {
            return response()->json(['message' => 'User not found', 'status' => 404], 404);
        }

        // Check if the token exists and is valid
       
        if ($tokenData) {
            return response()->json(['message' => 'OTP matched successfully','user_id'=> $user->id ,'status' => 200], 200);
        } else {
            return response()->json(['message' => 'Invalid OTP', 'status' => 400], 400);
        }
    }
}
