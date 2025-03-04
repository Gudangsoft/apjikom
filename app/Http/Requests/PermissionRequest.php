<?php

namespace App\Http\Requests;

use App\Rules\TypePermissionExists;
use Illuminate\Foundation\Http\FormRequest;

class PermissionRequest extends FormRequest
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
            'group'=>'bail|required|integer|digits_between:1,19|exists:group_permissions,id',
            'type'=>['bail','required','integer','digits_between:1,19',new TypePermissionExists],
            'value'=>'required|json'
        ];
    }
}
