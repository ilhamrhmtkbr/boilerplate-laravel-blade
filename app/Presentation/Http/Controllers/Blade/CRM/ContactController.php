<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\CRM;

use App\Application\CRM\Contact\Actions\GetContactListAction;
use App\Application\CRM\Contact\Actions\GetContactByIdAction;
use App\Application\CRM\Contact\Actions\CreateContactAction;
use App\Application\CRM\Contact\Actions\UpdateContactAction;
use App\Application\CRM\Contact\Actions\DeleteContactAction;
use App\Application\CRM\Contact\DTOs\ContactDTO;
use App\Infrastructure\CRM\Exports\ContactExport;
use App\Presentation\Http\Requests\CRM\StoreContactRequest;
use App\Presentation\Http\Requests\CRM\UpdateContactRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ContactController
{
    public function __construct(
        private readonly GetContactListAction  $getListAction,
        private readonly GetContactByIdAction  $getByIdAction,
        private readonly CreateContactAction   $createAction,
        private readonly UpdateContactAction   $updateAction,
        private readonly DeleteContactAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/crm/contacts/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.crm.contacts.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/crm/contacts/create.blade.php */
    public function create(): View
    {
        return view('pages.crm.contacts.create');
    }

    /** STORE */
    public function store(StoreContactRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(ContactDTO::fromArray($request->validated()));
            return redirect()
                ->route('crm.contacts.index')
                ->with('success', 'Contacts created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/crm/contacts/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.crm.contacts.show', ['contact' => $entity]);
    }

    /** EDIT — resources/views/crm/contacts/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.crm.contacts.edit', ['contact' => $entity]);
    }

    /** UPDATE */
    public function update(UpdateContactRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, ContactDTO::fromArray($request->validated()));
            return redirect()
                ->route('crm.contacts.show', $id)
                ->with('success', 'Contacts updated successfully.');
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
                ->route('crm.contacts.index')
                ->with('success', 'Contacts deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.crm.contacts-detail', [
            'entity' => $entity,
            'title'  => 'Contacts Report',
        ])->setPaper('a4', 'portrait')->download("contacts-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.crm.contacts-list', [
            'items' => $data->items(),
            'title' => 'Contacts List',
        ])->setPaper('a4', 'landscape')->download("contacts-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new ContactExport($request->only(['search'])),
            "contacts-export.xlsx"
        );
    }
}
