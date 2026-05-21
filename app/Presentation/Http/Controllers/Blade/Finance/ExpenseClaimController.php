<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Finance;

use App\Application\Finance\ExpenseClaim\Actions\GetExpenseClaimListAction;
use App\Application\Finance\ExpenseClaim\Actions\GetExpenseClaimByIdAction;
use App\Application\Finance\ExpenseClaim\Actions\CreateExpenseClaimAction;
use App\Application\Finance\ExpenseClaim\Actions\UpdateExpenseClaimAction;
use App\Application\Finance\ExpenseClaim\Actions\DeleteExpenseClaimAction;
use App\Application\Finance\ExpenseClaim\DTOs\ExpenseClaimDTO;
use App\Infrastructure\Finance\Exports\ExpenseClaimExport;
use App\Presentation\Http\Requests\Finance\StoreExpenseClaimRequest;
use App\Presentation\Http\Requests\Finance\UpdateExpenseClaimRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExpenseClaimController
{
    public function __construct(
        private readonly GetExpenseClaimListAction  $getListAction,
        private readonly GetExpenseClaimByIdAction  $getByIdAction,
        private readonly CreateExpenseClaimAction   $createAction,
        private readonly UpdateExpenseClaimAction   $updateAction,
        private readonly DeleteExpenseClaimAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/finance/expense_claims/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.finance.expense_claims.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/finance/expense_claims/create.blade.php */
    public function create(): View
    {
        return view('pages.finance.expense_claims.create');
    }

    /** STORE */
    public function store(StoreExpenseClaimRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(ExpenseClaimDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.expense-claims.index')
                ->with('success', 'Expense Claims created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/finance/expense_claims/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.expense_claims.show', ['expenseClaim' => $entity]);
    }

    /** EDIT — resources/views/finance/expense_claims/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.expense_claims.edit', ['expenseClaim' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateExpenseClaimRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, ExpenseClaimDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.expense-claims.show', $id)
                ->with('success', 'Expense Claims updated successfully.');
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
                ->route('finance.expense-claims.index')
                ->with('success', 'Expense Claims deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.finance.expense_claims-detail', [
            'entity' => $entity,
            'title'  => 'Expense Claims Report',
        ])->setPaper('a4', 'portrait')->download("expense_claims-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.finance.expense_claims-list', [
            'items' => $data->items(),
            'title' => 'Expense Claims List',
        ])->setPaper('a4', 'landscape')->download("expense_claims-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new ExpenseClaimExport($request->only(['search'])),
            "expense_claims-export.xlsx"
        );
    }
}
