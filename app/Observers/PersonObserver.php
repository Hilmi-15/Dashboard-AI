<?php

namespace App\Observers;

use App\Models\Notification;
use App\Models\Person;
use App\Events\PersonDetected;


class PersonObserver
{
    /**
     * Handle the Person "created" event.
     */
    public function created(Person $person): void
    {
    {
        // 🧠 Simpan notifikasi baru ke database
        $notif = Notification::create([
            'judul' => 'Deteksi Orang Baru',
            'pesan' => 'Orang bernama ' . $person->nama . ' terdeteksi pada ' . now()->format('d-m-Y H:i:s'),
            'dibaca' => false,
        ]);

        // 🚀 Emit event ke Livewire agar dashboard langsung update
        broadcast(new PersonDetected($person));
    }
    }

    /**
     * Handle the Person "updated" event.
     */
    public function updated(Person $person): void
    {
        //
    }

    /**
     * Handle the Person "deleted" event.
     */
    public function deleted(Person $person): void
    {
        //
    }

    /**
     * Handle the Person "restored" event.
     */
    public function restored(Person $person): void
    {
        //
    }

    /**
     * Handle the Person "force deleted" event.
     */
    public function forceDeleted(Person $person): void
    {
        //
    }
}
