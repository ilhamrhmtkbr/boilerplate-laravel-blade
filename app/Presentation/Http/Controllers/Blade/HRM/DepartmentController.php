<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\HRM;

use App\Application\HRM\Department\Actions\GetDepartmentListAction;
use App\Application\HRM\Department\Actions\GetDepartmentByIdAction;
use App\Application\HRM\Department\Actions\CreateDepartmentAction;
use App\Application\HRM\Department\Actions\UpdateDepartmentAction;
use App\Application\HRM\Department\Actions\DeleteDepartmentAction;
use App\Application\HRM\Department\DTOs\DepartmentDTO;
use App\Infrastructure\HRM\Exports\DepartmentExport;
use App\Presentation\Http\Requests\HRM\StoreDepartmentRequest;
use App\Presentation\Http\Requests\HRM\UpdateDepartmentRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DepartmentController
{
    public function __construct(
        private readonly GetDepartmentListAction  $getListAction,
        private readonly GetDepartmentByIdAction  $getByIdAction,
        private readonly CreateDepartmentAction   $createAction,
        private readonly UpdateDepartmentAction   $updateAction,
        private readonly DeleteDepartmentAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/hrm/departments/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.hrm.departments.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/hrm/departments/create.blade.php */
    public function create(): View
    {
        return view('pages.hrm.departments.create');
    }

    /** STORE */
    public function store(StoreDepartmentRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(DepartmentDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.departments.index')
                ->with('success', 'Departments created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/hrm/departments/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.departments.show', ['department' => $entity]);
    }

    /** EDIT — resources/views/hrm/departments/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.departments.edit', ['department' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateDepartmentRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, DepartmentDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.departments.show', $id)
                ->with('success', 'Departments updated successfully.');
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
                ->route('hrm.departments.index')
                ->with('success', 'Departments deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.hrm.departments-detail', [
            'entity' => $entity,
            'title'  => 'Departments Report',
        ])->setPaper('a4', 'portrait')->download("departments-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.hrm.departments-list', [
            'items' => $data->items(),
            'title' => 'Departments List',
        ])->setPaper('a4', 'landscape')->download("departments-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new DepartmentExport($request->only(['search'])),
            "departments-export.xlsx"
        );
    }
}
