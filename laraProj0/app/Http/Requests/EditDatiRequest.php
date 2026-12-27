<?php

namespace App\Http\Requests;
use Illuminate\Support\Facades\Log;

use Illuminate\Foundation\Http\FormRequest;
//use Illuminate\Validation\Rule;

class EditDatiRequest extends FormRequest {

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool {
        
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array {
        return [
            'name' => 'required|max:255',
            'surname' => 'required|max:255',
            'data_di_nascita' => 'required|string',
            'genere' => 'required|string|max:20',
            'indirizzo' => 'required|string|max:50',
            'telefono' => 'required|numeric',
            'email' => 'required|string|unique:users,email,'.$this->user()->id.',id|email|max:255',
            'password' => 'max:255|required_with:conferma_password|same:conferma_password',
            'conferma_password' => 'max:255|required_with: password',
        ];
    }

}
