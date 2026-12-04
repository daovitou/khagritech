<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\Post\BulkDeletePostRequest;
use App\Http\Requests\Admin\Post\BulkDestroyPostRequest;
use App\Http\Requests\Admin\Post\DeletePostRequest;
use App\Http\Requests\Admin\Post\DestroyPostRequest;
use App\Http\Requests\Admin\Post\ReorderPostRequest;
use App\Http\Requests\Admin\Post\RestorePostRequest;
use App\Http\Requests\Admin\Post\StorePostRequest;
use App\Http\Requests\Admin\Post\UpdatePostRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\MediaAssetResource;
use App\Http\Resources\PostResource;
use App\Models\Category;
use App\Models\MediaAsset;
use App\Models\Post;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $this->authorizeView($request, Post::class);

        $query = $this->applyTrashedFilter(
            Post::query()->with(['translations', 'category.translations', 'author', 'featuredImage']),
            $request,
        );
        $this->applySort($query, $request, ['row_no', 'post_type', 'status', 'published_at'], 'published_at', 'desc');

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->whereHas('translations', fn (Builder $t) => $t->whereLike('title', $like));
        }

        return Inertia::render('Admin/Posts/Index', [
            'posts' => $this->paginatedPayload($query->paginate(12)->withQueryString(), PostResource::class),
            'filters' => [
                'search' => $search,
                'trashed' => $request->string('trashed', 'without')->toString(),
                'sort' => $request->string('sort')->toString(),
                'dir' => $request->string('dir')->toString(),
            ],
            'trashedCount' => Post::onlyTrashed()->count(),
        ]);
    }

    public function create(Request $request): Response
    {
        abort_unless($request->user()?->can('create', Post::class) ?? false, 403);

        return Inertia::render('Admin/Posts/Form', [
            'post' => null,
            'categories' => CategoryResource::collection(Category::query()->with('translations')->ordered()->get())->resolve(),
            'mediaAssets' => MediaAssetResource::collection(MediaAsset::query()->ordered()->limit(60)->get())->resolve(),
        ]);
    }

    public function store(StorePostRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated, $logger): void {
            $featuredImageId = $validated['featured_image_id'] ?? null;
            if ($request->hasFile('featured_image')) {
                $asset = $this->lifecycle->storeUploadedMedia(
                    file: $request->file('featured_image'),
                    collection: 'posts',
                    uploadedBy: $request->user()?->id,
                    altEn: $validated['translations']['en']['title'] ?? null,
                    altKm: $validated['translations']['km']['title'] ?? null,
                );
                $featuredImageId = $asset->id;
            }

            $post = Post::query()->create([
                'row_no' => $validated['row_no'],
                'category_id' => $validated['category_id'] ?? null,
                'author_id' => $request->user()?->id,
                'featured_image_id' => $featuredImageId,
                'post_type' => $validated['post_type'],
                'status' => $validated['status'],
                'is_featured' => $request->boolean('is_featured'),
                'published_at' => $validated['published_at'] ?? ($validated['status'] === 'published' ? now() : null),
            ]);

            $this->lifecycle->syncTranslations($post, $validated['translations']);
            $logger->logModel('create', $post);
        });

        return redirect()->route('admin.posts.index')->with('success', 'Article created successfully.');
    }

    public function edit(Request $request, string $id): Response
    {
        $post = Post::withTrashed()
            ->with(['translations', 'category.translations', 'author', 'featuredImage'])
            ->findOrFail($id);

        abort_unless($request->user()?->can('update', $post) ?? false, 403);

        return Inertia::render('Admin/Posts/Form', [
            'post' => (new PostResource($post))->resolve(),
            'categories' => CategoryResource::collection(Category::query()->with('translations')->ordered()->get())->resolve(),
            'mediaAssets' => MediaAssetResource::collection(MediaAsset::query()->ordered()->limit(60)->get())->resolve(),
        ]);
    }

    public function update(UpdatePostRequest $request, string $id, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();
        $post = Post::withTrashed()->findOrFail($id);

        DB::transaction(function () use ($request, $post, $validated, $logger): void {
            $featuredImageId = $validated['featured_image_id'] ?? null;
            if ($request->hasFile('featured_image')) {
                $asset = $this->lifecycle->storeUploadedMedia(
                    file: $request->file('featured_image'),
                    collection: 'posts',
                    uploadedBy: $request->user()?->id,
                    altEn: $validated['translations']['en']['title'] ?? null,
                    altKm: $validated['translations']['km']['title'] ?? null,
                );
                $featuredImageId = $asset->id;
            }

            $post->update([
                'row_no' => $validated['row_no'],
                'category_id' => $validated['category_id'] ?? null,
                'featured_image_id' => $featuredImageId,
                'post_type' => $validated['post_type'],
                'status' => $validated['status'],
                'is_featured' => $request->boolean('is_featured'),
                'published_at' => $validated['published_at'] ?? $post->published_at,
            ]);

            $this->lifecycle->syncTranslations($post, $validated['translations']);
            $logger->logModel('update', $post);
        });

        return redirect()->route('admin.posts.index')->with('success', 'Article updated successfully.');
    }

    public function delete(DeletePostRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->softDelete(Post::query()->findOrFail($id));

        return back()->with('success', 'Article moved to Trash.');
    }

    public function restore(RestorePostRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->restore(Post::onlyTrashed()->findOrFail($id));

        return back()->with('success', 'Article restored.');
    }

    public function destroy(DestroyPostRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->forceDestroy(Post::withTrashed()->findOrFail($id));

        return back()->with('success', 'Article permanently deleted.');
    }

    public function bulkDelete(BulkDeletePostRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkSoftDelete(Post::class, $ids);

        return back()->with('success', 'Selected articles moved to Trash.');
    }

    public function bulkDestroy(BulkDestroyPostRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkForceDestroy(Post::class, $ids);

        return back()->with('success', 'Selected articles permanently deleted.');
    }

    public function reorder(ReorderPostRequest $request): RedirectResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(Post::class, $items);

        return back()->with('success', 'Article order updated.');
    }
}
