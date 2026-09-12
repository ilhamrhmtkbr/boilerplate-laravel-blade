<?php

declare(strict_types=1);

namespace App\Domain\Accounting\Repositories\Contracts;

use App\Domain\Accounting\Entities\ChartOfAccount;

/**
 * ChartOfAccountRepositoryInterface — abstraksi persistence untuk WRITE side.
 * Read/listing operations sengaja tidak ada di sini, lihat
 * ChartOfAccountQueryRepositoryInterface (Application layer).
 */
interface ChartOfAccountRepositoryInterface
{
    public function findOrFail(int $id): ChartOfAccount;
    public function create(array $data): ChartOfAccount;
    public function update(int $id, array $data): ChartOfAccount;
    public function delete(int $id): bool;
}
