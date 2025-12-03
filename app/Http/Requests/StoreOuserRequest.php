<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOuserRequest extends FormRequest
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
            'fulname' => 'required|string|max:100',
            'role' => 'required|string|max:7|in:doctor,user,admin',
            'bmdc' => 'sometimes|nullable|string|max:15', // BMDC is optional
            'dob' => 'required|date',
            'ogender' => 'required|string|max:7',
            'ccode' => 'required|string|max:5',
            'smsmobile' => 'sometimes|nullable|string|unique:ousers,smsmobile',
            'logmobile' => 'required|string|max:20|unique:ousers,logmobile',
            'logemail' => 'required|email|max:60|unique:ousers,logemail',
            'password' => 'required|string|min:8|max:15',
            //'password' => 'required|string|min:8|max:15|confirmed',
            //'password' => 'required|string|min:8|max:15|regex:/^[a-zA-Z0-9]+$/', //alphanumeric only
        ];
    }
}
