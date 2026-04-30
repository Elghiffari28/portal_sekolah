<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AgendaAdminController extends Controller
{
    public function index()
    {
        $agendas = Agenda::orderBy('event_date', 'desc')->paginate(15);
        return view('admin.agenda.index', compact('agendas'));
    }

    public function create()
    {
        return view('admin.agenda.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'      => 'required|string|max:255',
            'event_date' => 'required|date',
        ]);
        $data = $request->only('title', 'description', 'location', 'event_date', 'event_time');
        $data['slug']      = Str::slug($request->title) . '-' . time();
        $data['is_active'] = $request->boolean('is_active', true);
        Agenda::create($data);
        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil ditambahkan.');
    }

    public function edit(Agenda $agenda)
    {
        return view('admin.agenda.form', compact('agenda'));
    }

    public function update(Request $request, Agenda $agenda)
    {
        $request->validate(['title' => 'required|string|max:255', 'event_date' => 'required|date']);
        $data = $request->only('title', 'description', 'location', 'event_date', 'event_time');
        $data['is_active'] = $request->boolean('is_active', true);
        $agenda->update($data);
        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda)
    {
        $agenda->delete();
        return back()->with('success', 'Agenda berhasil dihapus.');
    }
}
