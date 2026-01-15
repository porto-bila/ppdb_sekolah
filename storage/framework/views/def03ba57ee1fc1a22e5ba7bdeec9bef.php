<?php $__env->startSection('title', 'Dashboard - Profil Saya'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-heading">
    <h3>Dashboard</h3>
    <p class="text-subtitle text-muted">Selamat datang, <?php echo e(Auth::user()->name); ?></p>
</div>

<section class="section">
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong><?php echo e(session('success')); ?></strong>
            <?php if(session('no_peserta')): ?>
                <br><small>Nomor Peserta Anda: <strong><?php echo e(session('no_peserta')); ?></strong></small>
            <?php endif; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session('info')): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <?php echo e(session('info')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8">
            <!-- Status Card -->
            <?php if($pendaftaran): ?>
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title text-white mb-0">Status Pendaftaran</h5>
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
                            <label class="fw-bold text-muted small">Tanggal Pendaftaran</label>
                            <p class="mb-0"><?php echo e($pendaftaran->created_at->format('d F Y')); ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-bold text-muted small">Status Verifikasi</label>
                            <p class="mb-0">
                                <?php if($pendaftaran->konfirmasiPemberkasan): ?>
                                    <?php if($pendaftaran->konfirmasiPemberkasan->status === 'Terverifikasi'): ?>
                                        <span class="badge bg-success">Terverifikasi</span>
                                    <?php elseif($pendaftaran->konfirmasiPemberkasan->status === 'Ditolak'): ?>
                                        <span class="badge bg-danger">Ditolak</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">Menunggu Verifikasi</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Belum Diverifikasi</span>
                                <?php endif; ?>
                            </p>
                        </div>
                        <?php if($pendaftaran->konfirmasiPemberkasan && $pendaftaran->konfirmasiPemberkasan->catatan): ?>
                        <div class="col-12">
                            <label class="fw-bold text-muted small">Catatan Verifikasi</label>
                            <div class="alert alert-info mb-0">
                                <?php echo e($pendaftaran->konfirmasiPemberkasan->catatan); ?>

                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Data Peserta -->
            <?php if($pendaftaran->pesertaDidik): ?>
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Data Peserta Didik</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="fw-bold text-muted small">Nama Lengkap</label>
                            <p class="mb-0"><?php echo e($pendaftaran->pesertaDidik->nama_lengkap); ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-bold text-muted small">NISN</label>
                            <p class="mb-0"><?php echo e($pendaftaran->pesertaDidik->nomer_nisn ?? '-'); ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-bold text-muted small">NIK</label>
                            <p class="mb-0"><?php echo e($pendaftaran->pesertaDidik->nomer_nik); ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-bold text-muted small">Jenis Kelamin</label>
                            <p class="mb-0"><?php echo e(ucfirst($pendaftaran->pesertaDidik->jenis_kelamin)); ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-bold text-muted small">Tempat, Tanggal Lahir</label>
                            <p class="mb-0"><?php echo e($pendaftaran->pesertaDidik->tempat_lahir); ?>, <?php echo e(\Carbon\Carbon::parse($pendaftaran->pesertaDidik->tanggal_lahir)->format('d F Y')); ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-bold text-muted small">Asal Sekolah</label>
                            <p class="mb-0"><?php echo e($pendaftaran->pesertaDidik->nama_asal_sekolah); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            <?php else: ?>
            <div class="card bg-gradient-primary text-white mb-3">
                <div class="card-body">
                    <h5 class="card-title text-white">Status Pendaftaran</h5>
                    <p class="text-white-50 mb-3">Anda belum melengkapi data pendaftaran</p>
                    <a href="<?php echo e(route('user.registration')); ?>" class="btn btn-light">
                        <i class="bi bi-file-earmark-text me-2"></i>Mulai Pendaftaran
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
                    <h5 class="card-title mb-0">Menu Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <?php if($pendaftaran): ?>
                        <a href="<?php echo e(route('user.registration-card.view')); ?>" class="list-group-item list-group-item-action">
                            <i class="bi bi-card-text me-2"></i>
                            Lihat Kartu Pendaftaran
                        </a>
                        <a href="<?php echo e(route('user.registration-card.download')); ?>" class="list-group-item list-group-item-action">
                            <i class="bi bi-download me-2"></i>
                            Download Kartu
                        </a>
                        <?php else: ?>
                        <div class="list-group-item text-muted small">
                            <i class="bi bi-info-circle me-2"></i>
                            Menu akan aktif setelah pendaftaran
                        </div>
                        <?php endif; ?>
                        
                        <a href="<?php echo e(route('user.announcement.index')); ?>" class="list-group-item list-group-item-action">
                            <i class="bi bi-megaphone me-2"></i>
                            Cek Pengumuman Hasil
                        </a>
                    </div>
                </div>
            </div>

            <!-- User Info -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Informasi Akun</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="avatar avatar-xl mb-3">
                            <img src="<?php echo e(avatar(Auth::user()->name, 'initials')); ?>" alt="Avatar" class="rounded-circle">
                        </div>
                        <h5 class="mb-1"><?php echo e(Auth::user()->name); ?></h5>
                        <p class="text-muted small mb-0"><?php echo e(Auth::user()->email); ?></p>
                    </div>
                    <hr>
                    <div class="small">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Role:</span>
                            <span class="fw-bold"><?php echo e(ucfirst(Auth::user()->role)); ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Terdaftar:</span>
                            <span><?php echo e(Auth::user()->created_at->format('d M Y')); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.mazer-user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\za120\Downloads\ppdb_sekolah_lrv12_versi_akhir (1)\resources\views/user/profile.blade.php ENDPATH**/ ?>