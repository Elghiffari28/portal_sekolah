<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Agenda;
use App\Models\News;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $agendas    = Agenda::where('is_active', true)->orderBy('event_date','desc')->take(3)->get();
        $latestNews = News::where('is_published', true)->latest('published_at')->take(3)->get();
        return view('frontend.kontak', compact('agendas', 'latestNews'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:100',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|min:10',
            'captcha' => 'required',
        ]);

        // Simple math captcha
        if ($request->captcha_answer != $request->captcha) {
            return back()->withErrors(['captcha' => 'Jawaban captcha salah.'])->withInput();
        }

        ContactMessage::create($request->only('name', 'email', 'subject', 'message'));
        return back()->with('success', 'Pesan Anda telah terkirim. Kami akan segera menghubungi Anda.');
    }
}
