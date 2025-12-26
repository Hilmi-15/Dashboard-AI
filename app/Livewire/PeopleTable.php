<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Person;

class PeopleTable extends Component
{
    public $nama;
    public $jenis_kelamin;
    public $tanggal;

    public function applyFilter()
    {
        // Tidak perlu isi apa pun — hanya untuk trigger filter
    }

    public function resetFilters()
    {
        $this->reset(['nama', 'jenis_kelamin', 'tanggal']);
    }

    public function render()
    {
        $query = Person::query();

        if ($this->nama) {
            $query->where('nama', 'like', "%{$this->nama}%");
        }

        if ($this->jenis_kelamin) {
            $query->where('jenis_kelamin', $this->jenis_kelamin);
        }

        if ($this->tanggal) {
            $query->whereDate('waktu_terdeteksi', $this->tanggal);
        }

        $people = $query->orderBy('waktu_terdeteksi', 'desc')->take(50)->get();

        return view('livewire.people-table', [
            'people' => $people,
        ]);
    }
}
