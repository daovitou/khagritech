<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\Inquiry\BulkDeleteInquiryRequest;
use App\Http\Requests\Admin\Inquiry\BulkDestroyInquiryRequest;
use App\Http\Requests\Admin\Inquiry\DeleteInquiryRequest;
use App\Http\Requests\Admin\Inquiry\DestroyInquiryRequest;
use App\Http\Requests\Admin\Inquiry\ReorderInquiryRequest;
use App\Http\Requests\Admin\Inquiry\RestoreInquiryRequest;
use App\Http\Requests\Admin\Inquiry\StoreInquiryRequest;
use App\Http\Requests\Admin\Inquiry\UpdateInquiryRequest;
use App\Http\Resources\InquiryResource;
use App\Http\Resources\ProductResource;
use App\Models\Inquiry;
use App\Models\Product;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InquiryController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $this->authorizeView($request, Inquiry::class);

        $query = $this->applyTrashedFilter(
            Inquiry::query()->with(['product.translations']),
            $request,
        );
        $this->applySort($query, $request, ['row_no', 'full_name', 'inquiry_type', 'status', 'created_at'], 'created_at', 'desc');

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('full_name', $like)
                    ->orWhereLike('phone', $like)
                    ->orWhereLike('subject', $like);
            });
        }

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }

        return Inertia::render('Admin/Inquiries/Index', [
            'inquiries' => $this->paginatedPayload($query->paginate(12)->withQueryString(), InquiryResource::class),
            'products' => ProductResource::collection(Product::query()->with('translations')->ordered()->get())->resolve(),
            'filters' => [
                'search' => $search,
                'status' => $status,
                'trashed' => $request->string('trashed', 'without')->toString(),
                'sort' => $request->string('sort')->toString(),
                'dir' => $request->string('dir')->toString(),
            ],
            'trashedCount' => Inquiry::onlyTrashed()->count(),
        ]);
    }

    public function store(StoreInquiryRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $inquiry = Inquiry::query()->create($request->validated());
        $logger->logModel('create', $inquiry);

        return back()->with('success', 'Inquiry created successfully.');
    }

    public function update(UpdateInquiryRequest $request, string $id, ActivityLogger $logger): RedirectResponse
    {
        $inquiry = Inquiry::withTrashed()->findOrFail($id);
        $inquiry->update($request->validated());
        $logger->logModel('update', $inquiry, ['status' => $inquiry->status]);

        return back()->with('success', 'Inquiry updated successfully.');
    }

    public function delete(DeleteInquiryRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->softDelete(Inquiry::query()->findOrFail($id));

        return back()->with('success', 'Inquiry moved to Trash.');
    }

    public function restore(RestoreInquiryRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->restore(Inquiry::onlyTrashed()->findOrFail($id));

        return back()->with('success', 'Inquiry restored.');
    }

    public function destroy(DestroyInquiryRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->forceDestroy(Inquiry::withTrashed()->findOrFail($id));

        return back()->with('success', 'Inquiry permanently deleted.');
    }

    public function bulkDelete(BulkDeleteInquiryRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkSoftDelete(Inquiry::class, $ids);

        return back()->with('success', 'Selected inquiries moved to Trash.');
    }

    public function bulkDestroy(BulkDestroyInquiryRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkForceDestroy(Inquiry::class, $ids);

        return back()->with('success', 'Selected inquiries permanently deleted.');
    }

    public function reorder(ReorderInquiryRequest $request): RedirectResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(Inquiry::class, $items);

        return back()->with('success', 'Inquiry order updated.');
    }
}
