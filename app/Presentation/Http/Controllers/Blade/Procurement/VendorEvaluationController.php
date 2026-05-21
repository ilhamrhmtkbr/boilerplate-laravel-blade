<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Procurement;

use App\Application\Procurement\VendorEvaluation\Actions\GetVendorEvaluationListAction;
use App\Application\Procurement\VendorEvaluation\Actions\GetVendorEvaluationByIdAction;
use App\Application\Procurement\VendorEvaluation\Actions\CreateVendorEvaluationAction;
use App\Application\Procurement\VendorEvaluation\Actions\UpdateVendorEvaluationAction;
use App\Application\Procurement\VendorEvaluation\Actions\DeleteVendorEvaluationAction;
use App\Application\Procurement\VendorEvaluation\DTOs\VendorEvaluationDTO;
use App\Infrastructure\Procurement\Exports\VendorEvaluationExport;
use App\Presentation\Http\Requests\Procurement\StoreVendorEvaluationRequest;
use App\Presentation\Http\Requests\Procurement\UpdateVendorEvaluationRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class VendorEvaluationController
{
    public function __construct(
        private readonly GetVendorEvaluationListAction  $getListAction,
        private readonly GetVendorEvaluationByIdAction  $getByIdAction,
        private readonly CreateVendorEvaluationAction   $createAction,
        private readonly UpdateVendorEvaluationAction   $updateAction,
        private readonly DeleteVendorEvaluationAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/procurement/vendor_evaluations/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.procurement.vendor_evaluations.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/procurement/vendor_evaluations/create.blade.php */
    public function create(): View
    {
        return view('pages.procurement.vendor_evaluations.create');
    }

    /** STORE */
    public function store(StoreVendorEvaluationRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(VendorEvaluationDTO::fromArray($request->validated()));
            return redirect()
                ->route('procurement.vendor-evaluations.index')
                ->with('success', 'Vendor Evaluations created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/procurement/vendor_evaluations/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.procurement.vendor_evaluations.show', ['vendorEvaluation' => $entity]);
    }

    /** EDIT — resources/views/procurement/vendor_evaluations/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.procurement.vendor_evaluations.edit', ['vendorEvaluation' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateVendorEvaluationRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, VendorEvaluationDTO::fromArray($request->validated()));
            return redirect()
                ->route('procurement.vendor-evaluations.show', $id)
                ->with('success', 'Vendor Evaluations updated successfully.');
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
                ->route('procurement.vendor-evaluations.index')
                ->with('success', 'Vendor Evaluations deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.procurement.vendor_evaluations-detail', [
            'entity' => $entity,
            'title'  => 'Vendor Evaluations Report',
        ])->setPaper('a4', 'portrait')->download("vendor_evaluations-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.procurement.vendor_evaluations-list', [
            'items' => $data->items(),
            'title' => 'Vendor Evaluations List',
        ])->setPaper('a4', 'landscape')->download("vendor_evaluations-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new VendorEvaluationExport($request->only(['search'])),
            "vendor_evaluations-export.xlsx"
        );
    }
}
