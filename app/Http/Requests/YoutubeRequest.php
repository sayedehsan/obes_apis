<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class YoutubeRequest extends FormRequest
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
            'title' => 'required|string|max:100', // Title of the YouTube link
            'description' => 'required|string|max:100', // Description of the YouTube link
            'link' => 'required|url|max:255', // URL of the YouTube link
            'upby' => 'required|string|max:10', // User who uploaded the link

        ];
    }
}
