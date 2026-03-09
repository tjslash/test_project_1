<?php

namespace App\Rules;

use App\Contracts\UserServiceInterface;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class UniqueNicknameRule implements ValidationRule
{
    protected UserServiceInterface $userService;

    /**
     * Create a new rule instance.
     */
    public function __construct()
    {
        $this->userService = app(UserServiceInterface::class);
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($this->userService->nicknameExists($value)) {
            $fail('The :attribute has already been taken.');
        }
    }
}
