<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Accounting;

use App\Application\Accounting\ChartOfAccount\Actions\CreateChartOfAccountAction;
use App\Application\Accounting\ChartOfAccount\Actions\DeleteChartOfAccountAction;
use App\Application\Accounting\ChartOfAccount\Actions\GetChartOfAccountAction;
use App\Application\Accounting\ChartOfAccount\Actions\ListChartOfAccountAction;
use App\Application\Accounting\ChartOfAccount\Actions\UpdateChartOfAccountAction;
use App\Application\Accounting\ChartOfAccount\DTOs\ChartOfAccountData;
use App\Infrastructure\Accounting\ChartOfAccount\Models\ChartOfAccountModel;
use App\Presentation\Http\Requests\Accounting\ChartOfAccount\StoreChartOfAccountRequest;
use App\Presentation\Http\Requests\Accounting\ChartOfAccount\UpdateChartOfAccountRequest;
use App\Presentation\Http\Requests\Shared\ListRequest;
use App\Presentation\Http\Resources\Accounting\ChartOfAccountResource;
use App\Presentation\Http\Support\ViewPaginator;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Tipis: validasi ada di Form Request, otorisasi di route (Policy), logika di Action. */
final class ChartOfAccountController
{
    public function index(ListRequest $request, ListChartOfAccountAction $action): View
    {
        $result = $action->handle($request->criteria());

        return view('pages.accounting.chart_of_accounts.index', [
            'paginator' => ViewPaginator::make($result, ChartOfAccountResource::class, $request),
        ]);
    }

    public function create(): View
    {
        return view('pages.accounting.chart_of_accounts.create');
    }

    public function store(StoreChartOfAccountRequest $request, CreateChartOfAccountAction $action): RedirectResponse
    {
        $action->handle(ChartOfAccountData::fromArray($request->validated()));

        return redirect()->route('accounting.chart-of-accounts.index')->with('success', __(':name created.', ['name' => 'Chart Of Account']));
    }

    public function show(ChartOfAccountModel $record, GetChartOfAccountAction $action): View
    {
        return $this->page('show', (int) $record->getKey(), $action);
    }

    public function edit(ChartOfAccountModel $record, GetChartOfAccountAction $action): View
    {
        return $this->page('edit', (int) $record->getKey(), $action);
    }

    public function update(ChartOfAccountModel $record, UpdateChartOfAccountRequest $request, UpdateChartOfAccountAction $action): RedirectResponse
    {
        $action->handle((int) $record->getKey(), ChartOfAccountData::fromArray($request->validated()));

        return redirect()->route('accounting.chart-of-accounts.show', $record->getKey())->with('success', __(':name updated.', ['name' => 'Chart Of Account']));
    }

    public function destroy(ChartOfAccountModel $record, DeleteChartOfAccountAction $action): RedirectResponse
    {
        $action->handle((int) $record->getKey());

        return redirect()->route('accounting.chart-of-accounts.index')->with('success', __(':name deleted.', ['name' => 'Chart Of Account']));
    }

    private function page(string $page, int $id, GetChartOfAccountAction $action): View
    {
        $entity = $action->handle($id);

        return view('pages.accounting.chart_of_accounts.'.$page, [
            'record' => (new ChartOfAccountResource($entity))->resolve(request()),
        ]);
    }
}
