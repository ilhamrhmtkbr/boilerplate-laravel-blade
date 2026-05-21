<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Inventory;

use App\Application\Inventory\StockOpname\Actions\GetStockOpnameListAction;
use App\Application\Inventory\StockOpname\Actions\GetStockOpnameByIdAction;
use App\Application\Inventory\StockOpname\Actions\CreateStockOpnameAction;
use App\Application\Inventory\StockOpname\Actions\UpdateStockOpnameAction;
use App\Application\Inventory\StockOpname\Actions\DeleteStockOpnameAction;
use App\Application\Inventory\StockOpname\DTOs\StockOpnameDTO;
use App\Infrastructure\Inventory\Exports\StockOpnameExport;
use App\Presentation\Http\Requests\Inventory\StoreStockOpnameRequest;
use App\Presentation\Http\Requests\Inventory\UpdateStockOpnameRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class StockOpnameController
{
    public function __construct(
        private readonly GetStockOpnameListAction  $getListAction,
        private readonly GetStockOpnameByIdAction  $getByIdAction,
        private readonly CreateStockOpnameAction   $createAction,
        private readonly UpdateStockOpnameAction   $updateAction,
        private readonly DeleteStockOpnameAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/inventory/stock_opnames/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.inventory.stock_opnames.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/inventory/stock_opnames/create.blade.php */
    public function create(): View
    {
        return view('pages.inventory.stock_opnames.create');
    }

    /** STORE */
    public function store(StoreStockOpnameRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(StockOpnameDTO::fromArray($request->validated()));
            return redirect()
                ->route('inventory.stock-opnames.index')
                ->with('success', 'Stock Opnames created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/inventory/stock_opnames/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.inventory.stock_opnames.show', ['stockOpname' => $entity]);
    }

    /** EDIT — resources/views/inventory/stock_opnames/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.inventory.stock_opnames.edit', ['stockOpname' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateStockOpnameRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, StockOpnameDTO::fromArray($request->validated()));
            return redirect()
                ->route('inventory.stock-opnames.show', $id)
                ->with('success', 'Stock Opnames updated successfully.');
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
                ->route('inventory.stock-opnames.index')
                ->with('success', 'Stock Opnames deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.inventory.stock_opnames-detail', [
            'entity' => $entity,
            'title'  => 'Stock Opnames Report',
        ])->setPaper('a4', 'portrait')->download("stock_opnames-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.inventory.stock_opnames-list', [
            'items' => $data->items(),
            'title' => 'Stock Opnames List',
        ])->setPaper('a4', 'landscape')->download("stock_opnames-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new StockOpnameExport($request->only(['search'])),
            "stock_opnames-export.xlsx"
        );
    }
}
