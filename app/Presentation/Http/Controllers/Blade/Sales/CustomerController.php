<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\Sales;

use App\Application\Sales\Customer\Actions\GetCustomerListAction;
use App\Application\Sales\Customer\Actions\GetCustomerByIdAction;
use App\Application\Sales\Customer\Actions\CreateCustomerAction;
use App\Application\Sales\Customer\Actions\UpdateCustomerAction;
use App\Application\Sales\Customer\Actions\DeleteCustomerAction;
use App\Application\Sales\Customer\DTOs\CustomerDTO;
use App\Infrastructure\Sales\Exports\CustomerExport;
use App\Presentation\Http\Requests\Sales\StoreCustomerRequest;
use App\Presentation\Http\Requests\Sales\UpdateCustomerRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CustomerController
{
    public function __construct(
        private readonly GetCustomerListAction  $getListAction,
        private readonly GetCustomerByIdAction  $getByIdAction,
        private readonly CreateCustomerAction   $createAction,
        private readonly UpdateCustomerAction   $updateAction,
        private readonly DeleteCustomerAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/sales/customers/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.sales.customers.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/sales/customers/create.blade.php */
    public function create(): View
    {
        return view('pages.sales.customers.create');
    }

    /** STORE */
    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(CustomerDTO::fromArray($request->validated()));
            return redirect()
                ->route('sales.customers.index')
                ->with('success', 'Customers created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/sales/customers/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.sales.customers.show', ['customer' => $entity]);
    }

    /** EDIT — resources/views/sales/customers/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.sales.customers.edit', ['customer' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateCustomerRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, CustomerDTO::fromArray($request->validated()));
            return redirect()
                ->route('sales.customers.show', $id)
                ->with('success', 'Customers updated successfully.');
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
                ->route('sales.customers.index')
                ->with('success', 'Customers deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.sales.customers-detail', [
            'entity' => $entity,
            'title'  => 'Customers Report',
        ])->setPaper('a4', 'portrait')->download("customers-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.sales.customers-list', [
            'items' => $data->items(),
            'title' => 'Customers List',
        ])->setPaper('a4', 'landscape')->download("customers-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new CustomerExport($request->only(['search'])),
            "customers-export.xlsx"
        );
    }
}
