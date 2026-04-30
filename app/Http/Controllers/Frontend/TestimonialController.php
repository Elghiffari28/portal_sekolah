<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Models\Agenda;
use App\Models\News;

class TestimonialController extends Controller {
    public function index() {
        $testimonials = Testimonial::where('is_active', true)->orderBy('sort_order')->paginate(9);
        $agendas      = Agenda::where('is_active', true)->orderBy('event_date','desc')->take(3)->get();
        $latestNews   = News::where('is_published', true)->latest('published_at')->take(3)->get();
        return view('frontend.testimonial', compact('testimonials', 'agendas', 'latestNews'));
    }
}
