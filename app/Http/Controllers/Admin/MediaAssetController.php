<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\MediaAsset\BulkDeleteMediaAssetRequest;
use App\Http\Requests\Admin\MediaAsset\BulkDestroyMediaAssetRequest;
use App\Http\Requests\Admin\MediaAsset\DeleteMediaAssetRequest;
use App\Http\Requests\Admin\MediaAsset\DestroyMediaAssetRequest;
use App\Http\Requests\Admin\MediaAsset\ReorderMediaAssetRequest;
use App\Http\Requests\Admin\MediaAsset\RestoreMediaAssetRequest;
use App\Http\Requests\Admin\MediaAsset\StoreMediaAssetRequest;
use App\Http\Requests\Admin\MediaAsset\UpdateMediaAssetRequest;
use App\Http\Resources\MediaAssetResource;
use App\Models\MediaAsset;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MediaAssetController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $this->authorizeView($request, MediaAsset::class);

        $query = $this->applyTrashedFilter(MediaAsset::query(), $request)->ordered();

        if ($search = $request->string('search')->trim()->toString()) {
            $query->whereLike('original_name', '%'.$search.'%');
        }

        if ($collection = $request->string('collection')->trim()->toString()) {
            $query->where('collection', $collection);
        }

        return Inertia::render('Admin/Media/Index', [
            'mediaAssets' => $this->paginatedPayload($query->paginate(18)->withQueryString(), MediaAssetResource::class),
            'filters' => [
                'search' => $search,
                'collection' => $collection,
                'trashed' => $request->string('trashed', 'without')->toString(),
            ],
            'trashedCount' => MediaAsset::onlyTrashed()->count(),
        ]);
    }

    public function store(StoreMediaAssetRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();
        $file = $request->file('file');
        $collection = (string) $validated['collection'];

        $path = $file->store('media/'.$collection, 'public');

        $asset = MediaAsset::query()->create([
            'row_no' => $validated['row_no'] ?? 0,
            'disk' => 'public',
            'path' => (string) $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
            'size_bytes' => $file->getSize() ?: 0,
            'alt_km' => $validated['alt_km'] ?? null,
            'alt_en' => $validated['alt_en'] ?? null,
            'collection' => $collection,
            'uploaded_by' => $request->user()?->id,
        ]);

        $logger->logModel('create', $asset, ['original_name' => $asset->original_name]);

        return back()->with('success', 'Media asset uploaded successfully.');
    }

    public function update(UpdateMediaAssetRequest $request, string $id, ActivityLogger $logger): RedirectResponse
    {
        $asset = MediaAsset::withTrashed()->findOrFail($id);
        $asset->update($request->validated());
        $logger->logModel('update', $asset);

        return back()->with('success', 'Media asset updated successfully.');
    }

    public function delete(DeleteMediaAssetRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->softDelete(MediaAsset::query()->findOrFail($id));

        return back()->with('success', 'Media asset moved to Trash.');
    }

    public function restore(RestoreMediaAssetRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->restore(MediaAsset::onlyTrashed()->findOrFail($id));

        return back()->with('success', 'Media asset restored.');
    }

    public function destroy(DestroyMediaAssetRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->forceDestroy(MediaAsset::withTrashed()->findOrFail($id));

        return back()->with('success', 'Media asset permanently deleted.');
    }

    public function bulkDelete(BulkDeleteMediaAssetRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkSoftDelete(MediaAsset::class, $ids);

        return back()->with('success', 'Selected media assets moved to Trash.');
    }

    public function bulkDestroy(BulkDestroyMediaAssetRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkForceDestroy(MediaAsset::class, $ids);

        return back()->with('success', 'Selected media assets permanently deleted.');
    }

    public function reorder(ReorderMediaAssetRequest $request): RedirectResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(MediaAsset::class, $items);

        return back()->with('success', 'Media order updated.');
    }
}
