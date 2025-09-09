

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>UMKM Saya</h1>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php if(!$umkm): ?>
        <a href="<?php echo e(route('user.umkm.create')); ?>" class="btn btn-primary">Tambah Data</a>
    <?php else: ?>
        <div class="card p-3">
            <h3><?php echo e($umkm->nama); ?></h3>
            <p><?php echo e($umkm->alamat); ?></p>
            <a href="<?php echo e(route('user.umkm.edit', $umkm->id)); ?>" class="btn btn-warning">Edit Data</a>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pwm-user\resources\views\user\umkm\index.blade.php ENDPATH**/ ?>