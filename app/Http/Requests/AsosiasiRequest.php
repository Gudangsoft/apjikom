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
            'tipe_asosiasi'=>['required','ulid','exists:tipe_asosiasi,id'],
            'kontak'=>['required',...Utils::defaultFormLength()],
            'narahubung'=>['sometimes',...Utils::defaultFormLength()],
            'url'=>['sometimes',...Utils::defaultFormLength()],
            'deskripsi'=>['sometimes','min:10','max:10000'],
        ];
    }
    
    public function validDataKey():array
    {

        $data = $this->validated();

        $data['tipe_asosiasi_id']=$data['tipe_asosiasi'];

        unset($data['tipe_asosiasi']);

        return $data;
    }

}
