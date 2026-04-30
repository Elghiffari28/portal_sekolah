<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Download;
use App\Models\Agenda;
use App\Models\News;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadController extends Controller {
    public function index() {
        $downloads  = Download::where('is_active', true)->latest()->paginate(15);
        $categories = Download::where('is_active', true)->distinct()->pluck('category')->filter();
        $agendas    = Agenda::where('is_active', true)->orderBy('event_date','desc')->take(3)->get();
        $latestNews = News::where('is_published', true)->latest('published_at')->take(3)->get();
        return view('frontend.download', compact('downloads', 'categories', 'agendas', 'latestNews'));
    }

    public function download($id): StreamedResponse {
        $file = Download::where('is_active', true)->findOrFail($id);
        $file->increment('download_count');
        return Storage::disk('public')->download('downloads/' . $file->file, $file->title);
    }
}
