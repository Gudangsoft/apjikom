<?php

namespace App\Http\Requests;

use App\Facades\Utils;
use Illuminate\Foundation\Http\FormRequest;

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
            'jenis'=>['required','integer'],
            'tgl_buka'=>['required','date_format:d-m-Y'],
            'tgl_selesai'=>['required','date_format:d-m-Y'],
            'lokasi'=>['sometimes',...Utils::defaultFormLength()],
            'kontak'=>['sometimes',...Utils::defaultFormLength()],
            'narahubung'=>['sometimes',...Utils::defaultFormLength()],
            'rekening'=>['sometimes',...Utils::defaultFormLength()],
            'pemakalah_dosen'=>['sometimes','numeric','min:1000','max:10000000'],
            'pemakalah_mahasiswa'=>['sometimes','numeric','min:1000','max:10000000'],
            'pemakalah_umum'=>['sometimes','numeric','min:1000','max:10000000'],
            'peserta'=>['sometimes','numeric','min:1000','max:10000000'],
            'url_panduan'=>['sometimes',...Utils::defaultFormLength()],
            'url_template'=>['sometimes',...Utils::defaultFormLength()],
            'url_grup_wa'=>['sometimes',...Utils::defaultFormLength()],
            'url_terbit_jurnal'=>['sometimes',...Utils::defaultFormLength()],
            'deskripsi'=>['sometimes',...Utils::defaultMarkdown()],
        ];
    }
}
