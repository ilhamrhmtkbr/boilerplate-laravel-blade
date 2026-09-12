<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Commands;

use App\Domain\Accounting\Repositories\Contracts\ChartOfAccountRepositoryInterface;

final class DeleteChartOfAccountCommand
{
    public function __construct(private readonly ChartOfAccountRepositoryInterface $repository) {}

    public function __invoke(int $id): bool
    {
        $entity = $this->repository->findOrFail($id);

        // Extension point untuk invariant, contoh (jangan diaktifkan sebelum
        // rule-nya benar-benar didefinisikan):
        // $entity->assertCanBeDeleted();

        return $this->repository->delete($id);
    }
}
