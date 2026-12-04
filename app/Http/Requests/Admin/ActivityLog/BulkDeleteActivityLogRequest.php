<?php

namespace App\Http\Requests\Admin\ActivityLog;

use App\Http\Requests\Concerns\BaseBulkDeleteRequest;

class BulkDeleteActivityLogRequest extends BaseBulkDeleteRequest
{
    protected function tableName(): string
    {
        return 'activity_logs';
    }

    protected function permissionAction(): string
    {
        return 'activity_logs.bulk-delete';
    }
}
