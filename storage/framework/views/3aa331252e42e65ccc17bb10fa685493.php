<div class="container-fluid p-0 mb-5">
    <div class="owl-carousel header-carousel position-relative">
        <div class="owl-carousel-item position-relative">
            <img class="img-fluid" src="<?php echo e(\App\Models\Slider::orderBy('id', 'desc')->first()->image_1??null); ?>" alt="Image One">
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(0, 0, 0, .2);">
                <div class="container">
                    <div class="row justify-content-start">
                        <div class="col-10 col-lg-8">


                            <h1 class="display-2 text-white animated slideInDown mb-4"><?php echo e(\App\Models\Slider::orderBy('id', 'desc')->first()->image_header_1??null); ?></h1>
                            <p class="fs-5 fw-medium text-white mb-4 pb-2"><?php echo e(\App\Models\Slider::orderBy('id', 'desc')->first()->image_title_1??null); ?></p>


                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="owl-carousel-item position-relative">
            <img class="img-fluid" src="<?php echo e(\App\Models\Slider::orderBy('id', 'desc')->first()->image_2??null); ?>" alt="Image Two">
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(0, 0, 0, .2);">
                <div class="container">
                    <div class="row justify-content-start">
                        <div class="col-10 col-lg-8">


                            <h1 class="display-2 text-white animated slideInDown mb-4"><?php echo e(\App\Models\Slider::orderBy('id', 'desc')->first()->image_header_2??null); ?></h1>
                            <p class="fs-5 fw-medium text-white mb-4 pb-2"><?php echo e(\App\Models\Slider::orderBy('id', 'desc')->first()->image_title_2??null); ?></p>


                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="owl-carousel-item position-relative">
            <img class="img-fluid" src="<?php echo e(\App\Models\Slider::orderBy('id', 'desc')->first()->image_3??null); ?>" alt="Image Three">
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(0, 0, 0, .2);">
                <div class="container">
                    <div class="row justify-content-start">
                        <div class="col-10 col-lg-8">


                            <h1 class="display-2 text-white animated slideInDown mb-4"><?php echo e(\App\Models\Slider::orderBy('id', 'desc')->first()->image_header_3??null); ?></h1>
                            <p class="fs-5 fw-medium text-white mb-4 pb-2"><?php echo e(\App\Models\Slider::orderBy('id', 'desc')->first()->image_title_3??null); ?></p>


                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="owl-carousel-item position-relative">
            <img class="img-fluid" src="<?php echo e(\App\Models\Slider::orderBy('id', 'desc')->first()->image_4??null); ?>" alt="Image Four">
            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(0, 0, 0, .2);">
                <div class="container">
                    <div class="row justify-content-start">
                        <div class="col-10 col-lg-8">


                            <h1 class="display-2 text-white animated slideInDown mb-4"><?php echo e(\App\Models\Slider::orderBy('id', 'desc')->first()->image_header_4??null); ?></h1>
                            <p class="fs-5 fw-medium text-white mb-4 pb-2"><?php echo e(\App\Models\Slider::orderBy('id', 'desc')->first()->image_title_4??null); ?></p>


                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php /**PATH D:\laravel project\svm\resources\views/frontend/layout/carousel.blade.php ENDPATH**/ ?>