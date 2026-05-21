<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Inventory;

use App\Application\Inventory\UnitOfMeasure\Actions\GetUnitOfMeasureListAction;
use App\Application\Inventory\UnitOfMeasure\Actions\GetUnitOfMeasureByIdAction;
use App\Application\Inventory\UnitOfMeasure\Actions\CreateUnitOfMeasureAction;
use App\Application\Inventory\UnitOfMeasure\Actions\UpdateUnitOfMeasureAction;
use App\Application\Inventory\UnitOfMeasure\Actions\DeleteUnitOfMeasureAction;
use App\Application\Inventory\UnitOfMeasure\DTOs\UnitOfMeasureDTO;
use App\Infrastructure\Inventory\Exports\UnitOfMeasureExport;
use App\Presentation\Http\Requests\Inventory\StoreUnitOfMeasureRequest;
use App\Presentation\Http\Requests\Inventory\UpdateUnitOfMeasureRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class UnitOfMeasureController
{
    public function __construct(
        private readonly GetUnitOfMeasureListAction  $getListAction,
        private readonly GetUnitOfMeasureByIdAction  $getByIdAction,
        private readonly CreateUnitOfMeasureAction   $createAction,
        private readonly UpdateUnitOfMeasureAction   $updateAction,
        private readonly DeleteUnitOfMeasureAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/inventory/unit_of_measures/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.inventory.unit_of_measures.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/inventory/unit_of_measures/create.blade.php */
    public function create(): View
    {
        return view('pages.inventory.unit_of_measures.create');
    }

    /** STORE */
    public function store(StoreUnitOfMeasureRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(UnitOfMeasureDTO::fromArray($request->validated()));
            return redirect()
                ->route('inventory.unit-of-measures.index')
                ->with('success', 'Unit Of Measures created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/inventory/unit_of_measures/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.inventory.unit_of_measures.show', ['unitOfMeasure' => $entity]);
    }

    /** EDIT — resources/views/inventory/unit_of_measures/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.inventory.unit_of_measures.edit', ['unitOfMeasure' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateUnitOfMeasureRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, UnitOfMeasureDTO::fromArray($request->validated()));
            return redirect()
                ->route('inventory.unit-of-measures.show', $id)
                ->with('success', 'Unit Of Measures updated successfully.');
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
                ->route('inventory.unit-of-measures.index')
                ->with('success', 'Unit Of Measures deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.inventory.unit_of_measures-detail', [
            'entity' => $entity,
            'title'  => 'Unit Of Measures Report',
        ])->setPaper('a4', 'portrait')->download("unit_of_measures-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.inventory.unit_of_measures-list', [
            'items' => $data->items(),
            'title' => 'Unit Of Measures List',
        ])->setPaper('a4', 'landscape')->download("unit_of_measures-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new UnitOfMeasureExport($request->only(['search'])),
            "unit_of_measures-export.xlsx"
        );
    }
}
