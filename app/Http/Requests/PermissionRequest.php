<?php

namespace App\Http\Requests;

use App\Models\ActionPermission;
use App\Rules\JsonFormatPermission;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;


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
            'value'=>['required','json','max:65535']
        ];
    }

    public function validatedWithChanges()
    {
        $validated =  $this->validated(); 

        $jsonFormat = new JsonFormatPermission;

        $this->validate([
            'value'=>[$jsonFormat]
        ]);

        return $validated['value'] = $jsonFormat->getResult();

    }

    
}
