<?php

namespace App\Http\Requests;

use App\Enum\ArticleStatus;
use App\Enum\BooleanStatus;
use App\Enum\MemberStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilterRequest extends FormRequest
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
            'startDate'=>['nullable','date_format:d-m-Y','required_with:endDate'],
            'endDate'=>['nullable','date_format:d-m-Y','required_with:startDate','after_or_equal:startDate'],
            'memberStatus'=>['sometimes',Rule::enum(MemberStatus::class)],
            'published'=>['sometimes',Rule::enum(BooleanStatus::class)],
            'articleStatus'=>['sometimes',Rule::enum(ArticleStatus::class)],
            'isOldest'=>['sometimes','accepted']
        ];
    }

    public function validationData()
    {
        return $this->query->all();
    }
}
