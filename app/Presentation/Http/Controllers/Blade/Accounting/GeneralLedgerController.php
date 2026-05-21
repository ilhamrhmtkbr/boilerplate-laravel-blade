<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Accounting;

use App\Application\Accounting\GeneralLedger\Actions\GetGeneralLedgerListAction;
use App\Application\Accounting\GeneralLedger\Actions\GetGeneralLedgerByIdAction;
use App\Application\Accounting\GeneralLedger\Actions\CreateGeneralLedgerAction;
use App\Application\Accounting\GeneralLedger\Actions\UpdateGeneralLedgerAction;
use App\Application\Accounting\GeneralLedger\Actions\DeleteGeneralLedgerAction;
use App\Application\Accounting\GeneralLedger\DTOs\GeneralLedgerDTO;
use App\Infrastructure\Accounting\Exports\GeneralLedgerExport;
use App\Presentation\Http\Requests\Accounting\StoreGeneralLedgerRequest;
use App\Presentation\Http\Requests\Accounting\UpdateGeneralLedgerRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class GeneralLedgerController
{
    public function __construct(
        private readonly GetGeneralLedgerListAction  $getListAction,
        private readonly GetGeneralLedgerByIdAction  $getByIdAction,
        private readonly CreateGeneralLedgerAction   $createAction,
        private readonly UpdateGeneralLedgerAction   $updateAction,
        private readonly DeleteGeneralLedgerAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/accounting/general_ledgers/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.accounting.general_ledgers.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/accounting/general_ledgers/create.blade.php */
    public function create(): View
    {
        return view('pages.accounting.general_ledgers.create');
    }

    /** STORE */
    public function store(StoreGeneralLedgerRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(GeneralLedgerDTO::fromArray($request->validated()));
            return redirect()
                ->route('accounting.general-ledgers.index')
                ->with('success', 'General Ledgers created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/accounting/general_ledgers/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.accounting.general_ledgers.show', ['generalLedger' => $entity]);
    }

    /** EDIT — resources/views/accounting/general_ledgers/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.accounting.general_ledgers.edit', ['generalLedger' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateGeneralLedgerRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, GeneralLedgerDTO::fromArray($request->validated()));
            return redirect()
                ->route('accounting.general-ledgers.show', $id)
                ->with('success', 'General Ledgers updated successfully.');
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
                ->route('accounting.general-ledgers.index')
                ->with('success', 'General Ledgers deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.accounting.general_ledgers-detail', [
            'entity' => $entity,
            'title'  => 'General Ledgers Report',
        ])->setPaper('a4', 'portrait')->download("general_ledgers-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.accounting.general_ledgers-list', [
            'items' => $data->items(),
            'title' => 'General Ledgers List',
        ])->setPaper('a4', 'landscape')->download("general_ledgers-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new GeneralLedgerExport($request->only(['search'])),
            "general_ledgers-export.xlsx"
        );
    }
}
