<?php

namespace App\Http\Requests;

use App\Actions\Fortify\PasswordValidationRules;
use App\Facades\Utils;
use App\Models\Account;
use App\Rules\FullNameTitle;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AccountRegisterRequest extends FormRequest
{
    use PasswordValidationRules;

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
        return AccountRegisterRequest::baseRules();
    }

    public static function baseRules():array
    {

        $password = (new AccountRegisterRequest())->passwordRules();

        return [
            'email' => ['required','string','email','max:255',Rule::unique(Account::class)],
            'password' => $password,
            'nama'=>['required',...Utils::defaultFormLength(),new FullNameTitle],
            'alamat'=>['required',...Utils::defaultFormLength()],
            'kontak'=>['required',...Utils::defaultFormLength()],
            'bidang_ilmu'=>['required',...Utils::defaultFormLength()],
            'referensi'=>['sometimes',...Utils::defaultFormLength()],
            'profesi'=>['required','boolean'],
            'url_sinta'=>['required_if:profesi,true',...Utils::defaultFormLength()],
            'nama_institusi'=>['required_if:profesi,true',...Utils::defaultFormLength()],
            'jenis_institusi'=>['required_if:profesi,true',...Utils::defaultFormLength()],
            'email_institusi'=>['required_if:profesi,true',...Utils::defaultFormLength()],
            'alamat_institusi'=>['required_if:profesi,true',...Utils::defaultFormLength()],
            'kota_institusi'=>['required_if:profesi,true',...Utils::defaultFormLength()],
            'negara_institusi'=>['required_if:profesi,true',...Utils::defaultFormLength()]
        ]; 
    }
}
