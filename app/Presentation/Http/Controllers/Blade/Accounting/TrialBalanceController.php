<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Accounting;

use App\Application\Accounting\TrialBalance\Actions\GetTrialBalanceListAction;
use App\Application\Accounting\TrialBalance\Actions\GetTrialBalanceByIdAction;
use App\Application\Accounting\TrialBalance\Actions\CreateTrialBalanceAction;
use App\Application\Accounting\TrialBalance\Actions\UpdateTrialBalanceAction;
use App\Application\Accounting\TrialBalance\Actions\DeleteTrialBalanceAction;
use App\Application\Accounting\TrialBalance\DTOs\TrialBalanceDTO;
use App\Infrastructure\Accounting\Exports\TrialBalanceExport;
use App\Presentation\Http\Requests\Accounting\StoreTrialBalanceRequest;
use App\Presentation\Http\Requests\Accounting\UpdateTrialBalanceRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TrialBalanceController
{
    public function __construct(
        private readonly GetTrialBalanceListAction  $getListAction,
        private readonly GetTrialBalanceByIdAction  $getByIdAction,
        private readonly CreateTrialBalanceAction   $createAction,
        private readonly UpdateTrialBalanceAction   $updateAction,
        private readonly DeleteTrialBalanceAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/accounting/trial_balances/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.accounting.trial_balances.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/accounting/trial_balances/create.blade.php */
    public function create(): View
    {
        return view('pages.accounting.trial_balances.create');
    }

    /** STORE */
    public function store(StoreTrialBalanceRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(TrialBalanceDTO::fromArray($request->validated()));
            return redirect()
                ->route('accounting.trial-balances.index')
                ->with('success', 'Trial Balances created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/accounting/trial_balances/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.accounting.trial_balances.show', ['trialBalance' => $entity]);
    }

    /** EDIT — resources/views/accounting/trial_balances/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.accounting.trial_balances.edit', ['trialBalance' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateTrialBalanceRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, TrialBalanceDTO::fromArray($request->validated()));
            return redirect()
                ->route('accounting.trial-balances.show', $id)
                ->with('success', 'Trial Balances updated successfully.');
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
                ->route('accounting.trial-balances.index')
                ->with('success', 'Trial Balances deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.accounting.trial_balances-detail', [
            'entity' => $entity,
            'title'  => 'Trial Balances Report',
        ])->setPaper('a4', 'portrait')->download("trial_balances-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.accounting.trial_balances-list', [
            'items' => $data->items(),
            'title' => 'Trial Balances List',
        ])->setPaper('a4', 'landscape')->download("trial_balances-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new TrialBalanceExport($request->only(['search'])),
            "trial_balances-export.xlsx"
        );
    }
}
