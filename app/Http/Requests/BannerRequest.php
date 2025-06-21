<?php

namespace App\Http\Requests;

use App\Facades\Utils;
use Illuminate\Foundation\Http\FormRequest;

class BannerRequest extends FormRequest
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
            'image'=>['required','image','mimes:png,jpg,jpeg','max:5120'],
            'caption'=>['sometimes',...Utils::defaultFormLength()],
            'url'=>['nullable','url','required_with:url_text'],
            'url_text'=>['nullable','required_with:url',...Utils::defaultFormLength()]
        ];
    }
}
