<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Contracts;

use Illuminate\Pagination\LengthAwarePaginator;

/**
 * ChartOfAccountQueryRepositoryInterface — abstraksi READ side.
 * Implementasi boleh langsung mengembalikan Eloquent Model tanpa mapping
 * ke Domain Entity, karena read model tidak perlu domain purity.
 */
interface ChartOfAccountQueryRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator;
    public function findOrFail(int $id): object;
}
