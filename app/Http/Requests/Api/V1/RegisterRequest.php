<?php

namespace App\Http\Requests\Api\V1;

use App\Rules\Base64ImageRule;
use App\Rules\Base64MaxSizeRule;
use App\Rules\UniqueNicknameRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nickname' => [
                'required',
                'string',
                'min:2',
                'max:128',
                new UniqueNicknameRule,
            ],
            'avatar' => [
                'required',
                'string',
                new Base64ImageRule(['png', 'jpeg']),
                new Base64MaxSizeRule,
            ],
        ];
    }
}
