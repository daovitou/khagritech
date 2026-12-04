<?php

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Requests\Admin\Dealer\BulkDeleteDealerRequest;
use App\Http\Requests\Admin\Dealer\BulkDestroyDealerRequest;
use App\Http\Requests\Admin\Dealer\DeleteDealerRequest;
use App\Http\Requests\Admin\Dealer\DestroyDealerRequest;
use App\Http\Requests\Admin\Dealer\ReorderDealerRequest;
use App\Http\Requests\Admin\Dealer\RestoreDealerRequest;
use App\Http\Requests\Admin\Dealer\StoreDealerRequest;
use App\Http\Requests\Admin\Dealer\UpdateDealerRequest;
use App\Http\Resources\DealerResource;
use App\Models\Dealer;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManageDealerController extends BaseManageApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorizeView($request, Dealer::class);

        $query = $this->applyTrashedFilter(
            Dealer::query()->with(['translations']),
            $request,
        )->ordered();

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('province', $like)
                    ->orWhereLike('phone', $like)
                    ->orWhereHas('translations', fn (Builder $t) => $t->whereLike('name', $like));
            });
        }

        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        return $this->paginatedResponse($query->paginate($perPage), DealerResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $this->authorizeView($request, Dealer::class);

        $dealer = Dealer::withTrashed()->with(['translations'])->findOrFail($id);

        return $this->successResponse((new DealerResource($dealer))->resolve());
    }

    public function store(StoreDealerRequest $request, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();

        $dealer = DB::transaction(function () use ($validated, $logger): Dealer {
            $dealer = Dealer::query()->create([
                'row_no' => $validated['row_no'],
                'province' => $validated['province'],
                'district' => $validated['district'] ?? null,
                'phone' => $validated['phone'],
                'telegram' => $validated['telegram'] ?? null,
                'email' => $validated['email'] ?? null,
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'map_url' => $validated['map_url'] ?? null,
                'is_featured' => $validated['is_featured'],
                'is_active' => $validated['is_active'],
            ]);

            $this->lifecycle->syncTranslations($dealer, $validated['translations']);
            $logger->logModel('create', $dealer);

            return $dealer->load(['translations']);
        });

        return $this->successResponse((new DealerResource($dealer))->resolve(), 'Dealer created.', 201);
    }

    public function update(UpdateDealerRequest $request, string $id, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();
        $dealer = Dealer::withTrashed()->findOrFail($id);

        $updated = DB::transaction(function () use ($dealer, $validated, $logger): Dealer {
            $dealer->update([
                'row_no' => $validated['row_no'],
                'province' => $validated['province'],
                'district' => $validated['district'] ?? null,
                'phone' => $validated['phone'],
                'telegram' => $validated['telegram'] ?? null,
                'email' => $validated['email'] ?? null,
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'map_url' => $validated['map_url'] ?? null,
                'is_featured' => $validated['is_featured'],
                'is_active' => $validated['is_active'],
            ]);

            $this->lifecycle->syncTranslations($dealer, $validated['translations']);
            $logger->logModel('update', $dealer);

            return $dealer->load(['translations']);
        });

        return $this->successResponse((new DealerResource($updated))->resolve(), 'Dealer updated.');
    }

    public function delete(DeleteDealerRequest $request, string $id): JsonResponse
    {
        $dealer = Dealer::query()->findOrFail($id);
        $this->lifecycle->softDelete($dealer);

        return $this->successResponse(message: 'Dealer moved to trash.');
    }

    public function restore(RestoreDealerRequest $request, string $id): JsonResponse
    {
        $dealer = Dealer::onlyTrashed()->findOrFail($id);
        $this->lifecycle->restore($dealer);

        return $this->successResponse((new DealerResource($dealer->load(['translations'])))->resolve(), 'Dealer restored.');
    }

    public function destroy(DestroyDealerRequest $request, string $id): JsonResponse
    {
        $dealer = Dealer::withTrashed()->findOrFail($id);
        $this->lifecycle->forceDestroy($dealer);

        return $this->successResponse(message: 'Dealer permanently deleted.');
    }

    public function bulkDelete(BulkDeleteDealerRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkSoftDelete(Dealer::class, $ids);

        return $this->successResponse(['count' => $count], 'Dealers moved to trash.');
    }

    public function bulkDestroy(BulkDestroyDealerRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkForceDestroy(Dealer::class, $ids);

        return $this->successResponse(['count' => $count], 'Dealers permanently deleted.');
    }

    public function reorder(ReorderDealerRequest $request): JsonResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(Dealer::class, $items);

        return $this->successResponse(message: 'Dealers reordered.');
    }
}
