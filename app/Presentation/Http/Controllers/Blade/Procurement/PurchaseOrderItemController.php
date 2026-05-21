<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Procurement;

use App\Application\Procurement\PurchaseOrderItem\Actions\GetPurchaseOrderItemListAction;
use App\Application\Procurement\PurchaseOrderItem\Actions\GetPurchaseOrderItemByIdAction;
use App\Application\Procurement\PurchaseOrderItem\Actions\CreatePurchaseOrderItemAction;
use App\Application\Procurement\PurchaseOrderItem\Actions\UpdatePurchaseOrderItemAction;
use App\Application\Procurement\PurchaseOrderItem\Actions\DeletePurchaseOrderItemAction;
use App\Application\Procurement\PurchaseOrderItem\DTOs\PurchaseOrderItemDTO;
use App\Infrastructure\Procurement\Exports\PurchaseOrderItemExport;
use App\Presentation\Http\Requests\Procurement\StorePurchaseOrderItemRequest;
use App\Presentation\Http\Requests\Procurement\UpdatePurchaseOrderItemRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PurchaseOrderItemController
{
    public function __construct(
        private readonly GetPurchaseOrderItemListAction  $getListAction,
        private readonly GetPurchaseOrderItemByIdAction  $getByIdAction,
        private readonly CreatePurchaseOrderItemAction   $createAction,
        private readonly UpdatePurchaseOrderItemAction   $updateAction,
        private readonly DeletePurchaseOrderItemAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/procurement/purchase_order_items/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.procurement.purchase_order_items.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/procurement/purchase_order_items/create.blade.php */
    public function create(): View
    {
        return view('pages.procurement.purchase_order_items.create');
    }

    /** STORE */
    public function store(StorePurchaseOrderItemRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(PurchaseOrderItemDTO::fromArray($request->validated()));
            return redirect()
                ->route('procurement.purchase-order-items.index')
                ->with('success', 'Purchase Order Items created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/procurement/purchase_order_items/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.procurement.purchase_order_items.show', ['purchaseOrderItem' => $entity]);
    }

    /** EDIT — resources/views/procurement/purchase_order_items/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.procurement.purchase_order_items.edit', ['purchaseOrderItem' => $entity]);
    }

    /** UPDATE */
    public function update(UpdatePurchaseOrderItemRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, PurchaseOrderItemDTO::fromArray($request->validated()));
            return redirect()
                ->route('procurement.purchase-order-items.show', $id)
                ->with('success', 'Purchase Order Items updated successfully.');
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
                ->route('procurement.purchase-order-items.index')
                ->with('success', 'Purchase Order Items deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.procurement.purchase_order_items-detail', [
            'entity' => $entity,
            'title'  => 'Purchase Order Items Report',
        ])->setPaper('a4', 'portrait')->download("purchase_order_items-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.procurement.purchase_order_items-list', [
            'items' => $data->items(),
            'title' => 'Purchase Order Items List',
        ])->setPaper('a4', 'landscape')->download("purchase_order_items-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new PurchaseOrderItemExport($request->only(['search'])),
            "purchase_order_items-export.xlsx"
        );
    }
}
