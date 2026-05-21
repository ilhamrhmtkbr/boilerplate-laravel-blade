<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Sales;

use App\Application\Sales\SalesReturn\Actions\GetSalesReturnListAction;
use App\Application\Sales\SalesReturn\Actions\GetSalesReturnByIdAction;
use App\Application\Sales\SalesReturn\Actions\CreateSalesReturnAction;
use App\Application\Sales\SalesReturn\Actions\UpdateSalesReturnAction;
use App\Application\Sales\SalesReturn\Actions\DeleteSalesReturnAction;
use App\Application\Sales\SalesReturn\DTOs\SalesReturnDTO;
use App\Infrastructure\Sales\Exports\SalesReturnExport;
use App\Presentation\Http\Requests\Sales\StoreSalesReturnRequest;
use App\Presentation\Http\Requests\Sales\UpdateSalesReturnRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SalesReturnController
{
    public function __construct(
        private readonly GetSalesReturnListAction  $getListAction,
        private readonly GetSalesReturnByIdAction  $getByIdAction,
        private readonly CreateSalesReturnAction   $createAction,
        private readonly UpdateSalesReturnAction   $updateAction,
        private readonly DeleteSalesReturnAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/sales/sales_returns/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.sales.sales_returns.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/sales/sales_returns/create.blade.php */
    public function create(): View
    {
        return view('pages.sales.sales_returns.create');
    }

    /** STORE */
    public function store(StoreSalesReturnRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(SalesReturnDTO::fromArray($request->validated()));
            return redirect()
                ->route('sales.sales-returns.index')
                ->with('success', 'Sales Returns created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/sales/sales_returns/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.sales.sales_returns.show', ['salesReturn' => $entity]);
    }

    /** EDIT — resources/views/sales/sales_returns/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.sales.sales_returns.edit', ['salesReturn' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateSalesReturnRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, SalesReturnDTO::fromArray($request->validated()));
            return redirect()
                ->route('sales.sales-returns.show', $id)
                ->with('success', 'Sales Returns updated successfully.');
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
                ->route('sales.sales-returns.index')
                ->with('success', 'Sales Returns deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.sales.sales_returns-detail', [
            'entity' => $entity,
            'title'  => 'Sales Returns Report',
        ])->setPaper('a4', 'portrait')->download("sales_returns-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.sales.sales_returns-list', [
            'items' => $data->items(),
            'title' => 'Sales Returns List',
        ])->setPaper('a4', 'landscape')->download("sales_returns-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new SalesReturnExport($request->only(['search'])),
            "sales_returns-export.xlsx"
        );
    }
}
