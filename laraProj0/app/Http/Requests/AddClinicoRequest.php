<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;

use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
use Symfony\Component\HttpFoundation\Response;
class AddClinicoRequest extends FormRequest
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
        $id = $this->input('id');
        return [
            'nome' => 'required|max:255',
            'cognome' => 'required|max:255',
            'username' => 'required|unique:users,username,'.$id.',id|max:255',
            'password' => 'required|min:8|max:60',
            'email' => 'required|unique:users,email,'.$id.',id|string|email|max:255',
            'data_di_nascita' => 'required|date_format:Y-m-d|before_or_equal:today',
            'ruolo' => 'required|max:255',
            'specializzazione' => 'required|max:255',
        ];
    }
}
