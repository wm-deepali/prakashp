

<?php $__env->startSection('title', '404 | Prakash Prabhaw News'); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/sass/other/other.css')); ?>" />
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <section class="comman-banner">
        <img class="banner-bg" src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=1920&q=80" alt="Page not found" />
        <div class="container">
            <div class="bg-wrapper">
                <span class="error-code">404</span>
                <div class="heading">
                    <h1>Page Not Found</h1>
                    <h3>Oops! Something Went Wrong</h3>
                    <p>The page you are looking for may have been moved, renamed or is no longer available. Please go back to the home page or read our latest stories.</p>
                    <div class="btn-group">
                        <a href="<?php echo e(url('/')); ?>" class="btn btn-primary">Back to Home</a>
                        <a href="<?php echo e(url('contact')); ?>" class="btn btn-outline-white">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\web-mingo-project\prakashprabhaw\resources\views/errors/404.blade.php ENDPATH**/ ?>