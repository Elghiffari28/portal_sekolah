<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\Agenda;
use App\Models\News;

class AlumniController extends Controller {
    public function index() {
        $alumni     = Alumni::where('is_active', true)->orderBy('graduation_year','desc')->paginate(12);
        $agendas    = Agenda::where('is_active', true)->orderBy('event_date','desc')->take(3)->get();
        $latestNews = News::where('is_published', true)->latest('published_at')->take(3)->get();
        return view('frontend.alumni', compact('alumni', 'agendas', 'latestNews'));
    }
}
