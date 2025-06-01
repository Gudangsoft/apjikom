<?php

namespace App\Http\Requests;

use App\Enum\SemproJenis;
use App\Facades\Utils;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SemproRequest extends FormRequest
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
            'judul'=>['required','string',...Utils::defaultFormLength()],
            'asosiasi_id'=>['required','exists:asosiasi,id','string',...Utils::defaultFormLength()],
            'jenis'=>['required',Rule::enum(SemproJenis::class)],
            'tgl_buka'=>['required','date_format:d-m-Y'],
            'tgl_selesai'=>['required','date_format:d-m-Y'],
            'lokasi'=>['sometimes',...Utils::defaultFormLength()],
            'kontak'=>['sometimes',...Utils::defaultFormLength()],
            'narahubung'=>['sometimes',...Utils::defaultFormLength()],
            'rekening'=>['sometimes',...Utils::defaultFormLength()],
            'member'=>['required','numeric','min:1000','max:10000000'],
            'non_member'=>['required','numeric','min:1000','max:10000000'],
            'url_grup_wa'=>['sometimes',...Utils::defaultFormLength()],
            'deskripsi'=>['sometimes',...Utils::defaultMarkdown()],
        ];
    }
}
