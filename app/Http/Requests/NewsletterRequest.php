<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NewsletterRequest extends FormRequest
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
            'issuenumber' => 'required|string|max:255',
            'coverimage' => 'nullable|string',
            'title' => 'required|string|max:255',
            'short_summary' => 'required|string|max:500',
            'pdflink' => 'nullable|string',
            'upby' => 'required|string|max:100',
            'published_date' => 'required|date',
            'status' => 'nullable|string|in:draft,published'
        ];
    }
}
