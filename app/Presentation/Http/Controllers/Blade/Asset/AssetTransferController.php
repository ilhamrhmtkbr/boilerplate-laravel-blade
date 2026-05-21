<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Asset;

use App\Application\Asset\AssetTransfer\Actions\GetAssetTransferListAction;
use App\Application\Asset\AssetTransfer\Actions\GetAssetTransferByIdAction;
use App\Application\Asset\AssetTransfer\Actions\CreateAssetTransferAction;
use App\Application\Asset\AssetTransfer\Actions\UpdateAssetTransferAction;
use App\Application\Asset\AssetTransfer\Actions\DeleteAssetTransferAction;
use App\Application\Asset\AssetTransfer\DTOs\AssetTransferDTO;
use App\Infrastructure\Asset\Exports\AssetTransferExport;
use App\Presentation\Http\Requests\Asset\StoreAssetTransferRequest;
use App\Presentation\Http\Requests\Asset\UpdateAssetTransferRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AssetTransferController
{
    public function __construct(
        private readonly GetAssetTransferListAction  $getListAction,
        private readonly GetAssetTransferByIdAction  $getByIdAction,
        private readonly CreateAssetTransferAction   $createAction,
        private readonly UpdateAssetTransferAction   $updateAction,
        private readonly DeleteAssetTransferAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/asset/asset_transfers/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.asset.asset_transfers.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/asset/asset_transfers/create.blade.php */
    public function create(): View
    {
        return view('pages.asset.asset_transfers.create');
    }

    /** STORE */
    public function store(StoreAssetTransferRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(AssetTransferDTO::fromArray($request->validated()));
            return redirect()
                ->route('asset.asset-transfers.index')
                ->with('success', 'Asset Transfers created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/asset/asset_transfers/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.asset.asset_transfers.show', ['assetTransfer' => $entity]);
    }

    /** EDIT — resources/views/asset/asset_transfers/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.asset.asset_transfers.edit', ['assetTransfer' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateAssetTransferRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, AssetTransferDTO::fromArray($request->validated()));
            return redirect()
                ->route('asset.asset-transfers.show', $id)
                ->with('success', 'Asset Transfers updated successfully.');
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
                ->route('asset.asset-transfers.index')
                ->with('success', 'Asset Transfers deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.asset.asset_transfers-detail', [
            'entity' => $entity,
            'title'  => 'Asset Transfers Report',
        ])->setPaper('a4', 'portrait')->download("asset_transfers-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.asset.asset_transfers-list', [
            'items' => $data->items(),
            'title' => 'Asset Transfers List',
        ])->setPaper('a4', 'landscape')->download("asset_transfers-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new AssetTransferExport($request->only(['search'])),
            "asset_transfers-export.xlsx"
        );
    }
}
