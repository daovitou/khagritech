<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\Crop\BulkDeleteCropRequest;
use App\Http\Requests\Admin\Crop\BulkDestroyCropRequest;
use App\Http\Requests\Admin\Crop\DeleteCropRequest;
use App\Http\Requests\Admin\Crop\DestroyCropRequest;
use App\Http\Requests\Admin\Crop\ReorderCropRequest;
use App\Http\Requests\Admin\Crop\RestoreCropRequest;
use App\Http\Requests\Admin\Crop\StoreCropRequest;
use App\Http\Requests\Admin\Crop\UpdateCropRequest;
use App\Http\Resources\CropResource;
use App\Http\Resources\MediaAssetResource;
use App\Models\Crop;
use App\Models\MediaAsset;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class CropController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $this->authorizeView($request, Crop::class);

        $query = $this->applyTrashedFilter(
            Crop::query()->with(['translations', 'image']),
            $request,
        );
        $this->applySort($query, $request, ['row_no', 'season_type', 'is_active']);

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->whereHas('translations', fn (Builder $t) => $t->whereLike('name', $like));
        }

        return Inertia::render('Admin/Crops/Index', [
            'crops' => $this->paginatedPayload($query->paginate(12)->withQueryString(), CropResource::class),
            'mediaAssets' => MediaAssetResource::collection(MediaAsset::query()->ordered()->limit(60)->get())->resolve(),
            'filters' => [
                'search' => $search,
                'trashed' => $request->string('trashed', 'without')->toString(),
                'sort' => $request->string('sort')->toString(),
                'dir' => $request->string('dir')->toString(),
            ],
            'trashedCount' => Crop::onlyTrashed()->count(),
        ]);
    }

    public function store(StoreCropRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $logger): void {
            $crop = Crop::query()->create([
                'row_no' => $validated['row_no'],
                'season_type' => $validated['season_type'] ?? null,
                'image_id' => $validated['image_id'] ?? null,
                'is_active' => $validated['is_active'],
            ]);

            $this->lifecycle->syncTranslations($crop, $validated['translations']);
            $logger->logModel('create', $crop);
        });

        return back()->with('success', 'Crop created successfully.');
    }

    public function update(UpdateCropRequest $request, string $id, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();
        $crop = Crop::withTrashed()->findOrFail($id);

        DB::transaction(function () use ($crop, $validated, $logger): void {
            $crop->update([
                'row_no' => $validated['row_no'],
                'season_type' => $validated['season_type'] ?? null,
                'image_id' => $validated['image_id'] ?? null,
                'is_active' => $validated['is_active'],
            ]);

            $this->lifecycle->syncTranslations($crop, $validated['translations']);
            $logger->logModel('update', $crop);
        });

        return back()->with('success', 'Crop updated successfully.');
    }

    public function delete(DeleteCropRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->softDelete(Crop::query()->findOrFail($id));

        return back()->with('success', 'Crop moved to Trash.');
    }

    public function restore(RestoreCropRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->restore(Crop::onlyTrashed()->findOrFail($id));

        return back()->with('success', 'Crop restored.');
    }

    public function destroy(DestroyCropRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->forceDestroy(Crop::withTrashed()->findOrFail($id));

        return back()->with('success', 'Crop permanently deleted.');
    }

    public function bulkDelete(BulkDeleteCropRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkSoftDelete(Crop::class, $ids);

        return back()->with('success', 'Selected crops moved to Trash.');
    }

    public function bulkDestroy(BulkDestroyCropRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkForceDestroy(Crop::class, $ids);

        return back()->with('success', 'Selected crops permanently deleted.');
    }

    public function reorder(ReorderCropRequest $request): RedirectResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(Crop::class, $items);

        return back()->with('success', 'Crop order updated.');
    }
}
