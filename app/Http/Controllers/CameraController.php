<?php

namespace App\Http\Controllers;

use App\Models\Camera;
use Illuminate\Http\Request;

class CameraController extends Controller
{
    // Menampilkan semua camera
    public function index()
    {
        // Ambil semua data dari tabel 'cameras'
        $cameras = Camera::all();

        // Kirim data ke view 'pages.camera.index'
        return view('pages.camera.index', compact('cameras'));
    }

    // Form tambah camera
    public function create()
    {
        return view('pages.camera.create');
    }

    // Simpan camera baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_kamera'   => 'required|string|max:255',
            'lokasi'        => 'required|string|max:255',
            'url_stream'    => 'required|string|max:500',
            'status'        => 'required|in:aktif,nonaktif',
            'username'      => 'required|string|max:255',
            'password'      => 'required|string|max:255',
            'port'          => 'required|integer',
            'protokol'      => 'required|string|max:50',
        ]);

        Camera::create($request->all());

        return redirect()->route('camera.index')
            ->with('success', 'Camera added successfully!');
    }

    // Tampilkan detail camera
    public function show($id)
    {
        $camera = Camera::findOrFail($id);
        return view('pages.camera.show', compact('camera'));
    }

    // Form edit camera
    public function edit($id)
    {
        $camera = Camera::findOrFail($id);
        return view('pages.camera.edit', compact('camera'));
    }

    // Update camera
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kamera'   => 'required|string|max:255',
            'lokasi'        => 'required|string|max:255',
            'url_stream'    => 'required|string|max:500',
            'status'        => 'required|in:aktif,nonaktif',
            'username'      => 'required|string|max:255',
            'password'      => 'required|string|max:255',
            'port'          => 'required|integer',
            'protokol'      => 'required|string|max:50',
        ]);

        $camera = Camera::findOrFail($id);
        $camera->update($request->all());

        return redirect()->route('camera.index')
            ->with('success', 'Camera updated successfully!');
    }

    // Hapus camera
    public function destroy($id)
    {
        $camera = Camera::findOrFail($id);
        $camera->delete();

        return redirect()->route('camera.index')
            ->with('success', 'Camera deleted successfully!');
    }

    #
    public function live()
    {
        // ambil semua kamera yang aktif
        $cameras = Camera::where('status', 'aktif')->get();

        return view('pages.camera.live', compact('cameras'));
    }
}
