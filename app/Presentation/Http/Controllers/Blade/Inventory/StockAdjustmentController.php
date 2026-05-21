<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Inventory;

use App\Application\Inventory\StockAdjustment\Actions\GetStockAdjustmentListAction;
use App\Application\Inventory\StockAdjustment\Actions\GetStockAdjustmentByIdAction;
use App\Application\Inventory\StockAdjustment\Actions\CreateStockAdjustmentAction;
use App\Application\Inventory\StockAdjustment\Actions\UpdateStockAdjustmentAction;
use App\Application\Inventory\StockAdjustment\Actions\DeleteStockAdjustmentAction;
use App\Application\Inventory\StockAdjustment\DTOs\StockAdjustmentDTO;
use App\Infrastructure\Inventory\Exports\StockAdjustmentExport;
use App\Presentation\Http\Requests\Inventory\StoreStockAdjustmentRequest;
use App\Presentation\Http\Requests\Inventory\UpdateStockAdjustmentRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class StockAdjustmentController
{
    public function __construct(
        private readonly GetStockAdjustmentListAction  $getListAction,
        private readonly GetStockAdjustmentByIdAction  $getByIdAction,
        private readonly CreateStockAdjustmentAction   $createAction,
        private readonly UpdateStockAdjustmentAction   $updateAction,
        private readonly DeleteStockAdjustmentAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/inventory/stock_adjustments/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.inventory.stock_adjustments.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/inventory/stock_adjustments/create.blade.php */
    public function create(): View
    {
        return view('pages.inventory.stock_adjustments.create');
    }

    /** STORE */
    public function store(StoreStockAdjustmentRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(StockAdjustmentDTO::fromArray($request->validated()));
            return redirect()
                ->route('inventory.stock-adjustments.index')
                ->with('success', 'Stock Adjustments created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/inventory/stock_adjustments/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.inventory.stock_adjustments.show', ['stockAdjustment' => $entity]);
    }

    /** EDIT — resources/views/inventory/stock_adjustments/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.inventory.stock_adjustments.edit', ['stockAdjustment' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateStockAdjustmentRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, StockAdjustmentDTO::fromArray($request->validated()));
            return redirect()
                ->route('inventory.stock-adjustments.show', $id)
                ->with('success', 'Stock Adjustments updated successfully.');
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
                ->route('inventory.stock-adjustments.index')
                ->with('success', 'Stock Adjustments deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.inventory.stock_adjustments-detail', [
            'entity' => $entity,
            'title'  => 'Stock Adjustments Report',
        ])->setPaper('a4', 'portrait')->download("stock_adjustments-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.inventory.stock_adjustments-list', [
            'items' => $data->items(),
            'title' => 'Stock Adjustments List',
        ])->setPaper('a4', 'landscape')->download("stock_adjustments-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new StockAdjustmentExport($request->only(['search'])),
            "stock_adjustments-export.xlsx"
        );
    }
}
