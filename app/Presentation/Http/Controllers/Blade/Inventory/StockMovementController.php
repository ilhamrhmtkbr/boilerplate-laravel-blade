<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Inventory;

use App\Application\Inventory\StockMovement\Actions\GetStockMovementListAction;
use App\Application\Inventory\StockMovement\Actions\GetStockMovementByIdAction;
use App\Application\Inventory\StockMovement\Actions\CreateStockMovementAction;
use App\Application\Inventory\StockMovement\Actions\UpdateStockMovementAction;
use App\Application\Inventory\StockMovement\Actions\DeleteStockMovementAction;
use App\Application\Inventory\StockMovement\DTOs\StockMovementDTO;
use App\Infrastructure\Inventory\Exports\StockMovementExport;
use App\Presentation\Http\Requests\Inventory\StoreStockMovementRequest;
use App\Presentation\Http\Requests\Inventory\UpdateStockMovementRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class StockMovementController
{
    public function __construct(
        private readonly GetStockMovementListAction  $getListAction,
        private readonly GetStockMovementByIdAction  $getByIdAction,
        private readonly CreateStockMovementAction   $createAction,
        private readonly UpdateStockMovementAction   $updateAction,
        private readonly DeleteStockMovementAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/inventory/stock_movements/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.inventory.stock_movements.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/inventory/stock_movements/create.blade.php */
    public function create(): View
    {
        return view('pages.inventory.stock_movements.create');
    }

    /** STORE */
    public function store(StoreStockMovementRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(StockMovementDTO::fromArray($request->validated()));
            return redirect()
                ->route('inventory.stock-movements.index')
                ->with('success', 'Stock Movements created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/inventory/stock_movements/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.inventory.stock_movements.show', ['stockMovement' => $entity]);
    }

    /** EDIT — resources/views/inventory/stock_movements/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.inventory.stock_movements.edit', ['stockMovement' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateStockMovementRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, StockMovementDTO::fromArray($request->validated()));
            return redirect()
                ->route('inventory.stock-movements.show', $id)
                ->with('success', 'Stock Movements updated successfully.');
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
                ->route('inventory.stock-movements.index')
                ->with('success', 'Stock Movements deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.inventory.stock_movements-detail', [
            'entity' => $entity,
            'title'  => 'Stock Movements Report',
        ])->setPaper('a4', 'portrait')->download("stock_movements-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.inventory.stock_movements-list', [
            'items' => $data->items(),
            'title' => 'Stock Movements List',
        ])->setPaper('a4', 'landscape')->download("stock_movements-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new StockMovementExport($request->only(['search'])),
            "stock_movements-export.xlsx"
        );
    }
}
