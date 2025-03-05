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

    protected function prepareForValidation()
    {
        if($this->route()->getName() === 'super.{role}.store')
        {
            $found =  ActionPermission::where([
                'group_permission_id'=>$this->group->id,
                'permission_type'=>$this->role->id
            ])->exists();

            if($found)
            {
                throw ValidationException::withMessages([
                    'permission'=>__('validation.error_create_permission_constraint')
                ]);
            }
        }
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
