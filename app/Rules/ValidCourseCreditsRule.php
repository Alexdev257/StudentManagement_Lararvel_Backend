<?php
namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidCourseCreditsRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value < 1 || $value > 5) {
            $fail('The :attribute must be between 1 and 5 credits.');
        }
    }
}
