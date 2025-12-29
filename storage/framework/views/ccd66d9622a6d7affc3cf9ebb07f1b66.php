<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
            <h1 class="mb-3">Our Toppers </h1>
            
        </div>
        <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.1s">
            <?php $__currentLoopData = \App\Models\OurTopper::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $topper): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="testimonial-item bg-light rounded p-5">
                    <p class="fs-5"><?php echo e($topper->description); ?></p>
                    <div class="d-flex align-items-center bg-white me-n5" style="border-radius: 50px 0 0 50px;">
                        <img class="img-fluid flex-shrink-0 rounded-circle"
                             src="<?php echo e(asset('uploads/' . $topper->image_path)); ?>"
                             style="width: 90px; height: 90px;"
                             alt="<?php echo e($topper->name); ?>">
                        <div class="ps-3">
                            <h3 class="mb-1"><?php echo e($topper->name); ?></h3>
                            <span><?php echo e($topper->profession); ?></span>
                        </div>
                        <i class="fa fa-quote-right fa-3x text-primary ms-auto d-none d-sm-flex"></i>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php /**PATH D:\laravel project\svm\resources\views/frontend/layout/testimonial.blade.php ENDPATH**/ ?>