<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\Agenda;
use App\Models\News;

class TeacherController extends Controller {
    public function index() {
        $teachers   = Teacher::where('is_active', true)->orderBy('sort_order')->paginate(12);
        $agendas    = Agenda::where('is_active', true)->orderBy('event_date','desc')->take(3)->get();
        $latestNews = News::where('is_published', true)->latest('published_at')->take(3)->get();
        return view('frontend.tenaga-pengajar', compact('teachers', 'agendas', 'latestNews'));
    }
}
