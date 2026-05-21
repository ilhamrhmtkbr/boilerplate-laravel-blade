<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Finance;

use App\Application\Finance\Currency\Actions\GetCurrencyListAction;
use App\Application\Finance\Currency\Actions\GetCurrencyByIdAction;
use App\Application\Finance\Currency\Actions\CreateCurrencyAction;
use App\Application\Finance\Currency\Actions\UpdateCurrencyAction;
use App\Application\Finance\Currency\Actions\DeleteCurrencyAction;
use App\Application\Finance\Currency\DTOs\CurrencyDTO;
use App\Infrastructure\Finance\Exports\CurrencyExport;
use App\Presentation\Http\Requests\Finance\StoreCurrencyRequest;
use App\Presentation\Http\Requests\Finance\UpdateCurrencyRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CurrencyController
{
    public function __construct(
        private readonly GetCurrencyListAction  $getListAction,
        private readonly GetCurrencyByIdAction  $getByIdAction,
        private readonly CreateCurrencyAction   $createAction,
        private readonly UpdateCurrencyAction   $updateAction,
        private readonly DeleteCurrencyAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/finance/currencies/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.finance.currencies.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/finance/currencies/create.blade.php */
    public function create(): View
    {
        return view('pages.finance.currencies.create');
    }

    /** STORE */
    public function store(StoreCurrencyRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(CurrencyDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.currencies.index')
                ->with('success', 'Currencies created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/finance/currencies/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.currencies.show', ['currency' => $entity]);
    }

    /** EDIT — resources/views/finance/currencies/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.currencies.edit', ['currency' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateCurrencyRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, CurrencyDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.currencies.show', $id)
                ->with('success', 'Currencies updated successfully.');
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
                ->route('finance.currencies.index')
                ->with('success', 'Currencies deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.finance.currencies-detail', [
            'entity' => $entity,
            'title'  => 'Currencies Report',
        ])->setPaper('a4', 'portrait')->download("currencies-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.finance.currencies-list', [
            'items' => $data->items(),
            'title' => 'Currencies List',
        ])->setPaper('a4', 'landscape')->download("currencies-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new CurrencyExport($request->only(['search'])),
            "currencies-export.xlsx"
        );
    }
}
