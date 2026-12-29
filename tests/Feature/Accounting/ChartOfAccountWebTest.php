<?php

declare(strict_types=1);

namespace Tests\Feature\Accounting;

use App\Infrastructure\Accounting\ChartOfAccount\Models\ChartOfAccountModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithUsers;
use Tests\TestCase;

final class ChartOfAccountWebTest extends TestCase
{
    use InteractsWithUsers, RefreshDatabase;

    private const ROUTE = 'accounting.chart-of-accounts.';

    protected function setUp(): void
    {
        parent::setUp();

        if (config('ddd-modules.modules.Accounting.ChartOfAccount') === null) {
            $this->markTestSkipped('ChartOfAccount tidak lagi dideklarasikan di MODULES.');
        }
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route(self::ROUTE.'index'))->assertRedirect(route('login'));
        $this->get(route(self::ROUTE.'show', 999))->assertRedirect(route('login'));
    }

    public function test_users_without_permission_are_forbidden(): void
    {
        $this->actingAsUser([]);

        $this->get(route(self::ROUTE.'index'))->assertForbidden();
        $this->post(route(self::ROUTE.'store'), ['name' => 'Alpha'])->assertForbidden();
    }

    public function test_it_lists_searches_and_paginates(): void
    {
        $this->actingAsUser(['accounting.chart-of-accounts.view']);
        ChartOfAccountModel::query()->create(['name' => 'Alpha']);
        ChartOfAccountModel::query()->create(['name' => 'Beta']);

        $this->get(route(self::ROUTE.'index', ['per_page' => 1, 'sort' => 'name:desc']))
            ->assertOk()
            ->assertViewHas('paginator', fn ($page): bool => $page->total() === 2
                && $page->count() === 1 && $page->items()[0]['name'] === 'Beta');

        $this->get(route(self::ROUTE.'index', ['search' => 'alp']))
            ->assertOk()
            ->assertViewHas('paginator', fn ($page): bool => $page->total() === 1);
    }

    public function test_it_filters_by_date_range(): void
    {
        $this->actingAsUser(['accounting.chart-of-accounts.view']);
        ChartOfAccountModel::query()->create(['name' => 'Alpha']);

        $this->get(route(self::ROUTE.'index', ['end_date' => now()->subDay()->format('Y-m-d')]))
            ->assertViewHas('paginator', fn ($page): bool => $page->total() === 0);
    }

    public function test_it_renders_every_page(): void
    {
        $this->actingAsUser(['*']);
        $id = ChartOfAccountModel::query()->create(['name' => 'Alpha'])->getKey();

        $this->get(route(self::ROUTE.'index'))->assertOk()->assertSee('Alpha');
        $this->get(route(self::ROUTE.'create'))->assertOk();
        $this->get(route(self::ROUTE.'show', $id))->assertOk()->assertSee('Alpha');
        $this->get(route(self::ROUTE.'edit', $id))->assertOk()->assertSee('Alpha');
    }

    public function test_it_creates_a_record(): void
    {
        $this->actingAsUser(['accounting.chart-of-accounts.create']);

        $this->post(route(self::ROUTE.'store'), ['name' => '  Gamma  '])
            ->assertRedirect(route(self::ROUTE.'index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('chart_of_accounts', ['name' => 'Gamma']);
    }

    public function test_it_validates_input(): void
    {
        $this->actingAsUser(['accounting.chart-of-accounts.create']);

        $this->post(route(self::ROUTE.'store'), ['name' => ''])->assertSessionHasErrors('name');

        $this->assertDatabaseCount('chart_of_accounts', 0);
    }

    public function test_it_updates_and_soft_deletes_a_record(): void
    {
        $this->actingAsUser([
            'accounting.chart-of-accounts.view',
            'accounting.chart-of-accounts.update',
            'accounting.chart-of-accounts.delete',
        ]);
        $id = ChartOfAccountModel::query()->create(['name' => 'Delta'])->getKey();

        $this->put(route(self::ROUTE.'update', $id), ['name' => 'Epsilon'])
            ->assertRedirect(route(self::ROUTE.'show', $id));

        $this->assertDatabaseHas('chart_of_accounts', ['id' => $id, 'name' => 'Epsilon']);

        $this->delete(route(self::ROUTE.'destroy', $id))->assertRedirect(route(self::ROUTE.'index'));

        $this->assertSoftDeleted('chart_of_accounts', ['id' => $id]);
        $this->get(route(self::ROUTE.'show', $id))->assertNotFound();
    }
}
