<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Sales;

use App\Application\Sales\PriceList\Actions\GetPriceListListAction;
use App\Application\Sales\PriceList\Actions\GetPriceListByIdAction;
use App\Application\Sales\PriceList\Actions\CreatePriceListAction;
use App\Application\Sales\PriceList\Actions\UpdatePriceListAction;
use App\Application\Sales\PriceList\Actions\DeletePriceListAction;
use App\Application\Sales\PriceList\DTOs\PriceListDTO;
use App\Infrastructure\Sales\Exports\PriceListExport;
use App\Presentation\Http\Requests\Sales\StorePriceListRequest;
use App\Presentation\Http\Requests\Sales\UpdatePriceListRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PriceListController
{
    public function __construct(
        private readonly GetPriceListListAction  $getListAction,
        private readonly GetPriceListByIdAction  $getByIdAction,
        private readonly CreatePriceListAction   $createAction,
        private readonly UpdatePriceListAction   $updateAction,
        private readonly DeletePriceListAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/sales/price_lists/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.sales.price_lists.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/sales/price_lists/create.blade.php */
    public function create(): View
    {
        return view('pages.sales.price_lists.create');
    }

    /** STORE */
    public function store(StorePriceListRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(PriceListDTO::fromArray($request->validated()));
            return redirect()
                ->route('sales.price-lists.index')
                ->with('success', 'Price Lists created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/sales/price_lists/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.sales.price_lists.show', ['priceList' => $entity]);
    }

    /** EDIT — resources/views/sales/price_lists/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.sales.price_lists.edit', ['priceList' => $entity]);
    }

    /** UPDATE */
    public function update(UpdatePriceListRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, PriceListDTO::fromArray($request->validated()));
            return redirect()
                ->route('sales.price-lists.show', $id)
                ->with('success', 'Price Lists updated successfully.');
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
                ->route('sales.price-lists.index')
                ->with('success', 'Price Lists deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.sales.price_lists-detail', [
            'entity' => $entity,
            'title'  => 'Price Lists Report',
        ])->setPaper('a4', 'portrait')->download("price_lists-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.sales.price_lists-list', [
            'items' => $data->items(),
            'title' => 'Price Lists List',
        ])->setPaper('a4', 'landscape')->download("price_lists-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new PriceListExport($request->only(['search'])),
            "price_lists-export.xlsx"
        );
    }
}
