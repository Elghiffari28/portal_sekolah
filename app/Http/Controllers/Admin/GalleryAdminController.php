<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryAdminController extends Controller
{
    public function index()
    {
        $galleries = Gallery::orderBy('sort_order')->paginate(20);
        return view('admin.galeri.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galeri.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'image'   => 'required|image|max:3072',
            'category'=> 'nullable|string|max:100',
        ]);

        $data = $request->only('title', 'category', 'description', 'sort_order');
        $data['is_active'] = $request->boolean('is_active', true);
        $data['image']     = basename($request->file('image')->store('galleries', 'public'));

        Gallery::create($data);
        return redirect()->route('admin.galeri.index')->with('success', 'Foto berhasil diunggah.');
    }

    public function edit(Gallery $galeri)
    {
        return view('admin.galeri.form', ['gallery' => $galeri]);
    }

    public function update(Request $request, Gallery $galeri)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|max:3072',
        ]);

        $data = $request->only('title', 'category', 'description', 'sort_order');
        $data['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete('galleries/' . $galeri->image);
            $data['image'] = basename($request->file('image')->store('galleries', 'public'));
        }

        $galeri->update($data);
        return redirect()->route('admin.galeri.index')->with('success', 'Foto berhasil diperbarui.');
    }

    public function destroy(Gallery $galeri)
    {
        Storage::disk('public')->delete('galleries/' . $galeri->image);
        $galeri->delete();
        return back()->with('success', 'Foto berhasil dihapus.');
    }
}
