<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Finance;

use App\Application\Finance\BankAccount\Actions\GetBankAccountListAction;
use App\Application\Finance\BankAccount\Actions\GetBankAccountByIdAction;
use App\Application\Finance\BankAccount\Actions\CreateBankAccountAction;
use App\Application\Finance\BankAccount\Actions\UpdateBankAccountAction;
use App\Application\Finance\BankAccount\Actions\DeleteBankAccountAction;
use App\Application\Finance\BankAccount\DTOs\BankAccountDTO;
use App\Infrastructure\Finance\Exports\BankAccountExport;
use App\Presentation\Http\Requests\Finance\StoreBankAccountRequest;
use App\Presentation\Http\Requests\Finance\UpdateBankAccountRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BankAccountController
{
    public function __construct(
        private readonly GetBankAccountListAction  $getListAction,
        private readonly GetBankAccountByIdAction  $getByIdAction,
        private readonly CreateBankAccountAction   $createAction,
        private readonly UpdateBankAccountAction   $updateAction,
        private readonly DeleteBankAccountAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/finance/bank_accounts/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.finance.bank_accounts.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/finance/bank_accounts/create.blade.php */
    public function create(): View
    {
        return view('pages.finance.bank_accounts.create');
    }

    /** STORE */
    public function store(StoreBankAccountRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(BankAccountDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.bank-accounts.index')
                ->with('success', 'Bank Accounts created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/finance/bank_accounts/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.bank_accounts.show', ['bankAccount' => $entity]);
    }

    /** EDIT — resources/views/finance/bank_accounts/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.bank_accounts.edit', ['bankAccount' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateBankAccountRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, BankAccountDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.bank-accounts.show', $id)
                ->with('success', 'Bank Accounts updated successfully.');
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
                ->route('finance.bank-accounts.index')
                ->with('success', 'Bank Accounts deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.finance.bank_accounts-detail', [
            'entity' => $entity,
            'title'  => 'Bank Accounts Report',
        ])->setPaper('a4', 'portrait')->download("bank_accounts-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.finance.bank_accounts-list', [
            'items' => $data->items(),
            'title' => 'Bank Accounts List',
        ])->setPaper('a4', 'landscape')->download("bank_accounts-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new BankAccountExport($request->only(['search'])),
            "bank_accounts-export.xlsx"
        );
    }
}
