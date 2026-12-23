<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Page;
use Illuminate\Support\Facades\Storage;

class PageController extends Controller
{
    public function show($slug)
    {
        $page = Page::where('slug', $slug)->where('is_published', true)->firstOrFail();
        
        $locale = app()->getLocale() ?: 'fr';
        $title = $page->getTranslation('title', $locale, false);
        $content = $page->getTranslation('content', $locale, false);
        
        if (is_array($content)) {
            foreach ($content as &$block) {
                if (isset($block['data'])) {
                    // Hero block
                    if ($block['type'] === 'hero' && isset($block['data']['slides'])) {
                        foreach ($block['data']['slides'] as &$slide) {
                            if (isset($slide['media']) && !filter_var($slide['media'], FILTER_VALIDATE_URL)) {
                                $slide['media'] = url('storage/' . $slide['media']);
                            }
                        }
                    }
                    // Text Media Split
                    if ($block['type'] === 'text_media_split' && isset($block['data']['image']) && !filter_var($block['data']['image'], FILTER_VALIDATE_URL)) {
                        $block['data']['image'] = url('storage/' . $block['data']['image']);
                    }
                    // Partners Logo
                    if ($block['type'] === 'partners_logo' && isset($block['data']['logos'])) {
                        foreach ($block['data']['logos'] as &$logoItem) {
                            if (isset($logoItem['logo']) && !filter_var($logoItem['logo'], FILTER_VALIDATE_URL)) {
                                $logoItem['logo'] = url('storage/' . $logoItem['logo']);
                            }
                            if (isset($logoItem['image']) && !filter_var($logoItem['image'], FILTER_VALIDATE_URL)) {
                                $logoItem['image'] = url('storage/' . $logoItem['image']);
                            }
                        }
                    }
                }
            }
        }
        
        return response()->json([
            'id' => $page->id,
            'slug' => $page->slug,
            'is_published' => $page->is_published,
            'title' => $title,
            'content' => $content,
        ]);
    }
}
