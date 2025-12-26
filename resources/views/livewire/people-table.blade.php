<div wire:poll.5s>
    <div class="card shadow-sm border-0 mb-4" style="border-radius: 16px;">
        <div class="card-body py-4 px-4">
            <div class="row g-3 align-items-center">
                <!-- Cari nama -->
                <div class="col-xl-3 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0">
                            <i class="fas fa-search text-primary"></i>
                        </span>
                        <input type="text" wire:model.defer="nama" class="form-control border-0 shadow-sm"
                            placeholder="Cari nama...">
                    </div>
                </div>

                <!-- Pilih gender -->
                <div class="col-xl-3 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0">
                            <i class="fas fa-venus-mars text-primary"></i>
                        </span>
                        <select wire:model.defer="jenis_kelamin" class="form-select border-0 shadow-sm">
                            <option value="">Semua Gender</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                </div>

                <!-- Pilih tanggal -->
                <div class="col-xl-3 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0">
                            <i class="fas fa-calendar-alt text-primary"></i>
                        </span>
                        <input type="date" wire:model.defer="tanggal" class="form-control border-0 shadow-sm">
                    </div>
                </div>

                <!-- Tombol Filter -->
                <div class="col-xl-1 col-md-3 d-grid">
                    <button class="btn btn-primary shadow-sm" wire:click="applyFilter" style="border-radius: 10px;">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                </div>

                <!-- Tombol Reset -->
                <div class="col-xl-1 col-md-3 d-grid">
                    <button class="btn btn-outline-secondary shadow-sm" wire:click="resetFilters"
                        style="border-radius: 10px;">
                        <i class="fas fa-undo me-1"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>





    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Foto</th>
                            <th>Waktu Terdeteksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($people as $index => $person)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $person->nama }}</td>
                                <td>{{ $person->jenis_kelamin }}</td>
                                <td>
                                    @if ($person->foto)
                                        <img src="{{ asset('storage/' . $person->foto) }}" width="60">
                                    @else
                                        Tidak ada foto
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($person->waktu_terdeteksi)->format('H:i:s') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
