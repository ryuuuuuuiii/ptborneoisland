<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\TutorialVideo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class VideoController extends Controller
{
    public function index(): View
    {
        $videos = TutorialVideo::query()
            ->with('product')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $products = Product::query()->orderBy('sort_order')->get(['id', 'name']);

        return view('admin.videos.index', compact('videos', 'products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateVideo($request);

        if ($request->hasFile('video_file_upload')) {
            $data['video_file'] = $request->file('video_file_upload')->store('uploads/videos', 'public');
        }
        if ($request->hasFile('thumbnail_upload')) {
            $data['thumbnail_path'] = $request->file('thumbnail_upload')->store('uploads/thumbnails', 'public');
        }

        if ($data['is_featured']) {
            TutorialVideo::query()->update(['is_featured' => false]);
        }

        TutorialVideo::query()->create($data);

        return back()->with('success', 'Video tutorial berhasil ditambahkan.');
    }

    public function update(Request $request, TutorialVideo $video): RedirectResponse
    {
        $data = $this->validateVideo($request);

        if ($request->hasFile('video_file_upload')) {
            if ($video->video_file && str_starts_with($video->video_file, 'uploads/')) {
                Storage::disk('public')->delete($video->video_file);
            }
            $data['video_file'] = $request->file('video_file_upload')->store('uploads/videos', 'public');
        }
        if ($request->hasFile('thumbnail_upload')) {
            $data['thumbnail_path'] = $request->file('thumbnail_upload')->store('uploads/thumbnails', 'public');
        }

        if ($data['is_featured']) {
            TutorialVideo::query()->where('id', '!=', $video->id)->update(['is_featured' => false]);
        }

        $video->update($data);

        return back()->with('success', "Video \"{$video->title}\" berhasil diperbarui.");
    }

    public function destroy(TutorialVideo $video): RedirectResponse
    {
        if ($video->video_file && str_starts_with($video->video_file, 'uploads/')) {
            Storage::disk('public')->delete($video->video_file);
        }
        $video->delete();

        return back()->with('success', 'Video tutorial telah dihapus.');
    }

    private function validateVideo(Request $request): array
    {
        $validated = $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'title' => 'required|string|max:200',
            'subtitle' => 'nullable|string|max:240',
            'description' => 'nullable|string|max:1500',
            'category' => 'required|string|max:80',
            'duration_label' => 'nullable|string|max:20',
            'video_url' => 'nullable|string|max:400',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'video_file_upload' => 'nullable|mimetypes:video/mp4,video/webm,video/quicktime|max:51200',
            'thumbnail_upload' => 'nullable|image|max:4096',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        unset($validated['video_file_upload'], $validated['thumbnail_upload']);

        return $validated;
    }
}

