<?php

namespace App\Http\Requests\Admin\ActivityLog;

use App\Http\Requests\Concerns\BaseRestoreRequest;
use App\Models\ActivityLog;

class RestoreActivityLogRequest extends BaseRestoreRequest
{
    protected function modelClass(): string
    {
        return ActivityLog::class;
    }

    protected function permissionAction(): string
    {
        return 'activity_logs.restore';
    }
}
