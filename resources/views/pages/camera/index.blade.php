@extends('layouts.app')

@section('title', 'Data Camera')

@section('content')
    <div class="container-fluid py-4">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-secondary mb-0">
             Data Kamera
            </h4>
            <a href="{{ route('camera.create') }}" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus me-1"></i> Tambah
            </a>
        </div>

        <!-- Card -->
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center">
                        <thead class="table-light border-bottom">
                            <tr class="align-middle">
                                <th>No</th>
                                <th>Nama Kamera</th>
                                <th>Lokasi</th>
                                <th>URL Stream</th>
                                <th>Status</th>
                                <th>Username</th>
                                <th>Password</th>
                                <th>Port</th>
                                <th>Protokol</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($cameras as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="text-capitalize">{{ $item->nama_kamera }}</td>
                                    <td>{{ $item->lokasi }}</td>
                                    <td class="text-truncate" style="max-width: 200px;">
                                        <a href="{{ $item->url_stream }}" target="_blank"
                                            class="text-decoration-none text-primary">
                                            {{ $item->url_stream }}
                                        </a>
                                    </td>
                                    <td>
                                        @if ($item->status === 'aktif')
                                            <span class="badge rounded-pill bg-success text-white px-3 py-2 shadow-sm">
                                                <i class="bi bi-check-circle me-1"></i> Aktif
                                            </span>
                                        @else
                                            <span class="badge rounded-pill bg-danger text-white px-3 py-2 shadow-sm">
                                                <i class="bi bi-x-circle me-1"></i> Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{ $item->username }}</td>
                                    <td>{{ $item->password }}</td>
                                    <td>{{ $item->port }}</td>
                                    <td class="text-uppercase">{{ $item->protokol }}</td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('camera.edit', $item->id) }}" class="btn btn-warning btn-sm"
                                                title="Edit">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#confirmationDelete-{{ $item->id }}" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                @include('pages.camera.confirmation-delete')
                            @empty
                                <tr>
                                    <td colspan="10" class="py-4 text-muted">
                                        <em>Belum ada data kamera.</em>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
@endsection
