<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Base64MaxSizeRule implements ValidationRule
{
    /**
     * Create a new rule instance.
     */
    public function __construct(protected int $maxSize = 1000) {}

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $decoded = base64_decode($value);
        $size = strlen($decoded) / 1024;
        if ($size > $this->maxSize) {
            $fail("The :attribute must have a size less than {$this->maxSize} kilobytes");

            return;
        }
    }
}
