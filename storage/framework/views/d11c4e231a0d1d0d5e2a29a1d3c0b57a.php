<header class='mb-3'>
    <nav class="navbar navbar-expand navbar-light navbar-top">
        <div class="container-fluid">
            <a href="#" class="burger-btn d-block">
                <i class="bi bi-justify fs-3"></i>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-lg-0">
                    <li class="nav-item dropdown me-3">
                        <a class="nav-link active text-gray-600 position-relative" href="#" id="notifDropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                            <i class='bi bi-bell bi-sub fs-4'></i>
                            <?php if(Auth::user()->unreadNotifications->count() > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    <?php echo e(Auth::user()->unreadNotifications->count()); ?>

                                    <span class="visually-hidden">unread notifications</span>
                                </span>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end notification-dropdown" aria-labelledby="notifDropdown" style="min-width: 280px; max-width: 320px; max-height: 400px; overflow-y: auto; right: 0; left: auto; transform: translateX(0) !important;">
                            <li>
                                <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                                    <h6 class="mb-0 small">Notifikasi</h6>
                                    <?php if(Auth::user()->unreadNotifications->count() > 0): ?>
                                        <a href="<?php echo e(route('notifications.markAllAsRead')); ?>" class="badge bg-primary text-decoration-none small">
                                            Tandai Dibaca
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </li>
                            <?php $__empty_1 = true; $__currentLoopData = Auth::user()->notifications->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <li>
                                    <a class="dropdown-item <?php echo e(is_null($notification->read_at) ? 'bg-light' : ''); ?>" 
                                       href="<?php echo e(route('notifications.index')); ?>">
                                        <div class="py-2">
                                            <div class="d-flex align-items-start">
                                                <i class="bi bi-info-circle text-primary me-2 mt-1"></i>
                                                <div class="flex-grow-1">
                                                    <p class="mb-1 small fw-bold"><?php echo e($notification->data['title'] ?? 'Notifikasi'); ?></p>
                                                    <p class="mb-1 small text-muted"><?php echo e($notification->data['message'] ?? 'Anda memiliki notifikasi baru'); ?></p>
                                                    <small class="text-muted"><?php echo e($notification->created_at->diffForHumans()); ?></small>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <li>
                                    <div class="dropdown-item text-center py-4">
                                        <i class="bi bi-bell-slash text-muted fs-1 mb-2"></i>
                                        <p class="mb-0 text-muted">Tidak ada notifikasi</p>
                                    </div>
                                </li>
                            <?php endif; ?>
                            <?php if(Auth::user()->notifications->count() > 0): ?>
                                <li><hr class="dropdown-divider my-0"></li>
                                <li>
                                    <a class="dropdown-item text-center py-2 text-primary" href="<?php echo e(route('notifications.index')); ?>">
                                        Lihat Semua Notifikasi
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </li>
                </ul>
                <div class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-menu d-flex">
                            <div class="user-name text-end me-3">
                                <h6 class="mb-0 text-gray-600"><?php echo e(Auth::user()->name); ?></h6>
                                <p class="mb-0 text-sm text-gray-600">Peserta Didik</p>
                            </div>
                            <div class="user-img d-flex align-items-center">
                                <div class="avatar avatar-md">
                                    <img src="<?php echo e(avatar(Auth::user()->name, 'initials')); ?>" alt="Avatar" class="rounded-circle">
                                </div>
                            </div>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton" style="min-width: 11rem;">
                        <li>
                            <h6 class="dropdown-header">Halo, <?php echo e(Auth::user()->name); ?>!</h6>
                        </li>
                        <li><a class="dropdown-item" href="<?php echo e(route('user.profile')); ?>"><i class="icon-mid bi bi-person me-2"></i> Profil Saya</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <a class="dropdown-item" href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                                    <i class="icon-mid bi bi-box-arrow-left me-2"></i> Logout
                                </a>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</header>
<?php /**PATH C:\Users\za120\Downloads\ppdb_sekolah_lrv12_versi_akhir (1)\resources\views/layouts/partials/mazer-header-user.blade.php ENDPATH**/ ?>