@extends('layouts.app')

@section('title', 'Pengaturan Sistem')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white rounded-top-4">
                    <h5 class="mb-0">⚙️ Pengaturan Sistem CCTV</h5>
                    <small>Sesuaikan informasi dan konfigurasi sistem Anda</small>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Sistem</label>
                            <input type="text" name="nama_sistem" class="form-control"
                                   value="{{ old('nama_sistem', $setting->nama_sistem ?? 'CCTV SYSTEM') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi Sistem</label>
                            <textarea name="deskripsi_sistem" class="form-control" rows="3" required>{{ old('deskripsi_sistem', $setting->deskripsi_sistem ?? 'Sistem keamanan berbasis CCTV dengan deteksi wajah') }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Lokasi / Area Pemantauan</label>
                                <input type="text" name="lokasi" class="form-control"
                                       value="{{ old('lokasi', $setting->lokasi ?? 'Gedung Utama') }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Zona Waktu</label>
                                <select name="timezone" class="form-select">
                                    <option value="Asia/Jakarta" {{ ($setting->timezone ?? '') === 'Asia/Jakarta' ? 'selected' : '' }}>Asia/Jakarta (WIB)</option>
                                    <option value="Asia/Makassar" {{ ($setting->timezone ?? '') === 'Asia/Makassar' ? 'selected' : '' }}>Asia/Makassar (WITA)</option>
                                    <option value="Asia/Jayapura" {{ ($setting->timezone ?? '') === 'Asia/Jayapura' ? 'selected' : '' }}>Asia/Jayapura (WIT)</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Logo Sistem</label><br>
                            @if(isset($setting->logo))
                                <img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo" width="120" class="mb-2 rounded shadow-sm">
                            @endif
                            <input type="file" name="logo" class="form-control">
                            <small class="text-muted">Format: JPG, PNG, max 2MB</small>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-4">💾 Simpan Pengaturan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
