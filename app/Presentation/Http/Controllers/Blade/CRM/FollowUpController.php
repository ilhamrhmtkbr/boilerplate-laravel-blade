<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\CRM;

use App\Application\CRM\FollowUp\Actions\GetFollowUpListAction;
use App\Application\CRM\FollowUp\Actions\GetFollowUpByIdAction;
use App\Application\CRM\FollowUp\Actions\CreateFollowUpAction;
use App\Application\CRM\FollowUp\Actions\UpdateFollowUpAction;
use App\Application\CRM\FollowUp\Actions\DeleteFollowUpAction;
use App\Application\CRM\FollowUp\DTOs\FollowUpDTO;
use App\Infrastructure\CRM\Exports\FollowUpExport;
use App\Presentation\Http\Requests\CRM\StoreFollowUpRequest;
use App\Presentation\Http\Requests\CRM\UpdateFollowUpRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class FollowUpController
{
    public function __construct(
        private readonly GetFollowUpListAction  $getListAction,
        private readonly GetFollowUpByIdAction  $getByIdAction,
        private readonly CreateFollowUpAction   $createAction,
        private readonly UpdateFollowUpAction   $updateAction,
        private readonly DeleteFollowUpAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/crm/follow_ups/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.crm.follow_ups.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/crm/follow_ups/create.blade.php */
    public function create(): View
    {
        return view('pages.crm.follow_ups.create');
    }

    /** STORE */
    public function store(StoreFollowUpRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(FollowUpDTO::fromArray($request->validated()));
            return redirect()
                ->route('crm.follow-ups.index')
                ->with('success', 'Follow Ups created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/crm/follow_ups/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.crm.follow_ups.show', ['followUp' => $entity]);
    }

    /** EDIT — resources/views/crm/follow_ups/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.crm.follow_ups.edit', ['followUp' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateFollowUpRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, FollowUpDTO::fromArray($request->validated()));
            return redirect()
                ->route('crm.follow-ups.show', $id)
                ->with('success', 'Follow Ups updated successfully.');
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
                ->route('crm.follow-ups.index')
                ->with('success', 'Follow Ups deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.crm.follow_ups-detail', [
            'entity' => $entity,
            'title'  => 'Follow Ups Report',
        ])->setPaper('a4', 'portrait')->download("follow_ups-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.crm.follow_ups-list', [
            'items' => $data->items(),
            'title' => 'Follow Ups List',
        ])->setPaper('a4', 'landscape')->download("follow_ups-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new FollowUpExport($request->only(['search'])),
            "follow_ups-export.xlsx"
        );
    }
}
