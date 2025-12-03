<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ObesEduRequest extends FormRequest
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
        return [
            //
            'category' => 'required|string|max:6',
            'modnum' => 'required|string|max:3',
            'modtype' => 'required|string|max:30',
            'modtype_bangla' => 'nullable|string|max:100',
            'topic' => 'required|string|max:100',
            'topic_bangla' => 'nullable|string|max:200',
            'mimage' => 'nullable|string ', // image|mimes:jpeg,png,jpg,gif,svg|max:1024', // Validate image file
            'modinfo' => 'required|string|max:255',
            'modinfo_bangla' => 'nullable|string|max:500',
        ];
    }
}
