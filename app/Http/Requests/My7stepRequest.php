<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class My7stepRequest extends FormRequest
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
        //dd($this->all()); // Debugging line to check the request data OK
        return [
            // validation here
            'user_id' => 'required|integer|exists:ousers,id',
            'sugary_drinks' => 'nullable|string|max:3',
            'exercise' => 'nullable|string|max:3',
            'screentime' => 'nullable|string|max:3',
            'meals' => 'nullable|string|max:3',
            'treatment' => 'nullable|string|max:3',
            'fruitveg' => 'nullable|string|max:3',
            'sleep' => 'nullable|string|max:3',
        ];
    }
}
