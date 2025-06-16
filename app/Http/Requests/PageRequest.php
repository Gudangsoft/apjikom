<?php

namespace App\Http\Requests;

use App\Facades\Utils;
use Illuminate\Foundation\Http\FormRequest;

class PageRequest extends FormRequest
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
            'title'=>['required',...Utils::defaultFormLength()],
            'deskripsi'=>['sometimes',...Utils::defaultMarkdown()],
            'published'=>['sometimes','boolean']
        ];
    }
}
