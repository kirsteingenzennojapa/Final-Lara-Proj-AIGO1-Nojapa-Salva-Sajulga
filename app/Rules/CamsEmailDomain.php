<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Str;

class CamsEmailDomain implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! Str::endsWith(Str::lower($value), '@cams.test')) {
            $fail('The :attribute must end with @cams.test.');
        }
    }
}
