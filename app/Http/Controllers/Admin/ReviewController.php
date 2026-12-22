<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');

        $query = Review::query()
            ->with('product')
            ->orderBy('is_approved')
            ->latest();

        if ($status === 'pending') {
            $query->where('is_approved', false);
        } elseif ($status === 'approved') {
            $query->where('is_approved', true);
        }

        $reviews = $query->get();
        $counts = [
            'all' => Review::query()->count(),
            'pending' => Review::query()->where('is_approved', false)->count(),
            'approved' => Review::query()->where('is_approved', true)->count(),
        ];
        $products = Product::query()->orderBy('sort_order')->get(['id', 'name']);

        return view('admin.reviews.index', compact('reviews', 'products', 'status', 'counts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'customer_name' => 'required|string|max:100',
            'business_or_city' => 'required|string|max:120',
            'sector' => 'required|string|max:60',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        Review::query()->create([
            ...$validated,
            'is_approved' => true,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return back()->with('success', 'Ulasan pelanggan berhasil ditambahkan.');
    }

    public function toggleApprove(Review $review): RedirectResponse
    {
        $newState = ! $review->is_approved;
        $review->update(['is_approved' => $newState]);

        return back()->with('success', $newState
            ? 'Ulasan disetujui dan sekarang tampil di halaman Ulasan.'
            : 'Ulasan disembunyikan dari halaman Ulasan.');
    }

    public function toggleFeature(Review $review): RedirectResponse
    {
        $review->update(['is_featured' => ! $review->is_featured]);

        return back()->with('success', 'Status unggulan ulasan berhasil diubah.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', 'Ulasan telah dihapus.');
    }
}

