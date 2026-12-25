<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProjectFormRequest extends FormRequest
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
            'projectName' => ['required', 'string', 'max:50'],
            'projectDate' => ['required', 'date'],
            'projectDescription' => ['required', 'string'],
            'projectStatus' => ['required', 'boolean'],
            'assigned_to' => ['required', 'exists:users,id'],
        ];
    }

    public function attributes(): array
{
    return [
        'projectName' => 'Nom du projet',
        // 'projectDate' => 'date du projet',
        'projectDescription' => 'Description',
        // 'projectStatus' => 'statut du projet',
        'assigned_to' => 'Client',
    ];
}

}
