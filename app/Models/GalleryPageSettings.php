<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryPageSettings extends Model
{
    protected $table = 'gallery_page_settings';
    
    protected $fillable = [
        'seo_title',
        'seo_description',
        'hero_image',
        'hero_title',
        'hero_subtitle',
        'sections',
        'content',
    ];
    
    protected $casts = [
        'sections' => 'array',
        'content' => 'array',
    ];

    public static function sectionKeys(): array
    {
        return [
            'hero',
            'gallery',
        ];
    }

    public static function sectionLabels(): array
    {
        return [
            'hero' => 'Hero Section',
            'gallery' => 'Gallery Section',
        ];
    }

    public static function defaultSections(): array
    {
        $defaults = [];
        foreach (self::sectionKeys() as $k) {
            $defaults[$k] = ['visible' => true];
        }
        return $defaults;
    }

    public static function defaultContent(): array
    {
        return [
            'hero_title' => 'Photo Gallery',
            'hero_subtitle' => 'our moments',
            'gallery_title' => 'Explore Our Beautiful Spaces',
        ];
    }

    public function visible(string $key): bool
    {
        $sections = $this->sections ?? [];
        return (bool)($sections[$key]['visible'] ?? true);
    }

    public function content(string $key, $default = null)
    {
        $content = $this->content ?? [];
        return $content[$key] ?? $default;
    }

    public static function instance(): self
    {
        $page = self::first();
        if (!$page) {
            $page = self::create([
                'seo_title' => 'Photo Gallery',
                'seo_description' => 'View our beautiful photo gallery',
                'hero_image' => '/assets/img/gallery/3.jpg',
                'hero_title' => 'Photo Gallery',
                'hero_subtitle' => 'our moments',
                'sections' => self::defaultSections(),
                'content' => self::defaultContent(),
            ]);
        }
        return $page;
    }
}
