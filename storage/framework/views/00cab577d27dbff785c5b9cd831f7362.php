<?php $__env->startSection('title', 'Pengumuman Hasil Seleksi'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-heading">
    <h3>Pengumuman Hasil Seleksi</h3>
    <p class="text-subtitle text-muted">Cek hasil seleksi penerimaan peserta didik baru</p>
</div>

<section class="section">
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session('info')): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <?php echo e(session('info')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <?php if($pendaftaran && $pengumuman): ?>
                <!-- Hasil Pengumuman -->
                <div class="card mb-3 <?php echo e($pengumuman->status_seleksi === 'Diterima' ? 'bg-success' : ($pengumuman->status_seleksi === 'Cadangan' ? 'bg-warning' : 'bg-danger')); ?> text-white">
                    <div class="card-body text-center py-5">
                        <?php if($pengumuman->status_seleksi === 'Diterima'): ?>
                            <i class="bi bi-check-circle" style="font-size: 4rem;"></i>
                            <h2 class="text-white mt-3 mb-2">SELAMAT!</h2>
                            <p class="fs-5 text-white">Anda DITERIMA sebagai Peserta Didik Baru</p>
                        <?php elseif($pengumuman->status_seleksi === 'Cadangan'): ?>
                            <i class="bi bi-clock-history" style="font-size: 4rem;"></i>
                            <h2 class="text-white mt-3 mb-2">CADANGAN</h2>
                            <p class="fs-5 text-white">Anda Masuk Daftar Cadangan</p>
                        <?php else: ?>
                            <i class="bi bi-x-circle" style="font-size: 4rem;"></i>
                            <h2 class="text-white mt-3 mb-2">MOHON MAAF</h2>
                            <p class="fs-5 text-white">Anda Belum Diterima</p>
                        <?php endif; ?>
                        <p class="text-white-50 mt-3 mb-0">Nomor Peserta: <?php echo e($pendaftaran->no_peserta); ?></p>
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
                                <p class="mb-0"><?php echo e($pendaftaran->pesertaDidik->nama_lengkap); ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Jenjang Pendidikan</label>
                                <p class="mb-0"><?php echo e($pendaftaran->jenjang_pendidikan); ?></p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Status Seleksi</label>
                                <p class="mb-0">
                                    <?php if($pengumuman->status_seleksi === 'Diterima'): ?>
                                        <span class="badge bg-success fs-6"><?php echo e($pengumuman->status_seleksi); ?></span>
                                    <?php elseif($pengumuman->status_seleksi === 'Cadangan'): ?>
                                        <span class="badge bg-warning fs-6"><?php echo e($pengumuman->status_seleksi); ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-danger fs-6"><?php echo e($pengumuman->status_seleksi); ?></span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold text-muted small">Tanggal Pengumuman</label>
                                <p class="mb-0"><?php echo e($pengumuman->created_at->format('d F Y')); ?></p>
                            </div>
                            <?php if($pengumuman->catatan): ?>
                            <div class="col-12">
                                <label class="fw-bold text-muted small">Catatan</label>
                                <p class="mb-0"><?php echo e($pengumuman->catatan); ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Informasi Langkah Selanjutnya -->
                <?php if($pengumuman->status_seleksi === 'Diterima'): ?>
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
                            <a href="<?php echo e(route('user.registration-card.download')); ?>" class="btn btn-primary">
                                <i class="bi bi-download me-2"></i>Download Kartu Pendaftaran
                            </a>
                            <a href="<?php echo e(route('user.profile')); ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Kembali ke Profil
                            </a>
                        </div>
                    </div>
                </div>
                <?php elseif($pengumuman->status_seleksi === 'Cadangan'): ?>
                <div class="alert alert-warning">
                    <h5 class="alert-heading"><i class="bi bi-info-circle me-2"></i>Informasi</h5>
                    <p class="mb-0">Anda masuk dalam daftar cadangan. Kami akan menghubungi Anda jika ada tempat yang tersedia. Mohon pantau informasi lebih lanjut.</p>
                </div>
                <?php else: ?>
                <div class="alert alert-danger">
                    <p class="mb-0">Terima kasih atas partisipasi Anda. Semoga sukses di kesempatan berikutnya.</p>
                </div>
                <?php endif; ?>

            <?php elseif($pendaftaran && !$pengumuman): ?>
                <!-- Pengumuman Belum Tersedia -->
                <div class="card text-center">
                    <div class="card-body py-5">
                        <i class="bi bi-clock-history text-muted mb-3" style="font-size: 4rem;"></i>
                        <h3 class="mb-3">Pengumuman Belum Tersedia</h3>
                        <p class="text-muted mb-4">Hasil seleksi untuk nomor peserta <strong><?php echo e($pendaftaran->no_peserta); ?></strong> belum diumumkan.</p>
                        <p class="text-muted small">Silakan cek kembali nanti atau hubungi panitia untuk informasi lebih lanjut.</p>
                        <a href="<?php echo e(route('user.profile')); ?>" class="btn btn-primary mt-3">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Profil
                        </a>
                    </div>
                </div>

            <?php else: ?>
                <!-- Form Cek Pengumuman -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Cek Hasil Seleksi</h5>
                    </div>
                    <div class="card-body">
                        <form action="<?php echo e(route('user.announcement.check')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="mb-3">
                                <label class="form-label">Nomor Peserta</label>
                                <input type="text" name="no_peserta" class="form-control form-control-lg <?php $__errorArgs = ['no_peserta'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Contoh: PPDB-2025-0001" required>
                                <?php $__errorArgs = ['no_peserta'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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

                <?php if(!auth()->check()): ?>
                <div class="alert alert-info mt-3">
                    <h6 class="alert-heading"><i class="bi bi-lightbulb me-2"></i>Informasi</h6>
                    <p class="mb-0">Anda juga bisa <a href="<?php echo e(route('login')); ?>" class="alert-link">login</a> untuk melihat pengumuman secara otomatis.</p>
                </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.mazer-user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\za120\Downloads\ppdb_sekolah_lrv12_versi_akhir (1)\resources\views/user/announcement.blade.php ENDPATH**/ ?>