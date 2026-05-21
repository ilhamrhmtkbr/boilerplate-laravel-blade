<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Asset;

use App\Application\Asset\AssetDepreciation\Actions\GetAssetDepreciationListAction;
use App\Application\Asset\AssetDepreciation\Actions\GetAssetDepreciationByIdAction;
use App\Application\Asset\AssetDepreciation\Actions\CreateAssetDepreciationAction;
use App\Application\Asset\AssetDepreciation\Actions\UpdateAssetDepreciationAction;
use App\Application\Asset\AssetDepreciation\Actions\DeleteAssetDepreciationAction;
use App\Application\Asset\AssetDepreciation\DTOs\AssetDepreciationDTO;
use App\Infrastructure\Asset\Exports\AssetDepreciationExport;
use App\Presentation\Http\Requests\Asset\StoreAssetDepreciationRequest;
use App\Presentation\Http\Requests\Asset\UpdateAssetDepreciationRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AssetDepreciationController
{
    public function __construct(
        private readonly GetAssetDepreciationListAction  $getListAction,
        private readonly GetAssetDepreciationByIdAction  $getByIdAction,
        private readonly CreateAssetDepreciationAction   $createAction,
        private readonly UpdateAssetDepreciationAction   $updateAction,
        private readonly DeleteAssetDepreciationAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/asset/asset_depreciations/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.asset.asset_depreciations.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/asset/asset_depreciations/create.blade.php */
    public function create(): View
    {
        return view('pages.asset.asset_depreciations.create');
    }

    /** STORE */
    public function store(StoreAssetDepreciationRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(AssetDepreciationDTO::fromArray($request->validated()));
            return redirect()
                ->route('asset.asset-depreciations.index')
                ->with('success', 'Asset Depreciations created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/asset/asset_depreciations/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.asset.asset_depreciations.show', ['assetDepreciation' => $entity]);
    }

    /** EDIT — resources/views/asset/asset_depreciations/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.asset.asset_depreciations.edit', ['assetDepreciation' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateAssetDepreciationRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, AssetDepreciationDTO::fromArray($request->validated()));
            return redirect()
                ->route('asset.asset-depreciations.show', $id)
                ->with('success', 'Asset Depreciations updated successfully.');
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
                ->route('asset.asset-depreciations.index')
                ->with('success', 'Asset Depreciations deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.asset.asset_depreciations-detail', [
            'entity' => $entity,
            'title'  => 'Asset Depreciations Report',
        ])->setPaper('a4', 'portrait')->download("asset_depreciations-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.asset.asset_depreciations-list', [
            'items' => $data->items(),
            'title' => 'Asset Depreciations List',
        ])->setPaper('a4', 'landscape')->download("asset_depreciations-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new AssetDepreciationExport($request->only(['search'])),
            "asset_depreciations-export.xlsx"
        );
    }
}
