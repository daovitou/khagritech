<?php

namespace App\Http\Requests\Admin\ActivityLog;

use App\Http\Requests\Concerns\BaseBulkDestroyRequest;

class BulkDestroyActivityLogRequest extends BaseBulkDestroyRequest
{
    protected function tableName(): string
    {
        return 'activity_logs';
    }

    protected function permissionAction(): string
    {
        return 'activity_logs.bulk-destroy';
    }
}
