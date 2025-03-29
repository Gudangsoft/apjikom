<?php

namespace App\Rules;

use App\Facades\Action;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Arr;

class JsonFormatPermission implements ValidationRule
{
    protected $result;

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $available = Action::list();

        $convertJsonToArray = json_decode($value,true);

        $result = array_intersect($available,Arr::flatten($convertJsonToArray));

        if(empty($result)){

            $fail(__('validation.json_format_permission'));

        }

        $this->result = json_encode(array_values($result));

    }

    public function getResult() : string
    {
        return $this->result;
    }
    
}
