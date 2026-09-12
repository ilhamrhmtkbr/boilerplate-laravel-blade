<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Accounting;

use App\Application\Accounting\ChartOfAccount\Commands\CreateChartOfAccountCommand;
use App\Application\Accounting\ChartOfAccount\Commands\DeleteChartOfAccountCommand;
use App\Application\Accounting\ChartOfAccount\Commands\UpdateChartOfAccountCommand;
use App\Application\Accounting\ChartOfAccount\DTOs\ChartOfAccountDTO;
use App\Application\Accounting\ChartOfAccount\Queries\GetChartOfAccountDetailQuery;
use App\Application\Accounting\ChartOfAccount\Queries\GetChartOfAccountListQuery;
use App\Infrastructure\Accounting\Exports\ChartOfAccountExport;
use App\Presentation\Http\Requests\Accounting\StoreChartOfAccountRequest;
use App\Presentation\Http\Requests\Accounting\UpdateChartOfAccountRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ChartOfAccountController
{
    public function __construct(
        private readonly GetChartOfAccountListQuery   $listQuery,
        private readonly GetChartOfAccountDetailQuery $detailQuery,
        private readonly CreateChartOfAccountCommand  $createCommand,
        private readonly UpdateChartOfAccountCommand  $updateCommand,
        private readonly DeleteChartOfAccountCommand  $deleteCommand,
    ) {}

    /** INDEX — resources/views/accounting/chart_of_accounts/index.blade.php */
    public function index(Request $request): View
    {
        $filters   = $request->only(['search', 'sort', 'order', 'page']);
        $perPage   = (int) $request->get('per_page', 15);
        $paginator = ($this->listQuery)($filters, $perPage);

        return view('pages.accounting.chart_of_accounts.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/accounting/chart_of_accounts/create.blade.php */
    public function create(): View
    {
        return view('pages.accounting.chart_of_accounts.create');
    }

    /** STORE */
    public function store(StoreChartOfAccountRequest $request): RedirectResponse
    {
        try {
            ($this->createCommand)(ChartOfAccountDTO::fromArray($request->validated()));
            return redirect()
                ->route('accounting.chart-of-accounts.index')
                ->with('success', 'Chart Of Accounts created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/accounting/chart_of_accounts/show.blade.php */
    public function show(int $id): View
    {
        return view('pages.accounting.chart_of_accounts.show', ['chartOfAccount' => ($this->detailQuery)($id)]);
    }

    /** EDIT — resources/views/accounting/chart_of_accounts/edit.blade.php */
    public function edit(int $id): View
    {
        return view('pages.accounting.chart_of_accounts.edit', ['chartOfAccount' => ($this->detailQuery)($id)]);
    }

    /** UPDATE */
    public function update(UpdateChartOfAccountRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateCommand)($id, ChartOfAccountDTO::fromArray($request->validated()));
            return redirect()
                ->route('accounting.chart-of-accounts.show', $id)
                ->with('success', 'Chart Of Accounts updated successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** DESTROY */
    public function destroy(int $id): RedirectResponse
    {
        try {
            ($this->deleteCommand)($id);
            return redirect()
                ->route('accounting.chart-of-accounts.index')
                ->with('success', 'Chart Of Accounts deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->detailQuery)($id);
        return Pdf::loadView('pdf.accounting.chart_of_accounts-detail', [
            'entity' => $entity,
            'title'  => 'Chart Of Accounts Report',
        ])->setPaper('a4', 'portrait')->download("chart_of_accounts-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->listQuery)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.accounting.chart_of_accounts-list', [
            'items' => $data->items(),
            'title' => 'Chart Of Accounts List',
        ])->setPaper('a4', 'landscape')->download("chart_of_accounts-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new ChartOfAccountExport($request->only(['search'])),
            "chart_of_accounts-export.xlsx"
        );
    }
}
