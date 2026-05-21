<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Sales;

use App\Application\Sales\SalesOrder\Actions\GetSalesOrderListAction;
use App\Application\Sales\SalesOrder\Actions\GetSalesOrderByIdAction;
use App\Application\Sales\SalesOrder\Actions\CreateSalesOrderAction;
use App\Application\Sales\SalesOrder\Actions\UpdateSalesOrderAction;
use App\Application\Sales\SalesOrder\Actions\DeleteSalesOrderAction;
use App\Application\Sales\SalesOrder\DTOs\SalesOrderDTO;
use App\Infrastructure\Sales\Exports\SalesOrderExport;
use App\Presentation\Http\Requests\Sales\StoreSalesOrderRequest;
use App\Presentation\Http\Requests\Sales\UpdateSalesOrderRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SalesOrderController
{
    public function __construct(
        private readonly GetSalesOrderListAction  $getListAction,
        private readonly GetSalesOrderByIdAction  $getByIdAction,
        private readonly CreateSalesOrderAction   $createAction,
        private readonly UpdateSalesOrderAction   $updateAction,
        private readonly DeleteSalesOrderAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/sales/sales_orders/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.sales.sales_orders.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/sales/sales_orders/create.blade.php */
    public function create(): View
    {
        return view('pages.sales.sales_orders.create');
    }

    /** STORE */
    public function store(StoreSalesOrderRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(SalesOrderDTO::fromArray($request->validated()));
            return redirect()
                ->route('sales.sales-orders.index')
                ->with('success', 'Sales Orders created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/sales/sales_orders/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.sales.sales_orders.show', ['salesOrder' => $entity]);
    }

    /** EDIT — resources/views/sales/sales_orders/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.sales.sales_orders.edit', ['salesOrder' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateSalesOrderRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, SalesOrderDTO::fromArray($request->validated()));
            return redirect()
                ->route('sales.sales-orders.show', $id)
                ->with('success', 'Sales Orders updated successfully.');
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
                ->route('sales.sales-orders.index')
                ->with('success', 'Sales Orders deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.sales.sales_orders-detail', [
            'entity' => $entity,
            'title'  => 'Sales Orders Report',
        ])->setPaper('a4', 'portrait')->download("sales_orders-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.sales.sales_orders-list', [
            'items' => $data->items(),
            'title' => 'Sales Orders List',
        ])->setPaper('a4', 'landscape')->download("sales_orders-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new SalesOrderExport($request->only(['search'])),
            "sales_orders-export.xlsx"
        );
    }
}
