<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\ActivityLog\BulkDeleteActivityLogRequest;
use App\Http\Requests\Admin\ActivityLog\BulkDestroyActivityLogRequest;
use App\Http\Requests\Admin\ActivityLog\DeleteActivityLogRequest;
use App\Http\Requests\Admin\ActivityLog\DestroyActivityLogRequest;
use App\Http\Requests\Admin\ActivityLog\RestoreActivityLogRequest;
use App\Http\Resources\ActivityLogResource;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ActivityLogController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $this->authorizeView($request, ActivityLog::class);

        $query = $this->applyTrashedFilter(
            ActivityLog::query()->with(['user']),
            $request,
        );
        $this->applySort($query, $request, ['row_no', 'action', 'subject_type', 'channel', 'created_at'], 'created_at', 'desc');

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->where(function ($q) use ($like): void {
                $q->whereLike('action', $like)
                    ->orWhereLike('subject_type', $like);
            });
        }

        return Inertia::render('Admin/ActivityLogs/Index', [
            'logs' => $this->paginatedPayload($query->paginate(20)->withQueryString(), ActivityLogResource::class),
            'filters' => [
                'search' => $search,
                'trashed' => $request->string('trashed', 'without')->toString(),
                'sort' => $request->string('sort')->toString(),
                'dir' => $request->string('dir')->toString(),
            ],
            'trashedCount' => ActivityLog::onlyTrashed()->count(),
        ]);
    }

    public function delete(DeleteActivityLogRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->softDelete(ActivityLog::query()->findOrFail($id));

        return back()->with('success', 'Activity log moved to Trash.');
    }

    public function restore(RestoreActivityLogRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->restore(ActivityLog::onlyTrashed()->findOrFail($id));

        return back()->with('success', 'Activity log restored.');
    }

    public function destroy(DestroyActivityLogRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->forceDestroy(ActivityLog::withTrashed()->findOrFail($id));

        return back()->with('success', 'Activity log permanently deleted.');
    }

    public function bulkDelete(BulkDeleteActivityLogRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkSoftDelete(ActivityLog::class, $ids);

        return back()->with('success', 'Selected activity logs moved to Trash.');
    }

    public function bulkDestroy(BulkDestroyActivityLogRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkForceDestroy(ActivityLog::class, $ids);

        return back()->with('success', 'Selected activity logs permanently deleted.');
    }
}
