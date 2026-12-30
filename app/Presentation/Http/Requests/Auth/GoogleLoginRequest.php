<?php

declare(strict_types=1);

namespace App\Presentation\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class GoogleLoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'id_token' => ['required', 'string', 'max:8192'],
            'recaptcha_token' => [Rule::requiredIf((bool) config('ddd.recaptcha.enabled')), 'nullable', 'string', 'max:4096'],
        ];
    }
}
