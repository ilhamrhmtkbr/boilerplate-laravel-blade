<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Procurement;

use App\Application\Procurement\PurchaseRequest\Actions\GetPurchaseRequestListAction;
use App\Application\Procurement\PurchaseRequest\Actions\GetPurchaseRequestByIdAction;
use App\Application\Procurement\PurchaseRequest\Actions\CreatePurchaseRequestAction;
use App\Application\Procurement\PurchaseRequest\Actions\UpdatePurchaseRequestAction;
use App\Application\Procurement\PurchaseRequest\Actions\DeletePurchaseRequestAction;
use App\Application\Procurement\PurchaseRequest\DTOs\PurchaseRequestDTO;
use App\Infrastructure\Procurement\Exports\PurchaseRequestExport;
use App\Presentation\Http\Requests\Procurement\StorePurchaseRequestRequest;
use App\Presentation\Http\Requests\Procurement\UpdatePurchaseRequestRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PurchaseRequestController
{
    public function __construct(
        private readonly GetPurchaseRequestListAction  $getListAction,
        private readonly GetPurchaseRequestByIdAction  $getByIdAction,
        private readonly CreatePurchaseRequestAction   $createAction,
        private readonly UpdatePurchaseRequestAction   $updateAction,
        private readonly DeletePurchaseRequestAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/procurement/purchase_requests/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.procurement.purchase_requests.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/procurement/purchase_requests/create.blade.php */
    public function create(): View
    {
        return view('pages.procurement.purchase_requests.create');
    }

    /** STORE */
    public function store(StorePurchaseRequestRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(PurchaseRequestDTO::fromArray($request->validated()));
            return redirect()
                ->route('procurement.purchase-requests.index')
                ->with('success', 'Purchase Requests created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/procurement/purchase_requests/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.procurement.purchase_requests.show', ['purchaseRequest' => $entity]);
    }

    /** EDIT — resources/views/procurement/purchase_requests/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.procurement.purchase_requests.edit', ['purchaseRequest' => $entity]);
    }

    /** UPDATE */
    public function update(UpdatePurchaseRequestRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, PurchaseRequestDTO::fromArray($request->validated()));
            return redirect()
                ->route('procurement.purchase-requests.show', $id)
                ->with('success', 'Purchase Requests updated successfully.');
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
                ->route('procurement.purchase-requests.index')
                ->with('success', 'Purchase Requests deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.procurement.purchase_requests-detail', [
            'entity' => $entity,
            'title'  => 'Purchase Requests Report',
        ])->setPaper('a4', 'portrait')->download("purchase_requests-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.procurement.purchase_requests-list', [
            'items' => $data->items(),
            'title' => 'Purchase Requests List',
        ])->setPaper('a4', 'landscape')->download("purchase_requests-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new PurchaseRequestExport($request->only(['search'])),
            "purchase_requests-export.xlsx"
        );
    }
}
