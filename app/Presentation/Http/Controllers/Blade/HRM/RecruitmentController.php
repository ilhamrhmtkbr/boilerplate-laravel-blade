<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\HRM;

use App\Application\HRM\Recruitment\Actions\GetRecruitmentListAction;
use App\Application\HRM\Recruitment\Actions\GetRecruitmentByIdAction;
use App\Application\HRM\Recruitment\Actions\CreateRecruitmentAction;
use App\Application\HRM\Recruitment\Actions\UpdateRecruitmentAction;
use App\Application\HRM\Recruitment\Actions\DeleteRecruitmentAction;
use App\Application\HRM\Recruitment\DTOs\RecruitmentDTO;
use App\Infrastructure\HRM\Exports\RecruitmentExport;
use App\Presentation\Http\Requests\HRM\StoreRecruitmentRequest;
use App\Presentation\Http\Requests\HRM\UpdateRecruitmentRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class RecruitmentController
{
    public function __construct(
        private readonly GetRecruitmentListAction  $getListAction,
        private readonly GetRecruitmentByIdAction  $getByIdAction,
        private readonly CreateRecruitmentAction   $createAction,
        private readonly UpdateRecruitmentAction   $updateAction,
        private readonly DeleteRecruitmentAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/hrm/recruitments/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.hrm.recruitments.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/hrm/recruitments/create.blade.php */
    public function create(): View
    {
        return view('pages.hrm.recruitments.create');
    }

    /** STORE */
    public function store(StoreRecruitmentRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(RecruitmentDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.recruitments.index')
                ->with('success', 'Recruitments created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/hrm/recruitments/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.recruitments.show', ['recruitment' => $entity]);
    }

    /** EDIT — resources/views/hrm/recruitments/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.recruitments.edit', ['recruitment' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateRecruitmentRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, RecruitmentDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.recruitments.show', $id)
                ->with('success', 'Recruitments updated successfully.');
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
                ->route('hrm.recruitments.index')
                ->with('success', 'Recruitments deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.hrm.recruitments-detail', [
            'entity' => $entity,
            'title'  => 'Recruitments Report',
        ])->setPaper('a4', 'portrait')->download("recruitments-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.hrm.recruitments-list', [
            'items' => $data->items(),
            'title' => 'Recruitments List',
        ])->setPaper('a4', 'landscape')->download("recruitments-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new RecruitmentExport($request->only(['search'])),
            "recruitments-export.xlsx"
        );
    }
}
