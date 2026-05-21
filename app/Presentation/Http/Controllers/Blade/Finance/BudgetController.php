<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Finance;

use App\Application\Finance\Budget\Actions\GetBudgetListAction;
use App\Application\Finance\Budget\Actions\GetBudgetByIdAction;
use App\Application\Finance\Budget\Actions\CreateBudgetAction;
use App\Application\Finance\Budget\Actions\UpdateBudgetAction;
use App\Application\Finance\Budget\Actions\DeleteBudgetAction;
use App\Application\Finance\Budget\DTOs\BudgetDTO;
use App\Infrastructure\Finance\Exports\BudgetExport;
use App\Presentation\Http\Requests\Finance\StoreBudgetRequest;
use App\Presentation\Http\Requests\Finance\UpdateBudgetRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BudgetController
{
    public function __construct(
        private readonly GetBudgetListAction  $getListAction,
        private readonly GetBudgetByIdAction  $getByIdAction,
        private readonly CreateBudgetAction   $createAction,
        private readonly UpdateBudgetAction   $updateAction,
        private readonly DeleteBudgetAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/finance/budgets/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.finance.budgets.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/finance/budgets/create.blade.php */
    public function create(): View
    {
        return view('pages.finance.budgets.create');
    }

    /** STORE */
    public function store(StoreBudgetRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(BudgetDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.budgets.index')
                ->with('success', 'Budgets created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/finance/budgets/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.budgets.show', ['budget' => $entity]);
    }

    /** EDIT — resources/views/finance/budgets/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.budgets.edit', ['budget' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateBudgetRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, BudgetDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.budgets.show', $id)
                ->with('success', 'Budgets updated successfully.');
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
                ->route('finance.budgets.index')
                ->with('success', 'Budgets deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.finance.budgets-detail', [
            'entity' => $entity,
            'title'  => 'Budgets Report',
        ])->setPaper('a4', 'portrait')->download("budgets-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.finance.budgets-list', [
            'items' => $data->items(),
            'title' => 'Budgets List',
        ])->setPaper('a4', 'landscape')->download("budgets-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new BudgetExport($request->only(['search'])),
            "budgets-export.xlsx"
        );
    }
}
