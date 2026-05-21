<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Project;

use App\Application\Project\ProjectMember\Actions\GetProjectMemberListAction;
use App\Application\Project\ProjectMember\Actions\GetProjectMemberByIdAction;
use App\Application\Project\ProjectMember\Actions\CreateProjectMemberAction;
use App\Application\Project\ProjectMember\Actions\UpdateProjectMemberAction;
use App\Application\Project\ProjectMember\Actions\DeleteProjectMemberAction;
use App\Application\Project\ProjectMember\DTOs\ProjectMemberDTO;
use App\Infrastructure\Project\Exports\ProjectMemberExport;
use App\Presentation\Http\Requests\Project\StoreProjectMemberRequest;
use App\Presentation\Http\Requests\Project\UpdateProjectMemberRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProjectMemberController
{
    public function __construct(
        private readonly GetProjectMemberListAction  $getListAction,
        private readonly GetProjectMemberByIdAction  $getByIdAction,
        private readonly CreateProjectMemberAction   $createAction,
        private readonly UpdateProjectMemberAction   $updateAction,
        private readonly DeleteProjectMemberAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/project/project_members/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.project.project_members.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/project/project_members/create.blade.php */
    public function create(): View
    {
        return view('pages.project.project_members.create');
    }

    /** STORE */
    public function store(StoreProjectMemberRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(ProjectMemberDTO::fromArray($request->validated()));
            return redirect()
                ->route('project.project-members.index')
                ->with('success', 'Project Members created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/project/project_members/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.project.project_members.show', ['projectMember' => $entity]);
    }

    /** EDIT — resources/views/project/project_members/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.project.project_members.edit', ['projectMember' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateProjectMemberRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, ProjectMemberDTO::fromArray($request->validated()));
            return redirect()
                ->route('project.project-members.show', $id)
                ->with('success', 'Project Members updated successfully.');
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
                ->route('project.project-members.index')
                ->with('success', 'Project Members deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.project.project_members-detail', [
            'entity' => $entity,
            'title'  => 'Project Members Report',
        ])->setPaper('a4', 'portrait')->download("project_members-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.project.project_members-list', [
            'items' => $data->items(),
            'title' => 'Project Members List',
        ])->setPaper('a4', 'landscape')->download("project_members-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new ProjectMemberExport($request->only(['search'])),
            "project_members-export.xlsx"
        );
    }
}
