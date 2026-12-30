<?php

declare(strict_types=1);

namespace App\Presentation\Http\Requests\Shared;

use App\Application\Shared\DTOs\ListCriteria;
use Illuminate\Foundation\Http\FormRequest;

final class ListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // otorisasi dilakukan oleh middleware can: pada route
    }

    /** Halaman mengirim ?sort=name:asc, dipecah menjadi sort_by dan sort_direction. */
    protected function prepareForValidation(): void
    {
        $sort = $this->input('sort');

        if (is_string($sort) && str_contains($sort, ':')) {
            [$by, $direction] = explode(':', $sort, 2);
            $this->merge(['sort_by' => $by, 'sort_direction' => $direction]);
        }
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'sort_by' => ['nullable', 'string', 'max:64'],
            'sort_direction' => ['nullable', 'in:asc,desc'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
            // Dikirim oleh tombol export bila komponennya mengisi tanggal.
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d'],
        ];
    }

    public function criteria(): ListCriteria
    {
        return new ListCriteria(
            search: $this->filled('search') ? (string) $this->input('search') : null,
            sortBy: (string) ($this->input('sort_by') ?: 'created_at'),
            sortDirection: (string) ($this->input('sort_direction') ?: 'desc'),
            perPage: (int) ($this->input('per_page') ?: 15),
            page: (int) ($this->input('page') ?: 1),
            startDate: $this->filled('start_date') ? (string) $this->input('start_date') : null,
            endDate: $this->filled('end_date') ? (string) $this->input('end_date') : null,
        );
    }
}
