<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;

class ContactMessageController extends Controller
{
    /**
     * Store a newly created web contact message.
     */
    public function store(ContactMessageRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['status'] = $data['status'] ?? 'pending';
        try {
            $webcontact = ContactMessage::create($data);
            
            return response()->json(['message'=>'Created','data'=>$webcontact,'status'=>201]);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['message'=>'Error','error'=>$e->getMessage(),'status'=>500], 500);
        }
    }
}
