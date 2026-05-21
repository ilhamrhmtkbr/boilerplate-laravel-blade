<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Finance;

use App\Application\Finance\Account\Actions\GetAccountListAction;
use App\Application\Finance\Account\Actions\GetAccountByIdAction;
use App\Application\Finance\Account\Actions\CreateAccountAction;
use App\Application\Finance\Account\Actions\UpdateAccountAction;
use App\Application\Finance\Account\Actions\DeleteAccountAction;
use App\Application\Finance\Account\DTOs\AccountDTO;
use App\Infrastructure\Finance\Exports\AccountExport;
use App\Presentation\Http\Requests\Finance\StoreAccountRequest;
use App\Presentation\Http\Requests\Finance\UpdateAccountRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AccountController
{
    public function __construct(
        private readonly GetAccountListAction  $getListAction,
        private readonly GetAccountByIdAction  $getByIdAction,
        private readonly CreateAccountAction   $createAction,
        private readonly UpdateAccountAction   $updateAction,
        private readonly DeleteAccountAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/finance/accounts/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.finance.accounts.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/finance/accounts/create.blade.php */
    public function create(): View
    {
        return view('pages.finance.accounts.create');
    }

    /** STORE */
    public function store(StoreAccountRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(AccountDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.accounts.index')
                ->with('success', 'Accounts created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/finance/accounts/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.accounts.show', ['account' => $entity]);
    }

    /** EDIT — resources/views/finance/accounts/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.accounts.edit', ['account' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateAccountRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, AccountDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.accounts.show', $id)
                ->with('success', 'Accounts updated successfully.');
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
                ->route('finance.accounts.index')
                ->with('success', 'Accounts deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.finance.accounts-detail', [
            'entity' => $entity,
            'title'  => 'Accounts Report',
        ])->setPaper('a4', 'portrait')->download("accounts-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.finance.accounts-list', [
            'items' => $data->items(),
            'title' => 'Accounts List',
        ])->setPaper('a4', 'landscape')->download("accounts-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new AccountExport($request->only(['search'])),
            "accounts-export.xlsx"
        );
    }
}
