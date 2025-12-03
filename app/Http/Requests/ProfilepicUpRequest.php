<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfilepicUpRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        //dd($this->all()); // Debugging line to check the request data
        return [
            'profilepicup' => 'required|string', // Validate profile picture
            'user_id' => 'required|exists:ousers,id', // Ensure the user exists in the ousers table
        ];
    }
}
