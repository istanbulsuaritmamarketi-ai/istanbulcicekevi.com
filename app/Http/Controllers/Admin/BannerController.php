<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Services\ImageOptimizerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index(Request $request)
    {
        $selectedPlacement = $request->query('placement', 'all');
        $placements = Banner::PLACEMENTS;

        $query = Banner::orderBy('placement')->orderBy('order')->orderBy('id');
        if ($selectedPlacement !== 'all' && array_key_exists($selectedPlacement, $placements)) {
            $query->where('placement', $selectedPlacement);
        }

        $banners = $query->get();
        $counts = Banner::selectRaw('placement, count(*) as total')
            ->groupBy('placement')
            ->pluck('total', 'placement')
            ->toArray();

        return view('admin.banners.index', compact('banners', 'placements', 'selectedPlacement', 'counts'));
    }

    public function create(Request $request)
    {
        $placements = Banner::PLACEMENTS;
        $defaultPlacement = array_key_exists($request->query('placement', ''), $placements)
            ? $request->query('placement')
            : 'hero_main';

        return view('admin.banners.create', compact('placements', 'defaultPlacement'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateBanner($request, true);
        $data = $this->prepareBannerData($request, $validated);

        Banner::create($data);

        return redirect()
            ->route('admin.banners.index', ['placement' => $data['placement']])
            ->with('success', 'Banner başarıyla eklendi.');
    }

    public function edit(Banner $banner)
    {
        $placements = Banner::PLACEMENTS;
        return view('admin.banners.edit', compact('banner', 'placements'));
    }

    public function update(Request $request, Banner $banner)
    {
        $validated = $this->validateBanner($request, false);
        $data = $this->prepareBannerData($request, $validated, $banner);

        $banner->update($data);

        return redirect()
            ->route('admin.banners.index', ['placement' => $data['placement']])
            ->with('success', 'Banner güncellendi.');
    }

    public function toggle(Banner $banner)
    {
        $banner->update(['is_active' => !$banner->is_active]);

        return redirect()->back()->with(
            'success',
            $banner->is_active ? 'Banner yayına alındı.' : 'Banner pasife çekildi.'
        );
    }

    public function destroy(Banner $banner)
    {
        $placement = $banner->placement;
        $this->deleteImageCopies($banner->image_path);
        $banner->delete();

        return redirect()
            ->route('admin.banners.index', ['placement' => $placement])
            ->with('success', 'Banner silindi.');
    }

    private function validateBanner(Request $request, bool $isCreate): array
    {
        $placementKeys = implode(',', array_keys(Banner::PLACEMENTS));

        return $request->validate([
            'placement' => "required|in:{$placementKeys}",
            'image' => ($isCreate ? 'required' : 'nullable') . '|mimes:jpeg,png,jpg,webp,gif,svg,jfif,avif,bmp|max:25600',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'badge_text' => 'nullable|string|max:120',
            'button_text' => 'nullable|string|max:80',
            'bg_color' => 'nullable|string|max:120',
            'link_url' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0|max:999',
        ], [
            'image.required' => 'Lütfen bir banner görseli seçin.',
            'image.mimes' => 'Banner görseli JPG, PNG, WEBP, GIF, SVG veya AVIF formatında olmalıdır.',
            'image.max' => 'Banner görseli en fazla 25 MB olabilir.',
        ]);
    }

    private function prepareBannerData(Request $request, array $validated, ?Banner $existing = null): array
    {
        $data = [
            'placement' => $validated['placement'],
            'title' => $validated['title'] ?? null,
            'subtitle' => $validated['subtitle'] ?? null,
            'badge_text' => $validated['badge_text'] ?? null,
            'button_text' => $validated['button_text'] ?? null,
            'bg_color' => $validated['bg_color'] ?? null,
            'link_url' => $validated['link_url'] ?? null,
            'order' => (int) ($validated['order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
            'hide_text_overlay' => $request->boolean('hide_text_overlay'),
        ];

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            if ($existing) {
                $this->deleteImageCopies($existing->image_path);
            }
            $storedPath = ImageOptimizerService::optimizeAndStore($request->file('image'), 'banners', 1600, 900, 88);
            $data['image_path'] = $storedPath;
            $this->mirrorToPublicImages($storedPath);
        }

        return $data;
    }

    private function mirrorToPublicImages(string $relativePath): void
    {
        $src = storage_path('app/public/' . ltrim($relativePath, '/'));
        $dst = public_path('images/' . ltrim($relativePath, '/'));
        if (File::exists($src)) {
            File::ensureDirectoryExists(dirname($dst));
            File::copy($src, $dst);
        }
    }

    private function deleteImageCopies(?string $relativePath): void
    {
        if (!$relativePath) {
            return;
        }
        $trimmed = ltrim($relativePath, '/');
        if (Storage::disk('public')->exists($trimmed)) {
            Storage::disk('public')->delete($trimmed);
        }
        $pub = public_path('images/' . $trimmed);
        if (File::exists($pub)) {
            File::delete($pub);
        }
    }
}
