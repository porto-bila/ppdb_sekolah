@extends('layouts.mazer-user')

@section('title', 'Hasil Seleksi')



@section('content')@section('content')

<div class="page-heading"><div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <h3>Hasil Seleksi PPDB</h3>    <div class="bg-white rounded-lg shadow-lg overflow-hidden">

</div>        <div class="px-6 py-8 {{ $pengumuman->status_seleksi === 'Diterima' ? 'bg-gradient-to-r from-green-600 to-emerald-600' : ($pengumuman->status_seleksi === 'Cadangan' ? 'bg-gradient-to-r from-yellow-600 to-orange-600' : 'bg-gradient-to-r from-red-600 to-pink-600') }} text-white text-center">

            <svg class="mx-auto h-20 w-20 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

<section class="section">                @if($pengumuman->status_seleksi === 'Diterima')

    <div class="row justify-content-center">                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>

        <div class="col-lg-8">                @elseif($pengumuman->status_seleksi === 'Cadangan')

            <div class="card {{ $pengumuman->status_seleksi === 'Diterima' ? 'bg-success' : ($pengumuman->status_seleksi === 'Cadangan' ? 'bg-warning' : 'bg-danger') }} text-white">                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>

                <div class="card-body text-center py-5">                @else

                    @if($pengumuman->status_seleksi === 'Diterima')                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>

                        <i class="bi bi-check-circle" style="font-size: 5rem;"></i>                @endif

                        <h1 class="text-white mt-4 mb-3">SELAMAT!</h1>            </svg>

                    @elseif($pengumuman->status_seleksi === 'Cadangan')            <h1 class="text-4xl font-bold mb-3">

                        <i class="bi bi-clock-history" style="font-size: 5rem;"></i>                @if($pengumuman->status_seleksi === 'Diterima')

                        <h1 class="text-white mt-4 mb-3">DAFTAR CADANGAN</h1>                    SELAMAT!

                    @else                @elseif($pengumuman->status_seleksi === 'Cadangan')

                        <i class="bi bi-x-circle" style="font-size: 5rem;"></i>                    CADANGAN

                        <h1 class="text-white mt-4 mb-3">MOHON MAAF</h1>                @else

                    @endif                    MOHON MAAF

                    <h3 class="text-white">{{ $pengumuman->status_seleksi }}</h3>                @endif

                    <p class="text-white-50 mt-3">Nomor Peserta: {{ $pengumuman->pesertaDidik->pendaftaran->no_peserta }}</p>            </h1>

                </div>            <p class="text-2xl font-semibold">{{ $pengumuman->status_seleksi === 'Diterima' ? 'ANDA DITERIMA' : ($pengumuman->status_seleksi === 'Cadangan' ? 'ANDA MASUK DAFTAR CADANGAN' : 'ANDA BELUM DITERIMA') }}</p>

            </div>            <p class="mt-2 opacity-90">Sebagai Peserta Didik Baru</p>

        </div>

            <div class="card mt-3">

                <div class="card-header">        <div class="p-8">

                    <h5 class="card-title mb-0">Detail Pengumuman</h5>            <dl class="space-y-4">

                </div>                <div class="grid grid-cols-2 gap-4">

                <div class="card-body">                    <div>

                    <div class="row g-3">                        <dt class="text-sm font-medium text-gray-500">Nomor Peserta</dt>

                        <div class="col-md-6">                        <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $pendaftaran->no_peserta }}</dd>

                            <label class="fw-bold text-muted small">Nama Lengkap</label>                    </div>

                            <p class="mb-0">{{ $pengumuman->pesertaDidik->nama_lengkap }}</p>                    <div>

                        </div>                        <dt class="text-sm font-medium text-gray-500">Jenjang</dt>

                        <div class="col-md-6">                        <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $pendaftaran->jenjang_pendidikan }}</dd>

                            <label class="fw-bold text-muted small">NISN</label>                    </div>

                            <p class="mb-0">{{ $pengumuman->pesertaDidik->nomer_nisn }}</p>                </div>

                        </div>                <div>

                        <div class="col-md-6">                    <dt class="text-sm font-medium text-gray-500">Nama Lengkap</dt>

                            <label class="fw-bold text-muted small">Jenjang Pendidikan</label>                    <dd class="mt-1 text-xl font-bold text-gray-900">{{ $pendaftaran->pesertaDidik->nama_lengkap }}</dd>

                            <p class="mb-0">{{ $pengumuman->pesertaDidik->pendaftaran->jenjang_pendidikan }}</p>                </div>

                        </div>                <div>

                        <div class="col-md-6">                    <dt class="text-sm font-medium text-gray-500">Tanggal Pengumuman</dt>

                            <label class="fw-bold text-muted small">Status Seleksi</label>                    <dd class="mt-1 text-lg text-gray-900">{{ $pengumuman->created_at->format('d F Y') }}</dd>

                            <p class="mb-0">                </div>

                                @if($pengumuman->status_seleksi === 'Diterima')                @if($pengumuman->catatan)

                                    <span class="badge bg-success">{{ $pengumuman->status_seleksi }}</span>                <div>

                                @elseif($pengumuman->status_seleksi === 'Cadangan')                    <dt class="text-sm font-medium text-gray-500">Catatan</dt>

                                    <span class="badge bg-warning">{{ $pengumuman->status_seleksi }}</span>                    <dd class="mt-1 text-gray-900 bg-gray-50 p-4 rounded-lg">{{ $pengumuman->catatan }}</dd>

                                @else                </div>

                                    <span class="badge bg-danger">{{ $pengumuman->status_seleksi }}</span>                @endif

                                @endif            </dl>

                            </p>

                        </div>            @if($pengumuman->status_seleksi === 'Diterima')

                        <div class="col-12">            <div class="mt-8 p-6 bg-green-50 border-2 border-green-200 rounded-lg">

                            <label class="fw-bold text-muted small">Tanggal Pengumuman</label>                <h3 class="text-lg font-bold text-green-900 mb-3 flex items-center">

                            <p class="mb-0">{{ $pengumuman->created_at->format('d F Y, H:i') }} WIB</p>                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        </div>                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>

                        @if($pengumuman->catatan)                    </svg>

                        <div class="col-12">                    Langkah Selanjutnya

                            <label class="fw-bold text-muted small">Catatan</label>                </h3>

                            <div class="alert alert-info mb-0">                <ol class="text-sm text-green-800 space-y-2 list-decimal list-inside">

                                {{ $pengumuman->catatan }}                    <li class="font-medium">Cetak atau simpan pengumuman ini sebagai bukti</li>

                            </div>                    <li class="font-medium">Download dan cetak kartu pendaftaran Anda</li>

                        </div>                    <li class="font-medium">Siapkan dokumen asli untuk daftar ulang</li>

                        @endif                    <li class="font-medium">Lakukan daftar ulang sesuai jadwal yang ditentukan</li>

                    </div>                    <li class="font-medium">Hubungi panitia di {{ env('WHATSAPP_NUMBER', '081234567890') }} jika ada pertanyaan</li>

                </div>                </ol>

                <div class="card-footer text-center">            </div>

                    <a href="{{ route('user.announcement.index') }}" class="btn btn-primary">            @elseif($pengumuman->status_seleksi === 'Cadangan')

                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Pengumuman            <div class="mt-8 p-6 bg-yellow-50 border-2 border-yellow-200 rounded-lg">

                    </a>                <h3 class="text-lg font-bold text-yellow-900 mb-2">Informasi Penting</h3>

                    @auth                <p class="text-sm text-yellow-800 leading-relaxed">

                        <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">                    Anda masuk dalam daftar cadangan peserta didik baru. Kami akan menghubungi Anda melalui nomor telepon yang terdaftar apabila ada tempat yang tersedia. 

                            <i class="bi bi-house me-2"></i>Kembali ke Dashboard                    Mohon pantau informasi lebih lanjut dan pastikan nomor telepon Anda aktif.

                        </a>                </p>

                    @endauth            </div>

                </div>            @else

            </div>            <div class="mt-8 p-6 bg-red-50 border-2 border-red-200 rounded-lg text-center">

                <p class="text-sm text-red-800 leading-relaxed">

            @if($pengumuman->status_seleksi === 'Diterima')                    Terima kasih atas partisipasi Anda dalam seleksi penerimaan peserta didik baru. 

            <div class="alert alert-success mt-3">                    Kami mengapresiasi usaha dan dedikasi Anda. Semoga sukses di kesempatan berikutnya.

                <h5 class="alert-heading">Informasi Penting</h5>                </p>

                <ul class="mb-0">            </div>

                    <li>Harap simpan nomor peserta Anda dengan baik</li>            @endif

                    <li>Pantau informasi selanjutnya melalui website atau pengumuman resmi sekolah</li>

                    <li>Segera lakukan daftar ulang sesuai jadwal yang ditentukan</li>            <div class="mt-8 flex gap-3">

                </ul>                <button onclick="window.print()" class="flex-1 inline-flex justify-center items-center px-4 py-3 bg-gray-700 text-white rounded-lg hover:bg-gray-800 transition duration-150">

            </div>                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">

            @elseif($pengumuman->status_seleksi === 'Cadangan')                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>

            <div class="alert alert-warning mt-3">                    </svg>

                <h5 class="alert-heading">Informasi untuk Calon Cadangan</h5>                    Cetak

                <ul class="mb-0">                </button>

                    <li>Anda masuk dalam daftar cadangan</li>                <a href="{{ route('user.announcement.index') }}" class="inline-flex items-center px-4 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition duration-150">

                    <li>Pantau terus pengumuman untuk informasi pemanggilan cadangan</li>                    Kembali

                    <li>Harap tetap siaga untuk proses selanjutnya</li>                </a>

                </ul>            </div>

            </div>        </div>

            @endif    </div>

        </div>

    </div>    <div class="mt-6 text-center">

</section>        <p class="text-sm text-gray-600">

@endsection            Untuk informasi lebih lanjut, hubungi:

            <a href="https://wa.me/{{ str_replace(['+', '-', ' '], '', env('WHATSAPP_NUMBER', '081234567890')) }}" 
                class="text-primary-600 hover:text-primary-700 font-medium" target="_blank">
                WhatsApp {{ env('WHATSAPP_NUMBER', '081234567890') }}
            </a>
        </p>
    </div>
</div>

<style>
    @media print {
        .no-print { display: none !important; }
        body { background: white; }
    }
</style>
@endsection
