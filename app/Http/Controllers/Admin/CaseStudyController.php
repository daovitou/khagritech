<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\CaseStudy\BulkDeleteCaseStudyRequest;
use App\Http\Requests\Admin\CaseStudy\BulkDestroyCaseStudyRequest;
use App\Http\Requests\Admin\CaseStudy\DeleteCaseStudyRequest;
use App\Http\Requests\Admin\CaseStudy\DestroyCaseStudyRequest;
use App\Http\Requests\Admin\CaseStudy\ReorderCaseStudyRequest;
use App\Http\Requests\Admin\CaseStudy\RestoreCaseStudyRequest;
use App\Http\Requests\Admin\CaseStudy\StoreCaseStudyRequest;
use App\Http\Requests\Admin\CaseStudy\UpdateCaseStudyRequest;
use App\Http\Resources\CaseStudyResource;
use App\Http\Resources\CropResource;
use App\Http\Resources\MediaAssetResource;
use App\Http\Resources\ProductResource;
use App\Models\CaseStudy;
use App\Models\Crop;
use App\Models\MediaAsset;
use App\Models\Product;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class CaseStudyController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $this->authorizeView($request, CaseStudy::class);

        $query = $this->applyTrashedFilter(
            CaseStudy::query()->with(['translations', 'crop.translations', 'product.translations', 'featuredImage']),
            $request,
        );
        $this->applySort($query, $request, ['row_no', 'province', 'yield_gain_percent', 'is_active', 'trial_date'], 'trial_date', 'desc');

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('province', $like)
                    ->orWhereHas('translations', fn (Builder $t) => $t->whereLike('title', $like));
            });
        }

        return Inertia::render('Admin/CaseStudies/Index', [
            'caseStudies' => $this->paginatedPayload($query->paginate(12)->withQueryString(), CaseStudyResource::class),
            'filters' => [
                'search' => $search,
                'trashed' => $request->string('trashed', 'without')->toString(),
                'sort' => $request->string('sort')->toString(),
                'dir' => $request->string('dir')->toString(),
            ],
            'trashedCount' => CaseStudy::onlyTrashed()->count(),
        ]);
    }

    public function create(Request $request): Response
    {
        abort_unless($request->user()?->can('create', CaseStudy::class) ?? false, 403);

        return Inertia::render('Admin/CaseStudies/Form', [
            'caseStudy' => null,
            'crops' => CropResource::collection(Crop::query()->with('translations')->ordered()->get())->resolve(),
            'products' => ProductResource::collection(Product::query()->with('translations')->ordered()->get())->resolve(),
            'mediaAssets' => MediaAssetResource::collection(MediaAsset::query()->ordered()->limit(60)->get())->resolve(),
        ]);
    }

    public function store(StoreCaseStudyRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $logger): void {
            $study = CaseStudy::query()->create([
                'row_no' => $validated['row_no'],
                'crop_id' => $validated['crop_id'] ?? null,
                'product_id' => $validated['product_id'] ?? null,
                'featured_image_id' => $validated['featured_image_id'] ?? null,
                'province' => $validated['province'],
                'yield_increase_percent' => $validated['yield_increase_percent'] ?? null,
                'trial_date' => $validated['trial_date'] ?? null,
                'is_featured' => $validated['is_featured'],
                'is_active' => $validated['is_active'],
            ]);

            $this->lifecycle->syncTranslations($study, $validated['translations']);
            $logger->logModel('create', $study);
        });

        return redirect()->route('admin.case-studies.index')->with('success', 'Case study created successfully.');
    }

    public function edit(Request $request, string $id): Response
    {
        $study = CaseStudy::withTrashed()
            ->with(['translations', 'crop.translations', 'product.translations', 'featuredImage'])
            ->findOrFail($id);

        abort_unless($request->user()?->can('update', $study) ?? false, 403);

        return Inertia::render('Admin/CaseStudies/Form', [
            'caseStudy' => (new CaseStudyResource($study))->resolve(),
            'crops' => CropResource::collection(Crop::query()->with('translations')->ordered()->get())->resolve(),
            'products' => ProductResource::collection(Product::query()->with('translations')->ordered()->get())->resolve(),
            'mediaAssets' => MediaAssetResource::collection(MediaAsset::query()->ordered()->limit(60)->get())->resolve(),
        ]);
    }

    public function update(UpdateCaseStudyRequest $request, string $id, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();
        $study = CaseStudy::withTrashed()->findOrFail($id);

        DB::transaction(function () use ($study, $validated, $logger): void {
            $study->update([
                'row_no' => $validated['row_no'],
                'crop_id' => $validated['crop_id'] ?? null,
                'product_id' => $validated['product_id'] ?? null,
                'featured_image_id' => $validated['featured_image_id'] ?? null,
                'province' => $validated['province'],
                'yield_increase_percent' => $validated['yield_increase_percent'] ?? null,
                'trial_date' => $validated['trial_date'] ?? null,
                'is_featured' => $validated['is_featured'],
                'is_active' => $validated['is_active'],
            ]);

            $this->lifecycle->syncTranslations($study, $validated['translations']);
            $logger->logModel('update', $study);
        });

        return redirect()->route('admin.case-studies.index')->with('success', 'Case study updated successfully.');
    }

    public function delete(DeleteCaseStudyRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->softDelete(CaseStudy::query()->findOrFail($id));

        return back()->with('success', 'Case study moved to Trash.');
    }

    public function restore(RestoreCaseStudyRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->restore(CaseStudy::onlyTrashed()->findOrFail($id));

        return back()->with('success', 'Case study restored.');
    }

    public function destroy(DestroyCaseStudyRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->forceDestroy(CaseStudy::withTrashed()->findOrFail($id));

        return back()->with('success', 'Case study permanently deleted.');
    }

    public function bulkDelete(BulkDeleteCaseStudyRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkSoftDelete(CaseStudy::class, $ids);

        return back()->with('success', 'Selected case studies moved to Trash.');
    }

    public function bulkDestroy(BulkDestroyCaseStudyRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkForceDestroy(CaseStudy::class, $ids);

        return back()->with('success', 'Selected case studies permanently deleted.');
    }

    public function reorder(ReorderCaseStudyRequest $request): RedirectResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(CaseStudy::class, $items);

        return back()->with('success', 'Case study order updated.');
    }
}
