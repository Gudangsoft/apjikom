<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

class TypePermissionExists implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
            $exists = DB::selectOne("
                SELECT EXISTS (
                SELECT 1 FROM users WHERE id = ? 
                UNION 
                SELECT 1 FROM roles WHERE id = ?
                ) AS found
            ", [$value, $value]);

            if(!$exists->found){
                $fail(__('validation.type_permission'));
            }

    }
}
