<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Asset;

use App\Application\Asset\AssetCategory\Actions\GetAssetCategoryListAction;
use App\Application\Asset\AssetCategory\Actions\GetAssetCategoryByIdAction;
use App\Application\Asset\AssetCategory\Actions\CreateAssetCategoryAction;
use App\Application\Asset\AssetCategory\Actions\UpdateAssetCategoryAction;
use App\Application\Asset\AssetCategory\Actions\DeleteAssetCategoryAction;
use App\Application\Asset\AssetCategory\DTOs\AssetCategoryDTO;
use App\Infrastructure\Asset\Exports\AssetCategoryExport;
use App\Presentation\Http\Requests\Asset\StoreAssetCategoryRequest;
use App\Presentation\Http\Requests\Asset\UpdateAssetCategoryRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AssetCategoryController
{
    public function __construct(
        private readonly GetAssetCategoryListAction  $getListAction,
        private readonly GetAssetCategoryByIdAction  $getByIdAction,
        private readonly CreateAssetCategoryAction   $createAction,
        private readonly UpdateAssetCategoryAction   $updateAction,
        private readonly DeleteAssetCategoryAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/asset/asset_categories/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.asset.asset_categories.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/asset/asset_categories/create.blade.php */
    public function create(): View
    {
        return view('pages.asset.asset_categories.create');
    }

    /** STORE */
    public function store(StoreAssetCategoryRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(AssetCategoryDTO::fromArray($request->validated()));
            return redirect()
                ->route('asset.asset-categories.index')
                ->with('success', 'Asset Categories created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/asset/asset_categories/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.asset.asset_categories.show', ['assetCategory' => $entity]);
    }

    /** EDIT — resources/views/asset/asset_categories/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.asset.asset_categories.edit', ['assetCategory' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateAssetCategoryRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, AssetCategoryDTO::fromArray($request->validated()));
            return redirect()
                ->route('asset.asset-categories.show', $id)
                ->with('success', 'Asset Categories updated successfully.');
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
                ->route('asset.asset-categories.index')
                ->with('success', 'Asset Categories deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.asset.asset_categories-detail', [
            'entity' => $entity,
            'title'  => 'Asset Categories Report',
        ])->setPaper('a4', 'portrait')->download("asset_categories-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.asset.asset_categories-list', [
            'items' => $data->items(),
            'title' => 'Asset Categories List',
        ])->setPaper('a4', 'landscape')->download("asset_categories-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new AssetCategoryExport($request->only(['search'])),
            "asset_categories-export.xlsx"
        );
    }
}
