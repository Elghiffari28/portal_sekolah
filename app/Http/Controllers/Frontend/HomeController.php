<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Page;
use App\Models\Polling;
use App\Models\PollingOption;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $pages = Page::where('is_active', true)->orderBy('title')->get();
        $banners    = Banner::where('is_active', true)->orderBy('sort_order')->get();
        $galleries  = Gallery::where('is_active', true)->orderBy('sort_order')->take(8)->get();
        $latestNews = News::where('is_published', true)->latest('published_at')->take(3)->get();

        return view('frontend.home', compact('pages', 'banners', 'galleries', 'latestNews'));
    }

    public function polling()
    {
        $polling = Polling::where('is_active', true)->with('options')->latest()->first();
        return view('frontend.polling', compact('polling'));
    }

    public function pollingVote(Request $request)
    {
        $request->validate(['option_id' => 'required|exists:polling_options,id']);

        // Simple cookie-based duplicate prevention
        $cookieKey = 'voted_polling_' . $request->option_id;
        if ($request->cookie($cookieKey)) {
            return back()->with('error', 'Anda sudah memberikan suara.');
        }

        PollingOption::findOrFail($request->option_id)->increment('votes');

        return back()->with('success', 'Suara Anda telah dicatat.')
            ->withCookie(cookie($cookieKey, '1', 60 * 24 * 30));
    }
}
