<?php

declare(strict_types=1);

namespace App\Application\Accounting\ChartOfAccount\Queries;

use App\Application\Accounting\ChartOfAccount\Contracts\ChartOfAccountQueryRepositoryInterface;

final class GetChartOfAccountDetailQuery
{
    public function __construct(private readonly ChartOfAccountQueryRepositoryInterface $queryRepository) {}

    public function __invoke(int $id): object
    {
        return $this->queryRepository->findOrFail($id);
    }
}
