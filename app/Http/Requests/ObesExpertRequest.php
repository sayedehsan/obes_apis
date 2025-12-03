<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ObesExpertRequest extends FormRequest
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
        // dd($this->all());
        return [
            'drname' => 'nullable|string|max:255',
            'drimg' => 'nullable|string|max:255',
            'hospital' => 'nullable|string',
            'designation' => 'nullable|string',
            'add_desig' => 'nullable|string',
            'add_org' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'mobile' => 'nullable|string|max:15',
            'status' => 'nullable|string|in:active,inactive',
        ];
    }
}
