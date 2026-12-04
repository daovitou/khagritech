<?php

namespace App\Http\Requests\Admin\SitePage;

use App\Http\Requests\Concerns\BaseDestroyRequest;
use App\Models\SitePage;
use Illuminate\Validation\Validator;

class DestroySitePageRequest extends BaseDestroyRequest
{
    protected function modelClass(): string
    {
        return SitePage::class;
    }

    protected function permissionAction(): string
    {
        return 'pages.destroy';
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $id = $this->route('id');
            if (is_string($id) && SitePage::withTrashed()->where('id', $id)->where('is_system', true)->exists()) {
                $validator->errors()->add('id', __('System pages cannot be permanently deleted.'));
            }
        });
    }
}
