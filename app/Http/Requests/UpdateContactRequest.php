<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContactRequest extends FormRequest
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
            'name' => ['sometimes', 'required', 'string', 'min:6', 'max:255'],
            'contact' => ['sometimes', 'required', 'digits:9'], 
            'email' => ['sometimes', 'email', 'max:255'],
        ];
    }

    /**
     * Custom messages for validation errors
     */
    public function messages(): array
    {
        return [
            'name.required' => 'O campo nome é obrigatório.',
            'name.min' => 'O nome deve ter mais de 5 caracteres.',
            'contact.required' => 'O campo contato é obrigatório.',
            'contact.digits' => 'O contato deve conter exatamente 9 dígitos.',
            'email.email' => 'O e-mail deve ser válido.',
        ];
    }
}
