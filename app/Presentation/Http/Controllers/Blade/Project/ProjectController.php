<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Project;

use App\Application\Project\Project\Actions\GetProjectListAction;
use App\Application\Project\Project\Actions\GetProjectByIdAction;
use App\Application\Project\Project\Actions\CreateProjectAction;
use App\Application\Project\Project\Actions\UpdateProjectAction;
use App\Application\Project\Project\Actions\DeleteProjectAction;
use App\Application\Project\Project\DTOs\ProjectDTO;
use App\Infrastructure\Project\Exports\ProjectExport;
use App\Presentation\Http\Requests\Project\StoreProjectRequest;
use App\Presentation\Http\Requests\Project\UpdateProjectRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProjectController
{
    public function __construct(
        private readonly GetProjectListAction  $getListAction,
        private readonly GetProjectByIdAction  $getByIdAction,
        private readonly CreateProjectAction   $createAction,
        private readonly UpdateProjectAction   $updateAction,
        private readonly DeleteProjectAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/project/projects/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.project.projects.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/project/projects/create.blade.php */
    public function create(): View
    {
        return view('pages.project.projects.create');
    }

    /** STORE */
    public function store(StoreProjectRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(ProjectDTO::fromArray($request->validated()));
            return redirect()
                ->route('project.projects.index')
                ->with('success', 'Projects created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/project/projects/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.project.projects.show', ['project' => $entity]);
    }

    /** EDIT — resources/views/project/projects/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.project.projects.edit', ['project' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateProjectRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, ProjectDTO::fromArray($request->validated()));
            return redirect()
                ->route('project.projects.show', $id)
                ->with('success', 'Projects updated successfully.');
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
                ->route('project.projects.index')
                ->with('success', 'Projects deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.project.projects-detail', [
            'entity' => $entity,
            'title'  => 'Projects Report',
        ])->setPaper('a4', 'portrait')->download("projects-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.project.projects-list', [
            'items' => $data->items(),
            'title' => 'Projects List',
        ])->setPaper('a4', 'landscape')->download("projects-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new ProjectExport($request->only(['search'])),
            "projects-export.xlsx"
        );
    }
}
