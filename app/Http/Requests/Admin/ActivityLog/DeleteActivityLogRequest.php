<?php

namespace App\Http\Requests\Admin\ActivityLog;

use App\Http\Requests\Concerns\BaseDeleteRequest;
use App\Models\ActivityLog;

class DeleteActivityLogRequest extends BaseDeleteRequest
{
    protected function modelClass(): string
    {
        return ActivityLog::class;
    }

    protected function permissionAction(): string
    {
        return 'activity_logs.delete';
    }
}
