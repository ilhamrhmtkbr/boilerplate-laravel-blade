<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Finance;

use App\Application\Finance\JournalEntry\Actions\GetJournalEntryListAction;
use App\Application\Finance\JournalEntry\Actions\GetJournalEntryByIdAction;
use App\Application\Finance\JournalEntry\Actions\CreateJournalEntryAction;
use App\Application\Finance\JournalEntry\Actions\UpdateJournalEntryAction;
use App\Application\Finance\JournalEntry\Actions\DeleteJournalEntryAction;
use App\Application\Finance\JournalEntry\DTOs\JournalEntryDTO;
use App\Infrastructure\Finance\Exports\JournalEntryExport;
use App\Presentation\Http\Requests\Finance\StoreJournalEntryRequest;
use App\Presentation\Http\Requests\Finance\UpdateJournalEntryRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class JournalEntryController
{
    public function __construct(
        private readonly GetJournalEntryListAction  $getListAction,
        private readonly GetJournalEntryByIdAction  $getByIdAction,
        private readonly CreateJournalEntryAction   $createAction,
        private readonly UpdateJournalEntryAction   $updateAction,
        private readonly DeleteJournalEntryAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/finance/journal_entries/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.finance.journal_entries.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/finance/journal_entries/create.blade.php */
    public function create(): View
    {
        return view('pages.finance.journal_entries.create');
    }

    /** STORE */
    public function store(StoreJournalEntryRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(JournalEntryDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.journal-entries.index')
                ->with('success', 'Journal Entries created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/finance/journal_entries/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.journal_entries.show', ['journalEntry' => $entity]);
    }

    /** EDIT — resources/views/finance/journal_entries/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.journal_entries.edit', ['journalEntry' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateJournalEntryRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, JournalEntryDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.journal-entries.show', $id)
                ->with('success', 'Journal Entries updated successfully.');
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
                ->route('finance.journal-entries.index')
                ->with('success', 'Journal Entries deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.finance.journal_entries-detail', [
            'entity' => $entity,
            'title'  => 'Journal Entries Report',
        ])->setPaper('a4', 'portrait')->download("journal_entries-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.finance.journal_entries-list', [
            'items' => $data->items(),
            'title' => 'Journal Entries List',
        ])->setPaper('a4', 'landscape')->download("journal_entries-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new JournalEntryExport($request->only(['search'])),
            "journal_entries-export.xlsx"
        );
    }
}
