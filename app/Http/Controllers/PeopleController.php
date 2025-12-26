<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePersonRequest;
use App\Models\Notification;
use App\Models\Person;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

class PeopleController extends Controller
{
    /**
     * 🧠 Menampilkan data orang di halaman web
     */
    public function index(StorePersonRequest $request)
    {
        $people = Person::query()
            ->when($request->filled('nama'), fn($q) =>
            $q->where('nama', 'like', '%' . $request->nama . '%'))
            ->when($request->filled('jenis_kelamin'), fn($q) =>
            $q->where('jenis_kelamin', $request->jenis_kelamin))
            ->when($request->filled('tanggal'), fn($q) =>
            $q->whereDate('waktu_terdeteksi', $request->tanggal))
            ->latest('waktu_terdeteksi')
            ->get();

        return view('pages.people.index', compact('people'));
    }

    /**
     * 🚀 Endpoint API: menerima data deteksi dari Python
     */
    public function store(StorePersonRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $nama = $validated['nama'] ?? 'Unknown';
        $gender = $validated['jenis_kelamin'] ?? '-';
        $waktu = isset($validated['waktu_terdeteksi'])
            ? Carbon::parse($validated['waktu_terdeteksi'])
            : now();

        $sudahAda = Person::where('nama', $nama)
            ->whereDate('waktu_terdeteksi', $waktu->toDateString())
            ->exists();

        if ($sudahAda) {
            return response()->json([
                'success' => false,
                'message' => "Data untuk {$nama} sudah terdeteksi hari ini.",
            ]);
        }

        $path = $request->hasFile('foto')
            ? $request->file('foto')->store('people_photos', 'public')
            : null;

        $person = Person::create([
            'nama' => $nama,
            'jenis_kelamin' => $gender,
            'foto' => $path,
            'waktu_terdeteksi' => $waktu,
        ]);

        Notification::create([
            'judul' => 'Deteksi Orang Baru',
            'pesan' => "Orang bernama {$nama} terdeteksi pada {$waktu->format('d-m-Y H:i:s')}",
            'dibaca' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data orang berhasil disimpan',
            'data' => [
                'id' => $person->id,
                'nama' => $person->nama,
                'jenis_kelamin' => $person->jenis_kelamin,
                'foto_url' => $path ? asset("storage/{$path}") : null,
                'waktu_terdeteksi' => $person->waktu_terdeteksi,
            ],
        ]);
    }
    public function exportPdf()
    {
        $people = Person::latest()->get();

        $pdf = Pdf::loadView('pages.people.export-pdf', compact('people'))
            ->setPaper('a4', 'portrait');

        $filename = 'data_orang_terdeteksi_' . now()->format('d-m-Y_His') . '.pdf';
        return $pdf->download($filename);
    }
}
