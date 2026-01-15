

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-heading">
    <h3>Dashboard</h3>
    <p class="text-subtitle text-muted">Selamat datang, <?php echo e(Auth::user()->name); ?></p>
</div>

<section class="section">
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card">
                <div class="card-body px-4 py-4-5">
                    <div class="row">
                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                            <div class="stats-icon <?php echo e($stats['status_pendaftaran'] === 'Sudah Mendaftar' ? 'bg-success' : 'bg-secondary'); ?> mb-2">
                                <i class="iconly-boldTicket"></i>
                            </div>
                        </div>
                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                            <h6 class="text-muted font-semibold">Status Pendaftaran</h6>
                            <h6 class="font-extrabold mb-0"><?php echo e($stats['status_pendaftaran']); ?></h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="card">
                <div class="card-body px-4 py-4-5">
                    <div class="row">
                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                            <div class="stats-icon <?php echo e($stats['status_verifikasi'] === 'Terverifikasi' ? 'bg-success' : ($stats['status_verifikasi'] === 'Ditolak' ? 'bg-danger' : 'bg-warning')); ?> mb-2">
                                <i class="iconly-boldShield-Done"></i>
                            </div>
                        </div>
                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                            <h6 class="text-muted font-semibold">Status Verifikasi</h6>
                            <h6 class="font-extrabold mb-0"><?php echo e($stats['status_verifikasi']); ?></h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="card">
                <div class="card-body px-4 py-4-5">
                    <div class="row">
                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                            <div class="stats-icon <?php echo e($stats['status_pengumuman'] === 'Diterima' ? 'bg-success' : 'bg-info'); ?> mb-2">
                                <i class="iconly-boldShow"></i>
                            </div>
                        </div>
                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                            <h6 class="text-muted font-semibold">Pengumuman</h6>
                            <h6 class="font-extrabold mb-0"><?php echo e($stats['status_pengumuman']); ?></h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="card">
                <div class="card-body px-4 py-4-5">
                    <div class="row">
                        <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                            <div class="stats-icon bg-primary mb-2">
                                <i class="iconly-boldBookmark"></i>
                            </div>
                        </div>
                        <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                            <h6 class="text-muted font-semibold">Jenjang</h6>
                            <h6 class="font-extrabold mb-0"><?php echo e($stats['jenjang']); ?></h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <?php if($pendaftaran): ?>
                <!-- Quick Info Card -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Informasi Pendaftaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Nomor Peserta</label>
                                <p class="mb-0 fs-5 text-primary fw-bold"><?php echo e($pendaftaran->no_peserta); ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Jenjang Pendidikan</label>
                                <p class="mb-0"><?php echo e($pendaftaran->jenjang_pendidikan); ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Nama Lengkap</label>
                                <p class="mb-0"><?php echo e($pendaftaran->pesertaDidik->nama_lengkap ?? '-'); ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Tanggal Daftar</label>
                                <p class="mb-0"><?php echo e($pendaftaran->created_at->format('d F Y')); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Progress Timeline -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Progress Pendaftaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="timeline-progress">
                            <div class="timeline-step <?php echo e($pendaftaran ? 'completed' : ''); ?>">
                                <div class="timeline-icon <?php echo e($pendaftaran ? 'bg-success' : 'bg-secondary'); ?>">
                                    <i class="bi bi-check-lg"></i>
                                </div>
                                <div class="timeline-info">
                                    <h6 class="mb-0">Pendaftaran</h6>
                                    <small class="text-muted"><?php echo e($pendaftaran->created_at->format('d M Y H:i')); ?></small>
                                </div>
                            </div>
                            
                            <div class="timeline-step <?php echo e($pendaftaran->konfirmasiPemberkasan ? 'completed' : ''); ?>">
                                <div class="timeline-icon <?php echo e($pendaftaran->konfirmasiPemberkasan && $pendaftaran->konfirmasiPemberkasan->status === 'Terverifikasi' ? 'bg-success' : ($pendaftaran->konfirmasiPemberkasan && $pendaftaran->konfirmasiPemberkasan->status === 'Ditolak' ? 'bg-danger' : 'bg-warning')); ?>">
                                    <i class="bi bi-<?php echo e($pendaftaran->konfirmasiPemberkasan && $pendaftaran->konfirmasiPemberkasan->status === 'Terverifikasi' ? 'check-lg' : 'clock'); ?>"></i>
                                </div>
                                <div class="timeline-info">
                                    <h6 class="mb-1">Verifikasi Berkas</h6>
                                    <?php if($pendaftaran->konfirmasiPemberkasan): ?>
                                        <span class="badge bg-<?php echo e($pendaftaran->konfirmasiPemberkasan->status === 'Terverifikasi' ? 'success' : ($pendaftaran->konfirmasiPemberkasan->status === 'Ditolak' ? 'danger' : 'warning')); ?>">
                                            <?php echo e($pendaftaran->konfirmasiPemberkasan->status); ?>

                                        </span>
                                    <?php else: ?>
                                        <small class="text-muted">Menunggu Verifikasi</small>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="timeline-step <?php echo e($pendaftaran->pengumumanHasil ? 'completed' : ''); ?>">
                                <div class="timeline-icon <?php echo e($pendaftaran->pengumumanHasil ? 'bg-success' : 'bg-secondary'); ?>">
                                    <i class="bi bi-<?php echo e($pendaftaran->pengumumanHasil ? 'trophy-fill' : 'clock'); ?>"></i>
                                </div>
                                <div class="timeline-info">
                                    <h6 class="mb-1">Pengumuman Hasil</h6>
                                    <?php if($pendaftaran->pengumumanHasil): ?>
                                        <span class="badge bg-<?php echo e($pendaftaran->pengumumanHasil->status_seleksi === 'Diterima' ? 'success' : ($pendaftaran->pengumumanHasil->status_seleksi === 'Cadangan' ? 'warning' : 'danger')); ?>">
                                            <?php echo e($pendaftaran->pengumumanHasil->status_seleksi); ?>

                                        </span>
                                    <?php else: ?>
                                        <small class="text-muted">Belum Diumumkan</small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- Belum Daftar -->
                <div class="card bg-gradient-primary text-white">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-file-earmark-text" style="font-size: 4rem;"></i>
                        <h3 class="text-white mt-3">Mulai Pendaftaran Anda</h3>
                        <p class="text-white-50 mb-4">Anda belum melakukan pendaftaran. Klik tombol di bawah untuk memulai.</p>
                        <a href="<?php echo e(route('user.registration')); ?>" class="btn btn-light btn-lg">
                            <i class="bi bi-pencil-square me-2"></i>Mulai Pendaftaran
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <?php if($pendaftaran): ?>
                            <a href="<?php echo e(route('user.registration-card.view')); ?>" class="btn btn-primary">
                                <i class="bi bi-card-text me-2"></i>Kartu Pendaftaran
                            </a>
                            <a href="<?php echo e(route('user.announcement.index')); ?>" class="btn btn-info">
                                <i class="bi bi-megaphone me-2"></i>Cek Pengumuman
                            </a>
                            <a href="<?php echo e(route('user.profile')); ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-person me-2"></i>Lihat Profil
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e(route('user.registration')); ?>" class="btn btn-primary">
                                <i class="bi bi-file-earmark-text me-2"></i>Mulai Pendaftaran
                            </a>
                            <a href="<?php echo e(route('user.profile')); ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-person me-2"></i>Lihat Profil
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Panduan -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Panduan</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info mb-0">
                        <h6 class="alert-heading"><i class="bi bi-info-circle me-2"></i>Alur Pendaftaran</h6>
                        <ol class="small mb-0 ps-3">
                            <li>Isi formulir pendaftaran</li>
                            <li>Upload berkas yang diperlukan</li>
                            <li>Tunggu verifikasi dari admin</li>
                            <li>Cek pengumuman hasil seleksi</li>
                            <li>Download kartu pendaftaran</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Timeline Progress Styling */
