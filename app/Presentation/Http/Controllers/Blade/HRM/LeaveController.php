<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\HRM;

use App\Application\HRM\Leave\Actions\GetLeaveListAction;
use App\Application\HRM\Leave\Actions\GetLeaveByIdAction;
use App\Application\HRM\Leave\Actions\CreateLeaveAction;
use App\Application\HRM\Leave\Actions\UpdateLeaveAction;
use App\Application\HRM\Leave\Actions\DeleteLeaveAction;
use App\Application\HRM\Leave\DTOs\LeaveDTO;
use App\Infrastructure\HRM\Exports\LeaveExport;
use App\Presentation\Http\Requests\HRM\StoreLeaveRequest;
use App\Presentation\Http\Requests\HRM\UpdateLeaveRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LeaveController
{
    public function __construct(
        private readonly GetLeaveListAction  $getListAction,
        private readonly GetLeaveByIdAction  $getByIdAction,
        private readonly CreateLeaveAction   $createAction,
        private readonly UpdateLeaveAction   $updateAction,
        private readonly DeleteLeaveAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/hrm/leaves/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.hrm.leaves.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/hrm/leaves/create.blade.php */
    public function create(): View
    {
        return view('pages.hrm.leaves.create');
    }

    /** STORE */
    public function store(StoreLeaveRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(LeaveDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.leaves.index')
                ->with('success', 'Leaves created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/hrm/leaves/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.leaves.show', ['leave' => $entity]);
    }

    /** EDIT — resources/views/hrm/leaves/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.leaves.edit', ['leave' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateLeaveRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, LeaveDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.leaves.show', $id)
                ->with('success', 'Leaves updated successfully.');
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
                ->route('hrm.leaves.index')
                ->with('success', 'Leaves deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.hrm.leaves-detail', [
            'entity' => $entity,
            'title'  => 'Leaves Report',
        ])->setPaper('a4', 'portrait')->download("leaves-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.hrm.leaves-list', [
            'items' => $data->items(),
            'title' => 'Leaves List',
        ])->setPaper('a4', 'landscape')->download("leaves-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new LeaveExport($request->only(['search'])),
            "leaves-export.xlsx"
        );
    }
}
