<?php

namespace App\Http\Requests\Admin\ActivityLog;

use App\Http\Requests\Concerns\BaseDestroyRequest;
use App\Models\ActivityLog;

class DestroyActivityLogRequest extends BaseDestroyRequest
{
    protected function modelClass(): string
    {
        return ActivityLog::class;
    }

    protected function permissionAction(): string
    {
        return 'activity_logs.destroy';
    }
}
