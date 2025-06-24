<?php

namespace App\Http\Requests;

use App\Enum\SemproStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilterSemproByPeserta extends FormRequest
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
            'search' => 'sometimes|string|max:100', // Max length 100
            'page' => 'sometimes|integer|min:1', // Ensure page is a number
            'mysempro'=>['sometimes','boolean'],
            'status'=>Rule::enum(SemproStatus::class),
            'id'=>['sometimes','ulid']
             ];
    }

    public function validationData()
    {
        return $this->query->all();
    }
}
