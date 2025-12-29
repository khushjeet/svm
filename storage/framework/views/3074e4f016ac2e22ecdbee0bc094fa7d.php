<div class="administrative-container">
    <div class="administrative-heading text-center">
        <h1>Administrative</h1>
        
    </div>
    <div class="administrative-row d-flex justify-content-center flex-wrap">
        <?php $__currentLoopData = \App\Models\Admistrative::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $admistrative): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="administrative-card text-center m-3" style="max-width: 300px; max-height: 550px;">
            <img src="<?php echo e(asset('uploads/' . $admistrative->image)); ?>" alt="<?php echo e($admistrative->name); ?>"
                class="img-fluid"
                style="border-radius: 8px; height: 380px; object-fit: cover;">
            <h3 class="mt-3"><?php echo e($admistrative->desination); ?></h3>
            <h4><?php echo e($admistrative->name); ?></h4>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php /**PATH D:\laravel project\svm\resources\views/frontend/layout/school_adminstrative.blade.php ENDPATH**/ ?>