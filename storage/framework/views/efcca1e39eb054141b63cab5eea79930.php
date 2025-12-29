<?php
    $aboutSection = \App\Models\AboutSection::orderBy('id', 'desc')->first();
    $images = $aboutSection ? json_decode($aboutSection->images, true) : [];
?>

<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <?php if($aboutSection): ?>
                    <h1 class="mb-4"><?php echo e($aboutSection->title); ?></h1>
                    <p class="mb-4"><?php echo e($aboutSection->description); ?></p>
                    <div class="row g-4 align-items-center">
                        <div class="col-sm-6">
                            <a class="btn btn-primary rounded-pill py-3 px-5" href="<?php echo e($aboutSection->button_link); ?>"><?php echo e($aboutSection->button_text); ?></a>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <img class="rounded-circle flex-shrink-0" src="<?php echo e(asset('uploads/'.$aboutSection->ceo_image)); ?>" alt="CEO Image" style="width: 45px; height: 45px;">
                                <div class="ms-3">
                                    <h6 class="text-primary mb-1"><?php echo e($aboutSection->ceo_name); ?></h6>
                                    <small><?php echo e($aboutSection->ceo_title); ?></small>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <h1 class="mb-4">No Content Available</h1>
                <?php endif; ?>
            </div>

            <div class="col-lg-6 about-img wow fadeInUp" data-wow-delay="0.5s">
                <div class="row">
                    <?php if(!empty($aboutSection->image_1)): ?>
                        <div class="col-12 text-center">
                            <img class="img-fluid w-75 rounded-circle bg-light p-3" src="<?php echo e(asset('uploads/' . $aboutSection->image_1)); ?>" alt="Image 1">
                        </div>
                        <?php if(isset($aboutSection->image_2)): ?>
                            <div class="col-6 text-start" style="margin-top: -150px;">
                                <img class="img-fluid w-100 rounded-circle bg-light p-3" src="<?php echo e(asset('uploads/' . $aboutSection->image_2)); ?>" alt="Image 2">
                            </div>
                        <?php endif; ?>
                        <?php if(isset($aboutSection->image_3)): ?>
                            <div class="col-6 text-end" style="margin-top: -150px;">
                                <img class="img-fluid w-100 rounded-circle bg-light p-3" src="<?php echo e(asset('uploads/' . $aboutSection->image_3)); ?>" alt="Image 3">
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="col-12 text-center">
                            <img class="img-fluid w-75 rounded-circle bg-light p-3" src="<?php echo e(asset('frontend/img/placeholder.jpg')); ?>" alt="Placeholder">
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH D:\laravel project\svm\resources\views/frontend/layout/about.blade.php ENDPATH**/ ?>