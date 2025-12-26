<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Notification;

class NotificationsDropdown extends Component
{
    public $notifications = [];
    public $unreadCount = 0;

    public function mount()
    {
        $this->loadNotifications();
    }

    public function loadNotifications()
    {
        $this->notifications = Notification::latest()->take(5)->get();
        $this->unreadCount = Notification::where('dibaca', false)->count();
    }

    // ✅ Tandai semua sudah dibaca
    public function markAllAsRead()
    {
        Notification::where('dibaca', false)->update(['dibaca' => true]);
        $this->loadNotifications(); // Refresh agar badge hilang
    }

    // ✅ Tandai satu notifikasi dibaca & redirect ke halaman orang
    public function readNotification($id)
    {
        $notif = Notification::find($id);

        if ($notif) {
            $notif->update(['dibaca' => true]);
        }

        // Refresh data di Livewire
        $this->loadNotifications();

        // 🔁 Redirect ke halaman data orang
        return redirect()->route('people.index');
    }

    public function render()
    {
        return view('livewire.notifications-dropdown');
    }

    public function markAllAsReadInstant()
    {
        // Ubah semua notifikasi jadi dibaca
        \App\Models\Notification::where('dibaca', false)->update(['dibaca' => true]);

        // Refresh data
        $this->loadNotifications();
    }
}
