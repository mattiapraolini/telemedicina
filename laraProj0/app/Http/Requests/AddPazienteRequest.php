<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddPazienteRequest extends FormRequest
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
            'name' => 'required|max:255',
            'surname' => 'required|max:255',
            'username' => 'required|unique:users,username|max:255',
            'password' => 'required|min:8|max:60',
            'email' => 'required|unique:users,email|string|email|max:255',
            'data_di_nascita' => 'required|date_format:Y-m-d|before_or_equal:today',
            'indirizzo' => 'required|max:255',
            'telefono' => 'required|numeric',
            'disturbo' => 'required',
        ];
    }
}
