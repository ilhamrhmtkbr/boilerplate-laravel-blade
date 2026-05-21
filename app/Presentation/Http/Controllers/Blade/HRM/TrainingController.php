<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\HRM;

use App\Application\HRM\Training\Actions\GetTrainingListAction;
use App\Application\HRM\Training\Actions\GetTrainingByIdAction;
use App\Application\HRM\Training\Actions\CreateTrainingAction;
use App\Application\HRM\Training\Actions\UpdateTrainingAction;
use App\Application\HRM\Training\Actions\DeleteTrainingAction;
use App\Application\HRM\Training\DTOs\TrainingDTO;
use App\Infrastructure\HRM\Exports\TrainingExport;
use App\Presentation\Http\Requests\HRM\StoreTrainingRequest;
use App\Presentation\Http\Requests\HRM\UpdateTrainingRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TrainingController
{
    public function __construct(
        private readonly GetTrainingListAction  $getListAction,
        private readonly GetTrainingByIdAction  $getByIdAction,
        private readonly CreateTrainingAction   $createAction,
        private readonly UpdateTrainingAction   $updateAction,
        private readonly DeleteTrainingAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/hrm/trainings/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.hrm.trainings.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/hrm/trainings/create.blade.php */
    public function create(): View
    {
        return view('pages.hrm.trainings.create');
    }

    /** STORE */
    public function store(StoreTrainingRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(TrainingDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.trainings.index')
                ->with('success', 'Trainings created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/hrm/trainings/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.trainings.show', ['training' => $entity]);
    }

    /** EDIT — resources/views/hrm/trainings/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.trainings.edit', ['training' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateTrainingRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, TrainingDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.trainings.show', $id)
                ->with('success', 'Trainings updated successfully.');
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
                ->route('hrm.trainings.index')
                ->with('success', 'Trainings deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.hrm.trainings-detail', [
            'entity' => $entity,
            'title'  => 'Trainings Report',
        ])->setPaper('a4', 'portrait')->download("trainings-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.hrm.trainings-list', [
            'items' => $data->items(),
            'title' => 'Trainings List',
        ])->setPaper('a4', 'landscape')->download("trainings-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new TrainingExport($request->only(['search'])),
            "trainings-export.xlsx"
        );
    }
}
