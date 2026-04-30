<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageAdminController extends Controller
{
    public function index()
    {
        $pages = Page::orderBy('sort_order')->get();
        return view('admin.halaman.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.halaman.form');
    }

    public function store(Request $request)
    {
        $request->validate(['title' => 'required', 'content' => 'required']);
        $data = $request->only('title', 'content', 'meta_description', 'sort_order');
        $data['slug']      = Str::slug($request->title);
        $data['is_active'] = $request->boolean('is_active', true);
        Page::create($data);
        return redirect()->route('admin.halaman.index')->with('success', 'Halaman berhasil disimpan.');
    }

    public function edit(Page $halaman)
    {
        return view('admin.halaman.form', ['page' => $halaman]);
    }

    public function update(Request $request, Page $halaman)
    {
        $request->validate(['title' => 'required', 'content' => 'required']);
        $data = $request->only('title', 'content', 'meta_description', 'sort_order');
        $data['is_active'] = $request->boolean('is_active', true);
        $halaman->update($data);
        return redirect()->route('admin.halaman.index')->with('success', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $halaman)
    {
        $halaman->delete();
        return back()->with('success', 'Halaman berhasil dihapus.');
    }
}
