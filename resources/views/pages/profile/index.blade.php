@extends('layouts.app')

@section('title', 'Profil Admin')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-primary text-white py-4">
                        <div class="d-flex align-items-center px-3">
                            <!-- Avatar -->
                            <div class="d-flex align-items-center justify-content-center rounded-circle bg-light text-primary fw-bold me-3 shadow-sm"
                                style="width: 55px; height: 55px; font-size: 1.6rem;">
                                {{ strtoupper(substr($admin->username, 0, 1)) }}
                            </div>

                            <!-- Info -->
                            <div class="d-flex flex-column justify-content-center">
                                <h5 class="mb-1 fw-semibold text-white">Profil Admin</h5>
                                <small class="text-white-50">Kelola akun dan keamanan sistem CCTV Anda</small>
                            </div>
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="card-body p-4">

                        {{-- Alert Section --}}
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle me-2"></i>{{ trim(strip_tags(session('success'))) }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @elseif (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle me-2"></i>{{ trim(strip_tags(session('error'))) }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Informasi Akun -->
                        <div class="mb-5">
                            <h6 class="fw-bold text-secondary border-bottom pb-2 mb-4">Informasi Akun</h6>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Username</label>
                                    <input type="text" value="{{ $admin->username }}" class="form-control bg-light"
                                        readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Status</label>
                                    <input type="text" value="{{ ucfirst($admin->status) }}"
                                        class="form-control bg-light" readonly>
                                </div>
                            </div>
                        </div>

                        <!-- Ubah Password -->
                        <div>
                            <h6 class="fw-bold text-secondary border-bottom pb-2 mb-4">Ubah Password</h6>
                            <p class="text-muted small mb-4">Pastikan password baru berbeda dari sebelumnya.</p>

                            <form action="{{ route('profile.updatePassword') }}" method="POST">
                                @csrf
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Password Lama</label>
                                        <input type="password" name="current_password" class="form-control" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Password Baru</label>
                                        <input type="password" name="new_password" class="form-control" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                                        <input type="password" name="confirm_password" class="form-control" required>
                                    </div>
                                </div>

                                <div class="text-end mt-4">
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="bi bi-save me-2"></i>Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
