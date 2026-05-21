<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Project;

use App\Application\Project\ProjectTimesheet\Actions\GetProjectTimesheetListAction;
use App\Application\Project\ProjectTimesheet\Actions\GetProjectTimesheetByIdAction;
use App\Application\Project\ProjectTimesheet\Actions\CreateProjectTimesheetAction;
use App\Application\Project\ProjectTimesheet\Actions\UpdateProjectTimesheetAction;
use App\Application\Project\ProjectTimesheet\Actions\DeleteProjectTimesheetAction;
use App\Application\Project\ProjectTimesheet\DTOs\ProjectTimesheetDTO;
use App\Infrastructure\Project\Exports\ProjectTimesheetExport;
use App\Presentation\Http\Requests\Project\StoreProjectTimesheetRequest;
use App\Presentation\Http\Requests\Project\UpdateProjectTimesheetRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProjectTimesheetController
{
    public function __construct(
        private readonly GetProjectTimesheetListAction  $getListAction,
        private readonly GetProjectTimesheetByIdAction  $getByIdAction,
        private readonly CreateProjectTimesheetAction   $createAction,
        private readonly UpdateProjectTimesheetAction   $updateAction,
        private readonly DeleteProjectTimesheetAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/project/project_timesheets/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.project.project_timesheets.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/project/project_timesheets/create.blade.php */
    public function create(): View
    {
        return view('pages.project.project_timesheets.create');
    }

    /** STORE */
    public function store(StoreProjectTimesheetRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(ProjectTimesheetDTO::fromArray($request->validated()));
            return redirect()
                ->route('project.project-timesheets.index')
                ->with('success', 'Project Timesheets created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/project/project_timesheets/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.project.project_timesheets.show', ['projectTimesheet' => $entity]);
    }

    /** EDIT — resources/views/project/project_timesheets/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.project.project_timesheets.edit', ['projectTimesheet' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateProjectTimesheetRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, ProjectTimesheetDTO::fromArray($request->validated()));
            return redirect()
                ->route('project.project-timesheets.show', $id)
                ->with('success', 'Project Timesheets updated successfully.');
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
                ->route('project.project-timesheets.index')
                ->with('success', 'Project Timesheets deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.project.project_timesheets-detail', [
            'entity' => $entity,
            'title'  => 'Project Timesheets Report',
        ])->setPaper('a4', 'portrait')->download("project_timesheets-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.project.project_timesheets-list', [
            'items' => $data->items(),
            'title' => 'Project Timesheets List',
        ])->setPaper('a4', 'landscape')->download("project_timesheets-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new ProjectTimesheetExport($request->only(['search'])),
            "project_timesheets-export.xlsx"
        );
    }
}
