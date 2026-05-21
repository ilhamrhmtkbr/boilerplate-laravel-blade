<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Procurement;

use App\Application\Procurement\Vendor\Actions\GetVendorListAction;
use App\Application\Procurement\Vendor\Actions\GetVendorByIdAction;
use App\Application\Procurement\Vendor\Actions\CreateVendorAction;
use App\Application\Procurement\Vendor\Actions\UpdateVendorAction;
use App\Application\Procurement\Vendor\Actions\DeleteVendorAction;
use App\Application\Procurement\Vendor\DTOs\VendorDTO;
use App\Infrastructure\Procurement\Exports\VendorExport;
use App\Presentation\Http\Requests\Procurement\StoreVendorRequest;
use App\Presentation\Http\Requests\Procurement\UpdateVendorRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class VendorController
{
    public function __construct(
        private readonly GetVendorListAction  $getListAction,
        private readonly GetVendorByIdAction  $getByIdAction,
        private readonly CreateVendorAction   $createAction,
        private readonly UpdateVendorAction   $updateAction,
        private readonly DeleteVendorAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/procurement/vendors/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.procurement.vendors.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/procurement/vendors/create.blade.php */
    public function create(): View
    {
        return view('pages.procurement.vendors.create');
    }

    /** STORE */
    public function store(StoreVendorRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(VendorDTO::fromArray($request->validated()));
            return redirect()
                ->route('procurement.vendors.index')
                ->with('success', 'Vendors created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/procurement/vendors/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.procurement.vendors.show', ['vendor' => $entity]);
    }

    /** EDIT — resources/views/procurement/vendors/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.procurement.vendors.edit', ['vendor' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateVendorRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, VendorDTO::fromArray($request->validated()));
            return redirect()
                ->route('procurement.vendors.show', $id)
                ->with('success', 'Vendors updated successfully.');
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
                ->route('procurement.vendors.index')
                ->with('success', 'Vendors deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.procurement.vendors-detail', [
            'entity' => $entity,
            'title'  => 'Vendors Report',
        ])->setPaper('a4', 'portrait')->download("vendors-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.procurement.vendors-list', [
            'items' => $data->items(),
            'title' => 'Vendors List',
        ])->setPaper('a4', 'landscape')->download("vendors-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new VendorExport($request->only(['search'])),
            "vendors-export.xlsx"
        );
    }
}
