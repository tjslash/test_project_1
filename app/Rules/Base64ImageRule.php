<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Base64ImageRule implements ValidationRule
{
    /**
     * Create a new rule instance.
     *
     * @param  array  $allowedMimeTypes  ['png', 'jpg']
     */
    public function __construct(protected array $allowedMimeTypes) {}

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $mimes = collect($this->allowedMimeTypes)->implode('|');
        if (! preg_match('/^data:image\/('.$mimes.');base64,/', $value)) {
            $fail('The :attribute must be a valid base64 image.');

            return;
        }

        $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $value));
        if ($imageData == false) {
            $fail('The :attribute must be a valid base64 image.');
        }
    }
}
