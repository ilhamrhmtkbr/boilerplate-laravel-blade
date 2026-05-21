<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\HRM;

use App\Application\HRM\Contract\Actions\GetContractListAction;
use App\Application\HRM\Contract\Actions\GetContractByIdAction;
use App\Application\HRM\Contract\Actions\CreateContractAction;
use App\Application\HRM\Contract\Actions\UpdateContractAction;
use App\Application\HRM\Contract\Actions\DeleteContractAction;
use App\Application\HRM\Contract\DTOs\ContractDTO;
use App\Infrastructure\HRM\Exports\ContractExport;
use App\Presentation\Http\Requests\HRM\StoreContractRequest;
use App\Presentation\Http\Requests\HRM\UpdateContractRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ContractController
{
    public function __construct(
        private readonly GetContractListAction  $getListAction,
        private readonly GetContractByIdAction  $getByIdAction,
        private readonly CreateContractAction   $createAction,
        private readonly UpdateContractAction   $updateAction,
        private readonly DeleteContractAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/hrm/contracts/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.hrm.contracts.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/hrm/contracts/create.blade.php */
    public function create(): View
    {
        return view('pages.hrm.contracts.create');
    }

    /** STORE */
    public function store(StoreContractRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(ContractDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.contracts.index')
                ->with('success', 'Contracts created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/hrm/contracts/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.contracts.show', ['contract' => $entity]);
    }

    /** EDIT — resources/views/hrm/contracts/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.contracts.edit', ['contract' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateContractRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, ContractDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.contracts.show', $id)
                ->with('success', 'Contracts updated successfully.');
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
                ->route('hrm.contracts.index')
                ->with('success', 'Contracts deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.hrm.contracts-detail', [
            'entity' => $entity,
            'title'  => 'Contracts Report',
        ])->setPaper('a4', 'portrait')->download("contracts-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.hrm.contracts-list', [
            'items' => $data->items(),
            'title' => 'Contracts List',
        ])->setPaper('a4', 'landscape')->download("contracts-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new ContractExport($request->only(['search'])),
            "contracts-export.xlsx"
        );
    }
}
