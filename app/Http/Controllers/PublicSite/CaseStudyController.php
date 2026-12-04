<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Http\Resources\CaseStudyResource;
use App\Models\CaseStudy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CaseStudyController extends Controller
{
    public function index(Request $request, string $locale): Response
    {
        $province = $request->string('province')->trim()->toString();

        $query = CaseStudy::query()
            ->active()
            ->with(['translations', 'crop.translations', 'product.translations', 'featuredImage']);

        if ($province !== '') {
            $query->where('province', $province);
        }

        $studies = $query->ordered('trial_date', 'desc')->paginate(9)->withQueryString();
        $provinces = CaseStudy::query()->active()->distinct()->orderBy('province')->pluck('province')->values()->all();

        return Inertia::render('Public/CaseStudies/Index', [
            'caseStudies' => [
                'data' => CaseStudyResource::collection($studies->items())->resolve(),
                'links' => $studies->linkCollection()->toArray(),
                'meta' => [
                    'current_page' => $studies->currentPage(),
                    'last_page' => $studies->lastPage(),
                    'total' => $studies->total(),
                ],
            ],
            'provinces' => $provinces,
            'filters' => [
                'province' => $province,
            ],
            'alternateUrls' => [
                'km' => route('public.case_studies.index', ['locale' => 'km']),
                'en' => route('public.case_studies.index', ['locale' => 'en']),
            ],
        ]);
    }

    public function show(string $locale, string $slug): Response
    {
        $study = CaseStudy::query()
            ->active()
            ->with(['translations', 'crop.translations', 'product.translations', 'featuredImage'])
            ->where(function (Builder $q) use ($slug): void {
                if (preg_match('/^[0-9a-fA-F-]{36}$/', $slug)) {
                    $q->where('id', $slug);
                } else {
                    $q->whereHas('translations', fn (Builder $t) => $t->where('slug', $slug));
                }
            })
            ->firstOrFail();

        $kmSlug = (string) ($study->translated('slug', 'km') ?? $slug);
        $enSlug = (string) ($study->translated('slug', 'en') ?? $slug);

        return Inertia::render('Public/CaseStudies/Show', [
            'caseStudy' => (new CaseStudyResource($study))->resolve(),
            'alternateUrls' => [
                'km' => route('public.case_studies.show', ['locale' => 'km', 'slug' => $kmSlug]),
                'en' => route('public.case_studies.show', ['locale' => 'en', 'slug' => $enSlug]),
            ],
        ]);
    }
}
