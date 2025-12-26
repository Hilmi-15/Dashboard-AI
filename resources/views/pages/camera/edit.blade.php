@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Data Kamera</h1>
    </div>

    <div class="row">
        <div class="col">
            <form action="/camera/{{ $camera->id }}" method="post">
                @csrf
                @method('PUT')
                <div class="card">
                    <div class="card-body">

                        {{-- Nama Kamera --}}
                        <div class="form-group mb-3">
                            <label for="nama_kamera">Nama Kamera</label>
                            <input type="text" name="nama_kamera" id="nama_kamera"
                                class="form-control @error('nama_kamera') is-invalid @enderror"
                                value="{{ old('nama_kamera', $camera->nama_kamera) }}">
                            @error('nama_kamera')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Lokasi --}}
                        <div class="form-group mb-3">
                            <label for="lokasi">Lokasi</label>
                            <input type="text" name="lokasi" id="lokasi"
                                class="form-control @error('lokasi') is-invalid @enderror"
                                value="{{ old('lokasi', $camera->lokasi) }}">
                            @error('lokasi')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- URL Stream --}}
                        <div class="form-group mb-3">
                            <label for="url_stream">URL Stream</label>
                            <input type="text" name="url_stream" id="url_stream"
                                class="form-control @error('url_stream') is-invalid @enderror"
                                value="{{ old('url_stream', $camera->url_stream) }}">
                            @error('url_stream')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="form-group mb-3">
                            <label for="status">Status</label>
                            <select name="status" id="status"
                                class="form-control @error('status') is-invalid @enderror">
                                <option value="aktif" {{ old('status', $camera->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ old('status', $camera->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                            @error('status')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Username --}}
                        <div class="form-group mb-3">
                            <label for="username">Username</label>
                            <input type="text" name="username" id="username"
                                class="form-control @error('username') is-invalid @enderror"
                                value="{{ old('username', $camera->username) }}">
                            @error('username')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="form-group mb-3">
                            <label for="password">Password</label>
                            <input type="text" name="password" id="password"
                                class="form-control @error('password') is-invalid @enderror"
                                value="{{ old('password', $camera->password) }}">
                            @error('password')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Port --}}
                        <div class="form-group mb-3">
                            <label for="port">Port</label>
                            <input type="number" name="port" id="port"
                                class="form-control @error('port') is-invalid @enderror"
                                value="{{ old('port', $camera->port) }}">
                            @error('port')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Protokol --}}
                        <div class="form-group mb-3">
                            <label for="protokol">Protokol</label>
                            <input type="text" name="protokol" id="protokol"
                                class="form-control @error('protokol') is-invalid @enderror"
                                value="{{ old('protokol', $camera->protokol) }}">
                            @error('protokol')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="d-flex justify-content-end" style="gap:10px;">
                            <a href="/camera" class="btn btn-outline-secondary">
                                Kembali
                            </a>
                            <button type="submit" class="btn btn-warning">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
