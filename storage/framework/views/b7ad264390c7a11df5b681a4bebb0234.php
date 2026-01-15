

<?php $__env->startSection('title', 'Admin Dashboard'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .stats-icon {
        width: 3rem;
        height: 3rem;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="page-heading">
    <h3>Dashboard Admin</h3>
    <p class="text-subtitle text-muted">Selamat datang di panel administrasi PPDB</p>
</div>
<div class="page-content">
    <section class="row">
        <div class="col-12">
            <div class="row">
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon purple mb-2">
                                        <i class="iconly-boldShow"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Total Pendaftar</h6>
                                    <h6 class="font-extrabold mb-0"><?php echo e($stats['total_pendaftar']); ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon blue mb-2">
                                        <i class="iconly-boldProfile"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Total User</h6>
                                    <h6 class="font-extrabold mb-0"><?php echo e($stats['total_user']); ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon yellow mb-2">
                                        <i class="iconly-boldTime-Circle"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Menunggu Verifikasi</h6>
                                    <h6 class="font-extrabold mb-0"><?php echo e($stats['menunggu_verifikasi']); ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon green mb-2">
                                        <i class="iconly-boldTick-Square"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Sudah Diverifikasi</h6>
                                    <h6 class="font-extrabold mb-0"><?php echo e($stats['sudah_diverifikasi']); ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12 col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h4>Statistik Jenjang Pendidikan (7 Hari Terakhir)</h4>
                        </div>
                        <div class="card-body">
                            <canvas id="jenjangChart" style="height: 350px;"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h4>Menu Cepat</h4>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-3">
                                <a href="<?php echo e(route('admin.registration.index')); ?>" class="btn btn-primary btn-block">
                                    <i class="bi bi-people-fill me-2"></i>Kelola Pendaftar
                                </a>
                                <a href="<?php echo e(route('admin.registration.index', ['filterStatus' => 'Menunggu Verifikasi'])); ?>" class="btn btn-success btn-block">
                                    <i class="bi bi-check-circle-fill me-2"></i>Verifikasi Berkas
                                </a>
                                <a href="<?php echo e(route('admin.registration.export')); ?>" class="btn btn-info btn-block">
                                    <i class="bi bi-file-earmark-arrow-down-fill me-2"></i>Export Data
                                </a>
                                <a href="<?php echo e(route('admin.announcement.index')); ?>" class="btn btn-warning btn-block">
                                    <i class="bi bi-megaphone-fill me-2"></i>Kelola Pengumuman
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Pendaftaran Terbaru</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>No. Peserta</th>
                                            <th>Nama</th>
                                            <th>Jenjang</th>
                                            <th>Tanggal</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = $pendaftaranTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pendaftaran): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <tr>
                                                <td class="text-bold-500"><?php echo e($pendaftaran->no_peserta); ?></td>
                                                <td><?php echo e($pendaftaran->pesertaDidik->nama_lengkap ?? $pendaftaran->user->nama); ?></td>
                                                <td><?php echo e($pendaftaran->jenjang_pendidikan); ?></td>
                                                <td><?php echo e($pendaftaran->created_at->format('d M Y')); ?></td>
                                                <td>
                                                    <span class="badge bg-success">Terdaftar</span>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr>
                                                <td colspan="5" class="text-center">
                                                    <em class="text-muted">Belum ada pendaftaran</em>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('jenjangChart');
    if (!ctx) return;

    const colors = [
        {
            border: 'rgb(67, 94, 190)',
            background: 'rgba(67, 94, 190, 0.1)',
        },
        {
            border: 'rgb(25, 135, 84)',
            background: 'rgba(25, 135, 84, 0.1)',
        },
        {
            border: 'rgb(255, 193, 7)',
            background: 'rgba(255, 193, 7, 0.1)',
        },
        {
            border: 'rgb(220, 53, 69)',
            background: 'rgba(220, 53, 69, 0.1)',
        },
        {
            border: 'rgb(111, 66, 193)',
            background: 'rgba(111, 66, 193, 0.1)',
        },
    ];

    const datasets = <?php echo json_encode($datasets); ?>;
    const chartDatasets = datasets.map((dataset, index) => {
        const colorIndex = index % colors.length;
        return {
            label: dataset.label,
            data: dataset.data,
            borderColor: colors[colorIndex].border,
            backgroundColor: colors[colorIndex].background,
            borderWidth: 2,
            tension: 0.4,
            fill: true,
            pointRadius: 4,
            pointHoverRadius: 6,
            pointBackgroundColor: colors[colorIndex].border,
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
        };
    });

    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: chartDatasets
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 15,
                        font: {
                            size: 12,
                            family: "'Nunito', sans-serif"
                        }
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            label += context.parsed.y + ' siswa';
                            return label;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.mazer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\za120\Downloads\ppdb_sekolah_lrv12_versi_akhir (1)\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>