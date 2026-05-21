<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Asset;

use App\Application\Asset\AssetDisposal\Actions\GetAssetDisposalListAction;
use App\Application\Asset\AssetDisposal\Actions\GetAssetDisposalByIdAction;
use App\Application\Asset\AssetDisposal\Actions\CreateAssetDisposalAction;
use App\Application\Asset\AssetDisposal\Actions\UpdateAssetDisposalAction;
use App\Application\Asset\AssetDisposal\Actions\DeleteAssetDisposalAction;
use App\Application\Asset\AssetDisposal\DTOs\AssetDisposalDTO;
use App\Infrastructure\Asset\Exports\AssetDisposalExport;
use App\Presentation\Http\Requests\Asset\StoreAssetDisposalRequest;
use App\Presentation\Http\Requests\Asset\UpdateAssetDisposalRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AssetDisposalController
{
    public function __construct(
        private readonly GetAssetDisposalListAction  $getListAction,
        private readonly GetAssetDisposalByIdAction  $getByIdAction,
        private readonly CreateAssetDisposalAction   $createAction,
        private readonly UpdateAssetDisposalAction   $updateAction,
        private readonly DeleteAssetDisposalAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/asset/asset_disposals/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.asset.asset_disposals.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/asset/asset_disposals/create.blade.php */
    public function create(): View
    {
        return view('pages.asset.asset_disposals.create');
    }

    /** STORE */
    public function store(StoreAssetDisposalRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(AssetDisposalDTO::fromArray($request->validated()));
            return redirect()
                ->route('asset.asset-disposals.index')
                ->with('success', 'Asset Disposals created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/asset/asset_disposals/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.asset.asset_disposals.show', ['assetDisposal' => $entity]);
    }

    /** EDIT — resources/views/asset/asset_disposals/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.asset.asset_disposals.edit', ['assetDisposal' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateAssetDisposalRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, AssetDisposalDTO::fromArray($request->validated()));
            return redirect()
                ->route('asset.asset-disposals.show', $id)
                ->with('success', 'Asset Disposals updated successfully.');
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
                ->route('asset.asset-disposals.index')
                ->with('success', 'Asset Disposals deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.asset.asset_disposals-detail', [
            'entity' => $entity,
            'title'  => 'Asset Disposals Report',
        ])->setPaper('a4', 'portrait')->download("asset_disposals-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.asset.asset_disposals-list', [
            'items' => $data->items(),
            'title' => 'Asset Disposals List',
        ])->setPaper('a4', 'landscape')->download("asset_disposals-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new AssetDisposalExport($request->only(['search'])),
            "asset_disposals-export.xlsx"
        );
    }
}
