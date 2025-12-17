
<?php $__env->startSection('style'); ?>
<style>

    .blog-card {
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
        transition: transform 0.3s ease;
    }

    .blog-card:hover {
        transform: scale(1.02);
    }

    .blog-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .blog-card-body {
        padding: 15px;
    }

    .blog-card-title {
        font-size: 18px;
        font-weight: bold;
        color: #0046BF;
    }

    .blog-card-text {
        color: #555;
        font-size: 14px;
        margin-top: 10px;
    }
</style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="hero-wrap js-fullheight" style="background-image: url(<?php echo e(asset('storage/'.$blog->image)); ?>);">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-center" data-scrollax-parent="true">
                <div class="col-md-9 ftco-animate text-center" data-scrollax=" properties: { translateY: '70%' }">
                    <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">
                        <span class="mr-2"><a href="index.html">Home</a></span>
                        <span class="mr-2"><a href="blog.html">Blog</a></span>
                        <span>Blog Single</span>
                    </p>
                    <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><?php echo e($blog->title); ?></h1>
                </div>
            </div>
        </div>
    </div>

    <section class="ftco-section ftco-degree-bg">
        <div class="container">
            <div class="row">
                <div class="col-md-8 ftco-animate mx-auto">
                    <h2 class="mb-3 text-center"><?php echo e($blog->title); ?></h2>
                    <?php echo $blog->content; ?>

                                <!-- Link menuju halaman detail wisata terkait -->
                    <?php if($blog->wisata): ?>
                        <a href="<?php echo e(route('customer.show', $blog->wisata->id)); ?>">
                            Lihat Wisata Terkait: <?php echo e($blog->wisata->name); ?>

                        </a>
                    <?php else: ?>
                        <p>Wisata terkait tidak tersedia.</p>
        <?php endif; ?>
    </div>
                </div>
                
            </div>
        </div>
    </section>
    <!-- .section -->
     <!-- Blog Row -->
        <div class="container">
            <div class="row mt-5">
            <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4">
                <a href="<?php echo e(route('showblog',$blog)); ?>" class="text-decoration-none">
                    <div class="blog-card">
                        <?php if($blog->image): ?>
                            <img src="<?php echo e(asset('storage/'.$blog->image)); ?>" alt="post" class="card-img-top">
                        <?php else: ?>
                            <img src="<?php echo e(asset('images/default-placeholder.png')); ?>" alt="default image" class="card-img-top">
                        <?php endif; ?>
                        <div class="blog-card-body">
                            <h5 class="blog-card-title" style="color: green;"><?php echo e($blog->title); ?></h5>
                            <p class="blog-card-text"><?php echo e(Str::limit(strip_tags($blog->content), 100)); ?></p>
                        </div>
                    </div>
                </a>
            </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        </div>

  
     <?php $__env->stopSection(); ?>
<?php echo $__env->make('Landing_page.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\www\Amatrip\resources\views/Landing_page/showblog.blade.php ENDPATH**/ ?>