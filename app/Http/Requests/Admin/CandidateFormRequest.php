<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CandidateFormRequest extends FormRequest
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
            'profileName' => 'required|string|max:50',
            'profileLocation' => 'required|string|max:50',
            'expertise' => 'required|string|max:50',
            'skill' => 'required|string|max:50',
            'availability' => 'nullable|date',
            'is_available' => 'boolean',
            'resume' => 'nullable|file|mimes:pdf|max:2048', // PDF, 2 Mo max
            'TJM' => 'nullable|numeric|min:0|max:9999',

        ];
    }
}
