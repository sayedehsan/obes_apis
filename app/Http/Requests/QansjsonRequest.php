<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QansjsonRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        // Allow all authenticated users to submit answers
        // return auth()->check();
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
            'user_id' => 'integer|exists:ousers,id',
            'mobile'  => 'nullable|string|max:15', // Mobile number, optional and max length 15.
            'email'   => 'nullable|email|max:255', // Email address, optional and max length 255.
            'age' => 'integer|min:5|max:90',
            'gender' => 'string|max:8',
            'weight' => 'integer|min:1|max:500', // Weight in kg, optional and must be between 1 and 500.
            'height' => 'integer|min:50|max:100', // Height in cm, optional and must be between 50 and 250.
            'bmi' => 'numeric|min:10|max:100', // BMI, optional and must be between 10 and 100.
            'obesity_category' => 'nullable|string|max:20', // Obesity category, optional and max length 20.
            'calory' => 'nullable|numeric|min:100|max:10000', // Daily calorie intake, optional and must be between 0 and 10000.
            'ansjson' => 'nullable', //|json', // JSON formatted answers, optional.
            'ansby'   => 'nullable|string',
            'langtype' => 'nullable|string|in:bangla,english', // Allowed types: bangla, english.
        ];
    }
}
