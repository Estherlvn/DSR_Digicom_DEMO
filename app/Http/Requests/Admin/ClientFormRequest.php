<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ClientFormRequest extends FormRequest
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
         $clientId = $this->route('client')?->id;
     
         return [
             'name' => 'required|string|max:255',
             'email' => 'required|email|unique:users,email,' . $clientId,
     
             // Champs facultatifs mais bien validés s’ils sont remplis
             'contactName' => 'nullable|string|max:255',
             'contactEmail' => 'nullable|email|max:255',
     
             'password' => $this->isMethod('post') 
                 ? 'required|string|min:8|confirmed' 
                 : 'nullable|string|min:8|confirmed',
     
             'role' => 'in:client',
             'banner' => 'nullable|image|max:2048', // max = 2 Mo
         ];
     }
     

}