<?php

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Requests\Admin\Post\BulkDeletePostRequest;
use App\Http\Requests\Admin\Post\BulkDestroyPostRequest;
use App\Http\Requests\Admin\Post\DeletePostRequest;
use App\Http\Requests\Admin\Post\DestroyPostRequest;
use App\Http\Requests\Admin\Post\ReorderPostRequest;
use App\Http\Requests\Admin\Post\RestorePostRequest;
use App\Http\Requests\Admin\Post\StorePostRequest;
use App\Http\Requests\Admin\Post\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManagePostController extends BaseManageApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorizeView($request, Post::class);

        $query = $this->applyTrashedFilter(
            Post::query()->with(['translations', 'category.translations', 'author', 'featuredImage']),
            $request,
        )->ordered('published_at', 'desc');

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->whereHas('translations', fn (Builder $t) => $t->whereLike('title', $like));
        }

        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        return $this->paginatedResponse($query->paginate($perPage), PostResource::class);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $this->authorizeView($request, Post::class);

        $post = Post::withTrashed()
            ->with(['translations', 'category.translations', 'author', 'featuredImage'])
            ->findOrFail($id);

        return $this->successResponse((new PostResource($post))->resolve());
    }

    public function store(StorePostRequest $request, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();

        $post = DB::transaction(function () use ($request, $validated, $logger): Post {
            $post = Post::query()->create([
                'row_no' => $validated['row_no'],
                'category_id' => $validated['category_id'] ?? null,
                'author_id' => $request->user()?->id,
                'featured_image_id' => $validated['featured_image_id'] ?? null,
                'post_type' => $validated['post_type'],
                'status' => $validated['status'],
                'is_featured' => $validated['is_featured'],
                'published_at' => $validated['published_at'] ?? ($validated['status'] === 'published' ? now() : null),
            ]);

            $this->lifecycle->syncTranslations($post, $validated['translations']);
            $logger->logModel('create', $post);

            return $post->load(['translations', 'category.translations', 'author', 'featuredImage']);
        });

        return $this->successResponse((new PostResource($post))->resolve(), 'Post created.', 201);
    }

    public function update(UpdatePostRequest $request, string $id, ActivityLogger $logger): JsonResponse
    {
        $validated = $request->validated();
        $post = Post::withTrashed()->findOrFail($id);

        $updated = DB::transaction(function () use ($post, $validated, $logger): Post {
            $post->update([
                'row_no' => $validated['row_no'],
                'category_id' => $validated['category_id'] ?? null,
                'featured_image_id' => $validated['featured_image_id'] ?? null,
                'post_type' => $validated['post_type'],
                'status' => $validated['status'],
                'is_featured' => $validated['is_featured'],
                'published_at' => $validated['published_at'] ?? $post->published_at,
            ]);

            $this->lifecycle->syncTranslations($post, $validated['translations']);
            $logger->logModel('update', $post);

            return $post->load(['translations', 'category.translations', 'author', 'featuredImage']);
        });

        return $this->successResponse((new PostResource($updated))->resolve(), 'Post updated.');
    }

    public function delete(DeletePostRequest $request, string $id): JsonResponse
    {
        $post = Post::query()->findOrFail($id);
        $this->lifecycle->softDelete($post);

        return $this->successResponse(message: 'Post moved to trash.');
    }

    public function restore(RestorePostRequest $request, string $id): JsonResponse
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $this->lifecycle->restore($post);

        return $this->successResponse((new PostResource($post->load(['translations'])))->resolve(), 'Post restored.');
    }

    public function destroy(DestroyPostRequest $request, string $id): JsonResponse
    {
        $post = Post::withTrashed()->findOrFail($id);
        $this->lifecycle->forceDestroy($post);

        return $this->successResponse(message: 'Post permanently deleted.');
    }

    public function bulkDelete(BulkDeletePostRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkSoftDelete(Post::class, $ids);

        return $this->successResponse(['count' => $count], 'Posts moved to trash.');
    }

    public function bulkDestroy(BulkDestroyPostRequest $request): JsonResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $count = $this->lifecycle->bulkForceDestroy(Post::class, $ids);

        return $this->successResponse(['count' => $count], 'Posts permanently deleted.');
    }

    public function reorder(ReorderPostRequest $request): JsonResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(Post::class, $items);

        return $this->successResponse(message: 'Posts reordered.');
    }
}
