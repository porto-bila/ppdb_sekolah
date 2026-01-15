@extends('layouts.mazer')

@section('title', 'Detail Pendaftaran - ' . $pendaftaran->no_peserta)

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Detail Pendaftaran</h3>
                <p class="text-subtitle text-muted">Nomor Peserta: <span class="text-primary fw-bold">{{ $pendaftaran->no_peserta }}</span></p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.registration.index') }}">Pendaftaran</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="page-content">
    <section class="section">
        <!-- Action Buttons -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="btn-group gap-2" role="group">
                    <a href="{{ route('admin.registration.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                    <a href="{{ route('admin.registration.export-pdf', $pendaftaran->id) }}" class="btn btn-primary">
                        <i class="bi bi-file-pdf me-2"></i>Export PDF
                    </a>
                    <button type="button" onclick="confirmDelete()" class="btn btn-danger">
                        <i class="bi bi-trash me-2"></i>Hapus Data
                    </button>
                </div>
                
                <!-- Hidden Delete Form -->
                <form id="delete-form" action="{{ route('admin.registration.destroy', $pendaftaran->id) }}" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-lg-8">
                <!-- Data Pendaftaran -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Data Pendaftaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Jenjang Pendidikan</label>
                                <p class="mb-0">{{ $pendaftaran->jenjang_pendidikan }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Jenis Pendaftaran</label>
                                <p class="mb-0">{{ $pendaftaran->jenis_pendaftaran }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Ijazah Pendidikan</label>
                                <p class="mb-0">{{ $pendaftaran->ijazah_pendidikan }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Tanggal Pendaftaran</label>
                                <p class="mb-0">{{ $pendaftaran->created_at->format('d F Y H:i') }}</p>
                            </div>
                            @if($pendaftaran->catatan)
                            <div class="col-12">
                                <label class="fw-bold text-muted small">Catatan</label>
                                <p class="mb-0">{{ $pendaftaran->catatan }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Data Peserta Didik -->
                @if($pendaftaran->pesertaDidik)
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Data Peserta Didik</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Nama Lengkap</label>
                                <p class="mb-0 fw-bold text-primary">{{ $pendaftaran->pesertaDidik->nama_lengkap }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Jenis Kelamin</label>
                                <p class="mb-0">{{ ucfirst($pendaftaran->pesertaDidik->jenis_kelamin) }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">NISN</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->nomer_nisn ?? '-' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">NIK</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->nomer_nik }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Tempat Lahir</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->tempat_lahir }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Tanggal Lahir</label>
                                <p class="mb-0">{{ \Carbon\Carbon::parse($pendaftaran->pesertaDidik->tanggal_lahir)->format('d F Y') }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Agama</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->agama }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Asal Sekolah</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->nama_asal_sekolah }}</p>
                            </div>
                            <div class="col-12">
                                <label class="fw-bold text-muted small">Alamat Lengkap</label>
                                <p class="mb-0">
                                    {{ $pendaftaran->pesertaDidik->alamat_lengkap }},
                                    RT {{ $pendaftaran->pesertaDidik->rt }}/RW {{ $pendaftaran->pesertaDidik->rw }},
                                    {{ $pendaftaran->pesertaDidik->nama_kelurahan }},
                                    {{ $pendaftaran->pesertaDidik->kecamatan }},
                                    {{ $pendaftaran->pesertaDidik->kabupaten }},
                                    {{ $pendaftaran->pesertaDidik->provinsi }}
                                    @if($pendaftaran->pesertaDidik->kode_pos), {{ $pendaftaran->pesertaDidik->kode_pos }}@endif
                                </p>
                            </div>
                            <div class="col-md-4">
                                <label class="fw-bold text-muted small">Tempat Tinggal</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->tempat_tinggal }}</p>
                            </div>
                            <div class="col-md-4">
                                <label class="fw-bold text-muted small">Moda Transportasi</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->moda_transportasi }}</p>
                            </div>
                            <div class="col-md-4">
                                <label class="fw-bold text-muted small">Nomor Telepon</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->nomor_telepon }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Data Periodik -->
                @if($pendaftaran->pesertaDidik?->dataPeriodik)
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Data Periodik</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="fw-bold text-muted small">Tinggi Badan</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->dataPeriodik->tinggi_badan ?? '-' }} cm</p>
                            </div>
                            <div class="col-md-3">
                                <label class="fw-bold text-muted small">Berat Badan</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->dataPeriodik->berat_badan ?? '-' }} kg</p>
                            </div>
                            <div class="col-md-3">
                                <label class="fw-bold text-muted small">Jarak Tempuh</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->dataPeriodik->jarak_tempuh_sekolah ?? '-' }} km</p>
                            </div>
                            <div class="col-md-3">
                                <label class="fw-bold text-muted small">Waktu Tempuh</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->dataPeriodik->waktu_tempuh_sekolah ?? '-' }} menit</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Jumlah Saudara Kandung</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->dataPeriodik->jumlah_saudara_kandung ?? 0 }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Anak Ke-</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->dataPeriodik->anak_ke ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Data Orang Tua -->
                @if($pendaftaran->pesertaDidik?->orangTua)
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Data Orang Tua</h5>
                    </div>
                    <div class="card-body">
                        <!-- Data Ayah -->
                        <h6 class="mb-3"><i class="bi bi-person-fill me-2"></i>Data Ayah</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Nama</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->orangTua->nama_ayah }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">NIK</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->orangTua->nik_ayah }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Tempat, Tanggal Lahir</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->orangTua->tempat_lahir_ayah }}, {{ \Carbon\Carbon::parse($pendaftaran->pesertaDidik->orangTua->tanggal_lahir_ayah)->format('d F Y') }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Pendidikan</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->orangTua->pendidikan_ayah }}</p>
                            </div>
                            <div class="col-md-4">
                                <label class="fw-bold text-muted small">Pekerjaan</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->orangTua->pekerjaan_ayah }}</p>
                            </div>
                            <div class="col-md-4">
                                <label class="fw-bold text-muted small">Penghasilan</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->orangTua->penghasilan_ayah }}</p>
                            </div>
                            <div class="col-md-4">
                                <label class="fw-bold text-muted small">Telepon</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->orangTua->telepon_ayah }}</p>
                            </div>
                            @if($pendaftaran->pesertaDidik->orangTua->email_ayah)
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Email</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->orangTua->email_ayah }}</p>
                            </div>
                            @endif
                        </div>

                        <!-- Data Ibu -->
                        <h6 class="mb-3"><i class="bi bi-person-fill me-2"></i>Data Ibu</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Nama</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->orangTua->nama_ibu }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">NIK</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->orangTua->nik_ibu }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Tempat, Tanggal Lahir</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->orangTua->tempat_lahir_ibu }}, {{ \Carbon\Carbon::parse($pendaftaran->pesertaDidik->orangTua->tanggal_lahir_ibu)->format('d F Y') }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Pendidikan</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->orangTua->pendidikan_ibu }}</p>
                            </div>
                            <div class="col-md-4">
                                <label class="fw-bold text-muted small">Pekerjaan</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->orangTua->pekerjaan_ibu }}</p>
                            </div>
                            <div class="col-md-4">
                                <label class="fw-bold text-muted small">Penghasilan</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->orangTua->penghasilan_ibu }}</p>
                            </div>
                            <div class="col-md-4">
                                <label class="fw-bold text-muted small">Telepon</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->orangTua->telepon_ibu }}</p>
                            </div>
                            @if($pendaftaran->pesertaDidik->orangTua->email_ibu)
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Email</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->orangTua->email_ibu }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <!-- Data Wali -->
                @if($pendaftaran->pesertaDidik?->waliMurid?->nama_wali_murid)
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Data Wali Murid</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Nama</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->waliMurid->nama_wali_murid }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">NIK</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->waliMurid->nik_wali_murid ?? '-' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Tempat, Tanggal Lahir</label>
                                <p class="mb-0">
                                    {{ $pendaftaran->pesertaDidik->waliMurid->tempat_lahir_wali ?? '-' }}
                                    @if($pendaftaran->pesertaDidik->waliMurid->tanggal_lahir_wali)
                                    , {{ \Carbon\Carbon::parse($pendaftaran->pesertaDidik->waliMurid->tanggal_lahir_wali)->format('d F Y') }}
                                    @endif
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Pendidikan</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->waliMurid->pendidikan_wali ?? '-' }}</p>
                            </div>
                            <div class="col-md-4">
                                <label class="fw-bold text-muted small">Pekerjaan</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->waliMurid->pekerjaan_wali ?? '-' }}</p>
                            </div>
                            <div class="col-md-4">
                                <label class="fw-bold text-muted small">Penghasilan</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->waliMurid->penghasilan_wali ?? '-' }}</p>
                            </div>
                            <div class="col-md-4">
                                <label class="fw-bold text-muted small">Telepon</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->waliMurid->telepon_wali ?? '-' }}</p>
                            </div>
                            @if($pendaftaran->pesertaDidik->waliMurid->email_wali)
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Email</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->waliMurid->email_wali }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Berkas Pendaftaran -->
                @if($berkas)
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Berkas Pendaftaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            @if($berkas->akta_kelahiran)
                            <div class="list-group-item px-0">
                                <small class="text-muted d-block">Akta Kelahiran</small>
                                <a href="{{ route('admin.file.show', base64_encode($berkas->akta_kelahiran)) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="bi bi-eye me-1"></i> Lihat
                                </a>
                            </div>
                            @endif

                            @if($berkas->kartu_nisn)
                            <div class="list-group-item px-0">
                                <small class="text-muted d-block">Kartu NISN</small>
                                <a href="{{ route('admin.file.show', base64_encode($berkas->kartu_nisn)) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="bi bi-eye me-1"></i> Lihat
                                </a>
                            </div>
                            @endif

                            @if($berkas->kartu_keluarga)
                            <div class="list-group-item px-0">
                                <small class="text-muted d-block">Kartu Keluarga</small>
                                <a href="{{ route('admin.file.show', base64_encode($berkas->kartu_keluarga)) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="bi bi-eye me-1"></i> Lihat
                                </a>
                            </div>
                            @endif

                            @if($berkas->ktp_ortu)
                            <div class="list-group-item px-0">
                                <small class="text-muted d-block">KTP Orang Tua</small>
                                <a href="{{ route('admin.file.show', base64_encode($berkas->ktp_ortu)) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="bi bi-eye me-1"></i> Lihat
                                </a>
                            </div>
                            @endif

                            @if($berkas->ijazah)
                            <div class="list-group-item px-0">
                                <small class="text-muted d-block">Ijazah</small>
                                <a href="{{ route('admin.file.show', base64_encode($berkas->ijazah)) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="bi bi-eye me-1"></i> Lihat
                                </a>
                            </div>
                            @endif

                            @if($berkas->rapor)
                            <div class="list-group-item px-0">
                                <small class="text-muted d-block">Rapor</small>
                                <a href="{{ route('admin.file.show', base64_encode($berkas->rapor)) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="bi bi-eye me-1"></i> Lihat
                                </a>
                            </div>
                            @endif

                            @if($berkas->pas_foto)
                            <div class="list-group-item px-0">
                                <small class="text-muted d-block">Pas Foto</small>
                                <a href="{{ route('admin.file.show', base64_encode($berkas->pas_foto)) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="bi bi-eye me-1"></i> Lihat
                                </a>
                            </div>
                            @endif

                            @if($berkas->surat_mutasi_pindah)
                            <div class="list-group-item px-0">
                                <small class="text-muted d-block">Surat Mutasi/Pindah</small>
                                <a href="{{ route('admin.file.show', base64_encode($berkas->surat_mutasi_pindah)) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="bi bi-eye me-1"></i> Lihat
                                </a>
                            </div>
                            @endif

                            @if($berkas->bukti_pembayaran)
                            <div class="list-group-item px-0">
                                <small class="text-muted d-block">Bukti pembayaran</small>
                                <a href="{{ route('admin.file.show', base64_encode($berkas->bukti_pembayaran)) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="bi bi-eye me-1"></i> Lihat
                                </a>
                            </div>
                            @endif

                            @if($berkas->formulir_pendaftaran)
                            <div class="list-group-item px-0">
                                <small class="text-muted d-block">Formulir Pendaftaran</small>
                                <a href="{{ route('admin.file.show', base64_encode($berkas->formulir_pendaftaran)) }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="bi bi-eye me-1"></i> Lihat
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <!-- Status Verifikasi -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Status Verifikasi</h5>
                    </div>
                    <div class="card-body">
                        @if($pendaftaran->konfirmasiPemberkasan)
                            @if($pendaftaran->konfirmasiPemberkasan->status === 'Menunggu Verifikasi')
                                <span class="badge bg-warning mb-3 fs-6">Menunggu Verifikasi</span>
                                <form action="{{ route('admin.registration.verify', $pendaftaran->id) }}" method="POST" class="mb-2">
                                    @csrf
                                    <input type="hidden" name="status" value="Terverifikasi">
                                    <button type="submit" class="btn btn-success w-100 mb-2">
                                        <i class="bi bi-check-circle me-1"></i> Terima & Verifikasi
                                    </button>
                                </form>
                                <button type="button" class="btn btn-danger w-100" onclick="showRejectForm()">
                                    <i class="bi bi-x-circle me-1"></i> Tolak
                                </button>
                                <div id="reject-form" style="display: none;" class="mt-3">
                                    <form action="{{ route('admin.registration.verify', $pendaftaran->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="Ditolak">
                                        <div class="mb-2">
                                            <label class="form-label small">Alasan Penolakan</label>
                                            <textarea name="catatan" class="form-control" rows="3" required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-danger w-100">Konfirmasi Tolak</button>
                                    </form>
                                </div>
                            @elseif($pendaftaran->konfirmasiPemberkasan->status === 'Terverifikasi')
                                <span class="badge bg-success mb-3 fs-6">Terverifikasi</span>
                                @if($pendaftaran->konfirmasiPemberkasan->verified_at)
                                <p class="small text-muted mb-0">
                                    Diverifikasi: {{ \Carbon\Carbon::parse($pendaftaran->konfirmasiPemberkasan->verified_at)->format('d M Y H:i') }}
                                </p>
                                @endif
                            @elseif($pendaftaran->konfirmasiPemberkasan->status === 'Ditolak')
                                <span class="badge bg-danger mb-3 fs-6">Ditolak</span>
                                @if($pendaftaran->konfirmasiPemberkasan->catatan)
                                <p class="small mb-0">
                                    <strong>Alasan:</strong> {{ $pendaftaran->konfirmasiPemberkasan->catatan }}
                                </p>
                                @endif
                            @endif
                        @else
                            <span class="badge bg-secondary fs-6">Belum Ada Status</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
function confirmDelete() {
    if (confirm('Apakah Anda yakin ingin menghapus data pendaftaran ini?\n\nSemua data terkait termasuk berkas yang diupload akan dihapus permanen.\n\nTindakan ini tidak dapat dibatalkan!')) {
        document.getElementById('delete-form').submit();
    }
}

function showRejectForm() {
    document.getElementById('reject-form').style.display = 'block';
}
</script>
@endpush

@endsection
