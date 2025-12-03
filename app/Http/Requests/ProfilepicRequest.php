<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfilepicRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'profilepic' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:1014', // Validate profile picture
            'user_id' => 'required|exists:ousers,id', // Ensure the user exists in the ousers table
        ];
    }
}
