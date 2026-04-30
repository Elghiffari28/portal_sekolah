<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Download;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DownloadAdminController extends Controller
{
    public function index()
    {
        $downloads = Download::latest()->paginate(20);
        return view('admin.download.index', compact('downloads'));
    }

    public function create()
    {
        return view('admin.download.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'file'  => 'required|file|max:10240',
        ]);
        $data = $request->only('title', 'category', 'description');
        $data['is_active'] = $request->boolean('is_active', true);
        $data['file']      = basename($request->file('file')->store('downloads', 'public'));
        Download::create($data);
        return redirect()->route('admin.download.index')->with('success', 'File berhasil diunggah.');
    }

    public function edit(Download $download)
    {
        return view('admin.download.form', compact('download'));
    }

    public function update(Request $request, Download $download)
    {
        $request->validate(['title' => 'required', 'file' => 'nullable|file|max:10240']);
        $data = $request->only('title', 'category', 'description');
        $data['is_active'] = $request->boolean('is_active', true);
        if ($request->hasFile('file')) {
            Storage::disk('public')->delete('downloads/' . $download->file);
            $data['file'] = basename($request->file('file')->store('downloads', 'public'));
        }
        $download->update($data);
        return redirect()->route('admin.download.index')->with('success', 'File berhasil diperbarui.');
    }

    public function destroy(Download $download)
    {
        Storage::disk('public')->delete('downloads/' . $download->file);
        $download->delete();
        return back()->with('success', 'File berhasil dihapus.');
    }
}
