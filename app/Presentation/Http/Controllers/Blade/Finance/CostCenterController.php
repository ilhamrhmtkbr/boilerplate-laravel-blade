<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Finance;

use App\Application\Finance\CostCenter\Actions\GetCostCenterListAction;
use App\Application\Finance\CostCenter\Actions\GetCostCenterByIdAction;
use App\Application\Finance\CostCenter\Actions\CreateCostCenterAction;
use App\Application\Finance\CostCenter\Actions\UpdateCostCenterAction;
use App\Application\Finance\CostCenter\Actions\DeleteCostCenterAction;
use App\Application\Finance\CostCenter\DTOs\CostCenterDTO;
use App\Infrastructure\Finance\Exports\CostCenterExport;
use App\Presentation\Http\Requests\Finance\StoreCostCenterRequest;
use App\Presentation\Http\Requests\Finance\UpdateCostCenterRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CostCenterController
{
    public function __construct(
        private readonly GetCostCenterListAction  $getListAction,
        private readonly GetCostCenterByIdAction  $getByIdAction,
        private readonly CreateCostCenterAction   $createAction,
        private readonly UpdateCostCenterAction   $updateAction,
        private readonly DeleteCostCenterAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/finance/cost_centers/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.finance.cost_centers.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/finance/cost_centers/create.blade.php */
    public function create(): View
    {
        return view('pages.finance.cost_centers.create');
    }

    /** STORE */
    public function store(StoreCostCenterRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(CostCenterDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.cost-centers.index')
                ->with('success', 'Cost Centers created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/finance/cost_centers/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.cost_centers.show', ['costCenter' => $entity]);
    }

    /** EDIT — resources/views/finance/cost_centers/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.cost_centers.edit', ['costCenter' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateCostCenterRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, CostCenterDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.cost-centers.show', $id)
                ->with('success', 'Cost Centers updated successfully.');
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
                ->route('finance.cost-centers.index')
                ->with('success', 'Cost Centers deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.finance.cost_centers-detail', [
            'entity' => $entity,
            'title'  => 'Cost Centers Report',
        ])->setPaper('a4', 'portrait')->download("cost_centers-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.finance.cost_centers-list', [
            'items' => $data->items(),
            'title' => 'Cost Centers List',
        ])->setPaper('a4', 'landscape')->download("cost_centers-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new CostCenterExport($request->only(['search'])),
            "cost_centers-export.xlsx"
        );
    }
}
