<div class="container-xxl py-5 d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
            <h1 class="mb-3">Popular Teachers</h1>
            
                
        </div>
        <div class="row justify-content-center g-4">
            <?php $__currentLoopData = \App\Models\PopularTeacher::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-lg-4 col-md-6 col-sm-8 wow fadeInUp" data-wow-delay="<?php echo e($loop->iteration * 0.2); ?>s">
                    <div class="team-item position-relative text-center">
                        <img class="img-fluid rounded-circle w-75 mx-auto"
                             src="<?php echo e(asset('uploads/' . $teacher->teacher_image)); ?>"
                             alt="<?php echo e($teacher->name); ?>">
                        <div class="team-text mt-3">
                            <h3 class="mb-1"><?php echo e($teacher->name); ?></h3>
                            <p class="mb-2"><?php echo e($teacher->designation); ?></p>
                            <div class="d-flex justify-content-center align-items-center">
                                <?php if($teacher->facebook_link): ?>
                                    <a class="btn btn-square btn-primary mx-1" href="<?php echo e($teacher->facebook_link); ?>" target="_blank">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if($teacher->twitter_link): ?>
                                    <a class="btn btn-square btn-primary mx-1" href="<?php echo e($teacher->twitter_link); ?>" target="_blank">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if($teacher->instagram_link): ?>
                                    <a class="btn btn-square btn-primary mx-1" href="<?php echo e($teacher->instagram_link); ?>" target="_blank">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php /**PATH D:\laravel project\svm\resources\views/frontend/layout/team.blade.php ENDPATH**/ ?>