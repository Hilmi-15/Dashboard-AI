<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        // Ambil data admin pertama dari tabel admins
        $admin = DB::table('admins')->first();

        return view('pages.profile.index', compact('admin'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6',
            'confirm_password' => 'required|same:new_password',
        ]);

        $admin = DB::table('admins')->first();

        // Cek apakah password lama benar
        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->with('error', 'Password lama salah!');
        }

        // Update password baru
        DB::table('admins')->where('id', $admin->id)->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Password berhasil diubah!');
    }
}
