<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Gallery;
use App\Models\ContactMessage;
use App\Models\PpdbRegistration;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'news'     => News::count(),
            'gallery'  => Gallery::count(),
            'messages' => ContactMessage::where('is_read', false)->count(),
            'ppdb'     => PpdbRegistration::count(),
        ];

        $recentNews     = News::latest()->take(8)->get();
        $recentMessages = ContactMessage::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentNews', 'recentMessages'));
    }
}
