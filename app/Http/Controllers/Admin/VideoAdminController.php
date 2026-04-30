<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryVideo;
use Illuminate\Http\Request;

class VideoAdminController extends Controller
{
    public function index()
    {
        $videos = GalleryVideo::orderBy('sort_order')->paginate(15);
        return view('admin.video.index', compact('videos'));
    }

    public function create()
    {
        return view('admin.video.form');
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required', 'youtube_url' => 'required|url']);
        $data = $request->only('title', 'youtube_url', 'description', 'sort_order');
        $data['is_active'] = $request->boolean('is_active', true);
        GalleryVideo::create($data);
        return redirect()->route('admin.video.index')->with('success', 'Video berhasil ditambahkan.');
    }

    public function edit(GalleryVideo $video)
    {
        return view('admin.video.form', compact('video'));
    }

    public function update(Request $request, GalleryVideo $video)
    {
        $request->validate(['title' => 'required', 'youtube_url' => 'required|url']);
        $data = $request->only('title', 'youtube_url', 'description', 'sort_order');
        $data['is_active'] = $request->boolean('is_active', true);
        $video->update($data);
        return redirect()->route('admin.video.index')->with('success', 'Video berhasil diperbarui.');
    }

    public function destroy(GalleryVideo $video)
    {
        $video->delete();
        return back()->with('success', 'Video berhasil dihapus.');
    }
}
