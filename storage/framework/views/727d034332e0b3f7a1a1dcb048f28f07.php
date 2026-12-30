<div id="loader" class="modal" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog loader">
        <div class="modal-content">
            <div class="modal-body">
                <img src="<?php echo e(URL::asset('front/images/loader.gif')); ?>" alt="loader">
            </div>
        </div>
    </div>
</div>
<footer class="footer mt-4">
    <div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="top-footer py-4">
            		<div class="top-footer-left">
						<a href="<?php echo e(route('/')); ?>" class="d-inline-block">
							<img src="<?php echo e(URL::asset('front/icons/logo.png')); ?>" alt="" width="290"  class="logo-img">
						</a>
						<div class="top-footer-social-media">
							<a href="<?php echo e($footersetting->twitter ?? '#'); ?>" class="social-icon" ><i class="fab fa-twitter"></i></a>
							<a href="<?php echo e($footersetting->facebook ?? '#'); ?>" class="social-icon" ><i class="fab fa-facebook-f"></i></a>
							<!--a href="<?php echo e($footersetting->rss ?? '#'); ?>" class="social-icon" ><i class="fa fa-rss-square"></i></a-->
							<a href="https://www.instagram.com/prakashprabhaw/" class="social-icon" ><i class="fab fa-instagram"></i></a>
						</div>
					</div>
					
            		<div class="top-footer-right">
						<form method="POST" action="<?php echo e(route('add-subscriber')); ?>">
						<?php echo csrf_field(); ?>
                			<h5 class="text-white">न्यूज़लेटर प्राप्त करें !</h5>
                			<div class="d-flex">
                  				<input class="email form-control me-2" type="email"  placeholder="Enter Your Email" name="email" required>
								<button class="btn btn-subscribe" type="submit" style="width: 24px; height: 24px; position: relative; right: 38px; top: 6px;border: none;">
                  					<img src="<?php echo e(URL::asset('front/icons/send.png')); ?>" alt="" style="width: 24px; height: 24px; position: relative; right: 19px; top: -9px;" />
								</button>
                			</div>
              			</form>
            		</div>
          		</div>
			</div>
		</div>
		<div class="middle-footer footer-wrapper">
			<div class="row">
				<div class="col-sm-3 col-md-4">
					<ul>
						<!--<li>
                            <a href="<?php echo e(route('/')); ?>"><span class="foo-logo">
                            <?php if(isset($footersetting->image) && Storage::exists($footersetting->image)): ?>
                            <img src="<?php echo e(URL::asset('storage/'.$footersetting->image)); ?>" class="img-fluid"></span>
                            <?php else: ?>
                            <img src="<?php echo e(URL::asset('front/images/logo.png')); ?>" class="img-fluid"></span>
                            <?php endif; ?>
                            </a>
                        </li>-->
						<li><a href="<?php echo e(route('about-us')); ?>">About PPN</a></li>
						<li><a href="<?php echo e(route('become-a-reporter')); ?>">Become a Reporter</a></li>
						<li><a href="<?php echo e(route('contact-us')); ?>">Contact Us</a></li>
						<li><a href="<?php echo e(route('our-team')); ?>">Our Team</a></li>
						<li><a href="<?php echo e(route('e-paper')); ?>">E-Paper</a></li>
						<!--li><a href="<?php echo e($footersetting->rss ?? '#'); ?>">RSS</a></li-->
						<li><a href="<?php echo e($footersetting->twitter ?? '#'); ?>">Twitter</a></li>
						<li><a href="<?php echo e($footersetting->facebook ?? '#'); ?>">Facebook</a></li>
					</ul>
				</div>
				<div class="col-sm-3 col-md-4">
					<ul>
						<li class="title">SECTION</li>
                        <li><a href="<?php echo e(route('/')); ?>" title="Front Page">Front Page</a></li>
                        <?php if(isset($footercategories) && count($footercategories)>0): ?>
                        <?php $__currentLoopData = $footercategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $footercategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><a href="<?php echo e(route('postbycategory',$footercategory->slug)); ?>" title="<?php echo e($footercategory->name); ?>"><?php echo e($footercategory->name); ?></a></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
					</ul>
				</div>
				<div class="col-sm-3 col-md-4">
					<ul>
						  <li class="title">PLUS</li>
                          <?php if(isset($footercategories) && count($footercategories)>0): ?>
                          <?php $__currentLoopData = $footercategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $footercategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <li><a href="<?php echo e(route('postbycategory',$footercategory->slug)); ?>" title="<?php echo e($footercategory->name); ?>"><?php echo e($footercategory->name); ?></a></li>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                          <?php endif; ?>
					</ul>
				</div>
				
			</div>
		</div>
	</div>
	<div class="bottom-footer pt-3">
		<p><?php echo e($footersetting->content ?? 'Copyright © 2020 Prakash Prabhaw News. - All Right Reserved'); ?> <a href="<?php echo e(route('terms-of-use')); ?>">Terms of Use</a> <a href="<?php echo e(route('privacy-policy')); ?>">Privacy Policy</a> <a href="<?php echo e(route('cookie-policy')); ?>">Cookie Policy</a></p>
    </div>
	
</footer>
<script src="<?php echo e(URL::asset('front/js/library/jquery/jquery.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(URL::asset('front/js/library/jquery/poppers.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(URL::asset('front/js/library/bootstrap.bundle.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('front/js/library/bootstrap-v4/bootstrap.js')); ?>" type="text/javascript"></script>
<script src="<?php echo e(URL::asset('front/js/custom.js')); ?>" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
</body>
</html>
<?php /**PATH D:\web-mingo-project\prakashprabhaw\resources\views/front/footer.blade.php ENDPATH**/ ?>