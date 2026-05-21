<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\CRM;

use App\Application\CRM\Lead\Actions\GetLeadListAction;
use App\Application\CRM\Lead\Actions\GetLeadByIdAction;
use App\Application\CRM\Lead\Actions\CreateLeadAction;
use App\Application\CRM\Lead\Actions\UpdateLeadAction;
use App\Application\CRM\Lead\Actions\DeleteLeadAction;
use App\Application\CRM\Lead\DTOs\LeadDTO;
use App\Infrastructure\CRM\Exports\LeadExport;
use App\Presentation\Http\Requests\CRM\StoreLeadRequest;
use App\Presentation\Http\Requests\CRM\UpdateLeadRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LeadController
{
    public function __construct(
        private readonly GetLeadListAction  $getListAction,
        private readonly GetLeadByIdAction  $getByIdAction,
        private readonly CreateLeadAction   $createAction,
        private readonly UpdateLeadAction   $updateAction,
        private readonly DeleteLeadAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/crm/leads/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.crm.leads.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/crm/leads/create.blade.php */
    public function create(): View
    {
        return view('pages.crm.leads.create');
    }

    /** STORE */
    public function store(StoreLeadRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(LeadDTO::fromArray($request->validated()));
            return redirect()
                ->route('crm.leads.index')
                ->with('success', 'Leads created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/crm/leads/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.crm.leads.show', ['lead' => $entity]);
    }

    /** EDIT — resources/views/crm/leads/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.crm.leads.edit', ['lead' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateLeadRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, LeadDTO::fromArray($request->validated()));
            return redirect()
                ->route('crm.leads.show', $id)
                ->with('success', 'Leads updated successfully.');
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
                ->route('crm.leads.index')
                ->with('success', 'Leads deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.crm.leads-detail', [
            'entity' => $entity,
            'title'  => 'Leads Report',
        ])->setPaper('a4', 'portrait')->download("leads-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.crm.leads-list', [
            'items' => $data->items(),
            'title' => 'Leads List',
        ])->setPaper('a4', 'landscape')->download("leads-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new LeadExport($request->only(['search'])),
            "leads-export.xlsx"
        );
    }
}
