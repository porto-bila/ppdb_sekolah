<div class="table-responsive">
    <table class="table table-hover table-striped mb-0">
        <thead>
            <tr>
                <th>No. Peserta</th>
                <th>Nama Lengkap</th>
                <th>NIK</th>
                <th>Jenjang</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $pendaftaran; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td class="text-bold-500"><?php echo e($item->no_peserta); ?></td>
                <td><?php echo e($item->pesertaDidik->nama_lengkap ?? $item->user->nama); ?></td>
                <td><?php echo e($item->pesertaDidik->nomer_nik ?? '-'); ?></td>
                <td><?php echo e($item->jenjang_pendidikan); ?></td>
                <td>
                    <?php if($item->konfirmasiPemberkasan): ?>
                        <?php if($item->konfirmasiPemberkasan->status === 'Menunggu Verifikasi'): ?>
                            <span class="badge bg-warning">Menunggu Verifikasi</span>
                        <?php elseif($item->konfirmasiPemberkasan->status === 'Terverifikasi'): ?>
                            <span class="badge bg-success">Terverifikasi</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Ditolak</span>
                        <?php endif; ?>
                    <?php else: ?>
                        <span class="badge bg-secondary">Belum Upload Berkas</span>
                    <?php endif; ?>
                </td>
                <td><?php echo e($item->created_at->format('d M Y')); ?></td>
                <td>
                    <a href="<?php echo e(route('admin.registration.detail', $item->id)); ?>" 
                        class="btn btn-sm btn-primary">
                        <i class="bi bi-eye"></i> Detail
                    </a>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="7" class="text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                    <p class="mt-3 text-muted">Tidak ada data pendaftaran</p>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<div class="mt-3">
    <?php echo e($pendaftaran->links()); ?>

</div>
<?php /**PATH C:\Users\za120\Downloads\ppdb_sekolah_lrv12_versi_akhir (1)\resources\views/admin/registration/table.blade.php ENDPATH**/ ?>