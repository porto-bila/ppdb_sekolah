@extends('layouts.mazer-user')

@section('title', 'Pengumuman Hasil Seleksi')

@section('content')
<div class="page-heading">
    <h3>Pengumuman Hasil Seleksi</h3>
    <p class="text-subtitle text-muted">Cek hasil seleksi penerimaan peserta didik baru</p>
</div>

<section class="section">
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

    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-8">
            @if($pendaftaran && $pengumuman)
                <!-- Hasil Pengumuman -->
                <div class="card mb-3 {{ $pengumuman->status_seleksi === 'Diterima' ? 'bg-success' : ($pengumuman->status_seleksi === 'Cadangan' ? 'bg-warning' : 'bg-danger') }} text-white">
                    <div class="card-body text-center py-5">
                        @if($pengumuman->status_seleksi === 'Diterima')
                            <i class="bi bi-check-circle" style="font-size: 4rem;"></i>
                            <h2 class="text-white mt-3 mb-2">SELAMAT!</h2>
                            <p class="fs-5 text-white">Anda DITERIMA sebagai Peserta Didik Baru</p>
                        @elseif($pengumuman->status_seleksi === 'Cadangan')
                            <i class="bi bi-clock-history" style="font-size: 4rem;"></i>
                            <h2 class="text-white mt-3 mb-2">CADANGAN</h2>
                            <p class="fs-5 text-white">Anda Masuk Daftar Cadangan</p>
                        @else
                            <i class="bi bi-x-circle" style="font-size: 4rem;"></i>
                            <h2 class="text-white mt-3 mb-2">MOHON MAAF</h2>
                            <p class="fs-5 text-white">Anda Belum Diterima</p>
                        @endif
                        <p class="text-white-50 mt-3 mb-0">Nomor Peserta: {{ $pendaftaran->no_peserta }}</p>
                    </div>
                </div>

                <!-- Detail Pengumuman -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Detail Pengumuman</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Nama Lengkap</label>
                                <p class="mb-0">{{ $pendaftaran->pesertaDidik->nama_lengkap }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Jenjang Pendidikan</label>
                                <p class="mb-0">{{ $pendaftaran->jenjang_pendidikan }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Status Seleksi</label>
                                <p class="mb-0">
                                    @if($pengumuman->status_seleksi === 'Diterima')
                                        <span class="badge bg-success fs-6">{{ $pengumuman->status_seleksi }}</span>
                                    @elseif($pengumuman->status_seleksi === 'Cadangan')
                                        <span class="badge bg-warning fs-6">{{ $pengumuman->status_seleksi }}</span>
                                    @else
                                        <span class="badge bg-danger fs-6">{{ $pengumuman->status_seleksi }}</span>
                                    @endif
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Tanggal Pengumuman</label>
                                <p class="mb-0">{{ $pengumuman->created_at->format('d F Y') }}</p>
                            </div>
                            @if($pengumuman->catatan)
                            <div class="col-12">
                                <label class="fw-bold text-muted small">Catatan</label>
                                <p class="mb-0">{{ $pengumuman->catatan }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Informasi Langkah Selanjutnya -->
                @if($pengumuman->status_seleksi === 'Diterima')
                <div class="card border-success mb-3">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title text-white mb-0"><i class="bi bi-info-circle me-2"></i>Langkah Selanjutnya</h5>
                    </div>
                    <div class="card-body">
                        <ul class="mb-3">
                            <li>Unduh dan cetak kartu pendaftaran Anda</li>
                            <li>Siapkan dokumen asli untuk daftar ulang</li>
                            <li>Lakukan daftar ulang sesuai jadwal yang ditentukan</li>
                            <li>Hubungi panitia jika ada pertanyaan</li>
                        </ul>
                        <div class="d-grid gap-2">
                            <a href="{{ route('user.registration-card.download') }}" class="btn btn-primary">
                                <i class="bi bi-download me-2"></i>Download Kartu Pendaftaran
                            </a>
                            <a href="{{ route('user.profile') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Kembali ke Profil
                            </a>
                        </div>
                    </div>
                </div>
                @elseif($pengumuman->status_seleksi === 'Cadangan')
                <div class="alert alert-warning">
                    <h5 class="alert-heading"><i class="bi bi-info-circle me-2"></i>Informasi</h5>
                    <p class="mb-0">Anda masuk dalam daftar cadangan. Kami akan menghubungi Anda jika ada tempat yang tersedia. Mohon pantau informasi lebih lanjut.</p>
                </div>
                @else
                <div class="alert alert-danger">
                    <p class="mb-0">Terima kasih atas partisipasi Anda. Semoga sukses di kesempatan berikutnya.</p>
                </div>
                @endif

            @elseif($pendaftaran && !$pengumuman)
                <!-- Pengumuman Belum Tersedia -->
                <div class="card text-center">
                    <div class="card-body py-5">
                        <i class="bi bi-clock-history text-muted mb-3" style="font-size: 4rem;"></i>
                        <h3 class="mb-3">Pengumuman Belum Tersedia</h3>
                        <p class="text-muted mb-4">Hasil seleksi untuk nomor peserta <strong>{{ $pendaftaran->no_peserta }}</strong> belum diumumkan.</p>
                        <p class="text-muted small">Silakan cek kembali nanti atau hubungi panitia untuk informasi lebih lanjut.</p>
                        <a href="{{ route('user.profile') }}" class="btn btn-primary mt-3">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Profil
                        </a>
                    </div>
                </div>

            @else
                <!-- Form Cek Pengumuman -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Cek Hasil Seleksi</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('user.announcement.check') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nomor Peserta</label>
                                <input type="text" name="no_peserta" class="form-control form-control-lg @error('no_peserta') is-invalid @enderror" placeholder="Contoh: PPDB-2025-0001" required>
                                @error('no_peserta')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-search me-2"></i>Cek Hasil Seleksi
                            </button>
                        </form>

                        <div class="alert alert-info mt-4 mb-0">
                            <h6 class="alert-heading"><i class="bi bi-info-circle me-2"></i>Catatan</h6>
                            <p class="mb-0 small">Masukkan nomor peserta Anda untuk mengecek hasil seleksi. Nomor peserta dapat dilihat pada kartu pendaftaran.</p>
                        </div>
                    </div>
                </div>

                @if(!auth()->check())
                <div class="alert alert-info mt-3">
                    <h6 class="alert-heading"><i class="bi bi-lightbulb me-2"></i>Informasi</h6>
                    <p class="mb-0">Anda juga bisa <a href="{{ route('login') }}" class="alert-link">login</a> untuk melihat pengumuman secara otomatis.</p>
                </div>
                @endif
            @endif
        </div>
    </div>
</section>
@endsection
