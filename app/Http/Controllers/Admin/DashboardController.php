<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ActivityLogResource;
use App\Http\Resources\InquiryResource;
use App\Models\ActivityLog;
use App\Models\CaseStudy;
use App\Models\Category;
use App\Models\Crop;
use App\Models\Dealer;
use App\Models\Inquiry;
use App\Models\MediaAsset;
use App\Models\Post;
use App\Models\Product;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $trashedCount = Product::onlyTrashed()->count()
            + Category::onlyTrashed()->count()
            + Crop::onlyTrashed()->count()
            + Post::onlyTrashed()->count()
            + CaseStudy::onlyTrashed()->count()
            + Dealer::onlyTrashed()->count()
            + Inquiry::onlyTrashed()->count()
            + MediaAsset::onlyTrashed()->count();

        $recentInquiries = Inquiry::query()
            ->with('product.translations')
            ->latest()
            ->limit(5)
            ->get();

        $recentLogs = ActivityLog::query()
            ->with('user')
            ->latest()
            ->limit(8)
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'counts' => [
                'products' => Product::query()->count(),
                'categories' => Category::query()->count(),
                'crops' => Crop::query()->count(),
                'posts' => Post::query()->count(),
                'case_studies' => CaseStudy::query()->count(),
                'dealers' => Dealer::query()->count(),
                'inquiries_open' => Inquiry::query()->whereIn('status', ['new', 'in_progress'])->count(),
                'inquiries_total' => Inquiry::query()->count(),
                'media' => MediaAsset::query()->count(),
                'users' => User::query()->count(),
                'trashed' => $trashedCount,
            ],
            'recentInquiries' => InquiryResource::collection($recentInquiries)->resolve(),
            'recentLogs' => ActivityLogResource::collection($recentLogs)->resolve(),
        ]);
    }
}
