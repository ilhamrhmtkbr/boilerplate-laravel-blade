<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Commands;

use App\Application\Accounting\ChartOfAccount\DTOs\ChartOfAccountDTO;
use App\Domain\Accounting\Entities\ChartOfAccount;
use App\Domain\Accounting\Repositories\Contracts\ChartOfAccountRepositoryInterface;

final class UpdateChartOfAccountCommand
{
    public function __construct(private readonly ChartOfAccountRepositoryInterface $repository) {}

    public function __invoke(int $id, ChartOfAccountDTO $dto): ChartOfAccount
    {
        // findOrFail dipanggil eksplisit di sini (extension point): begitu
        // ada business rule terkait update, Entity yang sudah di-load bisa
        // langsung dipakai sebelum di-persist.
        $this->repository->findOrFail($id);

        return $this->repository->update($id, $dto->toArray());
    }
}
