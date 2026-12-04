<?php

namespace App\Http\Requests\Admin\SitePage;

use App\Http\Requests\Concerns\BaseDeleteRequest;
use App\Models\SitePage;
use Illuminate\Validation\Validator;

class DeleteSitePageRequest extends BaseDeleteRequest
{
    protected function modelClass(): string
    {
        return SitePage::class;
    }

    protected function permissionAction(): string
    {
        return 'pages.delete';
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $id = $this->route('id');
            if (is_string($id) && SitePage::query()->where('id', $id)->where('is_system', true)->exists()) {
                $validator->errors()->add('id', __('System pages cannot be deleted.'));
            }
        });
    }
}
