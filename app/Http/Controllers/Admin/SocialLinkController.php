<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\SocialLink\BulkDeleteSocialLinkRequest;
use App\Http\Requests\Admin\SocialLink\BulkDestroySocialLinkRequest;
use App\Http\Requests\Admin\SocialLink\DeleteSocialLinkRequest;
use App\Http\Requests\Admin\SocialLink\DestroySocialLinkRequest;
use App\Http\Requests\Admin\SocialLink\ReorderSocialLinkRequest;
use App\Http\Requests\Admin\SocialLink\RestoreSocialLinkRequest;
use App\Http\Requests\Admin\SocialLink\StoreSocialLinkRequest;
use App\Http\Requests\Admin\SocialLink\UpdateSocialLinkRequest;
use App\Http\Resources\MediaAssetResource;
use App\Http\Resources\SocialLinkResource;
use App\Models\MediaAsset;
use App\Models\SocialLink;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class SocialLinkController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $this->authorizeView($request, SocialLink::class);

        $query = $this->applyTrashedFilter(
            SocialLink::query()->with(['customIcon']),
            $request,
        );
        $this->applySort($query, $request, ['row_no', 'platform', 'label', 'is_active']);

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('platform', $like)
                    ->orWhereLike('label', $like)
                    ->orWhereLike('label_km', $like)
                    ->orWhereLike('handle', $like);
            });
        }

        return Inertia::render('Admin/SocialLinks/Index', [
            'socialLinks' => $this->paginatedPayload($query->paginate(20)->withQueryString(), SocialLinkResource::class),
            'mediaAssets' => MediaAssetResource::collection(MediaAsset::query()->ordered()->limit(60)->get())->resolve(),
            'platforms' => SocialLink::PLATFORMS,
            'icons' => SocialLink::ICONS,
            'filters' => [
                'search' => $search,
                'trashed' => $request->string('trashed', 'without')->toString(),
                'sort' => $request->string('sort')->toString(),
                'dir' => $request->string('dir')->toString(),
            ],
            'trashedCount' => SocialLink::onlyTrashed()->count(),
        ]);
    }

    public function store(StoreSocialLinkRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated, $logger): void {
            $customIconId = $validated['custom_icon_id'] ?? null;
            if ($request->hasFile('custom_icon')) {
                $asset = $this->lifecycle->storeUploadedMedia(
                    file: $request->file('custom_icon'),
                    collection: 'social-icons',
                    uploadedBy: $request->user()?->id,
                    altEn: $validated['label'],
                    altKm: $validated['label_km'] ?? $validated['label'],
                );
                $customIconId = $asset->id;
            }

            $link = SocialLink::query()->create([
                'row_no' => $validated['row_no'],
                'platform' => $validated['platform'],
                'icon' => $validated['icon'] ?? $validated['platform'],
                'icon_color' => $validated['icon_color'] ?? null,
                'custom_icon_id' => $customIconId,
                'label' => $validated['label'],
                'label_km' => $validated['label_km'] ?? null,
                'url' => $validated['url'],
                'handle' => $validated['handle'] ?? null,
                'is_active' => $validated['is_active'],
            ]);

            $logger->logModel('create', $link);
        });

        return back()->with('success', 'Social media link created successfully.');
    }

    public function update(UpdateSocialLinkRequest $request, string $id, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();
        $link = SocialLink::withTrashed()->findOrFail($id);

        DB::transaction(function () use ($request, $link, $validated, $logger): void {
            $customIconId = $validated['custom_icon_id'] ?? null;
            if ($request->hasFile('custom_icon')) {
                $asset = $this->lifecycle->storeUploadedMedia(
                    file: $request->file('custom_icon'),
                    collection: 'social-icons',
                    uploadedBy: $request->user()?->id,
                    altEn: $validated['label'],
                    altKm: $validated['label_km'] ?? $validated['label'],
                );
                $customIconId = $asset->id;
            }

            $link->update([
                'row_no' => $validated['row_no'],
                'platform' => $validated['platform'],
                'icon' => $validated['icon'] ?? $validated['platform'],
                'icon_color' => $validated['icon_color'] ?? null,
                'custom_icon_id' => $customIconId,
                'label' => $validated['label'],
                'label_km' => $validated['label_km'] ?? null,
                'url' => $validated['url'],
                'handle' => $validated['handle'] ?? null,
                'is_active' => $validated['is_active'],
            ]);

            $logger->logModel('update', $link);
        });

        return back()->with('success', 'Social media link updated successfully.');
    }

    public function delete(DeleteSocialLinkRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->softDelete(SocialLink::query()->findOrFail($id));

        return back()->with('success', 'Social media link moved to Trash.');
    }

    public function restore(RestoreSocialLinkRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->restore(SocialLink::onlyTrashed()->findOrFail($id));

        return back()->with('success', 'Social media link restored.');
    }

    public function destroy(DestroySocialLinkRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->forceDestroy(SocialLink::withTrashed()->findOrFail($id));

        return back()->with('success', 'Social media link permanently deleted.');
    }

    public function bulkDelete(BulkDeleteSocialLinkRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkSoftDelete(SocialLink::class, $ids);

        return back()->with('success', 'Selected social media links moved to Trash.');
    }

    public function bulkDestroy(BulkDestroySocialLinkRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkForceDestroy(SocialLink::class, $ids);

        return back()->with('success', 'Selected social media links permanently deleted.');
    }

    public function reorder(ReorderSocialLinkRequest $request): RedirectResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(SocialLink::class, $items);

        return back()->with('success', 'Social media link order updated.');
    }
}
