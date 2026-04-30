<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Agenda;

class NewsController extends Controller
{
    public function index()
    {
        $news        = News::where('is_published', true)->latest('published_at')->paginate(9);
        $latestNews  = News::where('is_published', true)->latest('published_at')->take(5)->get();
        $galleries   = \App\Models\Gallery::where('is_active', true)->take(6)->get();
        $agendas     = Agenda::where('is_active', true)->orderBy('event_date', 'desc')->take(3)->get();

        return view('frontend.berita.index', compact('news', 'latestNews', 'galleries', 'agendas'));
    }

    public function show($slug)
    {
        $news       = News::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $related    = News::where('is_published', true)->where('id', '!=', $news->id)->latest('published_at')->take(3)->get();
        $latestNews = News::where('is_published', true)->latest('published_at')->take(5)->get();
        $agendas    = Agenda::where('is_active', true)->orderBy('event_date', 'desc')->take(3)->get();

        return view('frontend.berita.show', compact('news', 'related', 'latestNews', 'agendas'));
    }
}
