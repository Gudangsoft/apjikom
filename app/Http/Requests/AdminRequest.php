<?php

namespace App\Http\Requests;

use App\Rules\FullName;
use Illuminate\Foundation\Http\FormRequest;

class AdminRequest extends FormRequest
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
            'name'=>['required','min:3','max:100',new FullName],
            'username'=>[
                    $this->isMethod('post') ? 'required' : 'sometimes',
                    'min:2','max:50','unique:users','alpha_dash:ascii'
            ]
        ];
    }
}
