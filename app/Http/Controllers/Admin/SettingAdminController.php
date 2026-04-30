<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingAdminController extends Controller
{
    public function index()
    {
        return view('admin.pengaturan.index');
    }

    public function update(Request $request)
    {
        $fields = [
            'site_name','site_tagline','address','phone','mobile','whatsapp','email',
            'facebook','instagram','youtube','welcome_title','welcome_content',
            'ppdb_year','google_maps_embed',
        ];

        foreach ($fields as $key) {
            Setting::updateOrCreate(['key' => $key], ['value' => $request->input($key, '')]);
        }
        // boolean
        Setting::updateOrCreate(['key' => 'ppdb_active'], ['value' => $request->boolean('ppdb_active') ? '1' : '0']);

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
