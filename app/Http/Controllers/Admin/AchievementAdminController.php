<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AchievementAdminController extends Controller
{
    public function index()
    {
        $achievements = Achievement::orderBy('year', 'desc')->paginate(20);
        return view('admin.prestasi.index', compact('achievements'));
    }

    public function create()
    {
        return view('admin.prestasi.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required',
            'category' => 'required',
            'level'    => 'required',
            'year'     => 'required|integer',
            'image'    => 'nullable|image|max:2048',
        ]);
        $data = $request->only('title', 'student_name', 'class', 'category', 'level', 'year', 'description');
        $data['is_active'] = $request->boolean('is_active', true);
        if ($request->hasFile('image')) {
            $data['image'] = basename($request->file('image')->store('achievements', 'public'));
        }
        Achievement::create($data);
        return redirect()->route('admin.prestasi.index')->with('success', 'Prestasi berhasil ditambahkan.');
    }

    public function edit(Achievement $prestasi)
    {
        return view('admin.prestasi.form', ['achievement' => $prestasi]);
    }

    public function update(Request $request, Achievement $prestasi)
    {
        $request->validate(['title' => 'required', 'category' => 'required', 'level' => 'required', 'year' => 'required|integer']);
        $data = $request->only('title', 'student_name', 'class', 'category', 'level', 'year', 'description');
        $data['is_active'] = $request->boolean('is_active', true);
        if ($request->hasFile('image')) {
            if ($prestasi->image) Storage::disk('public')->delete('achievements/' . $prestasi->image);
            $data['image'] = basename($request->file('image')->store('achievements', 'public'));
        }
        $prestasi->update($data);
        return redirect()->route('admin.prestasi.index')->with('success', 'Prestasi berhasil diperbarui.');
    }

    public function destroy(Achievement $prestasi)
    {
        if ($prestasi->image) Storage::disk('public')->delete('achievements/' . $prestasi->image);
        $prestasi->delete();
        return back()->with('success', 'Prestasi berhasil dihapus.');
    }
}
