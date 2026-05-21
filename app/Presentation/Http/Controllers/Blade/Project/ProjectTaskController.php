<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Project;

use App\Application\Project\ProjectTask\Actions\GetProjectTaskListAction;
use App\Application\Project\ProjectTask\Actions\GetProjectTaskByIdAction;
use App\Application\Project\ProjectTask\Actions\CreateProjectTaskAction;
use App\Application\Project\ProjectTask\Actions\UpdateProjectTaskAction;
use App\Application\Project\ProjectTask\Actions\DeleteProjectTaskAction;
use App\Application\Project\ProjectTask\DTOs\ProjectTaskDTO;
use App\Infrastructure\Project\Exports\ProjectTaskExport;
use App\Presentation\Http\Requests\Project\StoreProjectTaskRequest;
use App\Presentation\Http\Requests\Project\UpdateProjectTaskRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProjectTaskController
{
    public function __construct(
        private readonly GetProjectTaskListAction  $getListAction,
        private readonly GetProjectTaskByIdAction  $getByIdAction,
        private readonly CreateProjectTaskAction   $createAction,
        private readonly UpdateProjectTaskAction   $updateAction,
        private readonly DeleteProjectTaskAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/project/project_tasks/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.project.project_tasks.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/project/project_tasks/create.blade.php */
    public function create(): View
    {
        return view('pages.project.project_tasks.create');
    }

    /** STORE */
    public function store(StoreProjectTaskRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(ProjectTaskDTO::fromArray($request->validated()));
            return redirect()
                ->route('project.project-tasks.index')
                ->with('success', 'Project Tasks created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/project/project_tasks/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.project.project_tasks.show', ['projectTask' => $entity]);
    }

    /** EDIT — resources/views/project/project_tasks/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.project.project_tasks.edit', ['projectTask' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateProjectTaskRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, ProjectTaskDTO::fromArray($request->validated()));
            return redirect()
                ->route('project.project-tasks.show', $id)
                ->with('success', 'Project Tasks updated successfully.');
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
                ->route('project.project-tasks.index')
                ->with('success', 'Project Tasks deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.project.project_tasks-detail', [
            'entity' => $entity,
            'title'  => 'Project Tasks Report',
        ])->setPaper('a4', 'portrait')->download("project_tasks-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.project.project_tasks-list', [
            'items' => $data->items(),
            'title' => 'Project Tasks List',
        ])->setPaper('a4', 'landscape')->download("project_tasks-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new ProjectTaskExport($request->only(['search'])),
            "project_tasks-export.xlsx"
        );
    }
}
