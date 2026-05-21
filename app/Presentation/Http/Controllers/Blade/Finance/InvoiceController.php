<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Finance;

use App\Application\Finance\Invoice\Actions\GetInvoiceListAction;
use App\Application\Finance\Invoice\Actions\GetInvoiceByIdAction;
use App\Application\Finance\Invoice\Actions\CreateInvoiceAction;
use App\Application\Finance\Invoice\Actions\UpdateInvoiceAction;
use App\Application\Finance\Invoice\Actions\DeleteInvoiceAction;
use App\Application\Finance\Invoice\DTOs\InvoiceDTO;
use App\Infrastructure\Finance\Exports\InvoiceExport;
use App\Presentation\Http\Requests\Finance\StoreInvoiceRequest;
use App\Presentation\Http\Requests\Finance\UpdateInvoiceRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class InvoiceController
{
    public function __construct(
        private readonly GetInvoiceListAction  $getListAction,
        private readonly GetInvoiceByIdAction  $getByIdAction,
        private readonly CreateInvoiceAction   $createAction,
        private readonly UpdateInvoiceAction   $updateAction,
        private readonly DeleteInvoiceAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/finance/invoices/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.finance.invoices.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/finance/invoices/create.blade.php */
    public function create(): View
    {
        return view('pages.finance.invoices.create');
    }

    /** STORE */
    public function store(StoreInvoiceRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(InvoiceDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.invoices.index')
                ->with('success', 'Invoices created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/finance/invoices/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.invoices.show', ['invoice' => $entity]);
    }

    /** EDIT — resources/views/finance/invoices/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.invoices.edit', ['invoice' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateInvoiceRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, InvoiceDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.invoices.show', $id)
                ->with('success', 'Invoices updated successfully.');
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
                ->route('finance.invoices.index')
                ->with('success', 'Invoices deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.finance.invoices-detail', [
            'entity' => $entity,
            'title'  => 'Invoices Report',
        ])->setPaper('a4', 'portrait')->download("invoices-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.finance.invoices-list', [
            'items' => $data->items(),
            'title' => 'Invoices List',
        ])->setPaper('a4', 'landscape')->download("invoices-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new InvoiceExport($request->only(['search'])),
            "invoices-export.xlsx"
        );
    }
}
