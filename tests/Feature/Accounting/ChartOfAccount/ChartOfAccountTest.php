<?php

declare(strict_types=1);

namespace Tests\Feature\Accounting\ChartOfAccount;

use App\Infrastructure\Accounting\Persistence\Eloquent\ChartOfAccount as ChartOfAccountModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class ChartOfAccountTest extends TestCase
{
    use RefreshDatabase;

    private function authenticated(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        return $user;
    }

    public function test_it_lists_chart_of_accounts(): void
    {
        $this->authenticated();
        ChartOfAccountModel::factory()->count(3)->create();

        $this->get(route('accounting.chart-of-accounts.index'))->assertOk();
    }

    public function test_it_creates_a_chartOfAccount(): void
    {
        $this->authenticated();

        $response = $this->post(route('accounting.chart-of-accounts.store'), ['name' => 'Sample ChartOfAccount']);

        $response->assertRedirect(route('accounting.chart-of-accounts.index'));
        $this->assertDatabaseHas('chart_of_accounts', ['name' => 'Sample ChartOfAccount']);
    }

    public function test_it_shows_a_chartOfAccount(): void
    {
        $this->authenticated();
        $record = ChartOfAccountModel::factory()->create();

        $this->get(route('accounting.chart-of-accounts.show', $record->id))->assertOk();
    }

    public function test_it_updates_a_chartOfAccount(): void
    {
        $this->authenticated();
        $record = ChartOfAccountModel::factory()->create(['name' => 'Old Name']);

        $response = $this->put(route('accounting.chart-of-accounts.update', $record->id), ['name' => 'New Name']);

        $response->assertRedirect(route('accounting.chart-of-accounts.show', $record->id));
        $this->assertDatabaseHas('chart_of_accounts', ['id' => $record->id, 'name' => 'New Name']);
    }

    public function test_it_deletes_a_chartOfAccount(): void
    {
        $this->authenticated();
        $record = ChartOfAccountModel::factory()->create();

        $response = $this->delete(route('accounting.chart-of-accounts.destroy', $record->id));

        $response->assertRedirect(route('accounting.chart-of-accounts.index'));
        $this->assertSoftDeleted('chart_of_accounts', ['id' => $record->id]);
    }

    public function test_it_returns_validation_error_when_name_is_missing(): void
    {
        $this->authenticated();

        $response = $this->post(route('accounting.chart-of-accounts.store'), ['name' => '']);

        $response->assertSessionHasErrors('name');
    }
}
