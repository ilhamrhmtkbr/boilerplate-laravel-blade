<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\HRM;

use App\Application\HRM\Payslip\Actions\GetPayslipListAction;
use App\Application\HRM\Payslip\Actions\GetPayslipByIdAction;
use App\Application\HRM\Payslip\Actions\CreatePayslipAction;
use App\Application\HRM\Payslip\Actions\UpdatePayslipAction;
use App\Application\HRM\Payslip\Actions\DeletePayslipAction;
use App\Application\HRM\Payslip\DTOs\PayslipDTO;
use App\Infrastructure\HRM\Exports\PayslipExport;
use App\Presentation\Http\Requests\HRM\StorePayslipRequest;
use App\Presentation\Http\Requests\HRM\UpdatePayslipRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PayslipController
{
    public function __construct(
        private readonly GetPayslipListAction  $getListAction,
        private readonly GetPayslipByIdAction  $getByIdAction,
        private readonly CreatePayslipAction   $createAction,
        private readonly UpdatePayslipAction   $updateAction,
        private readonly DeletePayslipAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/hrm/payslips/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.hrm.payslips.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/hrm/payslips/create.blade.php */
    public function create(): View
    {
        return view('pages.hrm.payslips.create');
    }

    /** STORE */
    public function store(StorePayslipRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(PayslipDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.payslips.index')
                ->with('success', 'Payslips created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/hrm/payslips/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.payslips.show', ['payslip' => $entity]);
    }

    /** EDIT — resources/views/hrm/payslips/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.payslips.edit', ['payslip' => $entity]);
    }

    /** UPDATE */
    public function update(UpdatePayslipRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, PayslipDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.payslips.show', $id)
                ->with('success', 'Payslips updated successfully.');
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
                ->route('hrm.payslips.index')
                ->with('success', 'Payslips deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.hrm.payslips-detail', [
            'entity' => $entity,
            'title'  => 'Payslips Report',
        ])->setPaper('a4', 'portrait')->download("payslips-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.hrm.payslips-list', [
            'items' => $data->items(),
            'title' => 'Payslips List',
        ])->setPaper('a4', 'landscape')->download("payslips-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new PayslipExport($request->only(['search'])),
            "payslips-export.xlsx"
        );
    }
}
