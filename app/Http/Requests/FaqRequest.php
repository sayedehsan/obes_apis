<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FaqRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return True;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'faqen' => 'required|string|max:255',
            'fansen' => 'required|string|max:600',
            'faqbn' => 'required|string|max:255',
            'fansbn' => 'required|string|max:600',
            //'qatype' => 'required|string|max:30',
            'faqby' => 'required|string|max:30',
        ];
    }
}
