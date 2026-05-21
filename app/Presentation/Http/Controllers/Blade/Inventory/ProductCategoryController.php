<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Inventory;

use App\Application\Inventory\ProductCategory\Actions\GetProductCategoryListAction;
use App\Application\Inventory\ProductCategory\Actions\GetProductCategoryByIdAction;
use App\Application\Inventory\ProductCategory\Actions\CreateProductCategoryAction;
use App\Application\Inventory\ProductCategory\Actions\UpdateProductCategoryAction;
use App\Application\Inventory\ProductCategory\Actions\DeleteProductCategoryAction;
use App\Application\Inventory\ProductCategory\DTOs\ProductCategoryDTO;
use App\Infrastructure\Inventory\Exports\ProductCategoryExport;
use App\Presentation\Http\Requests\Inventory\StoreProductCategoryRequest;
use App\Presentation\Http\Requests\Inventory\UpdateProductCategoryRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProductCategoryController
{
    public function __construct(
        private readonly GetProductCategoryListAction  $getListAction,
        private readonly GetProductCategoryByIdAction  $getByIdAction,
        private readonly CreateProductCategoryAction   $createAction,
        private readonly UpdateProductCategoryAction   $updateAction,
        private readonly DeleteProductCategoryAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/inventory/product_categories/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.inventory.product_categories.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/inventory/product_categories/create.blade.php */
    public function create(): View
    {
        return view('pages.inventory.product_categories.create');
    }

    /** STORE */
    public function store(StoreProductCategoryRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(ProductCategoryDTO::fromArray($request->validated()));
            return redirect()
                ->route('inventory.product-categories.index')
                ->with('success', 'Product Categories created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/inventory/product_categories/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.inventory.product_categories.show', ['productCategory' => $entity]);
    }

    /** EDIT — resources/views/inventory/product_categories/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.inventory.product_categories.edit', ['productCategory' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateProductCategoryRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, ProductCategoryDTO::fromArray($request->validated()));
            return redirect()
                ->route('inventory.product-categories.show', $id)
                ->with('success', 'Product Categories updated successfully.');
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
                ->route('inventory.product-categories.index')
                ->with('success', 'Product Categories deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.inventory.product_categories-detail', [
            'entity' => $entity,
            'title'  => 'Product Categories Report',
        ])->setPaper('a4', 'portrait')->download("product_categories-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.inventory.product_categories-list', [
            'items' => $data->items(),
            'title' => 'Product Categories List',
        ])->setPaper('a4', 'landscape')->download("product_categories-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new ProductCategoryExport($request->only(['search'])),
            "product_categories-export.xlsx"
        );
    }
}
