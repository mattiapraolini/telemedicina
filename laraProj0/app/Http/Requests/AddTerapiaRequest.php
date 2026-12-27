<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class AddTerapiaRequest extends FormRequest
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
            'tipo' => 'required',
            'nome_strumento_riabilitativo' => Rule::requiredIf( $this->tipo == 'Riabilitativa'),
            'nome_strumento_farmacologico' => Rule::requiredIf( $this->tipo == 'Farmacologica'),
            'nota' => 'required',
        ];
    }
}
