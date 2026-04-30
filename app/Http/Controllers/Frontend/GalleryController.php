<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryVideo;
use App\Models\Agenda;
use App\Models\News;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries  = Gallery::where('is_active', true)->orderBy('sort_order')->paginate(16);
        $categories = Gallery::where('is_active', true)->distinct()->pluck('category')->filter();
        $agendas    = Agenda::where('is_active', true)->orderBy('event_date','desc')->take(3)->get();
        $latestNews = News::where('is_published', true)->latest('published_at')->take(3)->get();
        return view('frontend.galeri.foto', compact('galleries', 'categories', 'agendas', 'latestNews'));
    }

    public function video()
    {
        $videos     = GalleryVideo::where('is_active', true)->orderBy('sort_order')->paginate(12);
        $agendas    = Agenda::where('is_active', true)->orderBy('event_date','desc')->take(3)->get();
        $latestNews = News::where('is_published', true)->latest('published_at')->take(3)->get();
        return view('frontend.galeri.video', compact('videos', 'agendas', 'latestNews'));
    }
}
