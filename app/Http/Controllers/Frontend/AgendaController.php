<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\News;

class AgendaController extends Controller {
    public function index() {
        $agendas    = Agenda::where('is_active', true)->orderBy('event_date','desc')->paginate(10);
        $latestNews = News::where('is_published', true)->latest('published_at')->take(3)->get();
        return view('frontend.agenda.index', compact('agendas', 'latestNews'));
    }
    public function show($slug) {
        $agenda     = Agenda::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $latestNews = News::where('is_published', true)->latest('published_at')->take(3)->get();
        $upcoming   = Agenda::where('is_active', true)->where('id','!=',$agenda->id)->orderBy('event_date','desc')->take(5)->get();
        return view('frontend.agenda.show', compact('agenda', 'latestNews', 'upcoming'));
    }
}
