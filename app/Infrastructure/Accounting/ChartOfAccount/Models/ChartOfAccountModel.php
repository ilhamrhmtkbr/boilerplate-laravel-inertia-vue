<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\ChartOfAccount\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Model Eloquent tabel chart_of_accounts. Tambahkan cast dan relasi di sini. */
class ChartOfAccountModel extends Model
{
    use SoftDeletes;

    protected $table = 'chart_of_accounts';

    protected $guarded = ['id'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected function createdAtFormatted(): Attribute
    {
        return Attribute::make(
            get: function () {
                return $this->created_at?->translatedFormat('l, d F Y H:i');
            }
        );
    }

    protected function updatedAtFormatted(): Attribute
    {
        return Attribute::make(
            get: function () {
                return $this->updated_at?->translatedFormat('l, d F Y H:i');
            }
        );
    }
}
