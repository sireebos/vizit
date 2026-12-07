<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
use App\Models\GalleryPageSettings;
use Illuminate\Http\Request;

class GalleryImageController extends Controller
{
    public function index()
    {
        $images = GalleryImage::ordered()->get();
        $pageSettings = GalleryPageSettings::instance();
        return view('admin.gallery-images.index', compact('images', 'pageSettings'));
    }

    public function create()
    {
        return view('admin.gallery-images.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'image_url' => 'required|string',
            'caption' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable',
        ]);
        $validated['is_active'] = (bool) $request->input('is_active', 0);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        GalleryImage::create($validated);
        return redirect()->route('admin.gallery-images.index')->with('success', 'Gallery image created.');
    }

    public function edit(GalleryImage $gallery_image)
    {
        return view('admin.gallery-images.edit', ['image' => $gallery_image]);
    }

    public function update(Request $request, GalleryImage $gallery_image)
    {
        $validated = $request->validate([
            'image_url' => 'required|string',
            'caption' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable',
        ]);
        $validated['is_active'] = (bool) $request->input('is_active', 0);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $gallery_image->update($validated);
        return redirect()->route('admin.gallery-images.index')->with('success', 'Gallery image updated.');
    }

    public function destroy(GalleryImage $gallery_image)
    {
        $gallery_image->delete();
        return redirect()->route('admin.gallery-images.index')->with('success', 'Gallery image deleted.');
    }

    /**
     * Update gallery page settings (hero section)
     */
    public function updatePageSettings(Request $request)
    {
        $pageSettings = GalleryPageSettings::instance();
        
        $pageSettings->hero_image = $request->input('hero_image');
        $pageSettings->hero_title = $request->input('hero_title', 'Photo Gallery');
        $pageSettings->hero_subtitle = $request->input('hero_subtitle', 'our moments');
        $pageSettings->seo_title = $request->input('seo_title');
        $pageSettings->seo_description = $request->input('seo_description');
        
        // Content fields
        $content = $request->input('content', []);
        if (is_string($content)) {
            $content = json_decode($content, true) ?? [];
        }
        if (!is_array($content)) {
            $content = [];
        }
        $pageSettings->content = $content;
        
        $pageSettings->save();

        return redirect()->route('admin.gallery-images.index')->with('success', 'Gallery page settings updated.');
    }

    /**
     * Reset gallery page settings to defaults
     */
    public function resetPageSettings()
    {
        $pageSettings = GalleryPageSettings::instance();
        
        $pageSettings->hero_image = '/assets/img/gallery/3.jpg';
        $pageSettings->hero_title = 'Photo Gallery';
        $pageSettings->hero_subtitle = 'our moments';
        $pageSettings->content = GalleryPageSettings::defaultContent();
        
        $pageSettings->save();

        return redirect()->route('admin.gallery-images.index')->with('success', 'Gallery page settings reset to defaults.');
    }
}

