<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\PpdbRegistration;
use App\Models\Page;
use App\Models\Agenda;
use App\Models\News;
use Illuminate\Http\Request;

class PpdbController extends Controller {
    public function index() {
        $page       = Page::where('slug','spmb')->first();
        $agendas    = Agenda::where('is_active', true)->orderBy('event_date','desc')->take(3)->get();
        $latestNews = News::where('is_published', true)->latest('published_at')->take(3)->get();
        return view('frontend.ppdb', compact('page', 'agendas', 'latestNews'));
    }

    public function store(Request $request) {
        $request->validate([
            'student_name' => 'required|string|max:150',
            'birth_place'  => 'required|string|max:100',
            'birth_date'   => 'required|date',
            'gender'       => 'required|in:L,P',
            'father_name'  => 'required|string|max:150',
            'mother_name'  => 'required|string|max:150',
            'phone'        => 'required|string|max:20',
            'email'        => 'required|email|max:150',
            'address'      => 'required|string',
        ]);
        PpdbRegistration::create($request->only(
            'student_name','birth_place','birth_date','gender',
            'father_name','mother_name','phone','email','address','previous_school'
        ));
        return back()->with('success', 'Pendaftaran berhasil dikirim! Kami akan menghubungi Anda segera.');
    }
}
