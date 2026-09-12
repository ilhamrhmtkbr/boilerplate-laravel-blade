<?php

declare(strict_types=1);

namespace App\Infrastructure\Accounting\Persistence\Eloquent;

use App\Domain\Accounting\Entities\ChartOfAccount as ChartOfAccountEntity;
use App\Domain\Accounting\Repositories\Contracts\ChartOfAccountRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;

final class ChartOfAccountRepository implements ChartOfAccountRepositoryInterface
{
    public function __construct(
        private readonly ChartOfAccount $model,
    ) {}

    public function findOrFail(int $id): ChartOfAccountEntity
    {
        try {
            $record = $this->model->newQuery()->findOrFail($id);
        } catch (ModelNotFoundException $e) {
            throw new \DomainException("ChartOfAccount with ID {$id} not found.", 404, $e);
        }

        return $this->toEntity($record);
    }

    public function create(array $data): ChartOfAccountEntity
    {
        $record = $this->model->newQuery()->create($data);

        return $this->toEntity($record);
    }

    public function update(int $id, array $data): ChartOfAccountEntity
    {
        $record = $this->model->newQuery()->findOrFail($id);
        $record->update($data);

        return $this->toEntity($record->fresh());
    }

    public function delete(int $id): bool
    {
        return (bool) $this->model->newQuery()->findOrFail($id)->delete();
    }

    private function toEntity(ChartOfAccount $model): ChartOfAccountEntity
    {
        return ChartOfAccountEntity::reconstitute($model->toArray());
    }
}
