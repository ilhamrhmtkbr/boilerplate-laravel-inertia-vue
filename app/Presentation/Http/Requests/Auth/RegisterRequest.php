<?php

declare(strict_types=1);

namespace App\Presentation\Http\Requests\Auth;

use App\Infrastructure\Auth\AuthUser;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

final class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => mb_strtolower($this->input('email'))]);
        }
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $unused = function (string $attribute, mixed $value, Closure $fail): void {
            if (is_string($value) && AuthUser::query()->whereRaw('LOWER(email) = ?', [$value])->exists()) {
                $fail('The email has already been taken.');
            }
        };

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['bail', 'required', 'string', 'email', 'max:255', $unused],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
            'recaptcha_token' => [Rule::requiredIf((bool) config('ddd.recaptcha.enabled')), 'nullable', 'string', 'max:4096'],
        ];
    }
}
