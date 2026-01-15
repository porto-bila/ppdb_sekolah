@extends('layouts.mazer')

@section('title', 'Daftar Pendaftaran')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Daftar Pendaftaran</h3>
                <p class="text-subtitle text-muted">Kelola semua pendaftaran siswa baru</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Pendaftaran</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="page-content">
    <section class="section">
        @include('admin.registration.list-content', [
            'pendaftaran' => $pendaftaran, 
            'search' => $search ?? '', 
            'filterJenjang' => $filterJenjang ?? '', 
            'filterStatus' => $filterStatus ?? '', 
            'sortField' => $sortField ?? 'created_at'
        ])
    </section>
</div>
@endsection
