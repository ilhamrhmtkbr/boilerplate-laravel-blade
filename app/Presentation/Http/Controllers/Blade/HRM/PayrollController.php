<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\HRM;

use App\Application\HRM\Payroll\Actions\GetPayrollListAction;
use App\Application\HRM\Payroll\Actions\GetPayrollByIdAction;
use App\Application\HRM\Payroll\Actions\CreatePayrollAction;
use App\Application\HRM\Payroll\Actions\UpdatePayrollAction;
use App\Application\HRM\Payroll\Actions\DeletePayrollAction;
use App\Application\HRM\Payroll\DTOs\PayrollDTO;
use App\Infrastructure\HRM\Exports\PayrollExport;
use App\Presentation\Http\Requests\HRM\StorePayrollRequest;
use App\Presentation\Http\Requests\HRM\UpdatePayrollRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PayrollController
{
    public function __construct(
        private readonly GetPayrollListAction  $getListAction,
        private readonly GetPayrollByIdAction  $getByIdAction,
        private readonly CreatePayrollAction   $createAction,
        private readonly UpdatePayrollAction   $updateAction,
        private readonly DeletePayrollAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/hrm/payrolls/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.hrm.payrolls.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/hrm/payrolls/create.blade.php */
    public function create(): View
    {
        return view('pages.hrm.payrolls.create');
    }

    /** STORE */
    public function store(StorePayrollRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(PayrollDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.payrolls.index')
                ->with('success', 'Payrolls created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/hrm/payrolls/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.payrolls.show', ['payroll' => $entity]);
    }

    /** EDIT — resources/views/hrm/payrolls/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.payrolls.edit', ['payroll' => $entity]);
    }

    /** UPDATE */
    public function update(UpdatePayrollRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, PayrollDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.payrolls.show', $id)
                ->with('success', 'Payrolls updated successfully.');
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
                ->route('hrm.payrolls.index')
                ->with('success', 'Payrolls deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.hrm.payrolls-detail', [
            'entity' => $entity,
            'title'  => 'Payrolls Report',
        ])->setPaper('a4', 'portrait')->download("payrolls-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.hrm.payrolls-list', [
            'items' => $data->items(),
            'title' => 'Payrolls List',
        ])->setPaper('a4', 'landscape')->download("payrolls-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new PayrollExport($request->only(['search'])),
            "payrolls-export.xlsx"
        );
    }
}
