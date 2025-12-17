
<?php $__env->startSection('content'); ?>

    

    <section class="ftco-section bg-light">
      <div class="container">
        <div class="row justify-content-start mb-5 pb-3">
          <div class="col-md-7 heading-section ftco-animate">
            <span class="subheading">Recent Blog</span>
            <h2><strong><?php echo e($tag); ?></strong> &amp; Articles</h2>
          </div>
        </div>
        <div class="row d-flex">
          <?php $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="col-md-4 d-flex ftco-animate">
            <div class="blog-entry align-self-stretch">
              <a href="<?php echo e(route('showblog', $blog->id)); ?>">
                <?php if($blog->image): ?>
                <img src="<?php echo e(asset('storage/'.$blog->image)); ?>" alt="post" class="card-img-top">
                <?php else: ?>
                <img src="<?php echo e(asset('images/default-placeholder.png')); ?>" alt="default image" class="card-img-top">
                <?php endif; ?>
              </a>
              <div class="text p-4 d-block">
                <span class="tag"><?php echo e($blog->published_date); ?></span>
               
                <h3 class="heading mt-3">
                  <a href="<?php echo e(route('showblog', $blog->id)); ?>"><?php echo e($blog->title); ?></a>
                </h3>
                <?php echo e(Str::limit(strip_tags($blog->content), 100)); ?>

              </div>
            </div>
          </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>
    </section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('Landing_page.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\www\Amatrip\resources\views/Landing_page/tags.blade.php ENDPATH**/ ?>