<?php

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Requests\Admin\Inquiry\BulkDeleteInquiryRequest;
use App\Http\Requests\Admin\Inquiry\BulkDestroyInquiryRequest;
use App\Http\Requests\Admin\Inquiry\DeleteInquiryRequest;
use App\Http\Requests\Admin\Inquiry\DestroyInquiryRequest;
use App\Http\Requests\Admin\Inquiry\ReorderInquiryRequest;
use App\Http\Requests\Admin\Inquiry\RestoreInquiryRequest;
use App\Http\Requests\Admin\Inquiry\StoreInquiryRequest;
use App\Http\Requests\Admin\Inquiry\UpdateInquiryRequest;
use App\Http\Resources\InquiryResource;
use App\Models\Inquiry;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ManageInquiryController extends BaseManageApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorizeView($request, Inquiry::class);

        $query = $this->applyTrashedFilter(
            Inquiry::query()->with(['product.translations']),
            $request,
        )->ordered();

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('full_name', $like)
                    ->orWhereLike('phone', $like)
                    ->orWhereLike('subject', $like);
            });
        }

        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        return $this->paginatedResponse($query->paginate($perPage), InquiryResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $this->authorizeView($request, Inquiry::class);

        $inquiry = Inquiry::withTrashed()->with(['product.translations'])->findOrFail($id);

        return $this->successResponse((new InquiryResource($inquiry))->resolve());
    }

    public function store(StoreInquiryRequest $request, ActivityLogger $logger): JsonResponse
    {
        $inquiry = Inquiry::query()->create($request->validated());
        $logger->logModel('create', $inquiry);

        return $this->successResponse((new InquiryResource($inquiry->load('product.translations')))->resolve(), 'Inquiry created.', 201);
    }

    public function update(UpdateInquiryRequest $request, string $id, ActivityLogger $logger): JsonResponse
    {
        $inquiry = Inquiry::withTrashed()->findOrFail($id);
        $inquiry->update($request->validated());
        $logger->logModel('update', $inquiry, ['status' => $inquiry->status]);

        return $this->successResponse((new InquiryResource($inquiry->load('product.translations')))->resolve(), 'Inquiry updated.');
    }

    public function delete(DeleteInquiryRequest $request, string $id): JsonResponse
    {
        $inquiry = Inquiry::query()->findOrFail($id);
        $this->lifecycle->softDelete($inquiry);

        return $this->successResponse(message: 'Inquiry moved to trash.');
    }

    public function restore(RestoreInquiryRequest $request, string $id): JsonResponse
    {
        $inquiry = Inquiry::onlyTrashed()->findOrFail($id);
        $this->lifecycle->restore($inquiry);

        return $this->successResponse((new InquiryResource($inquiry))->resolve(), 'Inquiry restored.');
    }

    public function destroy(DestroyInquiryRequest $request, string $id): JsonResponse
    {
        $inquiry = Inquiry::withTrashed()->findOrFail($id);
        $this->lifecycle->forceDestroy($inquiry);

        return $this->successResponse(message: 'Inquiry permanently deleted.');
    }

    public function bulkDelete(BulkDeleteInquiryRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkSoftDelete(Inquiry::class, $ids);

        return $this->successResponse(['count' => $count], 'Inquiries moved to trash.');
    }

    public function bulkDestroy(BulkDestroyInquiryRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkForceDestroy(Inquiry::class, $ids);

        return $this->successResponse(['count' => $count], 'Inquiries permanently deleted.');
    }

    public function reorder(ReorderInquiryRequest $request): JsonResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(Inquiry::class, $items);

        return $this->successResponse(message: 'Inquiries reordered.');
    }
}
