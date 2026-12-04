<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\Dealer\BulkDeleteDealerRequest;
use App\Http\Requests\Admin\Dealer\BulkDestroyDealerRequest;
use App\Http\Requests\Admin\Dealer\DeleteDealerRequest;
use App\Http\Requests\Admin\Dealer\DestroyDealerRequest;
use App\Http\Requests\Admin\Dealer\ReorderDealerRequest;
use App\Http\Requests\Admin\Dealer\RestoreDealerRequest;
use App\Http\Requests\Admin\Dealer\StoreDealerRequest;
use App\Http\Requests\Admin\Dealer\UpdateDealerRequest;
use App\Http\Resources\DealerResource;
use App\Models\Dealer;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DealerController extends BaseAdminController
{
    public function index(Request $request): Response
    {
        $this->authorizeView($request, Dealer::class);

        $query = $this->applyTrashedFilter(
            Dealer::query()->with(['translations']),
            $request,
        );
        $this->applySort($query, $request, ['row_no', 'province', 'phone', 'is_active']);

        if ($search = $request->string('search')->trim()->toString()) {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('province', $like)
                    ->orWhereLike('phone', $like)
                    ->orWhereHas('translations', fn (Builder $t) => $t->whereLike('name', $like));
            });
        }

        return Inertia::render('Admin/Dealers/Index', [
            'dealers' => $this->paginatedPayload($query->paginate(12)->withQueryString(), DealerResource::class),
            'filters' => [
                'search' => $search,
                'trashed' => $request->string('trashed', 'without')->toString(),
                'sort' => $request->string('sort')->toString(),
                'dir' => $request->string('dir')->toString(),
            ],
            'trashedCount' => Dealer::onlyTrashed()->count(),
        ]);
    }

    public function store(StoreDealerRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $logger): void {
            $dealer = Dealer::query()->create([
                'row_no' => $validated['row_no'],
                'province' => $validated['province'],
                'district' => $validated['district'] ?? null,
                'phone' => $validated['phone'],
                'telegram' => $validated['telegram'] ?? null,
                'email' => $validated['email'] ?? null,
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'map_url' => $validated['map_url'] ?? null,
                'is_featured' => $validated['is_featured'],
                'is_active' => $validated['is_active'],
            ]);

            $this->lifecycle->syncTranslations($dealer, $validated['translations']);
            $logger->logModel('create', $dealer);
        });

        return back()->with('success', 'Dealer created successfully.');
    }

    public function update(UpdateDealerRequest $request, string $id, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validated();
        $dealer = Dealer::withTrashed()->findOrFail($id);

        DB::transaction(function () use ($dealer, $validated, $logger): void {
            $dealer->update([
                'row_no' => $validated['row_no'],
                'province' => $validated['province'],
                'district' => $validated['district'] ?? null,
                'phone' => $validated['phone'],
                'telegram' => $validated['telegram'] ?? null,
                'email' => $validated['email'] ?? null,
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'map_url' => $validated['map_url'] ?? null,
                'is_featured' => $validated['is_featured'],
                'is_active' => $validated['is_active'],
            ]);

            $this->lifecycle->syncTranslations($dealer, $validated['translations']);
            $logger->logModel('update', $dealer);
        });

        return back()->with('success', 'Dealer updated successfully.');
    }

    public function delete(DeleteDealerRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->softDelete(Dealer::query()->findOrFail($id));

        return back()->with('success', 'Dealer moved to Trash.');
    }

    public function restore(RestoreDealerRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->restore(Dealer::onlyTrashed()->findOrFail($id));

        return back()->with('success', 'Dealer restored.');
    }

    public function destroy(DestroyDealerRequest $request, string $id): RedirectResponse
    {
        $this->lifecycle->forceDestroy(Dealer::withTrashed()->findOrFail($id));

        return back()->with('success', 'Dealer permanently deleted.');
    }

    public function bulkDelete(BulkDeleteDealerRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkSoftDelete(Dealer::class, $ids);

        return back()->with('success', 'Selected dealers moved to Trash.');
    }

    public function bulkDestroy(BulkDestroyDealerRequest $request): RedirectResponse
    {
        /** @var list<string> $ids */
        $ids = $request->validated()['ids'];
        $this->lifecycle->bulkForceDestroy(Dealer::class, $ids);

        return back()->with('success', 'Selected dealers permanently deleted.');
    }

    public function reorder(ReorderDealerRequest $request): RedirectResponse
    {
        /** @var list<array{id: string, row_no: int}> $items */
        $items = $request->validated()['items'];
        $this->lifecycle->reorder(Dealer::class, $items);

        return back()->with('success', 'Dealer order updated.');
    }
}
