<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialAdminController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::orderBy('sort_order')->paginate(15);
        return view('admin.testimonial.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonial.form');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required', 'content' => 'required', 'photo' => 'nullable|image|max:2048']);
        $data = $request->only('name', 'title', 'content', 'rating', 'sort_order');
        $data['is_active'] = $request->boolean('is_active', true);
        if ($request->hasFile('photo')) {
            $data['photo'] = basename($request->file('photo')->store('testimonials', 'public'));
        }
        Testimonial::create($data);
        return redirect()->route('admin.testimonial.index')->with('success', 'Testimonial berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonial.form', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $request->validate(['name' => 'required', 'content' => 'required', 'photo' => 'nullable|image|max:2048']);
        $data = $request->only('name', 'title', 'content', 'rating', 'sort_order');
        $data['is_active'] = $request->boolean('is_active', true);
        if ($request->hasFile('photo')) {
            if ($testimonial->photo) Storage::disk('public')->delete('testimonials/' . $testimonial->photo);
            $data['photo'] = basename($request->file('photo')->store('testimonials', 'public'));
        }
        $testimonial->update($data);
        return redirect()->route('admin.testimonial.index')->with('success', 'Testimonial berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial)
    {
        if ($testimonial->photo) Storage::disk('public')->delete('testimonials/' . $testimonial->photo);
        $testimonial->delete();
        return back()->with('success', 'Testimonial berhasil dihapus.');
    }
}
