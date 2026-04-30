<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeacherAdminController extends Controller
{
    public function index()
    {
        $teachers = Teacher::orderBy('sort_order')->paginate(20);
        return view('admin.guru.index', compact('teachers'));
    }

    public function create()
    {
        return view('admin.guru.form');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required', 'position' => 'required', 'photo' => 'nullable|image|max:2048']);
        $data = $request->only('name', 'position', 'education', 'description', 'sort_order');
        $data['is_active'] = $request->boolean('is_active', true);
        if ($request->hasFile('photo')) {
            $data['photo'] = basename($request->file('photo')->store('teachers', 'public'));
        }
        Teacher::create($data);
        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function edit(Teacher $guru)
    {
        return view('admin.guru.form', ['teacher' => $guru]);
    }

    public function update(Request $request, Teacher $guru)
    {
        $request->validate(['name' => 'required', 'position' => 'required', 'photo' => 'nullable|image|max:2048']);
        $data = $request->only('name', 'position', 'education', 'description', 'sort_order');
        $data['is_active'] = $request->boolean('is_active', true);
        if ($request->hasFile('photo')) {
            if ($guru->photo) Storage::disk('public')->delete('teachers/' . $guru->photo);
            $data['photo'] = basename($request->file('photo')->store('teachers', 'public'));
        }
        $guru->update($data);
        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Teacher $guru)
    {
        if ($guru->photo) Storage::disk('public')->delete('teachers/' . $guru->photo);
        $guru->delete();
        return back()->with('success', 'Data guru berhasil dihapus.');
    }
}
