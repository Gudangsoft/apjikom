<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class FullNameTitle implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        /**
         * A-Z a-z letters
         * \' apostrophe
         * \, comma
         * \. period
         *  space
         */

        $pattern = '/^[A-Za-z\',\. ]+$/';

        if(!preg_match($pattern,$value)){
            $fail(__('validation.full_name_title'));
        }
    }
}
