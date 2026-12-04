<?php

namespace App\Http\Controllers\Api\V1\Manage;

use App\Http\Controllers\Api\Concerns\ApiResponses;
use App\Http\Controllers\Controller;
use App\Services\LifecycleService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Http\Request;

abstract class BaseManageApiController extends Controller
{
    use ApiResponses;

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

    protected function authorizeView(Request $request, string $modelClass): void
    {
        $user = $request->user();
        abort_unless($user !== null && $user->can('viewAny', $modelClass), 403);
    }
}
