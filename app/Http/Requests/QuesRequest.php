<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class QuesRequest extends FormRequest
{
    // protected function failedValidation(Validator $validator)
    // {
    //     throw new HttpResponseException(response()->json([
    //         'message' => 'Validation failed',
    //         'errors' => $validator->errors(),
    //     ], 422));
    // }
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
        // dd($this->all());
        return [
            'catid' => 'required|integer|exists:qcats,catid',
            'qeng' => 'required|string|max:255',
            'qbang' => 'required|string|max:255',
            'qatype' => 'required|string|max:50', #not required for design
            'qaoptionbng' => 'nullable|max:1000',
            'qaoptioneng' => 'nullable|max:1000',
            'qstatus' => 'required|string|max:20',
            'qby' => 'required|string|max:50',
        ];
        #id is not the attribute name catid is the name
    }
}
