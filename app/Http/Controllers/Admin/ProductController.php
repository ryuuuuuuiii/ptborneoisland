<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->with('variants')
            ->withCount(['variants', 'images'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        $product = new Product([
            'status' => 'active',
            'origin' => 'Indonesia',
            'dosage_kg_per_ha' => 1500,
            'is_featured' => true,
            'sort_order' => Product::query()->count() + 1,
        ]);

        return view('admin.products.form', compact('product'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProduct($request);
        $data['slug'] = $this->generateUniqueSlug($data['slug'] ?? $data['name']);

        $this->handleUploads($request, $data);

        $product = Product::query()->create($data);
        $this->syncVariants($product, $request->input('variants', []));
        $this->handleGalleryUploads($product, $request);

        return redirect()->route('admin.products.edit', $product)
            ->with('success', "Produk \"{$product->name}\" berhasil dibuat!");
    }

    public function edit(Product $product): View
    {
        $product->load(['variants', 'images']);

        return view('admin.products.form', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validateProduct($request, $product->id);
        $data['slug'] = $this->generateUniqueSlug($data['slug'] ?? $data['name'], $product->id);

        $this->handleUploads($request, $data, $product);

        $product->update($data);
        $this->syncVariants($product, $request->input('variants', []));
        $this->handleGalleryUploads($product, $request);

        // Update existing image captions if provided
        foreach ($request->input('existing_captions', []) as $imgId => $caption) {
            ProductImage::query()
                ->where('id', $imgId)
                ->where('product_id', $product->id)
                ->update(['caption' => $caption]);
        }

        return redirect()->route('admin.products.edit', $product)
            ->with('success', "Perubahan pada \"{$product->name}\" berhasil disimpan.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', "Produk \"{$name}\" telah dihapus.");
    }

    public function destroyImage(Product $product, ProductImage $image): RedirectResponse
    {
        abort_if($image->product_id !== $product->id, 404);

        if (str_starts_with($image->image_path, 'uploads/')) {
            Storage::disk('public')->delete($image->image_path);
        }
        $image->delete();

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }

    private function validateProduct(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'name' => 'required|string|max:160',
            'slug' => 'nullable|string|max:180',
            'category' => 'required|string|max:120',
            'tagline' => 'nullable|string|max:200',
            'badge_text' => 'nullable|string|max:60',
            'status' => 'required|in:active,coming_soon,draft',
            'is_featured' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'short_description' => 'required|string|max:600',
            'description' => 'nullable|string',
            'composition' => 'nullable|string|max:255',
            'grain_options' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:120',
            'moisture_content' => 'nullable|string|max:120',
            'grade' => 'nullable|string|max:255',
            'origin' => 'nullable|string|max:120',
            'min_order' => 'nullable|string|max:160',
            'shelf_life' => 'nullable|string|max:160',
            'lab_test_info' => 'nullable|string|max:1000',
            'certification_info' => 'nullable|string|max:1000',
            'dosage_kg_per_ha' => 'nullable|integer|min:10|max:50000',
            'video_title' => 'nullable|string|max:200',
            'video_description' => 'nullable|string|max:1000',
            'video_url' => 'nullable|string|max:400',
            'main_image_file' => 'nullable|image|max:5120',
            'video_file_upload' => 'nullable|mimetypes:video/mp4,video/webm,video/quicktime|max:51200',
            'video_thumbnail_file' => 'nullable|image|max:4096',
            'gallery_images.*' => 'nullable|image|max:5120',
            'variants.*.min_order_qty' => 'nullable|integer|min:1|max:100000',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['dosage_kg_per_ha'] = (int) ($validated['dosage_kg_per_ha'] ?? 1500);

        // Parse structured repeatable fields
        $validated['specifications'] = $this->parsePairs(
            $request->input('spec_labels', []),
            $request->input('spec_values', []),
            'label',
            'value'
        );
        $validated['advantages'] = $this->parsePairs(
            $request->input('adv_titles', []),
            $request->input('adv_descriptions', []),
            'title',
            'description'
        );

        $appSectors = $request->input('app_sectors', []);
        $appDescs = $request->input('app_descriptions', []);
        $appNotes = $request->input('app_notes', []);
        $apps = [];
        foreach ($appSectors as $i => $sector) {
            $sector = trim((string) $sector);
            if ($sector === '') {
                continue;
            }
            $apps[] = [
                'sector' => $sector,
                'description' => trim((string) ($appDescs[$i] ?? '')),
                'note' => filled($appNotes[$i] ?? null) ? trim((string) $appNotes[$i]) : null,
            ];
        }
        $validated['applications'] = $apps;

        $stepTitles = $request->input('step_titles', []);
        $stepDescs = $request->input('step_descriptions', []);
        $steps = [];
        $num = 1;
        foreach ($stepTitles as $i => $title) {
            $title = trim((string) $title);
            if ($title === '') {
                continue;
            }
            $steps[] = [
                'step' => str_pad((string) $num++, 2, '0', STR_PAD_LEFT),
                'title' => $title,
                'description' => trim((string) ($stepDescs[$i] ?? '')),
            ];
        }
        $validated['usage_steps'] = $steps;

        unset(
            $validated['main_image_file'],
            $validated['video_file_upload'],
            $validated['video_thumbnail_file'],
            $validated['gallery_images']
        );

        return $validated;
    }

    private function parsePairs(array $keys, array $values, string $kName, string $vName): array
    {
        $items = [];
        foreach ($keys as $i => $k) {
            $k = trim((string) $k);
            $v = trim((string) ($values[$i] ?? ''));
            if ($k === '' && $v === '') {
                continue;
            }
            $items[] = [$kName => $k, $vName => $v];
        }

        return $items;
    }

    private function handleUploads(Request $request, array &$data, ?Product $existing = null): void
    {
        if ($request->hasFile('main_image_file')) {
            $path = $request->file('main_image_file')->store('uploads/products', 'public');
            $data['main_image'] = $path;
        }

        if ($request->hasFile('video_file_upload')) {
            $path = $request->file('video_file_upload')->store('uploads/videos', 'public');
            $data['video_file'] = $path;
        } elseif ($request->boolean('remove_video_file') && $existing?->video_file) {
            if (str_starts_with($existing->video_file, 'uploads/')) {
                Storage::disk('public')->delete($existing->video_file);
            }
            $data['video_file'] = null;
        }

        if ($request->hasFile('video_thumbnail_file')) {
            $path = $request->file('video_thumbnail_file')->store('uploads/thumbnails', 'public');
            $data['video_thumbnail'] = $path;
        }
    }

    private function handleGalleryUploads(Product $product, Request $request): void
    {
        if (! $request->hasFile('gallery_images')) {
            return;
        }
        $captions = $request->input('gallery_captions', []);
        $maxOrder = (int) $product->images()->max('sort_order');

        foreach ($request->file('gallery_images') as $idx => $file) {
            if (! $file || ! $file->isValid()) {
                continue;
            }
            $path = $file->store('uploads/products/gallery', 'public');
            $product->images()->create([
                'image_path' => $path,
                'caption' => trim((string) ($captions[$idx] ?? 'Foto Produk')),
                'sort_order' => ++$maxOrder,
            ]);
        }
    }

    private function syncVariants(Product $product, array $variantsInput): void
    {
        $keptIds = [];
        $order = 1;

        foreach ($variantsInput as $row) {
            $sizeLabel = trim((string) ($row['size_label'] ?? ''));
            $name = trim((string) ($row['name'] ?? ''));
            if ($sizeLabel === '' && $name === '') {
                continue;
            }
            $name = $name !== '' ? $name : "Varian {$sizeLabel}";
            $sizeLabel = $sizeLabel !== '' ? $sizeLabel : $name;

            $rawPrice = preg_replace('/\D+/', '', (string) ($row['price'] ?? ''));
            $price = $rawPrice !== '' ? (int) $rawPrice : null;

            $payload = [
                'name' => $name,
                'size_label' => $sizeLabel,
                'grain_type' => trim((string) ($row['grain_type'] ?? '')) ?: null,
                'packaging_type' => trim((string) ($row['packaging_type'] ?? '')) ?: null,
                'weight_kg' => max(0.1, (float) ($row['weight_kg'] ?? 1)),
                'price' => $price,
                'price_unit' => trim((string) ($row['price_unit'] ?? 'karung')) ?: 'karung',
                'min_order_qty' => max(1, (int) ($row['min_order_qty'] ?? 1)),
                'stock_status' => in_array($row['stock_status'] ?? 'available', ['available', 'preorder', 'custom'], true)
                    ? $row['stock_status']
                    : 'available',
                'sku' => trim((string) ($row['sku'] ?? '')) ?: null,
                'is_default' => ! empty($row['is_default']),
                'sort_order' => $order++,
            ];

            if (! empty($row['id'])) {
                $variant = $product->variants()->where('id', $row['id'])->first();
                if ($variant) {
                    $variant->update($payload);
                    $keptIds[] = $variant->id;
                    continue;
                }
            }

            $created = $product->variants()->create($payload);
            $keptIds[] = $created->id;
        }

        if (count($keptIds) > 0) {
            $product->variants()->whereNotIn('id', $keptIds)->delete();
        }
    }

    private function generateUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'produk';
        $slug = $base;
        $counter = 2;

        while (
            Product::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}

