<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\TestMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    //use App\Mail\TestMail;
    public function sendEmail(Request $request)
    {
        $request->validate([
            'to' => 'required|email',
            'subject' => 'required|string',
            'title' => 'required|string',
            'body' => 'required|string',
        ]);

        $details = [
            'subject' => $request->subject,
            'title' => $request->title,
            'body' => $request->body,
        ];

        try {
            Mail::to($request->to)->send(new TestMail($details));
            return response()->json(['message' => 'Email sent successfully!']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to send email', 'details' => $e->getMessage()], 500);
        }
    }
}
