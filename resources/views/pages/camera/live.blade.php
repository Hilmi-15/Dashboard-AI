@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Live View</h1>
    </div>

    <div class="row">
        @foreach ($cameras as $camera)
            @if ($camera->status === 'aktif')
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-light fw-bold">
                            {{ $camera->nama_kamera }} — <span class="text-muted">{{ $camera->lokasi }}</span>
                        </div>
                        <div class="card-body text-center p-0">
                            @if (\Illuminate\Support\Str::startsWith($camera->url_stream, ['http://', 'https://']))
                                <img src="{{ $camera->url_stream }}" alt="Live Stream {{ $camera->nama_kamera }}"
                                    style="width:100%; height:300px; object-fit:cover; background:#000; border-radius:8px;">
                            @elseif(\Illuminate\Support\Str::startsWith($camera->url_stream, 'rtsp://'))
                                <div class="p-3">
                                    <p class="text-muted">Stream RTSP tidak bisa langsung ditampilkan di browser.</p>
                                </div>
                            @else
                                <div class="p-3">
                                    <p class="text-danger">URL stream tidak dikenali.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
@endsection
