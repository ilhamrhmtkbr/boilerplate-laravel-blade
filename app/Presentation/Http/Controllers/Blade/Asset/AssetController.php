<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Asset;

use App\Application\Asset\Asset\Actions\GetAssetListAction;
use App\Application\Asset\Asset\Actions\GetAssetByIdAction;
use App\Application\Asset\Asset\Actions\CreateAssetAction;
use App\Application\Asset\Asset\Actions\UpdateAssetAction;
use App\Application\Asset\Asset\Actions\DeleteAssetAction;
use App\Application\Asset\Asset\DTOs\AssetDTO;
use App\Infrastructure\Asset\Exports\AssetExport;
use App\Presentation\Http\Requests\Asset\StoreAssetRequest;
use App\Presentation\Http\Requests\Asset\UpdateAssetRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AssetController
{
    public function __construct(
        private readonly GetAssetListAction  $getListAction,
        private readonly GetAssetByIdAction  $getByIdAction,
        private readonly CreateAssetAction   $createAction,
        private readonly UpdateAssetAction   $updateAction,
        private readonly DeleteAssetAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/asset/assets/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.asset.assets.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/asset/assets/create.blade.php */
    public function create(): View
    {
        return view('pages.asset.assets.create');
    }

    /** STORE */
    public function store(StoreAssetRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(AssetDTO::fromArray($request->validated()));
            return redirect()
                ->route('asset.assets.index')
                ->with('success', 'Assets created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/asset/assets/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.asset.assets.show', ['asset' => $entity]);
    }

    /** EDIT — resources/views/asset/assets/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.asset.assets.edit', ['asset' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateAssetRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, AssetDTO::fromArray($request->validated()));
            return redirect()
                ->route('asset.assets.show', $id)
                ->with('success', 'Assets updated successfully.');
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
                ->route('asset.assets.index')
                ->with('success', 'Assets deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.asset.assets-detail', [
            'entity' => $entity,
            'title'  => 'Assets Report',
        ])->setPaper('a4', 'portrait')->download("assets-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.asset.assets-list', [
            'items' => $data->items(),
            'title' => 'Assets List',
        ])->setPaper('a4', 'landscape')->download("assets-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new AssetExport($request->only(['search'])),
            "assets-export.xlsx"
        );
    }
}
