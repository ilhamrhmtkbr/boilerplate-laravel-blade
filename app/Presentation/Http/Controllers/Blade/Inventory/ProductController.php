<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Inventory;

use App\Application\Inventory\Product\Actions\GetProductListAction;
use App\Application\Inventory\Product\Actions\GetProductByIdAction;
use App\Application\Inventory\Product\Actions\CreateProductAction;
use App\Application\Inventory\Product\Actions\UpdateProductAction;
use App\Application\Inventory\Product\Actions\DeleteProductAction;
use App\Application\Inventory\Product\DTOs\ProductDTO;
use App\Infrastructure\Inventory\Exports\ProductExport;
use App\Presentation\Http\Requests\Inventory\StoreProductRequest;
use App\Presentation\Http\Requests\Inventory\UpdateProductRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProductController
{
    public function __construct(
        private readonly GetProductListAction  $getListAction,
        private readonly GetProductByIdAction  $getByIdAction,
        private readonly CreateProductAction   $createAction,
        private readonly UpdateProductAction   $updateAction,
        private readonly DeleteProductAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/inventory/products/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.inventory.products.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/inventory/products/create.blade.php */
    public function create(): View
    {
        return view('pages.inventory.products.create');
    }

    /** STORE */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(ProductDTO::fromArray($request->validated()));
            return redirect()
                ->route('inventory.products.index')
                ->with('success', 'Products created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/inventory/products/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.inventory.products.show', ['product' => $entity]);
    }

    /** EDIT — resources/views/inventory/products/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.inventory.products.edit', ['product' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateProductRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, ProductDTO::fromArray($request->validated()));
            return redirect()
                ->route('inventory.products.show', $id)
                ->with('success', 'Products updated successfully.');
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
                ->route('inventory.products.index')
                ->with('success', 'Products deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.inventory.products-detail', [
            'entity' => $entity,
            'title'  => 'Products Report',
        ])->setPaper('a4', 'portrait')->download("products-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.inventory.products-list', [
            'items' => $data->items(),
            'title' => 'Products List',
        ])->setPaper('a4', 'landscape')->download("products-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new ProductExport($request->only(['search'])),
            "products-export.xlsx"
        );
    }
}
