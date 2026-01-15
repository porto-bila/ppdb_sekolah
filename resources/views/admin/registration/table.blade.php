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
<div class="mt-3">
    {{ $pendaftaran->links() }}
</div>
