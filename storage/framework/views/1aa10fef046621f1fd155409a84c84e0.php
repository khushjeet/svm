<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
            <h1 class="mb-3">School Classes</h1>
            
        </div>
        <div class="row g-4">
            <?php $__currentLoopData = \App\Models\SchoolClass::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.<?php echo e($loop->index * 2 + 1); ?>s">
                    <div class="classes-item">
                        <div class="bg-light rounded-circle w-75 mx-auto p-3">
                            <img class="img-fluid rounded-circle" src="<?php echo e(asset('uploads/'.$class->class_image ?? 'frontend/img/default-class.jpg')); ?>" alt="<?php echo e($class->title); ?>">
                        </div>
                        <div class="bg-light rounded p-4 pt-5 mt-n5">
                            <a class="d-block text-center h3 mt-3 mb-4" href="#"><?php echo e($class->title); ?></a>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle flex-shrink-0" src="<?php echo e(asset('uploads/'.$class->teacher_image ?? 'frontend/img/default-teacher.jpg')); ?>" alt="<?php echo e($class->teacher_name); ?>" style="width: 45px; height: 45px;">
                                    <div class="ms-3">
                                        <h6 class="text-primary mb-1"><?php echo e($class->teacher_name); ?></h6>
                                        <small>Teacher</small>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-1">
                                <div class="col-4">
                                    <div class="border-top border-3 border-success pt-2">
                                        <h6 class="text-success mb-1">Time:</h6>
                                        <small><?php echo e($class->time ?? 'Not Set'); ?></small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="border-top border-3 border-warning pt-2">
                                        <h6 class="text-warning mb-1">Capacity:</h6>
                                        <small><?php echo e($class->capacity ?? 'Not Set'); ?> Kids</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php /**PATH D:\laravel project\svm\resources\views/frontend/layout/classes.blade.php ENDPATH**/ ?>