<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PhoneNumber implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $turkeyPattern = '/^(?:\+90)?5\d{9}$/';
        $internationalPattern = '/^\+\d{11,16}(?:x.+)?$/';

        if (!preg_match($turkeyPattern, $value) && !preg_match($internationalPattern, $value)) {
            $fail('Gecerli bir telefon numarasi giriniz. Ornek: +905xxxxxxxxx veya +9945xxxxxxxxx');
        }
    }
}
