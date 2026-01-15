@extends('layouts.mazer-user')

@section('title', 'Notifikasi')

@section('content')
<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3>Notifikasi</h3>
            <p class="text-subtitle text-muted">Semua notifikasi dan pemberitahuan untuk Anda</p>
        </div>
        @if($notifications->where('read_at', null)->count() > 0)
            <form method="POST" action="{{ route('notifications.markAllAsRead') }}">
                @csrf
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bi bi-check-all me-1"></i> Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>
</div>

<div class="page-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body p-0">

            <div class="list-group list-group-flush">
                @forelse($notifications as $notification)
                    <a href="{{ route('notifications.markAsRead', $notification->id) }}" 
                       class="list-group-item list-group-item-action {{ is_null($notification->read_at) ? 'bg-light-subtle' : '' }}">
                        <div class="d-flex align-items-start">
                            <div class="me-3">
                                @if(str_contains($notification->type, 'RegistrationSuccess'))
                                    <div class="avatar bg-success">
                                        <i class="bi bi-check-circle fs-4"></i>
                                    </div>
                                @elseif(str_contains($notification->type, 'VerificationCompleted'))
                                    <div class="avatar bg-info">
                                        <i class="bi bi-file-earmark-check fs-4"></i>
                                    </div>
                                @elseif(str_contains($notification->type, 'AnnouncementPublished'))
                                    <div class="avatar bg-warning">
                                        <i class="bi bi-megaphone fs-4"></i>
                                    </div>
                                @else
                                    <div class="avatar bg-secondary">
                                        <i class="bi bi-info-circle fs-4"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1 {{ is_null($notification->read_at) ? 'fw-bold' : '' }}">
                                            {{ $notification->data['title'] ?? 'Notifikasi' }}
                                        </h6>
                                        <p class="mb-1 text-muted small">
                                            {{ $notification->data['message'] ?? '' }}
                                        </p>
                                        <small class="text-muted">
                                            <i class="bi bi-clock me-1"></i>
                                            {{ $notification->created_at->diffForHumans() }}
                                        </small>
                                    </div>
                                    @if(is_null($notification->read_at))
                                        <span class="badge bg-primary ms-2">Baru</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-5">
                        <i class="bi bi-bell-slash text-muted" style="font-size: 4rem;"></i>
                        <h5 class="mt-3">Tidak Ada Notifikasi</h5>
                        <p class="text-muted">Anda belum memiliki notifikasi apapun.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if($notifications->hasPages())
        <div class="mt-3">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
