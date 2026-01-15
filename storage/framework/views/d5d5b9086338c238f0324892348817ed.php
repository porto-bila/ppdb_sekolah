

<?php $__env->startSection('title', 'Notifikasi'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3>Notifikasi</h3>
            <p class="text-subtitle text-muted">Semua notifikasi dan pemberitahuan untuk Anda</p>
        </div>
        <?php if($notifications->where('read_at', null)->count() > 0): ?>
            <form method="POST" action="<?php echo e(route('notifications.markAllAsRead')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bi bi-check-all me-1"></i> Tandai Semua Dibaca
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>

<div class="page-content">
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body p-0">

            <div class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e(route('notifications.markAsRead', $notification->id)); ?>" 
                       class="list-group-item list-group-item-action <?php echo e(is_null($notification->read_at) ? 'bg-light-subtle' : ''); ?>">
                        <div class="d-flex align-items-start">
                            <div class="me-3">
                                <?php if(str_contains($notification->type, 'RegistrationSuccess')): ?>
                                    <div class="avatar bg-success">
                                        <i class="bi bi-check-circle fs-4"></i>
                                    </div>
                                <?php elseif(str_contains($notification->type, 'VerificationCompleted')): ?>
                                    <div class="avatar bg-info">
                                        <i class="bi bi-file-earmark-check fs-4"></i>
                                    </div>
                                <?php elseif(str_contains($notification->type, 'AnnouncementPublished')): ?>
                                    <div class="avatar bg-warning">
                                        <i class="bi bi-megaphone fs-4"></i>
                                    </div>
                                <?php else: ?>
                                    <div class="avatar bg-secondary">
                                        <i class="bi bi-info-circle fs-4"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1 <?php echo e(is_null($notification->read_at) ? 'fw-bold' : ''); ?>">
                                            <?php echo e($notification->data['title'] ?? 'Notifikasi'); ?>

                                        </h6>
                                        <p class="mb-1 text-muted small">
                                            <?php echo e($notification->data['message'] ?? ''); ?>

                                        </p>
                                        <small class="text-muted">
                                            <i class="bi bi-clock me-1"></i>
                                            <?php echo e($notification->created_at->diffForHumans()); ?>

                                        </small>
                                    </div>
                                    <?php if(is_null($notification->read_at)): ?>
                                        <span class="badge bg-primary ms-2">Baru</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-bell-slash text-muted" style="font-size: 4rem;"></i>
                        <h5 class="mt-3">Tidak Ada Notifikasi</h5>
                        <p class="text-muted">Anda belum memiliki notifikasi apapun.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <?php if($notifications->hasPages()): ?>
        <div class="mt-3">
            <?php echo e($notifications->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.mazer-user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\za120\Downloads\ppdb_sekolah_lrv12_versi_akhir (1)\resources\views/notifications/index.blade.php ENDPATH**/ ?>