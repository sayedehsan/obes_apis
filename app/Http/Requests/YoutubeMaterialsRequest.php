<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class YoutubeMaterialsRequest extends FormRequest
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
            // all validation rules for YouTube materials
            'title' => 'required|string|max:100', // Title of the YouTube material
            'description' => 'required|string|max:255', // Description of the YouTube material
            'link' => 'required|url|max:255', // URL of the YouTube material
            'status' => 'required|string|max:20', // Status of the YouTube material, e.g., 'published', 'draft'
            'upby' => 'required|string|max:10', // User who uploaded the material
        ];
    }
}
