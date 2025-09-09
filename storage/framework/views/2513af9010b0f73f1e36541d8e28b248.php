

<?php $__env->startSection('content'); ?>
<div class="container my-5">
    <h3 class="mb-4 fw-bold">Semua Berita</h3>
    <div class="row">
        <?php $__currentLoopData = $news; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <?php if($item->gambar): ?>
                        <img src="<?php echo e(asset('storage/' . $item->gambar)); ?>" 
                            class="card-img-top"
                            alt="<?php echo e($item->judul); ?>"
                            style="height: 200px; object-fit: cover;">
                    <?php endif; ?>
                    <div class="card-body">
                        <h6 class="card-title fw-bold">
                            <?php echo e(Str::limit($item->judul, 60, '...')); ?>

                        </h6>
                        <p class="card-text text-muted">
                            <?php echo e(Str::limit($item->deskripsi, 100, '...')); ?>

                        </p>
                        <small class="text-secondary d-block mb-2">
                            <?php echo e($item->created_at->format('d M Y')); ?> | <?php echo e($item->penulis); ?>

                        </small>
                        <a href="<?php echo e(route('noauth.news.show', $item->id)); ?>" class="btn btn-sm btn-primary">
                            Baca Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="mt-4">
        <?php echo e($news->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\pwm-user\resources\views/noauth/news/all.blade.php ENDPATH**/ ?>