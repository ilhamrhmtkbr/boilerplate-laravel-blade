<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Sales;

use App\Application\Sales\SalesOrderItem\Actions\GetSalesOrderItemListAction;
use App\Application\Sales\SalesOrderItem\Actions\GetSalesOrderItemByIdAction;
use App\Application\Sales\SalesOrderItem\Actions\CreateSalesOrderItemAction;
use App\Application\Sales\SalesOrderItem\Actions\UpdateSalesOrderItemAction;
use App\Application\Sales\SalesOrderItem\Actions\DeleteSalesOrderItemAction;
use App\Application\Sales\SalesOrderItem\DTOs\SalesOrderItemDTO;
use App\Infrastructure\Sales\Exports\SalesOrderItemExport;
use App\Presentation\Http\Requests\Sales\StoreSalesOrderItemRequest;
use App\Presentation\Http\Requests\Sales\UpdateSalesOrderItemRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SalesOrderItemController
{
    public function __construct(
        private readonly GetSalesOrderItemListAction  $getListAction,
        private readonly GetSalesOrderItemByIdAction  $getByIdAction,
        private readonly CreateSalesOrderItemAction   $createAction,
        private readonly UpdateSalesOrderItemAction   $updateAction,
        private readonly DeleteSalesOrderItemAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/sales/sales_order_items/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.sales.sales_order_items.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/sales/sales_order_items/create.blade.php */
    public function create(): View
    {
        return view('pages.sales.sales_order_items.create');
    }

    /** STORE */
    public function store(StoreSalesOrderItemRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(SalesOrderItemDTO::fromArray($request->validated()));
            return redirect()
                ->route('sales.sales-order-items.index')
                ->with('success', 'Sales Order Items created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/sales/sales_order_items/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.sales.sales_order_items.show', ['salesOrderItem' => $entity]);
    }

    /** EDIT — resources/views/sales/sales_order_items/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.sales.sales_order_items.edit', ['salesOrderItem' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateSalesOrderItemRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, SalesOrderItemDTO::fromArray($request->validated()));
            return redirect()
                ->route('sales.sales-order-items.show', $id)
                ->with('success', 'Sales Order Items updated successfully.');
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
                ->route('sales.sales-order-items.index')
                ->with('success', 'Sales Order Items deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.sales.sales_order_items-detail', [
            'entity' => $entity,
            'title'  => 'Sales Order Items Report',
        ])->setPaper('a4', 'portrait')->download("sales_order_items-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.sales.sales_order_items-list', [
            'items' => $data->items(),
            'title' => 'Sales Order Items List',
        ])->setPaper('a4', 'landscape')->download("sales_order_items-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new SalesOrderItemExport($request->only(['search'])),
            "sales_order_items-export.xlsx"
        );
    }
}
