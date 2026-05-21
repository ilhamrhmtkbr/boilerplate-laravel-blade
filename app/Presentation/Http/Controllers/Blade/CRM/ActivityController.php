<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\CRM;

use App\Application\CRM\Activity\Actions\GetActivityListAction;
use App\Application\CRM\Activity\Actions\GetActivityByIdAction;
use App\Application\CRM\Activity\Actions\CreateActivityAction;
use App\Application\CRM\Activity\Actions\UpdateActivityAction;
use App\Application\CRM\Activity\Actions\DeleteActivityAction;
use App\Application\CRM\Activity\DTOs\ActivityDTO;
use App\Infrastructure\CRM\Exports\ActivityExport;
use App\Presentation\Http\Requests\CRM\StoreActivityRequest;
use App\Presentation\Http\Requests\CRM\UpdateActivityRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ActivityController
{
    public function __construct(
        private readonly GetActivityListAction  $getListAction,
        private readonly GetActivityByIdAction  $getByIdAction,
        private readonly CreateActivityAction   $createAction,
        private readonly UpdateActivityAction   $updateAction,
        private readonly DeleteActivityAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/crm/activities/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.crm.activities.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/crm/activities/create.blade.php */
    public function create(): View
    {
        return view('pages.crm.activities.create');
    }

    /** STORE */
    public function store(StoreActivityRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(ActivityDTO::fromArray($request->validated()));
            return redirect()
                ->route('crm.activities.index')
                ->with('success', 'Activities created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/crm/activities/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.crm.activities.show', ['activity' => $entity]);
    }

    /** EDIT — resources/views/crm/activities/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.crm.activities.edit', ['activity' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateActivityRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, ActivityDTO::fromArray($request->validated()));
            return redirect()
                ->route('crm.activities.show', $id)
                ->with('success', 'Activities updated successfully.');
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
                ->route('crm.activities.index')
                ->with('success', 'Activities deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.crm.activities-detail', [
            'entity' => $entity,
            'title'  => 'Activities Report',
        ])->setPaper('a4', 'portrait')->download("activities-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.crm.activities-list', [
            'items' => $data->items(),
            'title' => 'Activities List',
        ])->setPaper('a4', 'landscape')->download("activities-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new ActivityExport($request->only(['search'])),
            "activities-export.xlsx"
        );
    }
}
