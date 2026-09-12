<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Commands;

use App\Application\Accounting\ChartOfAccount\DTOs\ChartOfAccountDTO;
use App\Domain\Accounting\Entities\ChartOfAccount;
use App\Domain\Accounting\Repositories\Contracts\ChartOfAccountRepositoryInterface;

final class CreateChartOfAccountCommand
{
    public function __construct(private readonly ChartOfAccountRepositoryInterface $repository) {}

    public function __invoke(ChartOfAccountDTO $dto): ChartOfAccount
    {
        return $this->repository->create($dto->toArray());
    }
}
