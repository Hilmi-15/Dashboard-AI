<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Fungsi untuk menandai satu notifikasi sebagai dibaca
    public function read($id)
    {
        $notif = Notification::findOrFail($id);
        $notif->update(['dibaca' => true]);

        // Arahkan ke halaman orang setelah diklik
        return redirect()->route('people.index')
            ->with('success', 'Notifikasi telah ditandai sebagai dibaca.');
    }

    // 🟢 Fungsi untuk menandai SEMUA notifikasi sebagai dibaca
    public function markAllRead()
    {
        Notification::where('dibaca', false)->update(['dibaca' => true]);

        return response()->json(['success' => true]);
    }
}
