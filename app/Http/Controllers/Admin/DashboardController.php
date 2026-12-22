<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\TutorialVideo;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_products' => Product::query()->count(),
            'active_products' => Product::query()->where('status', 'active')->count(),
            'coming_soon_products' => Product::query()->where('status', 'coming_soon')->count(),
            'total_variants' => ProductVariant::query()->count(),
            'new_inquiries' => Inquiry::query()->where('status', 'baru')->count(),
            'total_inquiries' => Inquiry::query()->count(),
            'total_videos' => TutorialVideo::query()->where('is_active', true)->count(),
            'pending_reviews' => Review::query()->where('is_approved', false)->count(),
            'approved_reviews' => Review::query()->where('is_approved', true)->count(),
        ];

        $recentInquiries = Inquiry::query()->with(['product', 'variant'])->latest()->take(6)->get();
        $products = Product::query()->withCount('variants')->orderBy('sort_order')->get();

        return view('admin.dashboard', compact('stats', 'recentInquiries', 'products'));
    }
}

