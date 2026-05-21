<?php

declare(strict_types=1);

namespace App\Presentation\Http\Controllers\Blade\HRM;

use App\Application\HRM\PerformanceReview\Actions\GetPerformanceReviewListAction;
use App\Application\HRM\PerformanceReview\Actions\GetPerformanceReviewByIdAction;
use App\Application\HRM\PerformanceReview\Actions\CreatePerformanceReviewAction;
use App\Application\HRM\PerformanceReview\Actions\UpdatePerformanceReviewAction;
use App\Application\HRM\PerformanceReview\Actions\DeletePerformanceReviewAction;
use App\Application\HRM\PerformanceReview\DTOs\PerformanceReviewDTO;
use App\Infrastructure\HRM\Exports\PerformanceReviewExport;
use App\Presentation\Http\Requests\HRM\StorePerformanceReviewRequest;
use App\Presentation\Http\Requests\HRM\UpdatePerformanceReviewRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PerformanceReviewController
{
    public function __construct(
        private readonly GetPerformanceReviewListAction  $getListAction,
        private readonly GetPerformanceReviewByIdAction  $getByIdAction,
        private readonly CreatePerformanceReviewAction   $createAction,
        private readonly UpdatePerformanceReviewAction   $updateAction,
        private readonly DeletePerformanceReviewAction   $deleteAction,
    ) {}

    /** INDEX — resources/views/hrm/performance_reviews/index.blade.php */
    public function index(Request $request): View
    {
        $filters  = $request->only(['search', 'sort', 'order', 'page']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginator = ($this->getListAction)($filters, $perPage);

        return view('pages.hrm.performance_reviews.index', [
            'paginator' => $paginator,
            'filters'   => array_merge($filters, ['per_page' => $perPage]),
        ]);
    }

    /** CREATE — resources/views/hrm/performance_reviews/create.blade.php */
    public function create(): View
    {
        return view('pages.hrm.performance_reviews.create');
    }

    /** STORE */
    public function store(StorePerformanceReviewRequest $request): RedirectResponse
    {
        try {
            ($this->createAction)(PerformanceReviewDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.performance-reviews.index')
                ->with('success', 'Performance Reviews created successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }

    /** SHOW — resources/views/hrm/performance_reviews/show.blade.php */
    public function show(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.performance_reviews.show', ['performanceReview' => $entity]);
    }

    /** EDIT — resources/views/hrm/performance_reviews/edit.blade.php */
    public function edit(int $id): View
    {
        $entity = ($this->getByIdAction)($id);
        return view('pages.hrm.performance_reviews.edit', ['performanceReview' => $entity]);
    }

    /** UPDATE */
    public function update(UpdatePerformanceReviewRequest $request, int $id): RedirectResponse
    {
        try {
            ($this->updateAction)($id, PerformanceReviewDTO::fromArray($request->validated()));
            return redirect()
                ->route('hrm.performance-reviews.show', $id)
                ->with('success', 'Performance Reviews updated successfully.');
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
                ->route('hrm.performance-reviews.index')
                ->with('success', 'Performance Reviews deleted successfully.');
        } catch (\Throwable $e) {
            return back()->withErrors(['general' => $e->getMessage()]);
        }
    }

    /** DOWNLOAD PDF — single entity detail */
    public function downloadPdf(int $id): Response
    {
        $entity = ($this->getByIdAction)($id);
        return Pdf::loadView('pdf.hrm.performance_reviews-detail', [
            'entity' => $entity,
            'title'  => 'Performance Reviews Report',
        ])->setPaper('a4', 'portrait')->download("performance_reviews-{$id}.pdf");
    }

    /** EXPORT PDF — list */
    public function exportPdf(Request $request): Response
    {
        $data = ($this->getListAction)($request->only(['search']), 9999);
        return Pdf::loadView('pdf.hrm.performance_reviews-list', [
            'items' => $data->items(),
            'title' => 'Performance Reviews List',
        ])->setPaper('a4', 'landscape')->download("performance_reviews-list.pdf");
    }

    /** EXPORT EXCEL */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new PerformanceReviewExport($request->only(['search'])),
            "performance_reviews-export.xlsx"
        );
    }
}
