<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Inventory;

use App\Application\Inventory\Warehouse\Actions\GetWarehouseListAction;
use App\Application\Inventory\Warehouse\Actions\GetWarehouseByIdAction;
use App\Application\Inventory\Warehouse\Actions\CreateWarehouseAction;
use App\Application\Inventory\Warehouse\Actions\UpdateWarehouseAction;
use App\Application\Inventory\Warehouse\Actions\DeleteWarehouseAction;
use App\Application\Inventory\Warehouse\DTOs\WarehouseDTO;
use App\Infrastructure\Inventory\Exports\WarehouseExport;
use App\Presentation\Http\Requests\Inventory\StoreWarehouseRequest;
use App\Presentation\Http\Requests\Inventory\UpdateWarehouseRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class WarehouseController
{
    public function __construct(
        private readonly GetWarehouseListAction  $getListAction,
        private readonly GetWarehouseByIdAction  $getByIdAction,
        private readonly CreateWarehouseAction   $createAction,
        private readonly UpdateWarehouseAction   $updateAction,
        private readonly DeleteWarehouseAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/inventory/warehouses/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.inventory.warehouses.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/inventory/warehouses/create.blade.php */
    public function create(): View
    {
        return view('pages.inventory.warehouses.create');
    }

    /** STORE */
    public function store(StoreWarehouseRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(WarehouseDTO::fromArray($request->validated()));
            return redirect()
                ->route('inventory.warehouses.index')
                ->with('success', 'Warehouses created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/inventory/warehouses/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.inventory.warehouses.show', ['warehouse' => $entity]);
    }

    /** EDIT — resources/views/inventory/warehouses/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.inventory.warehouses.edit', ['warehouse' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateWarehouseRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, WarehouseDTO::fromArray($request->validated()));
            return redirect()
                ->route('inventory.warehouses.show', $id)
                ->with('success', 'Warehouses updated successfully.');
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
                ->route('inventory.warehouses.index')
                ->with('success', 'Warehouses deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.inventory.warehouses-detail', [
            'entity' => $entity,
            'title'  => 'Warehouses Report',
        ])->setPaper('a4', 'portrait')->download("warehouses-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.inventory.warehouses-list', [
            'items' => $data->items(),
            'title' => 'Warehouses List',
        ])->setPaper('a4', 'landscape')->download("warehouses-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new WarehouseExport($request->only(['search'])),
            "warehouses-export.xlsx"
        );
    }
}
