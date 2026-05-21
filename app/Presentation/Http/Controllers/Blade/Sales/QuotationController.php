<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Sales;

use App\Application\Sales\Quotation\Actions\GetQuotationListAction;
use App\Application\Sales\Quotation\Actions\GetQuotationByIdAction;
use App\Application\Sales\Quotation\Actions\CreateQuotationAction;
use App\Application\Sales\Quotation\Actions\UpdateQuotationAction;
use App\Application\Sales\Quotation\Actions\DeleteQuotationAction;
use App\Application\Sales\Quotation\DTOs\QuotationDTO;
use App\Infrastructure\Sales\Exports\QuotationExport;
use App\Presentation\Http\Requests\Sales\StoreQuotationRequest;
use App\Presentation\Http\Requests\Sales\UpdateQuotationRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class QuotationController
{
    public function __construct(
        private readonly GetQuotationListAction  $getListAction,
        private readonly GetQuotationByIdAction  $getByIdAction,
        private readonly CreateQuotationAction   $createAction,
        private readonly UpdateQuotationAction   $updateAction,
        private readonly DeleteQuotationAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/sales/quotations/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.sales.quotations.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/sales/quotations/create.blade.php */
    public function create(): View
    {
        return view('pages.sales.quotations.create');
    }

    /** STORE */
    public function store(StoreQuotationRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(QuotationDTO::fromArray($request->validated()));
            return redirect()
                ->route('sales.quotations.index')
                ->with('success', 'Quotations created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/sales/quotations/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.sales.quotations.show', ['quotation' => $entity]);
    }

    /** EDIT — resources/views/sales/quotations/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.sales.quotations.edit', ['quotation' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateQuotationRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, QuotationDTO::fromArray($request->validated()));
            return redirect()
                ->route('sales.quotations.show', $id)
                ->with('success', 'Quotations updated successfully.');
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
                ->route('sales.quotations.index')
                ->with('success', 'Quotations deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.sales.quotations-detail', [
            'entity' => $entity,
            'title'  => 'Quotations Report',
        ])->setPaper('a4', 'portrait')->download("quotations-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.sales.quotations-list', [
            'items' => $data->items(),
            'title' => 'Quotations List',
        ])->setPaper('a4', 'landscape')->download("quotations-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new QuotationExport($request->only(['search'])),
            "quotations-export.xlsx"
        );
    }
}
