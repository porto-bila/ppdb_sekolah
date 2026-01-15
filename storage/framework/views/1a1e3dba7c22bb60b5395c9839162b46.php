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
                <ul class="navbar-nav ms-auto mb-lg-0 align-items-center">
                    <li class="nav-item dropdown">
                        <a href="#" id="userDropdown" class="nav-link" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                            <div class="user-menu d-flex align-items-center">
                                <div class="user-name text-end me-3">
                                    <h6 class="mb-0 text-gray-600"><?php echo e(Auth::user()->name); ?></h6>
                                    <p class="mb-0 text-sm text-gray-600"><?php echo e(ucfirst(Auth::user()->role)); ?></p>
                                </div>
                                <div class="user-img d-flex align-items-center">
                                    <div class="avatar avatar-md">
                                        <img src="<?php echo e(avatar(Auth::user()->name, 'initials')); ?>" alt="Avatar">
                                    </div>
                                </div>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown" style="min-width: 11rem;">
                            <li>
                                <h6 class="dropdown-header">Halo, <?php echo e(Auth::user()->name); ?>!</h6>
                            </li>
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
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
<?php /**PATH C:\Users\za120\Downloads\ppdb_sekolah_lrv12_versi_akhir (1)\resources\views/layouts/partials/mazer-header.blade.php ENDPATH**/ ?>