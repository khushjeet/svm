<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
            <h1 class="mb-3">School Facilities</h1>
            
        </div>

        <!-- Use flexbox to center items dynamically -->
        <div class="d-flex flex-wrap justify-content-center g-4">
            <?php $__currentLoopData = \App\Models\Facility::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $facility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.<?php echo e($loop->iteration * 2); ?>s">
                <div class="facility-item text-center">
                    <div class="facility-icon <?php echo e($facility->color_class); ?> text-white d-flex align-items-center justify-content-center">
                        <img src="<?php echo e(asset('uploads/' . $facility->icon)); ?>" alt="<?php echo e($facility->name); ?>" class="img-fluid" style="max-width: 50px;">
                    </div>
                    <div class="facility-text p-3 <?php echo e($facility->color_class); ?> text-white">
                        <h3 class="mb-3"><?php echo e($facility->name); ?></h3>
                        <p class="mb-0" style="color: blue;"><?php echo e($facility->description); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php /**PATH D:\laravel project\svm\resources\views/frontend/layout/facilities.blade.php ENDPATH**/ ?>