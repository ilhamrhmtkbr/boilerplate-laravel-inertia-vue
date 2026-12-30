<?php

declare(strict_types=1);

// DIBUAT OTOMATIS dari MODULES setiap generate. Jangan diedit.

return [
    'features' => ['excel', 'pdf'],

    'modules' => [
        'Accounting' => [
            'ChartOfAccount' => ['table' => 'chart_of_accounts', 'module_slug' => 'accounting', 'slug' => 'chart-of-accounts'],
        ],
    ],
];
