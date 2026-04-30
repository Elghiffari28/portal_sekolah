<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlumniAdminController extends Controller
{
    public function index()
    {
        $alumni = Alumni::orderBy('graduation_year', 'desc')->paginate(20);
        return view('admin.alumni.index', compact('alumni'));
    }

    public function create()
    {
        return view('admin.alumni.form');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required', 'graduation_year' => 'required|integer', 'photo' => 'nullable|image|max:2048']);
        $data = $request->only('name', 'graduation_year', 'current_school', 'story');
        $data['is_active'] = $request->boolean('is_active', true);
        if ($request->hasFile('photo')) {
            $data['photo'] = basename($request->file('photo')->store('alumni', 'public'));
        }
        Alumni::create($data);
        return redirect()->route('admin.alumni.index')->with('success', 'Data alumni berhasil ditambahkan.');
    }

    public function edit(Alumni $alumni)
    {
        return view('admin.alumni.form', compact('alumni'));
    }

    public function update(Request $request, Alumni $alumni)
    {
        $request->validate(['name' => 'required', 'graduation_year' => 'required|integer', 'photo' => 'nullable|image|max:2048']);
        $data = $request->only('name', 'graduation_year', 'current_school', 'story');
        $data['is_active'] = $request->boolean('is_active', true);
        if ($request->hasFile('photo')) {
            if ($alumni->photo) Storage::disk('public')->delete('alumni/' . $alumni->photo);
            $data['photo'] = basename($request->file('photo')->store('alumni', 'public'));
        }
        $alumni->update($data);
        return redirect()->route('admin.alumni.index')->with('success', 'Data alumni berhasil diperbarui.');
    }

    public function destroy(Alumni $alumni)
    {
        if ($alumni->photo) Storage::disk('public')->delete('alumni/' . $alumni->photo);
        $alumni->delete();
        return back()->with('success', 'Data alumni berhasil dihapus.');
    }
}
