<?php

namespace App\Http\Requests;

use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Http\FormRequest;
//use Illuminate\Validation\Rule;

class AddEventoRequest extends FormRequest {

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
            'nome' => 'required',
            'orario' => 'required|date_format:Y-m-d\\TH:i|before_or_equal: now',
            'durata' => 'required|integer|min:1',
            'intensita' => 'required|integer|min:1|max:10', 
        ];
    }

}