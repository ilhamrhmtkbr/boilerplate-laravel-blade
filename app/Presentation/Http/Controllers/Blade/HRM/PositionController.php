<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\HRM;

use App\Application\HRM\Position\Actions\GetPositionListAction;
use App\Application\HRM\Position\Actions\GetPositionByIdAction;
use App\Application\HRM\Position\Actions\CreatePositionAction;
use App\Application\HRM\Position\Actions\UpdatePositionAction;
use App\Application\HRM\Position\Actions\DeletePositionAction;
use App\Application\HRM\Position\DTOs\PositionDTO;
use App\Infrastructure\HRM\Exports\PositionExport;
use App\Presentation\Http\Requests\HRM\StorePositionRequest;
use App\Presentation\Http\Requests\HRM\UpdatePositionRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PositionController
{
    public function __construct(
        private readonly GetPositionListAction  $getListAction,
        private readonly GetPositionByIdAction  $getByIdAction,
        private readonly CreatePositionAction   $createAction,
        private readonly UpdatePositionAction   $updateAction,
        private readonly DeletePositionAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/hrm/positions/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.hrm.positions.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/hrm/positions/create.blade.php */
    public function create(): View
    {
        return view('pages.hrm.positions.create');
    }

    /** STORE */
    public function store(StorePositionRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(PositionDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.positions.index')
                ->with('success', 'Positions created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/hrm/positions/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.positions.show', ['position' => $entity]);
    }

    /** EDIT — resources/views/hrm/positions/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.positions.edit', ['position' => $entity]);
    }

    /** UPDATE */
    public function update(UpdatePositionRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, PositionDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.positions.show', $id)
                ->with('success', 'Positions updated successfully.');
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
                ->route('hrm.positions.index')
                ->with('success', 'Positions deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.hrm.positions-detail', [
            'entity' => $entity,
            'title'  => 'Positions Report',
        ])->setPaper('a4', 'portrait')->download("positions-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.hrm.positions-list', [
            'items' => $data->items(),
            'title' => 'Positions List',
        ])->setPaper('a4', 'landscape')->download("positions-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new PositionExport($request->only(['search'])),
            "positions-export.xlsx"
        );
    }
}
