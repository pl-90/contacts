<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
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
            'name' => ['required', 'string', 'min:6', 'max:255'],
            'contact' => ['required', 'digits:9', 'unique:contacts,contact'], 
            'email' => ['required', 'email', 'max:255', 'unique:contacts,email'],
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
            'contact.unique' => 'O contato informado já está em uso.',
            'email.required' => 'O campo e-mail é obrigatório.',
            'email.email' => 'O e-mail deve ser válido.',
            'email.unique' => 'O e-mail informado já está em uso.',
        ];
    }
}
