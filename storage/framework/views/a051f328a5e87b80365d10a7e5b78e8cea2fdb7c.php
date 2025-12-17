

<?php $__env->startSection('content'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<div class="container" style="padding-top: 5rem;">
    <div class="row mb-5">
        <?php $__currentLoopData = $wisatas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wisata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-4">
            <div class="card">
            <img src="<?php echo e(asset('storage/images/' . json_decode($wisata->images)[0])); ?>" class="card-img-top" alt="...">
                <div class="card-body">
                    <h3 class="card-title" style="font-size:20px;"><?php echo e($wisata->name); ?></h3>
                    <p class="card-text" style="font-size: 16px;">Garut ,Jawabarat</p>
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="rating">
                            <span class="badge text-dark" style="font-size: 14px; background-color :#FFCB05;">
                                <?php echo e($wisata->rating_text); ?>

                            </span>
                        </div>
                        <a href="<?php echo e(route('customer.show', $wisata)); ?>" class="btn" style="background-color: green;">Discover</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

</body>
</html>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('customer.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\www\Amatrip\resources\views/customer/explore.blade.php ENDPATH**/ ?>