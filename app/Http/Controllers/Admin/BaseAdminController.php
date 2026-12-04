<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\LifecycleService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class BaseAdminController extends Controller
{
    public function __construct(protected readonly LifecycleService $lifecycle) {}

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    protected function applyTrashedFilter(Builder $query, Request $request): Builder
    {
        $trashed = $request->string('trashed', 'without')->toString();
        $model = $query->getModel();
        $usesSoftDeletes = in_array(SoftDeletes::class, class_uses_recursive($model), true);

        if ($trashed === 'only' && $usesSoftDeletes) {
            return $query
                ->withoutGlobalScope(SoftDeletingScope::class)
                ->whereNotNull($model->getTable().'.deleted_at');
        }

        if ($trashed === 'with' && $usesSoftDeletes) {
            return $query->withoutGlobalScope(SoftDeletingScope::class);
        }

        return $query;
    }

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @param  list<string>  $allowedSorts
     * @return Builder<TModel>
     */
    protected function applySort(
        Builder $query,
        Request $request,
        array $allowedSorts,
        string $defaultSort = 'row_no',
        string $defaultDir = 'asc',
    ): Builder {
        $resolvedDefaultDir = strtolower($defaultDir) === 'desc' ? 'desc' : 'asc';
        $sort = $request->string('sort')->toString();
        $dir = strtolower($request->string('dir', $resolvedDefaultDir)->toString()) === 'desc' ? 'desc' : 'asc';

        if ($sort !== '' && in_array($sort, $allowedSorts, true)) {
            return $query->orderBy($sort, $dir)->orderBy('id', 'asc');
        }

        return $query->orderBy($defaultSort, $resolvedDefaultDir)->orderBy('id', 'asc');
    }

    protected function authorizeView(Request $request, string $modelClass): void
    {
        $user = $request->user();
        abort_unless($user !== null && $user->can('viewAny', $modelClass), 403);
    }

    /**
     * @param  LengthAwarePaginator<int, mixed>  $paginator
     * @param  class-string<JsonResource>  $resourceClass
     * @return array<string, mixed>
     */
    protected function paginatedPayload(LengthAwarePaginator $paginator, string $resourceClass): array
    {
        return [
            'data' => $resourceClass::collection($paginator->items())->resolve(),
            'links' => $paginator->linkCollection()->toArray(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ];
    }
}
