<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Asset;

use App\Application\Asset\AssetMaintenance\Actions\GetAssetMaintenanceListAction;
use App\Application\Asset\AssetMaintenance\Actions\GetAssetMaintenanceByIdAction;
use App\Application\Asset\AssetMaintenance\Actions\CreateAssetMaintenanceAction;
use App\Application\Asset\AssetMaintenance\Actions\UpdateAssetMaintenanceAction;
use App\Application\Asset\AssetMaintenance\Actions\DeleteAssetMaintenanceAction;
use App\Application\Asset\AssetMaintenance\DTOs\AssetMaintenanceDTO;
use App\Infrastructure\Asset\Exports\AssetMaintenanceExport;
use App\Presentation\Http\Requests\Asset\StoreAssetMaintenanceRequest;
use App\Presentation\Http\Requests\Asset\UpdateAssetMaintenanceRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AssetMaintenanceController
{
    public function __construct(
        private readonly GetAssetMaintenanceListAction  $getListAction,
        private readonly GetAssetMaintenanceByIdAction  $getByIdAction,
        private readonly CreateAssetMaintenanceAction   $createAction,
        private readonly UpdateAssetMaintenanceAction   $updateAction,
        private readonly DeleteAssetMaintenanceAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/asset/asset_maintenances/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.asset.asset_maintenances.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/asset/asset_maintenances/create.blade.php */
    public function create(): View
    {
        return view('pages.asset.asset_maintenances.create');
    }

    /** STORE */
    public function store(StoreAssetMaintenanceRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(AssetMaintenanceDTO::fromArray($request->validated()));
            return redirect()
                ->route('asset.asset-maintenances.index')
                ->with('success', 'Asset Maintenances created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/asset/asset_maintenances/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.asset.asset_maintenances.show', ['assetMaintenance' => $entity]);
    }

    /** EDIT — resources/views/asset/asset_maintenances/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.asset.asset_maintenances.edit', ['assetMaintenance' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateAssetMaintenanceRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, AssetMaintenanceDTO::fromArray($request->validated()));
            return redirect()
                ->route('asset.asset-maintenances.show', $id)
                ->with('success', 'Asset Maintenances updated successfully.');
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
                ->route('asset.asset-maintenances.index')
                ->with('success', 'Asset Maintenances deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.asset.asset_maintenances-detail', [
            'entity' => $entity,
            'title'  => 'Asset Maintenances Report',
        ])->setPaper('a4', 'portrait')->download("asset_maintenances-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.asset.asset_maintenances-list', [
            'items' => $data->items(),
            'title' => 'Asset Maintenances List',
        ])->setPaper('a4', 'landscape')->download("asset_maintenances-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new AssetMaintenanceExport($request->only(['search'])),
            "asset_maintenances-export.xlsx"
        );
    }
}
