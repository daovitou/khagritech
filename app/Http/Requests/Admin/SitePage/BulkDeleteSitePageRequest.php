<?php

namespace App\Http\Requests\Admin\SitePage;

use App\Http\Requests\Concerns\BaseBulkDeleteRequest;
use App\Models\SitePage;
use Illuminate\Validation\Validator;

class BulkDeleteSitePageRequest extends BaseBulkDeleteRequest
{
    protected function tableName(): string
    {
        return 'site_pages';
    }

    protected function permissionAction(): string
    {
        return 'pages.bulk-delete';
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            /** @var array<int, string> $ids */
            $ids = $this->input('ids', []);
            if ($ids !== [] && SitePage::query()->whereIn('id', $ids)->where('is_system', true)->exists()) {
                $validator->errors()->add('ids', __('System pages cannot be deleted.'));
            }
        });
    }
}
