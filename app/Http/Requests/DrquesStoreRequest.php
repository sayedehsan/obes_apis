<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DrquesStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Allow public or authenticated usage depending on your app.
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
            'catid' => ['required', 'integer', 'exists:qcats,catid'],
            'qeng' => ['required', 'string'],
            'qatype' => ['required', 'string', 'max:50'],
            'qaoptioneng' => ['nullable'],
            'qstatus' => ['sometimes', 'string', 'in:draft,published,archived'],
            'qby' => ['nullable', 'string'],
        ];
    }
}
