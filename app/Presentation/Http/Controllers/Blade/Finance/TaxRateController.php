<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Finance;

use App\Application\Finance\TaxRate\Actions\GetTaxRateListAction;
use App\Application\Finance\TaxRate\Actions\GetTaxRateByIdAction;
use App\Application\Finance\TaxRate\Actions\CreateTaxRateAction;
use App\Application\Finance\TaxRate\Actions\UpdateTaxRateAction;
use App\Application\Finance\TaxRate\Actions\DeleteTaxRateAction;
use App\Application\Finance\TaxRate\DTOs\TaxRateDTO;
use App\Infrastructure\Finance\Exports\TaxRateExport;
use App\Presentation\Http\Requests\Finance\StoreTaxRateRequest;
use App\Presentation\Http\Requests\Finance\UpdateTaxRateRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TaxRateController
{
    public function __construct(
        private readonly GetTaxRateListAction  $getListAction,
        private readonly GetTaxRateByIdAction  $getByIdAction,
        private readonly CreateTaxRateAction   $createAction,
        private readonly UpdateTaxRateAction   $updateAction,
        private readonly DeleteTaxRateAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/finance/tax_rates/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.finance.tax_rates.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/finance/tax_rates/create.blade.php */
    public function create(): View
    {
        return view('pages.finance.tax_rates.create');
    }

    /** STORE */
    public function store(StoreTaxRateRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(TaxRateDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.tax-rates.index')
                ->with('success', 'Tax Rates created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/finance/tax_rates/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.tax_rates.show', ['taxRate' => $entity]);
    }

    /** EDIT — resources/views/finance/tax_rates/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.tax_rates.edit', ['taxRate' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateTaxRateRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, TaxRateDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.tax-rates.show', $id)
                ->with('success', 'Tax Rates updated successfully.');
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
                ->route('finance.tax-rates.index')
                ->with('success', 'Tax Rates deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.finance.tax_rates-detail', [
            'entity' => $entity,
            'title'  => 'Tax Rates Report',
        ])->setPaper('a4', 'portrait')->download("tax_rates-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.finance.tax_rates-list', [
            'items' => $data->items(),
            'title' => 'Tax Rates List',
        ])->setPaper('a4', 'landscape')->download("tax_rates-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new TaxRateExport($request->only(['search'])),
            "tax_rates-export.xlsx"
        );
    }
}
