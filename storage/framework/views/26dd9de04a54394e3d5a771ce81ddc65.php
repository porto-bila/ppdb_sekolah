

<?php $__env->startSection('title', 'Pendaftaran PPDB'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-heading">
    <div class="page-title mb-3">
        <div class="row align-items-center">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Form Pendaftaran PPDB</h3>
                <p class="text-subtitle text-muted">Lengkapi semua data dengan benar dan teliti</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo e(route('user.dashboard')); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Pendaftaran</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<section class="section">
    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('registration-wizard');

$__html = app('livewire')->mount($__name, $__params, 'lw-162249014-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.mazer-user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\za120\Downloads\ppdb_sekolah_lrv12_versi_akhir (1)\resources\views/user/registration.blade.php ENDPATH**/ ?>