<?php

declare(strict_types=1);

return [
    /**
     * This is connection database must be available in database config
     */
    'connection' => env('LARAVEL_BUDGET_ELOQUENT_CONNECTION', env('DB_CONNECTION', 'sqlite')),

    /**
     * This is table name for budget
     */
    'table' => env('LARAVEL_BUDGET_ELOQUENT_TABLE', 'budgets'),

    /**
     * Indicated must be running migration, internally used in testing
     */
    'migration' => env('LARAVEL_BUDGET_ELOQUENT_MIGRATION', false),

    /**
     * Column name mapping, you can change this value is column name is different
     */
    'columns' => [
        'id' => 'id',
        'code' => 'code',
        'description' => 'description',
        'total_amount' => 'total_amount',
        'usage_amount' => 'usage_amount',
        'legacy_usage_amount' => 'legacy_usage_amount',
        'is_over' => 'is_over',
    ],

    /**
     * Flaging untuk perhitungan `usage_amount` pada budget
     *
     * Jika `true`, maka gunakan include_legacy_amount untuk menghitung budget sudah over atau belum
     * Jika `false`, maka include_legacy_amount tidak digunakan untuk menghitung budget sudah over atau belum
     */
    'include_legacy_usage_amount' => env('LARAVEL_BUDGET_INCLUDE_LEGACY_USAGE_AMOUNT', true),

    /**
     * Column type for version column
     *
     * Support: int, string, json
     */
    'version_column_type' => 'int',

    /**
     * Column version name
     */
    'version_column_name' => 'year',

    /**
     * For json type fill using json path, ex : `version->year`
     */
    'version_json_column_path' => null,

    /**
     * Disable or enable timestamps in model
     */
    'model_uses_timestamps' => true,

    /**
     * Jika true, current budget memakai tahun sebelumnya.
     * Berguna saat anggaran tahun berjalan belum tersedia.
     */
    'back_year' => env('LARAVEL_BUDGET_BACK_YEAR', false),
];
