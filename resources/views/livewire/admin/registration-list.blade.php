<div>
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="mb-0">Total: {{ $pendaftaran->total() }} Pendaftaran</h5>
                            @if($search || $filterJenjang || $filterStatus)
                                <div class="mt-2">
                                    <small class="text-muted">
                                        Filter aktif: 
                                        @if($search) <span class="badge bg-info">Pencarian: {{ $search }}</span> @endif
                                        @if($filterJenjang) <span class="badge bg-info">Jenjang: {{ $filterJenjang }}</span> @endif
                                        @if($filterStatus) <span class="badge bg-info">Status: {{ $filterStatus }}</span> @endif
                                    </small>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-6 text-end">
                            <a href="{{ route('admin.registration.export', ['jenjang' => $filterJenjang, 'status' => $filterStatus]) }}"
                                class="btn btn-success">
                                <i class="bi bi-file-earmark-excel me-2"></i>Export Excel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.registration.index') }}">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Cari</label>
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="No. Peserta, Nama, NIK..." class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Jenjang</label>
                                <select name="filterJenjang" class="form-select">
                                    <option value="">Semua Jenjang</option>
                                    <option value="TK" {{ request('filterJenjang') == 'TK' ? 'selected' : '' }}>TK</option>
                                    <option value="SD" {{ request('filterJenjang') == 'SD' ? 'selected' : '' }}>SD</option>
                                    <option value="SMP" {{ request('filterJenjang') == 'SMP' ? 'selected' : '' }}>SMP</option>
                                    <option value="SMA" {{ request('filterJenjang') == 'SMA' ? 'selected' : '' }}>SMA</option>
                                    <option value="SMK" {{ request('filterJenjang') == 'SMK' ? 'selected' : '' }}>SMK</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Status Verifikasi</label>
                                <select name="filterStatus" class="form-select">
                                    <option value="">Semua Status</option>
                                    <option value="Menunggu Verifikasi" {{ request('filterStatus') == 'Menunggu Verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                    <option value="Terverifikasi" {{ request('filterStatus') == 'Terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                                    <option value="Ditolak" {{ request('filterStatus') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Urutkan</label>
                                <select name="sortField" class="form-select">
                                    <option value="created_at" {{ request('sortField', 'created_at') == 'created_at' ? 'selected' : '' }}>Tanggal Daftar</option>
                                    <option value="no_peserta" {{ request('sortField') == 'no_peserta' ? 'selected' : '' }}>No. Peserta</option>
                                    <option value="nama" {{ request('sortField') == 'nama' ? 'selected' : '' }}>Nama</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="bi bi-search me-1"></i>Terapkan Filter
                                </button>
                                <a href="{{ route('admin.registration.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-clockwise me-1"></i>Reset Filter
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div wire:loading class="text-center my-3">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>No. Peserta</th>
                                    <th>Nama Lengkap</th>
                                    <th>NIK</th>
                                    <th>Jenjang</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendaftaran as $item)
                                <tr>
                                    <td class="text-bold-500">{{ $item->no_peserta }}</td>
                                    <td>{{ $item->pesertaDidik->nama_lengkap ?? $item->user->nama }}</td>
                                    <td>{{ $item->pesertaDidik->nomer_nik ?? '-' }}</td>
                                    <td>{{ $item->jenjang_pendidikan }}</td>
                                    <td>
                                        @if($item->konfirmasiPemberkasan)
                                            @if($item->konfirmasiPemberkasan->status === 'Menunggu Verifikasi')
                                                <span class="badge bg-warning">Menunggu Verifikasi</span>
                                            @elseif($item->konfirmasiPemberkasan->status === 'Terverifikasi')
                                                <span class="badge bg-success">Terverifikasi</span>
                                            @else
                                                <span class="badge bg-danger">Ditolak</span>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary">Belum Upload Berkas</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->created_at->format('d M Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin.registration.detail', $item->id) }}" 
                                            class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                                        <p class="mt-3 text-muted">Tidak ada data pendaftaran</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer">
                    {{ $pendaftaran->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('livewire:initialized', () => {
        console.log('✓ Livewire initialized');
        
        Livewire.on('filterApplied', () => {
            console.log('✓ Filter applied - data refreshed');
        });
        
        Livewire.on('filterReset', () => {
            console.log('✓ Filter reset - showing all data');
        });
    });
</script>
@endpush


