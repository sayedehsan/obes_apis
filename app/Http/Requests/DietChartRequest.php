<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DietChartRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Allow all users to make this request
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // All fields are optional, but if provided, they must be integers or arrays as specified
            'calorybn' => 'nullable|string',
            'caloryen' => 'nullable|integer',
            'breakfastbn' => 'string|nullable', // Assuming breakfastbn is a string or array
            'breakfasten' => 'string|nullable',
            'morn_snacksbn' => 'string|nullable',
            'morn_snacksen' => 'string|nullable',
            'lunchbn' => 'string|nullable',
            'lunchen' => 'string|nullable',
            'anoon_snacksbn' => 'string|nullable',
            'anoon_snacksen' => 'string|nullable',
            'dinnerbn' => 'string|nullable',
            'dinneren' => 'string|nullable',
            'sleep_milkbn' => 'string|nullable',
            'sleep_milken' => 'string|nullable',
        ];
    }
}
