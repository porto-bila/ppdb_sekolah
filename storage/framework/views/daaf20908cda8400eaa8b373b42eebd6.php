

<?php $__env->startSection('title', 'Kelola Pengumuman'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Kelola Pengumuman</h3>
                <p class="text-subtitle text-muted">Kelola pengumuman hasil seleksi peserta didik baru</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Pengumuman</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="page-content">
    <section class="section">
        <div class="row mb-3">
            <div class="col-12">
                <a href="<?php echo e(route('admin.announcement.template')); ?>" class="btn btn-primary">
                    <i class="bi bi-download me-2"></i>Download Template Excel
                </a>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-12">
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <h4 class="alert-heading">Catatan Penting</h4>
                    <ul class="mb-0">
                        <li><strong>Template berisi SEMUA pendaftar yang SUDAH TERVERIFIKASI</strong></li>
                        <li>Status pengumuman (Diterima/Cadangan/Tidak Diterima) <strong>BERBEDA</strong> dengan status verifikasi berkas</li>
                        <li>Untuk verifikasi berkas, silakan ke menu <a href="<?php echo e(route('admin.registration.index')); ?>" class="alert-link">Kelola Pendaftaran</a>  Detail  Verifikasi</li>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>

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

        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Import Pengumuman dari Excel</h5>
                    </div>
                    <div class="card-body">
                        <form action="<?php echo e(route('admin.announcement.import')); ?>" method="POST" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <div class="row align-items-end">
                                <div class="col-md-9">
                                    <label class="form-label">File Excel</label>
                                    <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="form-control <?php $__errorArgs = ['file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                    <?php $__errorArgs = ['file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    <small class="text-muted">Format: no_peserta, status_seleksi (Diterima/Tidak Diterima/Cadangan), catatan</small>
                                </div>
                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-upload me-2"></i>Import
                                    </button>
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
                    <div class="card-header">
                        <h5 class="card-title mb-0">Daftar Pengumuman</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>No. Peserta</th>
                                        <th>Nama Lengkap</th>
                                        <th>Jenjang</th>
                                        <th>Status Seleksi</th>
                                        <th>Tanggal</th>
                                        <th>Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $pengumuman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="text-bold-500"><?php echo e($item->pesertaDidik->pendaftaran->no_peserta ?? '-'); ?></td>
                                        <td><?php echo e($item->pesertaDidik->nama_lengkap ?? '-'); ?></td>
                                        <td><?php echo e($item->pesertaDidik->pendaftaran->jenjang_pendidikan ?? '-'); ?></td>
                                        <td>
                                            <?php if($item->status_seleksi === 'Diterima'): ?>
                                                <span class="badge bg-success">Diterima</span>
                                            <?php elseif($item->status_seleksi === 'Tidak Diterima'): ?>
                                                <span class="badge bg-danger">Tidak Diterima</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning">Cadangan</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo e($item->created_at->format('d M Y')); ?></td>
                                        <td><?php echo e(Str::limit($item->catatan, 50) ?? '-'); ?></td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                                            <p class="mt-3 text-muted">Belum ada pengumuman</p>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer">
                        <?php echo e($pengumuman->links()); ?>

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.mazer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\za120\Downloads\ppdb_sekolah_lrv12_versi_akhir (1)\resources\views/admin/announcement/index.blade.php ENDPATH**/ ?>