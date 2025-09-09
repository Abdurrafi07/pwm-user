<?php $__env->startSection('title', 'Dashboard Admin'); ?>

<?php $__env->startSection('content'); ?>
<h1>Dashboard Admin</h1>

<div class="row">
    <div class="col-md-4">
        <div class="card p-3 mb-3">
            <h5>Total UMKM</h5>
            <p><?php echo e($totalUmkm); ?></p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 mb-3">
            <h5>Total Berita</h5>
            <p><?php echo e($totalNews); ?></p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 mb-3">
            <h5>Total Pengurus</h5>
            <p><?php echo e($totalPengurus); ?></p>
        </div>
    </div>
</div>


<?php if($pendingUmkmCount > 0): ?>
    <div class="alert alert-warning mt-4">
        Ada <strong><?php echo e($pendingUmkmCount); ?></strong> UMKM menunggu persetujuan.
    </div>

    <div class="card mt-3">
        <div class="card-header">
            UMKM Pending Terbaru
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Pemilik</th>
                        <th>Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $pendingUmkms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $umkm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($umkm->nama); ?></td>
                            <td><?php echo e($umkm->pemilik ?? '-'); ?></td>
                            <td><?php echo e($umkm->created_at->diffForHumans()); ?></td>
                            <td>
                                <form action="<?php echo e(route('admin.umkm.approve', $umkm->id)); ?>" method="POST" style="display:inline;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                </form>
                                <form action="<?php echo e(route('admin.umkm.reject', $umkm->id)); ?>" method="POST" style="display:inline;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>


<?php if($pendingRevisions->count() > 0): ?>
<div class="alert alert-info mt-4">
    Ada <strong><?php echo e($pendingRevisions->count()); ?></strong> revisi UMKM menunggu persetujuan.
</div>

<div class="card mt-3">
    <div class="card-header">Revisi UMKM Pending Terbaru</div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama UMKM</th>
                    <th>User</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $pendingRevisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rev): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($rev->nama); ?></td>
                    <td><?php echo e($rev->umkm->user->name); ?></td>
                    <td><?php echo e($rev->created_at->diffForHumans()); ?></td>
                    <td>
                        <form action="<?php echo e(route('admin.revision.approve', $rev->id)); ?>" method="POST" style="display:inline;">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>
                            <button type="submit" class="btn btn-success btn-sm">Approve</button>
                        </form>
                        <form action="<?php echo e(route('admin.revision.reject', $rev->id)); ?>" method="POST" style="display:inline;">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>
                            <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pwm-user\resources\views\admin\dashboard\index.blade.php ENDPATH**/ ?>