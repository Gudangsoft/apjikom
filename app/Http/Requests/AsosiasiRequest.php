<?php

namespace App\Http\Requests;

use App\Facades\Utils;
use App\Rules\AlphaSpaces;
use App\Rules\FullNameTitle;
use Illuminate\Foundation\Http\FormRequest;

class AsosiasiRequest extends FormRequest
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
            'nama'=>['required',...Utils::defaultFormLength(),new AlphaSpaces],
            'pemilik'=>['required',...Utils::defaultFormLength(),new FullNameTitle],
            'tipe_asosiasi_id'=>['required','ulid','exists:tipe_asosiasi,id'],
            'kontak'=>['required',...Utils::defaultFormLength()],
            'narahubung'=>['sometimes',...Utils::defaultFormLength()],
            'website'=>['sometimes',...Utils::defaultFormLength()],
            'deskripsi'=>['sometimes',...Utils::defaultMarkdown()],
            'keanggotaan'=>['sometimes','integer','between:1,9999']
        ];
    }

}
