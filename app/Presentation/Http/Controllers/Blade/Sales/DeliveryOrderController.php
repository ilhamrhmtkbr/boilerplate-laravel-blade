<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Sales;

use App\Application\Sales\DeliveryOrder\Actions\GetDeliveryOrderListAction;
use App\Application\Sales\DeliveryOrder\Actions\GetDeliveryOrderByIdAction;
use App\Application\Sales\DeliveryOrder\Actions\CreateDeliveryOrderAction;
use App\Application\Sales\DeliveryOrder\Actions\UpdateDeliveryOrderAction;
use App\Application\Sales\DeliveryOrder\Actions\DeleteDeliveryOrderAction;
use App\Application\Sales\DeliveryOrder\DTOs\DeliveryOrderDTO;
use App\Infrastructure\Sales\Exports\DeliveryOrderExport;
use App\Presentation\Http\Requests\Sales\StoreDeliveryOrderRequest;
use App\Presentation\Http\Requests\Sales\UpdateDeliveryOrderRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DeliveryOrderController
{
    public function __construct(
        private readonly GetDeliveryOrderListAction  $getListAction,
        private readonly GetDeliveryOrderByIdAction  $getByIdAction,
        private readonly CreateDeliveryOrderAction   $createAction,
        private readonly UpdateDeliveryOrderAction   $updateAction,
        private readonly DeleteDeliveryOrderAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/sales/delivery_orders/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.sales.delivery_orders.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/sales/delivery_orders/create.blade.php */
    public function create(): View
    {
        return view('pages.sales.delivery_orders.create');
    }

    /** STORE */
    public function store(StoreDeliveryOrderRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(DeliveryOrderDTO::fromArray($request->validated()));
            return redirect()
                ->route('sales.delivery-orders.index')
                ->with('success', 'Delivery Orders created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/sales/delivery_orders/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.sales.delivery_orders.show', ['deliveryOrder' => $entity]);
    }

    /** EDIT — resources/views/sales/delivery_orders/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.sales.delivery_orders.edit', ['deliveryOrder' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateDeliveryOrderRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, DeliveryOrderDTO::fromArray($request->validated()));
            return redirect()
                ->route('sales.delivery-orders.show', $id)
                ->with('success', 'Delivery Orders updated successfully.');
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
                ->route('sales.delivery-orders.index')
                ->with('success', 'Delivery Orders deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.sales.delivery_orders-detail', [
            'entity' => $entity,
            'title'  => 'Delivery Orders Report',
        ])->setPaper('a4', 'portrait')->download("delivery_orders-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.sales.delivery_orders-list', [
            'items' => $data->items(),
            'title' => 'Delivery Orders List',
        ])->setPaper('a4', 'landscape')->download("delivery_orders-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new DeliveryOrderExport($request->only(['search'])),
            "delivery_orders-export.xlsx"
        );
    }
}
