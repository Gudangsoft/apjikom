<?php

namespace App\Rules;

use App\Models\Image;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class StaticData implements ValidationRule
{

    protected $key;

    public function __construct($key)
    {
        $this->key=$key;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $configuration = Image::disk()->exists($this->key.'.json');

        if(!$configuration)
        {
            $fail(__('validation.static_data'));
        }else
        {
            $config = file_get_contents(Image::disk()->path($this->key.'.json'));
            
            $json = json_decode($config,true);
            
            if(isset($json['data']))
            {
                if(!in_array($value,$json['data']))
                {
                    $fail(__('validation.static_data'));
                }
            }
        }
    }
}
