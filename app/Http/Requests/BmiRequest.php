<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Bmi;

class BmiRequest extends FormRequest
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

       // dd($this->all()); // Debugging line to check the request data
        // Validation rules for BMI request
        return [
            'user_id' => 'required|exists:ousers,id', // Ensure the user exists in the ousers table
            'weight' => 'required|numeric|between:0,600', // Weight in kg (float, required, min 0, max 600)
            'height' => 'required|numeric|between:0.5,84', // Height in Inches (float, required, min 0.5, max 8.0)
            'bmi' => 'required|numeric|between:0,100', // Body Mass Index (float, required, min 0, max 100)
            'category' => 'required|string|in:Underweight,Normal weight,Overweight,Obesity', // BMI category
            'calory' => 'required|numeric|between:100,5000', // Daily Calorie Intake (float, required, min 0, max 5000)
            //'recorded_at' => 'required|date', // Date when the BMI was recorded
        ];
    }
}
