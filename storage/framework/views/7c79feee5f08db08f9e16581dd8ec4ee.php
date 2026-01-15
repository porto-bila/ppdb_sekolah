<div id="sidebar">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header position-relative">
            <div class="d-flex justify-content-between align-items-center">
                <div class="logo">
                    <a href="<?php echo e(route('user.dashboard')); ?>">
                        <h4 class="mb-0">PPDB Sekolah</h4>
                    </a>
                </div>
                <div class="sidebar-toggler x">
                    <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                </div>
            </div>
        </div>
        
        <div class="sidebar-menu">
            <ul class="menu">
                <li class="sidebar-title">Menu Utama</li>
                
                <li class="sidebar-item <?php echo e(request()->routeIs('user.dashboard') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('user.dashboard')); ?>" class='sidebar-link'>
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                
                <li class="sidebar-item <?php echo e(request()->routeIs('user.registration*') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('user.registration')); ?>" class='sidebar-link'>
                        <i class="bi bi-file-earmark-text-fill"></i>
                        <span>Pendaftaran</span>
                    </a>
                </li>
                
                <li class="sidebar-item <?php echo e(request()->routeIs('user.announcement*') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('user.announcement.index')); ?>" class='sidebar-link'>
                        <i class="bi bi-megaphone-fill"></i>
                        <span>Pengumuman</span>
                    </a>
                </li>
                
                <li class="sidebar-title">Akun</li>
                
                <li class="sidebar-item <?php echo e(request()->routeIs('user.profile*') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('user.profile')); ?>" class='sidebar-link'>
                        <i class="bi bi-person-circle"></i>
                        <span>Profil</span>
                    </a>
                </li>
                
                <li class="sidebar-item">
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <a href="#" class='sidebar-link' onclick="event.preventDefault(); this.closest('form').submit();">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Logout</span>
                        </a>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>
<?php /**PATH C:\Users\za120\Downloads\ppdb_sekolah_lrv12_versi_akhir (1)\resources\views/layouts/partials/mazer-sidebar-user.blade.php ENDPATH**/ ?>