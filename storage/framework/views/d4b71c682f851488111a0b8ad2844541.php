
<!-- Notice Board -->
<div id="noticeBoard"  class="  sticky-top bg-light text-dark text-center">
    <marquee direction="left" behavior="scroll" scrollamount="3">
        <?php $__currentLoopData = \App\Models\NoticeBoard::orderBy('id', 'desc')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo e($notice->notice_board); ?> |
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </marquee>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-white navbar-light ">
    <!-- Logo Section -->
    <a href="#" class="navbar-brand d-flex align-items-center">
        <img src="<?php echo e(asset('frontend/img/ips.png')); ?>" alt="Logo" class="logo-img">
    </a>
    <!-- Toggle Button -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <!-- Navbar Content -->
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav mx-auto">
            <a href="<?php echo e(route('bth.home')); ?>" class="nav-item nav-link <?php echo e(request()->routeIs('bth.home') ? 'active' : ''); ?>">Home</a>
            <a href="<?php echo e(route('bth.about')); ?>" class="nav-item nav-link <?php echo e(request()->routeIs('bth.about') ? 'active' : ''); ?>">About Us</a>
            <a href="<?php echo e(route('bth.school_facilities')); ?>" class="nav-item nav-link <?php echo e(request()->routeIs('bth.school_facilities') ? 'active' : ''); ?>">School Facilities</a>
            <a href="<?php echo e(route('bth.testimonial')); ?>" class="nav-item nav-link <?php echo e(request()->routeIs('bth.testimonial') ? 'active' : ''); ?>">Testimonial</a>
            <a href="<?php echo e(route('bth.popular_teacher')); ?>" class="nav-item nav-link <?php echo e(request()->routeIs('bth.popular_teacher') ? 'active' : ''); ?>">Popular Teachers</a>
            <a href="<?php echo e(route('bth.classes')); ?>" class="nav-item nav-link <?php echo e(request()->routeIs('bth.classes') ? 'active' : ''); ?>">Classes</a>
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Login</a>
                <div class="dropdown-menu rounded-0 rounded-bottom border-0 shadow-sm m-0">
                    <a href="<?php echo e(route('login')); ?>" class="dropdown-item">As Admin</a>
                    <a href="<?php echo e(route('login')); ?>" class="dropdown-item">As Teacher</a>
                    <a href="<?php echo e(route('login')); ?>" class="dropdown-item">As Student</a>
                </div>


            </div>
            <a href="<?php echo e(route('bth.contact_us')); ?>" class="nav-item nav-link <?php echo e(request()->routeIs('bth.contact_us') ? 'active' : ''); ?>">Contact Us</a>
        </div>
        <a href="#" class="btn btn-primary rounded-pill px-3 d-none d-lg-block">Join Us<i class="fa fa-arrow-right ms-3"></i></a>
    </div>
</nav>
</div>
<?php /**PATH D:\laravel project\svm\resources\views/frontend/layout/navbar.blade.php ENDPATH**/ ?>