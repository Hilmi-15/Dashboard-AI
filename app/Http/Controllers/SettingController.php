<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();
        return view('pages.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_sistem' => 'required|string|max:255',
            'deskripsi_sistem' => 'required|string',
            'lokasi' => 'nullable|string|max:255',
            'timezone' => 'required|string',
            'logo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $setting = \App\Models\Setting::first();

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $setting->update($validated);

        return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui!');
    }
}
