<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Procurement;

use App\Application\Procurement\PurchaseOrder\Actions\GetPurchaseOrderListAction;
use App\Application\Procurement\PurchaseOrder\Actions\GetPurchaseOrderByIdAction;
use App\Application\Procurement\PurchaseOrder\Actions\CreatePurchaseOrderAction;
use App\Application\Procurement\PurchaseOrder\Actions\UpdatePurchaseOrderAction;
use App\Application\Procurement\PurchaseOrder\Actions\DeletePurchaseOrderAction;
use App\Application\Procurement\PurchaseOrder\DTOs\PurchaseOrderDTO;
use App\Infrastructure\Procurement\Exports\PurchaseOrderExport;
use App\Presentation\Http\Requests\Procurement\StorePurchaseOrderRequest;
use App\Presentation\Http\Requests\Procurement\UpdatePurchaseOrderRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PurchaseOrderController
{
    public function __construct(
        private readonly GetPurchaseOrderListAction  $getListAction,
        private readonly GetPurchaseOrderByIdAction  $getByIdAction,
        private readonly CreatePurchaseOrderAction   $createAction,
        private readonly UpdatePurchaseOrderAction   $updateAction,
        private readonly DeletePurchaseOrderAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/procurement/purchase_orders/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.procurement.purchase_orders.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/procurement/purchase_orders/create.blade.php */
    public function create(): View
    {
        return view('pages.procurement.purchase_orders.create');
    }

    /** STORE */
    public function store(StorePurchaseOrderRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(PurchaseOrderDTO::fromArray($request->validated()));
            return redirect()
                ->route('procurement.purchase-orders.index')
                ->with('success', 'Purchase Orders created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/procurement/purchase_orders/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.procurement.purchase_orders.show', ['purchaseOrder' => $entity]);
    }

    /** EDIT — resources/views/procurement/purchase_orders/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.procurement.purchase_orders.edit', ['purchaseOrder' => $entity]);
    }

    /** UPDATE */
    public function update(UpdatePurchaseOrderRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, PurchaseOrderDTO::fromArray($request->validated()));
            return redirect()
                ->route('procurement.purchase-orders.show', $id)
                ->with('success', 'Purchase Orders updated successfully.');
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
                ->route('procurement.purchase-orders.index')
                ->with('success', 'Purchase Orders deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.procurement.purchase_orders-detail', [
            'entity' => $entity,
            'title'  => 'Purchase Orders Report',
        ])->setPaper('a4', 'portrait')->download("purchase_orders-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.procurement.purchase_orders-list', [
            'items' => $data->items(),
            'title' => 'Purchase Orders List',
        ])->setPaper('a4', 'landscape')->download("purchase_orders-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new PurchaseOrderExport($request->only(['search'])),
            "purchase_orders-export.xlsx"
        );
    }
}
