<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Procurement;

use App\Application\Procurement\GoodsReceipt\Actions\GetGoodsReceiptListAction;
use App\Application\Procurement\GoodsReceipt\Actions\GetGoodsReceiptByIdAction;
use App\Application\Procurement\GoodsReceipt\Actions\CreateGoodsReceiptAction;
use App\Application\Procurement\GoodsReceipt\Actions\UpdateGoodsReceiptAction;
use App\Application\Procurement\GoodsReceipt\Actions\DeleteGoodsReceiptAction;
use App\Application\Procurement\GoodsReceipt\DTOs\GoodsReceiptDTO;
use App\Infrastructure\Procurement\Exports\GoodsReceiptExport;
use App\Presentation\Http\Requests\Procurement\StoreGoodsReceiptRequest;
use App\Presentation\Http\Requests\Procurement\UpdateGoodsReceiptRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class GoodsReceiptController
{
    public function __construct(
        private readonly GetGoodsReceiptListAction  $getListAction,
        private readonly GetGoodsReceiptByIdAction  $getByIdAction,
        private readonly CreateGoodsReceiptAction   $createAction,
        private readonly UpdateGoodsReceiptAction   $updateAction,
        private readonly DeleteGoodsReceiptAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/procurement/goods_receipts/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.procurement.goods_receipts.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/procurement/goods_receipts/create.blade.php */
    public function create(): View
    {
        return view('pages.procurement.goods_receipts.create');
    }

    /** STORE */
    public function store(StoreGoodsReceiptRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(GoodsReceiptDTO::fromArray($request->validated()));
            return redirect()
                ->route('procurement.goods-receipts.index')
                ->with('success', 'Goods Receipts created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/procurement/goods_receipts/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.procurement.goods_receipts.show', ['goodsReceipt' => $entity]);
    }

    /** EDIT — resources/views/procurement/goods_receipts/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.procurement.goods_receipts.edit', ['goodsReceipt' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateGoodsReceiptRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, GoodsReceiptDTO::fromArray($request->validated()));
            return redirect()
                ->route('procurement.goods-receipts.show', $id)
                ->with('success', 'Goods Receipts updated successfully.');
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
                ->route('procurement.goods-receipts.index')
                ->with('success', 'Goods Receipts deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.procurement.goods_receipts-detail', [
            'entity' => $entity,
            'title'  => 'Goods Receipts Report',
        ])->setPaper('a4', 'portrait')->download("goods_receipts-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.procurement.goods_receipts-list', [
            'items' => $data->items(),
            'title' => 'Goods Receipts List',
        ])->setPaper('a4', 'landscape')->download("goods_receipts-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new GoodsReceiptExport($request->only(['search'])),
            "goods_receipts-export.xlsx"
        );
    }
}
