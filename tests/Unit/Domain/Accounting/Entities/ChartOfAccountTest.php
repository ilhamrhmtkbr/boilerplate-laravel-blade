<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Accounting\Entities;

use App\Domain\Accounting\Entities\ChartOfAccount;
use PHPUnit\Framework\TestCase;

/**
 * Unit test murni untuk ChartOfAccount Entity — TIDAK extends Laravel TestCase dan
 * TIDAK butuh DB, karena Domain Entity tidak bergantung pada framework.
 */
final class ChartOfAccountTest extends TestCase
{
    public function test_it_reconstitutes_from_array(): void
    {
        $entity = ChartOfAccount::reconstitute([
            'id'         => 1,
            'name'       => 'Sample ChartOfAccount',
            'created_at' => '2026-01-01 00:00:00',
            'updated_at' => '2026-01-01 00:00:00',
        ]);

        $this->assertSame(1, $entity->id);
        $this->assertSame('Sample ChartOfAccount', $entity->name);
    }

    public function test_it_converts_back_to_array(): void
    {
        $entity = ChartOfAccount::reconstitute(['id' => 1, 'name' => 'Sample ChartOfAccount']);

        $array = $entity->toArray();

        $this->assertSame(1, $array['id']);
        $this->assertSame('Sample ChartOfAccount', $array['name']);
    }

    // Tambahkan test untuk behavior/invariant di sini begitu Entity punya
    // business rule nyata (lihat extension point di ChartOfAccount.php).
}
