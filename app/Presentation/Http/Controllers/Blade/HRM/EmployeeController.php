<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\HRM;

use App\Application\HRM\Employee\Actions\GetEmployeeListAction;
use App\Application\HRM\Employee\Actions\GetEmployeeByIdAction;
use App\Application\HRM\Employee\Actions\CreateEmployeeAction;
use App\Application\HRM\Employee\Actions\UpdateEmployeeAction;
use App\Application\HRM\Employee\Actions\DeleteEmployeeAction;
use App\Application\HRM\Employee\DTOs\EmployeeDTO;
use App\Infrastructure\HRM\Exports\EmployeeExport;
use App\Presentation\Http\Requests\HRM\StoreEmployeeRequest;
use App\Presentation\Http\Requests\HRM\UpdateEmployeeRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class EmployeeController
{
    public function __construct(
        private readonly GetEmployeeListAction  $getListAction,
        private readonly GetEmployeeByIdAction  $getByIdAction,
        private readonly CreateEmployeeAction   $createAction,
        private readonly UpdateEmployeeAction   $updateAction,
        private readonly DeleteEmployeeAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/hrm/employees/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.hrm.employees.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/hrm/employees/create.blade.php */
    public function create(): View
    {
        return view('pages.hrm.employees.create');
    }

    /** STORE */
    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(EmployeeDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.employees.index')
                ->with('success', 'Employees created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/hrm/employees/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.employees.show', ['employee' => $entity]);
    }

    /** EDIT — resources/views/hrm/employees/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.employees.edit', ['employee' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateEmployeeRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, EmployeeDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.employees.show', $id)
                ->with('success', 'Employees updated successfully.');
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
                ->route('hrm.employees.index')
                ->with('success', 'Employees deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.hrm.employees-detail', [
            'entity' => $entity,
            'title'  => 'Employees Report',
        ])->setPaper('a4', 'portrait')->download("employees-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.hrm.employees-list', [
            'items' => $data->items(),
            'title' => 'Employees List',
        ])->setPaper('a4', 'landscape')->download("employees-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new EmployeeExport($request->only(['search'])),
            "employees-export.xlsx"
        );
    }
}
