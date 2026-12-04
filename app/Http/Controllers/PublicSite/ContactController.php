<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Http\Requests\PublicSite\StorePublicInquiryRequest;
use App\Http\Resources\ProductResource;
use App\Models\Inquiry;
use App\Models\Product;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ContactController extends Controller
{
    public function __construct(private readonly ActivityLogger $logger) {}

    public function create(Request $request, string $locale): Response
    {
        $products = Product::query()
            ->active()
            ->with(['translations'])
            ->ordered()
            ->get();

        $selectedProductId = '';
        $productParam = $request->string('product')->trim()->toString();
        if ($productParam !== '') {
            $matched = $products->first(fn (Product $p): bool => $p->id === $productParam || $p->translations->contains('slug', $productParam));
            if ($matched !== null) {
                $selectedProductId = $matched->id;
            }
        }

        return Inertia::render('Public/Contact', [
            'products' => ProductResource::collection($products)->resolve(),
            'selectedProductId' => $selectedProductId,
            'alternateUrls' => [
                'km' => route('public.contact.create', ['locale' => 'km']),
                'en' => route('public.contact.create', ['locale' => 'en']),
            ],
        ]);
    }

    public function store(StorePublicInquiryRequest $request, string $locale): RedirectResponse
    {
        $validated = $request->validated();

        $inquiry = Inquiry::query()->create([
            'row_no' => 0,
            'product_id' => $validated['product_id'] ?? null,
            'inquiry_type' => $validated['inquiry_type'],
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'company_or_farm' => $validated['company_or_farm'] ?? null,
            'province' => $validated['province'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'new',
            'locale' => $validated['locale'] ?? $locale,
        ]);

        $this->logger->logModel('public-inquiry', $inquiry, [
            'inquiry_type' => $inquiry->inquiry_type,
        ]);

        return redirect()
            ->route('public.contact.create', ['locale' => $locale])
            ->with('success', __('contact.success'));
    }
}
