<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Finance;

use App\Application\Finance\Payment\Actions\GetPaymentListAction;
use App\Application\Finance\Payment\Actions\GetPaymentByIdAction;
use App\Application\Finance\Payment\Actions\CreatePaymentAction;
use App\Application\Finance\Payment\Actions\UpdatePaymentAction;
use App\Application\Finance\Payment\Actions\DeletePaymentAction;
use App\Application\Finance\Payment\DTOs\PaymentDTO;
use App\Infrastructure\Finance\Exports\PaymentExport;
use App\Presentation\Http\Requests\Finance\StorePaymentRequest;
use App\Presentation\Http\Requests\Finance\UpdatePaymentRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PaymentController
{
    public function __construct(
        private readonly GetPaymentListAction  $getListAction,
        private readonly GetPaymentByIdAction  $getByIdAction,
        private readonly CreatePaymentAction   $createAction,
        private readonly UpdatePaymentAction   $updateAction,
        private readonly DeletePaymentAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/finance/payments/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.finance.payments.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/finance/payments/create.blade.php */
    public function create(): View
    {
        return view('pages.finance.payments.create');
    }

    /** STORE */
    public function store(StorePaymentRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(PaymentDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.payments.index')
                ->with('success', 'Payments created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/finance/payments/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.payments.show', ['payment' => $entity]);
    }

    /** EDIT — resources/views/finance/payments/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.finance.payments.edit', ['payment' => $entity]);
    }

    /** UPDATE */
    public function update(UpdatePaymentRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, PaymentDTO::fromArray($request->validated()));
            return redirect()
                ->route('finance.payments.show', $id)
                ->with('success', 'Payments updated successfully.');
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
                ->route('finance.payments.index')
                ->with('success', 'Payments deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.finance.payments-detail', [
            'entity' => $entity,
            'title'  => 'Payments Report',
        ])->setPaper('a4', 'portrait')->download("payments-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.finance.payments-list', [
            'items' => $data->items(),
            'title' => 'Payments List',
        ])->setPaper('a4', 'landscape')->download("payments-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new PaymentExport($request->only(['search'])),
            "payments-export.xlsx"
        );
    }
}
