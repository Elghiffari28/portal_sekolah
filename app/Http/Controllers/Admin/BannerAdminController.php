<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerAdminController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('sort_order')->get();
        return view('admin.banner.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banner.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|max:3072',
        ]);
        $data = $request->only('title', 'link', 'button_text', 'sort_order');
        $data['is_active'] = $request->boolean('is_active', true);
        $data['image']     = basename($request->file('image')->store('banners', 'public'));
        Banner::create($data);
        return redirect()->route('admin.banner.index')->with('success', 'Banner berhasil ditambahkan.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banner.form', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $request->validate(['title' => 'required|string|max:255', 'image' => 'nullable|image|max:3072']);
        $data = $request->only('title', 'link', 'button_text', 'sort_order');
        $data['is_active'] = $request->boolean('is_active', true);
        if ($request->hasFile('image')) {
            Storage::disk('public')->delete('banners/' . $banner->image);
            $data['image'] = basename($request->file('image')->store('banners', 'public'));
        }
        $banner->update($data);
        return redirect()->route('admin.banner.index')->with('success', 'Banner berhasil diperbarui.');
    }

    public function destroy(Banner $banner)
    {
        Storage::disk('public')->delete('banners/' . $banner->image);
        $banner->delete();
        return back()->with('success', 'Banner berhasil dihapus.');
    }
}
