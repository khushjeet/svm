

<?php echo $__env->make('frontend.layout.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<body>
    <div class="container-xxl bg-white p-0">

        <!-- Navbar Start -->
        <?php echo $__env->make('frontend.layout.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <!-- Navbar End -->


        <!-- Carousel Start -->

        <?php echo $__env->make('frontend.layout.carousel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <!-- Carousel End -->


        <!-- Facilities Start -->
        <?php echo $__env->make('frontend.layout.facilities', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <!-- Facilities End -->

        
        <?php echo $__env->make('frontend.layout.school_adminstrative', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


        <!-- About Start -->

        <?php echo $__env->make('frontend.layout.about', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <!-- About End -->


        




        <!-- Classes Start -->
        <?php echo $__env->make('frontend.layout.classes', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <!-- Classes End -->



        <!-- Appointment Start -->
        <?php echo $__env->make('frontend.layout.appointment', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <!-- Appointment End -->


        <!-- Team Start -->
        <?php echo $__env->make('frontend.layout.team', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <!-- Team End -->


        <!-- Testimonial Start -->
        <?php echo $__env->make('frontend.layout.testimonial', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <!-- Testimonial End -->


        <!-- Footer Start -->
            <?php echo $__env->make('frontend.layout.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- JavaScript Libraries -->
        <?php echo $__env->make('frontend.layout.jsfile', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>

<?php /**PATH D:\laravel project\svm\resources\views/frontend/index.blade.php ENDPATH**/ ?>