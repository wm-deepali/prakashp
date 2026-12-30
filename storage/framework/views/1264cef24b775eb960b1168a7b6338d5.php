<?php echo $__env->make('admin.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<section class="content-main-body">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-lg-3 col-md-3 col-6">
                    <div class="stats-box">
                        <i class="fas fa-users align-self-center"></i>
                        <div class="stats-con">
                            <p>Total Posts</p>
                            <h3><?php echo e($post->count() ?? '0'); ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-6">
                    <div class="stats-box">
                        <i class="fas fa-box align-self-center"></i>
                        <div class="stats-con">
                            <p>Total Reporter</p>
                            <h3><?php echo e($reporter->count() ?? '0'); ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-6">
                    <div class="stats-box">
                        <i class="fas fa-file align-self-center"></i>
                        <div class="stats-con">
                            <p>Total Visitors</p>
                            <h3><?php echo e($post->SUM('views') ?? '0'); ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-6">
                    <div class="stats-box">
                        <i class="fas fa-dollar-sign align-self-center"></i>
                        <div class="stats-con">
                            <p>Pending Posts</p>
                            <h3><?php echo e($pendingpost->count() ?? '0'); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php echo $__env->make('admin.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php /**PATH D:\web-mingo-project\prakashprabhaw\resources\views/admin/index.blade.php ENDPATH**/ ?>