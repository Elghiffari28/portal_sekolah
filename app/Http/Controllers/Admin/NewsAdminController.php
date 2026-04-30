<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class NewsAdminController extends Controller
{
    public function index(Request $request)
    {
        $news = News::when($request->search, fn($q, $s) => $q->where('title', 'like', "%$s%"))
            ->latest()->paginate(15);
        return view('admin.berita.index', compact('news'));
    }

    public function create()
    {
        return view('admin.berita.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required',
            'image'   => 'nullable|image|max:2048',
        ]);

        $data = $request->only('title', 'excerpt', 'content', 'published_at');
        $data['slug']         = Str::slug($request->title) . '-' . time();
        $data['is_published'] = $request->boolean('is_published');
        $data['user_id']      = auth()->id();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news', 'public');
            $data['image'] = basename($data['image']);
        }

        News::create($data);
        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $berita)
    {
        return view('admin.berita.form', ['news' => $berita]);
    }

    public function update(Request $request, News $berita)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required',
            'image'   => 'nullable|image|max:2048',
        ]);

        $data = $request->only('title', 'excerpt', 'content', 'published_at');
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            if ($berita->image) Storage::disk('public')->delete('news/' . $berita->image);
            $data['image'] = basename($request->file('image')->store('news', 'public'));
        }

        $berita->update($data);
        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $berita)
    {
        if ($berita->image) Storage::disk('public')->delete('news/' . $berita->image);
        $berita->delete();
        return back()->with('success', 'Berita berhasil dihapus.');
    }
}
