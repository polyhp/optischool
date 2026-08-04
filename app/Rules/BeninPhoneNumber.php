<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class BeninPhoneNumber implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!preg_match('/^01\d{8}$/', (string) $value)) {
            $fail('Le numéro doit commencer par 01, contenir uniquement des chiffres et comporter exactement 10 chiffres.');
        }
    }
}
