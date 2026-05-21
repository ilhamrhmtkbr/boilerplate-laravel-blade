<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\HRM;

use App\Application\HRM\Attendance\Actions\GetAttendanceListAction;
use App\Application\HRM\Attendance\Actions\GetAttendanceByIdAction;
use App\Application\HRM\Attendance\Actions\CreateAttendanceAction;
use App\Application\HRM\Attendance\Actions\UpdateAttendanceAction;
use App\Application\HRM\Attendance\Actions\DeleteAttendanceAction;
use App\Application\HRM\Attendance\DTOs\AttendanceDTO;
use App\Infrastructure\HRM\Exports\AttendanceExport;
use App\Presentation\Http\Requests\HRM\StoreAttendanceRequest;
use App\Presentation\Http\Requests\HRM\UpdateAttendanceRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AttendanceController
{
    public function __construct(
        private readonly GetAttendanceListAction  $getListAction,
        private readonly GetAttendanceByIdAction  $getByIdAction,
        private readonly CreateAttendanceAction   $createAction,
        private readonly UpdateAttendanceAction   $updateAction,
        private readonly DeleteAttendanceAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/hrm/attendances/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.hrm.attendances.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/hrm/attendances/create.blade.php */
    public function create(): View
    {
        return view('pages.hrm.attendances.create');
    }

    /** STORE */
    public function store(StoreAttendanceRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(AttendanceDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.attendances.index')
                ->with('success', 'Attendances created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/hrm/attendances/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.attendances.show', ['attendance' => $entity]);
    }

    /** EDIT — resources/views/hrm/attendances/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.attendances.edit', ['attendance' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateAttendanceRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, AttendanceDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.attendances.show', $id)
                ->with('success', 'Attendances updated successfully.');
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
                ->route('hrm.attendances.index')
                ->with('success', 'Attendances deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.hrm.attendances-detail', [
            'entity' => $entity,
            'title'  => 'Attendances Report',
        ])->setPaper('a4', 'portrait')->download("attendances-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.hrm.attendances-list', [
            'items' => $data->items(),
            'title' => 'Attendances List',
        ])->setPaper('a4', 'landscape')->download("attendances-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new AttendanceExport($request->only(['search'])),
            "attendances-export.xlsx"
        );
    }
}
