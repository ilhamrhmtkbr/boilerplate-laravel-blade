<?php

declare(strict_types=1);

namespace App\Domain\Accounting\Entities;

/**
 * ChartOfAccount — Domain Entity.
 *
 * Skeleton entity: hanya berisi identity & state dasar, TANPA Eloquent/Laravel.
 * Business behavior (mis. activate(), deactivate(), assertCanBeDeleted())
 * ditambahkan di sini ketika business rule sudah benar-benar didefinisikan.
 * Jangan mengarang behavior sebelum rule tersebut nyata ada.
 */
class ChartOfAccount
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $name,
        public readonly ?\DateTimeImmutable $createdAt = null,
        public readonly ?\DateTimeImmutable $updatedAt = null,
    ) {}

    public static function reconstitute(array $data): self
    {
        return new self(
            id:        $data['id'],
            name:      $data['name'] ?? '',
            createdAt: isset($data['created_at']) ? new \DateTimeImmutable($data['created_at']) : null,
            updatedAt: isset($data['updated_at']) ? new \DateTimeImmutable($data['updated_at']) : null,
        );
    }

    public function toArray(): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'created_at' => $this->createdAt?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt?->format('Y-m-d H:i:s'),
        ];
    }

    // ── Extension point (jangan diaktifkan sebelum rule bisnis nyata ada) ──
    //
    // public function assertCanBeDeleted(): void
    // {
    //     if ($this->hasRelatedRecords) {
    //         throw new \DomainException('ChartOfAccount cannot be deleted.');
    //     }
    // }
}
