<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\CRM;

use App\Application\CRM\Opportunity\Actions\GetOpportunityListAction;
use App\Application\CRM\Opportunity\Actions\GetOpportunityByIdAction;
use App\Application\CRM\Opportunity\Actions\CreateOpportunityAction;
use App\Application\CRM\Opportunity\Actions\UpdateOpportunityAction;
use App\Application\CRM\Opportunity\Actions\DeleteOpportunityAction;
use App\Application\CRM\Opportunity\DTOs\OpportunityDTO;
use App\Infrastructure\CRM\Exports\OpportunityExport;
use App\Presentation\Http\Requests\CRM\StoreOpportunityRequest;
use App\Presentation\Http\Requests\CRM\UpdateOpportunityRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class OpportunityController
{
    public function __construct(
        private readonly GetOpportunityListAction  $getListAction,
        private readonly GetOpportunityByIdAction  $getByIdAction,
        private readonly CreateOpportunityAction   $createAction,
        private readonly UpdateOpportunityAction   $updateAction,
        private readonly DeleteOpportunityAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/crm/opportunities/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.crm.opportunities.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/crm/opportunities/create.blade.php */
    public function create(): View
    {
        return view('pages.crm.opportunities.create');
    }

    /** STORE */
    public function store(StoreOpportunityRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(OpportunityDTO::fromArray($request->validated()));
            return redirect()
                ->route('crm.opportunities.index')
                ->with('success', 'Opportunities created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/crm/opportunities/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.crm.opportunities.show', ['opportunity' => $entity]);
    }

    /** EDIT — resources/views/crm/opportunities/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.crm.opportunities.edit', ['opportunity' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateOpportunityRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, OpportunityDTO::fromArray($request->validated()));
            return redirect()
                ->route('crm.opportunities.show', $id)
                ->with('success', 'Opportunities updated successfully.');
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
                ->route('crm.opportunities.index')
                ->with('success', 'Opportunities deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.crm.opportunities-detail', [
            'entity' => $entity,
            'title'  => 'Opportunities Report',
        ])->setPaper('a4', 'portrait')->download("opportunities-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.crm.opportunities-list', [
            'items' => $data->items(),
            'title' => 'Opportunities List',
        ])->setPaper('a4', 'landscape')->download("opportunities-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new OpportunityExport($request->only(['search'])),
            "opportunities-export.xlsx"
        );
    }
}
