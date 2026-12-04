<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Http\Resources\DealerResource;
use App\Models\Dealer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DealerController extends Controller
{
    public function index(Request $request, string $locale): Response
    {
        $province = $request->string('province')->trim()->toString();
        $search = $request->string('search')->trim()->toString();

        $query = Dealer::query()->active()->with(['translations'])->ordered();

        if ($province !== '') {
            $query->where('province', $province);
        }

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function (Builder $q) use ($like): void {
                $q->whereLike('province', $like)
                    ->orWhereLike('district', $like)
                    ->orWhereLike('phone', $like)
                    ->orWhereHas('translations', fn (Builder $t) => $t
                        ->whereLike('name', $like)
                        ->orWhereLike('address', $like));
            });
        }

        $dealers = $query->paginate(12)->withQueryString();
        $provinces = Dealer::query()->active()->distinct()->orderBy('province')->pluck('province')->values()->all();

        return Inertia::render('Public/Dealers/Index', [
            'dealers' => [
                'data' => DealerResource::collection($dealers->items())->resolve(),
                'links' => $dealers->linkCollection()->toArray(),
                'meta' => [
                    'current_page' => $dealers->currentPage(),
                    'last_page' => $dealers->lastPage(),
                    'total' => $dealers->total(),
                ],
            ],
            'provinces' => $provinces,
            'filters' => [
                'province' => $province,
                'search' => $search,
            ],
            'alternateUrls' => [
                'km' => route('public.dealers.index', ['locale' => 'km']),
                'en' => route('public.dealers.index', ['locale' => 'en']),
            ],
        ]);
    }
}
