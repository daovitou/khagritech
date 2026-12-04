<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ActivityLogger
{
    /**
     * Record an audit log entry for a create/update/delete/restore/destroy/bulk/reorder action.
     *
     * @param  array<string, mixed>  $metadata
     */
    public function log(
        string $action,
        string $subjectType,
        ?string $subjectId = null,
        array $metadata = [],
        ?User $user = null,
        ?Request $request = null,
    ): ActivityLog {
        $req = $request ?? request();
        $actor = $user ?? ($req->user() instanceof User ? $req->user() : null);

        $channel = $req->is('api/*') ? 'api' : 'web';

        return ActivityLog::query()->create([
            'row_no' => 0,
            'user_id' => $actor?->id,
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'channel' => $channel,
            'ip_address' => $req->ip(),
            'metadata' => $metadata,
        ]);
    }

    /**
     * Convenience helper for logging a single Eloquent model action.
     *
     * @param  array<string, mixed>  $metadata
     */
    public function logModel(string $action, Model $model, array $metadata = [], ?User $user = null): ActivityLog
    {
        return $this->log(
            action: $action,
            subjectType: $model::class,
            subjectId: (string) $model->getKey(),
            metadata: $metadata,
            user: $user,
        );
    }
}