.timeline-progress {
    display: flex;
    flex-direction: column;
    gap: 0;
    padding: 10px 0;
}

.timeline-step {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    padding: 15px 0;
    position: relative;
}

.timeline-step:not(:last-child)::after {
    content: '';
    position: absolute;
    left: 20px;
    top: 55px;
    width: 2px;
    height: calc(100% - 15px);
    background: #e9ecef;
}

.timeline-step.completed:not(:last-child)::after {
    background: linear-gradient(to bottom, #198754 0%, #e9ecef 100%);
}

.timeline-icon {
    width: 40px;
    height: 40px;
    min-width: 40px;
    min-height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 18px;
    flex-shrink: 0;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    z-index: 1;
    position: relative;
}

.timeline-icon i {
    display: flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
    margin: 0;
    padding: 0;
}

.timeline-info {
    flex: 1;
    padding-top: 5px;
}

.timeline-info h6 {
    font-size: 15px;
    font-weight: 600;
    color: #333;
    margin-bottom: 4px;
}

.timeline-info small {
    font-size: 13px;
}

.timeline-info .badge {
    font-size: 12px;
    padding: 4px 10px;
}

/* Responsive adjustments */
@media (max-width: 576px) {
    .timeline-step {
        gap: 10px;
    }
    
    .timeline-icon {
        width: 35px;
        height: 35px;
        min-width: 35px;
        min-height: 35px;
        font-size: 16px;
    }
    
    .timeline-step:not(:last-child)::after {
        left: 17px;
    }
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.mazer-user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\za120\Downloads\ppdb_sekolah_lrv12_versi_akhir (1)\resources\views/user/dashboard.blade.php ENDPATH**/ ?>