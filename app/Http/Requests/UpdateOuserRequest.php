<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOuserRequest extends FormRequest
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
            'role' => 'required|string|max:7',
            'dob' => 'required|date',
            'ogender' => 'required|string|max:7',
            'ccode' => 'required|string|max:5',
            'smsmobile' => 'sometimes|required|string',
            'logmobile' => 'required|string|max:20',
            'logemail' => 'required|email|max:60',
        ];
    }
}
