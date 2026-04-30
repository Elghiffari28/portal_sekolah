<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Polling;
use App\Models\PollingOption;
use Illuminate\Http\Request;

class PollingAdminController extends Controller
{
    public function index()
    {
        $pollings = Polling::with('options')->latest()->paginate(10);
        return view('admin.polling.index', compact('pollings'));
    }

    public function create()
    {
        return view('admin.polling.form');
    }

    public function store(Request $request)
    {
        $request->validate(['question' => 'required', 'options' => 'required|array|min:2']);
        $polling = Polling::create([
            'question'  => $request->question,
            'is_active' => $request->boolean('is_active', true),
        ]);
        foreach ($request->options as $opt) {
            if (!empty($opt)) $polling->options()->create(['option' => $opt, 'votes' => 0]);
        }
        return redirect()->route('admin.polling.index')->with('success', 'Polling berhasil dibuat.');
    }

    public function edit(Polling $polling)
    {
        $polling->load('options');
        return view('admin.polling.form', compact('polling'));
    }

    public function update(Request $request, Polling $polling)
    {
        $request->validate(['question' => 'required']);
        $polling->update([
            'question'  => $request->question,
            'is_active' => $request->boolean('is_active', true),
        ]);
        return redirect()->route('admin.polling.index')->with('success', 'Polling berhasil diperbarui.');
    }

    public function destroy(Polling $polling)
    {
        $polling->options()->delete();
        $polling->delete();
        return back()->with('success', 'Polling berhasil dihapus.');
    }
}
