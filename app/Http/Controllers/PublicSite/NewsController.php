<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\PostResource;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NewsController extends Controller
{
    public function index(Request $request, string $locale): Response
    {
        $query = Post::query()
            ->published()
            ->with(['translations', 'category.translations', 'author', 'featuredImage']);

        $type = $request->string('type')->trim()->toString();
        $category = $request->string('category')->trim()->toString();
        $search = $request->string('search')->trim()->toString();

        if ($type !== '') {
            $query->where('post_type', $type);
        }

        if ($category !== '') {
            $query->where('category_id', $category);
        }

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->whereHas('translations', fn (Builder $t) => $t
                ->whereLike('title', $like)
                ->orWhereLike('excerpt', $like));
        }

        $posts = $query->ordered('published_at', 'desc')->paginate(9)->withQueryString();

        return Inertia::render('Public/News/Index', [
            'posts' => [
                'data' => PostResource::collection($posts->items())->resolve(),
                'links' => $posts->linkCollection()->toArray(),
                'meta' => [
                    'current_page' => $posts->currentPage(),
                    'last_page' => $posts->lastPage(),
                    'total' => $posts->total(),
                ],
            ],
            'categories' => CategoryResource::collection(Category::query()->active()->with('translations')->ordered()->get())->resolve(),
            'filters' => [
                'type' => $type,
                'category' => $category,
                'search' => $search,
            ],
            'alternateUrls' => [
                'km' => route('public.news.index', ['locale' => 'km']),
                'en' => route('public.news.index', ['locale' => 'en']),
            ],
        ]);
    }

    public function show(string $locale, string $slug): Response
    {
        $post = Post::query()
            ->published()
            ->with(['translations', 'category.translations', 'author', 'featuredImage'])
            ->where(function (Builder $q) use ($slug): void {
                if (preg_match('/^[0-9a-fA-F-]{36}$/', $slug)) {
                    $q->where('id', $slug);
                } else {
                    $q->whereHas('translations', fn (Builder $t) => $t->where('slug', $slug));
                }
            })
            ->firstOrFail();

        $recentPosts = Post::query()
            ->published()
            ->where('id', '!=', $post->id)
            ->with(['translations', 'featuredImage'])
            ->ordered('published_at', 'desc')
            ->limit(3)
            ->get();

        $kmSlug = (string) ($post->translated('slug', 'km') ?? $slug);
        $enSlug = (string) ($post->translated('slug', 'en') ?? $slug);

        return Inertia::render('Public/News/Show', [
            'post' => (new PostResource($post))->resolve(),
            'recentPosts' => PostResource::collection($recentPosts)->resolve(),
            'alternateUrls' => [
                'km' => route('public.news.show', ['locale' => 'km', 'slug' => $kmSlug]),
                'en' => route('public.news.show', ['locale' => 'en', 'slug' => $enSlug]),
            ],
        ]);
    }
}
