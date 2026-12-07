<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryPageSettings;
use Illuminate\Http\Request;

class GalleryPageController extends Controller
{
    public function edit()
    {
        $page = GalleryPageSettings::first();
        if (!$page) {
            $page = GalleryPageSettings::create([
                'seo_title' => 'Photo Gallery',
                'seo_description' => 'View our beautiful photo gallery',
                'hero_image' => '/assets/img/gallery/3.jpg',
                'hero_title' => 'Photo Gallery',
                'hero_subtitle' => 'our moments',
                'sections' => GalleryPageSettings::defaultSections(),
                'content' => GalleryPageSettings::defaultContent(),
            ]);
        }
        
        return redirect()->route('admin.gallery-images.index');
    }

    public function update(Request $request)
    {
        $page = GalleryPageSettings::first();
        if (!$page) {
            $page = new GalleryPageSettings();
        }

        $page->seo_title = $request->input('seo_title');
        $page->seo_description = $request->input('seo_description');
        $page->hero_image = $request->input('hero_image');
        $page->hero_title = $request->input('hero_title');
        $page->hero_subtitle = $request->input('hero_subtitle');

        // Sections visibility
        $sections = $page->sections ?? GalleryPageSettings::defaultSections();
        if (is_string($sections)) {
            $decoded = json_decode($sections, true);
            $sections = is_array($decoded) ? $decoded : GalleryPageSettings::defaultSections();
        }
        if (!is_array($sections)) {
            $sections = GalleryPageSettings::defaultSections();
        }
        foreach (GalleryPageSettings::sectionKeys() as $section) {
            $visible = $request->boolean("sections.$section.visible");
            if (!isset($sections[$section]) || !is_array($sections[$section])) {
                $sections[$section] = ['visible' => true];
            }
            $sections[$section]['visible'] = $visible;
        }
        $page->sections = $sections;
        
        // Content fields
        $content = $request->input('content', []);
        if (is_string($content)) {
            $content = json_decode($content, true) ?? [];
        }
        if (!is_array($content)) {
            $content = [];
        }
        $page->content = $content;
        
        $page->save();

        return redirect()->route('admin.gallery-page.edit')->with('success', 'Gallery page updated successfully!');
    }

    public function reset()
    {
        $page = GalleryPageSettings::first();
        if ($page) {
            $page->hero_image = '/assets/img/gallery/3.jpg';
            $page->hero_title = 'Photo Gallery';
            $page->hero_subtitle = 'our moments';
            $page->sections = GalleryPageSettings::defaultSections();
            $page->content = GalleryPageSettings::defaultContent();
            $page->save();
        }

        return redirect()->route('admin.gallery-page.edit')->with('success', 'Gallery page reset to defaults!');
    }
}
