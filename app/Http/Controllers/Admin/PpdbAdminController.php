<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PpdbRegistration;
use Illuminate\Http\Request;

class PpdbAdminController extends Controller
{
    public function index(Request $request)
    {
        $registrations = PpdbRegistration::when($request->search, fn($q, $s) =>
            $q->where('student_name', 'like', "%$s%")->orWhere('email', 'like', "%$s%")
        )->when($request->status, fn($q, $s) => $q->where('status', $s))
         ->latest()->paginate(20);
        return view('admin.ppdb.index', compact('registrations'));
    }

    public function show($id)
    {
        $registration = PpdbRegistration::findOrFail($id);
        return view('admin.ppdb.show', compact('registration'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:pending,diterima,ditolak']);
        PpdbRegistration::findOrFail($id)->update([
            'status' => $request->status,
            'notes'  => $request->notes,
        ]);
        return back()->with('success', 'Status pendaftaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        PpdbRegistration::findOrFail($id)->delete();
        return redirect()->route('admin.ppdb.index')->with('success', 'Data berhasil dihapus.');
    }
}
