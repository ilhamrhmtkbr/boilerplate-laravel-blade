<?php

declare(strict_types=1);

namespace Tests\Unit\Application\Accounting\ChartOfAccount;

use App\Application\Accounting\ChartOfAccount\Commands\CreateChartOfAccountCommand;
use App\Application\Accounting\ChartOfAccount\Commands\DeleteChartOfAccountCommand;
use App\Application\Accounting\ChartOfAccount\Commands\UpdateChartOfAccountCommand;
use App\Application\Accounting\ChartOfAccount\DTOs\ChartOfAccountDTO;
use App\Domain\Accounting\Entities\ChartOfAccount;
use App\Domain\Accounting\Repositories\Contracts\ChartOfAccountRepositoryInterface;
use Mockery;
use PHPUnit\Framework\TestCase;

final class ChartOfAccountCommandsTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_create_command_persists_via_repository(): void
    {
        $entity = new ChartOfAccount(id: 1, name: 'Sample ChartOfAccount');

        $repository = Mockery::mock(ChartOfAccountRepositoryInterface::class);
        $repository->shouldReceive('create')
            ->once()
            ->with(['name' => 'Sample ChartOfAccount'])
            ->andReturn($entity);

        $command = new CreateChartOfAccountCommand($repository);
        $result  = $command(ChartOfAccountDTO::fromArray(['name' => 'Sample ChartOfAccount']));

        $this->assertSame($entity, $result);
    }

    public function test_update_command_checks_existence_before_updating(): void
    {
        $existing = new ChartOfAccount(id: 1, name: 'Old Name');
        $updated  = new ChartOfAccount(id: 1, name: 'New Name');

        $repository = Mockery::mock(ChartOfAccountRepositoryInterface::class);
        $repository->shouldReceive('findOrFail')->once()->with(1)->andReturn($existing);
        $repository->shouldReceive('update')->once()->with(1, ['name' => 'New Name'])->andReturn($updated);

        $command = new UpdateChartOfAccountCommand($repository);
        $result  = $command(1, ChartOfAccountDTO::fromArray(['name' => 'New Name']));

        $this->assertSame($updated, $result);
    }

    public function test_delete_command_checks_existence_before_deleting(): void
    {
        $existing = new ChartOfAccount(id: 1, name: 'Sample ChartOfAccount');

        $repository = Mockery::mock(ChartOfAccountRepositoryInterface::class);
        $repository->shouldReceive('findOrFail')->once()->with(1)->andReturn($existing);
        $repository->shouldReceive('delete')->once()->with(1)->andReturn(true);

        $command = new DeleteChartOfAccountCommand($repository);

        $this->assertTrue($command(1));
    }
}
