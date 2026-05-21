<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Procurement;

use App\Application\Procurement\PurchaseReturn\Actions\GetPurchaseReturnListAction;
use App\Application\Procurement\PurchaseReturn\Actions\GetPurchaseReturnByIdAction;
use App\Application\Procurement\PurchaseReturn\Actions\CreatePurchaseReturnAction;
use App\Application\Procurement\PurchaseReturn\Actions\UpdatePurchaseReturnAction;
use App\Application\Procurement\PurchaseReturn\Actions\DeletePurchaseReturnAction;
use App\Application\Procurement\PurchaseReturn\DTOs\PurchaseReturnDTO;
use App\Infrastructure\Procurement\Exports\PurchaseReturnExport;
use App\Presentation\Http\Requests\Procurement\StorePurchaseReturnRequest;
use App\Presentation\Http\Requests\Procurement\UpdatePurchaseReturnRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PurchaseReturnController
{
    public function __construct(
        private readonly GetPurchaseReturnListAction  $getListAction,
        private readonly GetPurchaseReturnByIdAction  $getByIdAction,
        private readonly CreatePurchaseReturnAction   $createAction,
        private readonly UpdatePurchaseReturnAction   $updateAction,
        private readonly DeletePurchaseReturnAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/procurement/purchase_returns/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.procurement.purchase_returns.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/procurement/purchase_returns/create.blade.php */
    public function create(): View
    {
        return view('pages.procurement.purchase_returns.create');
    }

    /** STORE */
    public function store(StorePurchaseReturnRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(PurchaseReturnDTO::fromArray($request->validated()));
            return redirect()
                ->route('procurement.purchase-returns.index')
                ->with('success', 'Purchase Returns created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/procurement/purchase_returns/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.procurement.purchase_returns.show', ['purchaseReturn' => $entity]);
    }

    /** EDIT — resources/views/procurement/purchase_returns/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.procurement.purchase_returns.edit', ['purchaseReturn' => $entity]);
    }

    /** UPDATE */
    public function update(UpdatePurchaseReturnRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, PurchaseReturnDTO::fromArray($request->validated()));
            return redirect()
                ->route('procurement.purchase-returns.show', $id)
                ->with('success', 'Purchase Returns updated successfully.');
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
                ->route('procurement.purchase-returns.index')
                ->with('success', 'Purchase Returns deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.procurement.purchase_returns-detail', [
            'entity' => $entity,
            'title'  => 'Purchase Returns Report',
        ])->setPaper('a4', 'portrait')->download("purchase_returns-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.procurement.purchase_returns-list', [
            'items' => $data->items(),
            'title' => 'Purchase Returns List',
        ])->setPaper('a4', 'landscape')->download("purchase_returns-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new PurchaseReturnExport($request->only(['search'])),
            "purchase_returns-export.xlsx"
        );
    }
}
