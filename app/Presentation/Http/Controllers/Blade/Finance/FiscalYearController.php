<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Finance;

use App\Application\Finance\FiscalYear\Actions\GetFiscalYearListAction;
use App\Application\Finance\FiscalYear\Actions\GetFiscalYearByIdAction;
use App\Application\Finance\FiscalYear\Actions\CreateFiscalYearAction;
use App\Application\Finance\FiscalYear\Actions\UpdateFiscalYearAction;
use App\Application\Finance\FiscalYear\Actions\DeleteFiscalYearAction;
use App\Application\Finance\FiscalYear\DTOs\FiscalYearDTO;
use App\Infrastructure\Finance\Exports\FiscalYearExport;
use App\Presentation\Http\Requests\Finance\StoreFiscalYearRequest;
use App\Presentation\Http\Requests\Finance\UpdateFiscalYearRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class FiscalYearController
{
    public function __construct(
        private readonly GetFiscalYearListAction  $getListAction,
        private readonly GetFiscalYearByIdAction  $getByIdAction,
        private readonly CreateFiscalYearAction   $createAction,
        private readonly UpdateFiscalYearAction   $updateAction,
        private readonly DeleteFiscalYearAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/finance/fiscal_years/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.finance.fiscal_years.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/finance/fiscal_years/create.blade.php */
    public function create(): View
    {
        return view('pages.finance.fiscal_years.create');
    }

    /** STORE */
    public function store(StoreFiscalYearRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(FiscalYearDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.fiscal-years.index')
                ->with('success', 'Fiscal Years created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/finance/fiscal_years/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.fiscal_years.show', ['fiscalYear' => $entity]);
    }

    /** EDIT — resources/views/finance/fiscal_years/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.fiscal_years.edit', ['fiscalYear' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateFiscalYearRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, FiscalYearDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.fiscal-years.show', $id)
                ->with('success', 'Fiscal Years updated successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** DESTROY */
    public function destroy(int $id): RedirectResponse
    {
        try {
            ($this->deleteAction)($id);
            return redirect()
                ->route('finance.fiscal-years.index')
                ->with('success', 'Fiscal Years deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.finance.fiscal_years-detail', [
            'entity' => $entity,
            'title'  => 'Fiscal Years Report',
        ])->setPaper('a4', 'portrait')->download("fiscal_years-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.finance.fiscal_years-list', [
            'items' => $data->items(),
            'title' => 'Fiscal Years List',
        ])->setPaper('a4', 'landscape')->download("fiscal_years-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new FiscalYearExport($request->only(['search'])),
            "fiscal_years-export.xlsx"
        );
    }
}
