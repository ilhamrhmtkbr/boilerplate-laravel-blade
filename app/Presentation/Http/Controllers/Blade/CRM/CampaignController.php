<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\CRM;

use App\Application\CRM\Campaign\Actions\GetCampaignListAction;
use App\Application\CRM\Campaign\Actions\GetCampaignByIdAction;
use App\Application\CRM\Campaign\Actions\CreateCampaignAction;
use App\Application\CRM\Campaign\Actions\UpdateCampaignAction;
use App\Application\CRM\Campaign\Actions\DeleteCampaignAction;
use App\Application\CRM\Campaign\DTOs\CampaignDTO;
use App\Infrastructure\CRM\Exports\CampaignExport;
use App\Presentation\Http\Requests\CRM\StoreCampaignRequest;
use App\Presentation\Http\Requests\CRM\UpdateCampaignRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CampaignController
{
    public function __construct(
        private readonly GetCampaignListAction  $getListAction,
        private readonly GetCampaignByIdAction  $getByIdAction,
        private readonly CreateCampaignAction   $createAction,
        private readonly UpdateCampaignAction   $updateAction,
        private readonly DeleteCampaignAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/crm/campaigns/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.crm.campaigns.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/crm/campaigns/create.blade.php */
    public function create(): View
    {
        return view('pages.crm.campaigns.create');
    }

    /** STORE */
    public function store(StoreCampaignRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(CampaignDTO::fromArray($request->validated()));
            return redirect()
                ->route('crm.campaigns.index')
                ->with('success', 'Campaigns created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/crm/campaigns/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.crm.campaigns.show', ['campaign' => $entity]);
    }

    /** EDIT — resources/views/crm/campaigns/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.crm.campaigns.edit', ['campaign' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateCampaignRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, CampaignDTO::fromArray($request->validated()));
            return redirect()
                ->route('crm.campaigns.show', $id)
                ->with('success', 'Campaigns updated successfully.');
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
                ->route('crm.campaigns.index')
                ->with('success', 'Campaigns deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.crm.campaigns-detail', [
            'entity' => $entity,
            'title'  => 'Campaigns Report',
        ])->setPaper('a4', 'portrait')->download("campaigns-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.crm.campaigns-list', [
            'items' => $data->items(),
            'title' => 'Campaigns List',
        ])->setPaper('a4', 'landscape')->download("campaigns-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new CampaignExport($request->only(['search'])),
            "campaigns-export.xlsx"
        );
    }
}
