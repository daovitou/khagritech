<?php

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Requests\Admin\CaseStudy\BulkDeleteCaseStudyRequest;
use App\Http\Requests\Admin\CaseStudy\BulkDestroyCaseStudyRequest;
use App\Http\Requests\Admin\CaseStudy\DeleteCaseStudyRequest;
use App\Http\Requests\Admin\CaseStudy\DestroyCaseStudyRequest;
use App\Http\Requests\Admin\CaseStudy\ReorderCaseStudyRequest;
use App\Http\Requests\Admin\CaseStudy\RestoreCaseStudyRequest;
use App\Http\Requests\Admin\CaseStudy\StoreCaseStudyRequest;
use App\Http\Requests\Admin\CaseStudy\UpdateCaseStudyRequest;
use App\Http\Resources\CaseStudyResource;
use App\Models\CaseStudy;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManageCaseStudyController extends BaseManageApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorizeView($request, CaseStudy::class);

        $query = $this->applyTrashedFilter(
            CaseStudy::query()->with(['translations', 'crop.translations', 'product.translations', 'featuredImage']),
            $request,
        )->ordered('trial_date', 'desc');

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('province', $like)
                    ->orWhereHas('translations', fn (Builder $t) => $t->whereLike('title', $like));
            });
        }

        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        return $this->paginatedResponse($query->paginate($perPage), CaseStudyResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $this->authorizeView($request, CaseStudy::class);

        $study = CaseStudy::withTrashed()
            ->with(['translations', 'crop.translations', 'product.translations', 'featuredImage'])
            ->findOrFail($id);

        return $this->successResponse((new CaseStudyResource($study))->resolve());
    }

    public function store(StoreCaseStudyRequest $request, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();

        $study = DB::transaction(function () use ($validated, $logger): CaseStudy {
            $study = CaseStudy::query()->create([
                'row_no' => $validated['row_no'],
                'crop_id' => $validated['crop_id'] ?? null,
                'product_id' => $validated['product_id'] ?? null,
                'featured_image_id' => $validated['featured_image_id'] ?? null,
                'province' => $validated['province'],
                'yield_increase_percent' => $validated['yield_increase_percent'] ?? null,
                'trial_date' => $validated['trial_date'] ?? null,
                'is_featured' => $validated['is_featured'],
                'is_active' => $validated['is_active'],
            ]);

            $this->lifecycle->syncTranslations($study, $validated['translations']);
            $logger->logModel('create', $study);

            return $study->load(['translations', 'crop.translations', 'product.translations', 'featuredImage']);
        });

        return $this->successResponse((new CaseStudyResource($study))->resolve(), 'Case study created.', 201);
    }

    public function update(UpdateCaseStudyRequest $request, string $id, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();
        $study = CaseStudy::withTrashed()->findOrFail($id);

        $updated = DB::transaction(function () use ($study, $validated, $logger): CaseStudy {
            $study->update([
                'row_no' => $validated['row_no'],
                'crop_id' => $validated['crop_id'] ?? null,
                'product_id' => $validated['product_id'] ?? null,
                'featured_image_id' => $validated['featured_image_id'] ?? null,
                'province' => $validated['province'],
                'yield_increase_percent' => $validated['yield_increase_percent'] ?? null,
                'trial_date' => $validated['trial_date'] ?? null,
                'is_featured' => $validated['is_featured'],
                'is_active' => $validated['is_active'],
            ]);

            $this->lifecycle->syncTranslations($study, $validated['translations']);
            $logger->logModel('update', $study);

            return $study->load(['translations', 'crop.translations', 'product.translations', 'featuredImage']);
        });

        return $this->successResponse((new CaseStudyResource($updated))->resolve(), 'Case study updated.');
    }

    public function delete(DeleteCaseStudyRequest $request, string $id): JsonResponse
    {
        $study = CaseStudy::query()->findOrFail($id);
        $this->lifecycle->softDelete($study);

        return $this->successResponse(message: 'Case study moved to trash.');
    }

    public function restore(RestoreCaseStudyRequest $request, string $id): JsonResponse
    {
        $study = CaseStudy::onlyTrashed()->findOrFail($id);
        $this->lifecycle->restore($study);

        return $this->successResponse((new CaseStudyResource($study->load(['translations'])))->resolve(), 'Case study restored.');
    }

    public function destroy(DestroyCaseStudyRequest $request, string $id): JsonResponse
    {
        $study = CaseStudy::withTrashed()->findOrFail($id);
        $this->lifecycle->forceDestroy($study);

        return $this->successResponse(message: 'Case study permanently deleted.');
    }

    public function bulkDelete(BulkDeleteCaseStudyRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkSoftDelete(CaseStudy::class, $ids);

        return $this->successResponse(['count' => $count], 'Case studies moved to trash.');
    }

    public function bulkDestroy(BulkDestroyCaseStudyRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkForceDestroy(CaseStudy::class, $ids);

        return $this->successResponse(['count' => $count], 'Case studies permanently deleted.');
    }

    public function reorder(ReorderCaseStudyRequest $request): JsonResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(CaseStudy::class, $items);

        return $this->successResponse(message: 'Case studies reordered.');
    }
}
