<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Project;

use App\Application\Project\ProjectMilestone\Actions\GetProjectMilestoneListAction;
use App\Application\Project\ProjectMilestone\Actions\GetProjectMilestoneByIdAction;
use App\Application\Project\ProjectMilestone\Actions\CreateProjectMilestoneAction;
use App\Application\Project\ProjectMilestone\Actions\UpdateProjectMilestoneAction;
use App\Application\Project\ProjectMilestone\Actions\DeleteProjectMilestoneAction;
use App\Application\Project\ProjectMilestone\DTOs\ProjectMilestoneDTO;
use App\Infrastructure\Project\Exports\ProjectMilestoneExport;
use App\Presentation\Http\Requests\Project\StoreProjectMilestoneRequest;
use App\Presentation\Http\Requests\Project\UpdateProjectMilestoneRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProjectMilestoneController
{
    public function __construct(
        private readonly GetProjectMilestoneListAction  $getListAction,
        private readonly GetProjectMilestoneByIdAction  $getByIdAction,
        private readonly CreateProjectMilestoneAction   $createAction,
        private readonly UpdateProjectMilestoneAction   $updateAction,
        private readonly DeleteProjectMilestoneAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/project/project_milestones/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.project.project_milestones.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/project/project_milestones/create.blade.php */
    public function create(): View
    {
        return view('pages.project.project_milestones.create');
    }

    /** STORE */
    public function store(StoreProjectMilestoneRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(ProjectMilestoneDTO::fromArray($request->validated()));
            return redirect()
                ->route('project.project-milestones.index')
                ->with('success', 'Project Milestones created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/project/project_milestones/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.project.project_milestones.show', ['projectMilestone' => $entity]);
    }

    /** EDIT — resources/views/project/project_milestones/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.project.project_milestones.edit', ['projectMilestone' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateProjectMilestoneRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, ProjectMilestoneDTO::fromArray($request->validated()));
            return redirect()
                ->route('project.project-milestones.show', $id)
                ->with('success', 'Project Milestones updated successfully.');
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
                ->route('project.project-milestones.index')
                ->with('success', 'Project Milestones deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.project.project_milestones-detail', [
            'entity' => $entity,
            'title'  => 'Project Milestones Report',
        ])->setPaper('a4', 'portrait')->download("project_milestones-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.project.project_milestones-list', [
            'items' => $data->items(),
            'title' => 'Project Milestones List',
        ])->setPaper('a4', 'landscape')->download("project_milestones-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new ProjectMilestoneExport($request->only(['search'])),
            "project_milestones-export.xlsx"
        );
    }
}
