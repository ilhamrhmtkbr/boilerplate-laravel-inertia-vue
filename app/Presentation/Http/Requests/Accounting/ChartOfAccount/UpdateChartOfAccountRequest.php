<?php

declare(strict_types=1);

namespace App\Presentation\Http\Requests\Accounting\ChartOfAccount;

use Illuminate\Foundation\Http\FormRequest;

final class UpdateChartOfAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // permission sudah diperiksa Policy lewat middleware can: pada route
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
        ];
    }
}
