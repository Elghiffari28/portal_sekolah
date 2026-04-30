<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Achievement;
use App\Models\Agenda;
use App\Models\News;

class PageController extends Controller
{
    public function show($slug)
    {
        $page    = Page::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $agendas = Agenda::where('is_active', true)->orderBy('event_date','desc')->take(3)->get();
        $latestNews = News::where('is_published', true)->latest('published_at')->take(3)->get();
        return view('frontend.page', compact('page', 'agendas', 'latestNews'));
    }

    public function prestasi()
    {
        $achievements = Achievement::where('is_active', true)->orderBy('year','desc')->paginate(12);
        $agendas = Agenda::where('is_active', true)->orderBy('event_date','desc')->take(3)->get();
        $latestNews = News::where('is_published', true)->latest('published_at')->take(3)->get();
        return view('frontend.prestasi', compact('achievements', 'agendas', 'latestNews'));
    }

    public function faq()
    {
        return view('frontend.faq');
    }

    public function sitemap()
    {
        $pages = Page::where('is_active', true)->orderBy('sort_order')->get();
        $news  = \App\Models\News::where('is_published', true)->latest()->take(20)->get();
        return view('frontend.sitemap', compact('pages', 'news'));
    }
}
