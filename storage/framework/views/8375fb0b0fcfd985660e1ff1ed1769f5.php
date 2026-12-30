<?php echo $__env->make('front.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<main class="page-content">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="breadcrumb-sec">
                    <div class="row">
                        <div class="col-sm-12">
                            <nav class="breadcrumb-m" aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="item">You are here :&nbsp;&nbsp;</li>
                                    <li class="breadcrumb-item"><a href="<?php echo e(route('/')); ?>">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page"><?php echo e($category->name); ?></li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-9">
                <div class="showing-result"> <span>Showing of <?php echo e($posts->firstItem()); ?> - <?php echo e($posts->lastItem()); ?> from results</span>
                    <h4>Total <?php echo e($posts->total()); ?> result found</h4>
                </div>
                <div class="article-listing">
                    <div class="row">
                        <?php if(isset($posts) && count($posts)>0): ?>
                        <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-sm-12">
                            <div class="media">
                                <a href="<?php echo e(route('postdetail',[$category->slug,$post->slug])); ?>">
                                    <?php if(isset($post->image) && Storage::exists($post->image)): ?>
                                    <img class="mr-3" src="<?php echo e(URL::asset('storage/'.$post->image)); ?>" alt="<?php echo e($post->title); ?>">
                                    <?php else: ?>
                                    <img src="<?php echo e(URL::asset('front/images/ppn-logo.jpg')); ?>" alt="<?php echo e($post->title); ?>" class="img-fluid">
                                    <?php endif; ?>
                                </a>
                                <div class="media-body">
                                    <a href="<?php echo e(route('postdetail',[$category->slug,$post->slug])); ?>">
                                        <span class="posted-on"><?php echo e(\Carbon\Carbon::parse($post->created_at)->format('j F, Y')); ?></span>
                                        <h5 class="mt-0"><?php echo e($post->title); ?></h5>
                                        <!--<p><?php echo Str::limit($post->content, 500); ?></p>-->
                                    </a>
                                    <div class="div-tags">
                                        <ul>
                                            <?php if(isset($post->tags) && count($post->tags)>0): ?>
                                                <?php $__currentLoopData = $post->tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php if(isset($tag->tag)): ?>
                                                        <li>
                                                            <form action="<?php echo e(route('search')); ?>" method="GET">
								                                <input type="hidden" name="tag" value="<?php echo e($tag->tag->slug); ?>">
								                                <button type="submit" class="btn btn-link"><?php echo e($tag->tag->name); ?></button>
							                                </form>
                                                        </li>
                                                    <?php endif; ?>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php echo e($posts->links()); ?>

            </div>
            <div class="col-sm-3">
                <div class="sidebar-articles">
                    <div class="section-title-s">
                        <h3 class="block_title"><span>Big News</span></h3>
                    </div>
                    <?php if(isset($bigposts) && count($bigposts)>0): ?>
                    <div class="inner-sd-article">
                        <a href="<?php echo e(route('postdetail',[$bigposts[0]->categories[0]->category->slug,$bigposts[0]->slug])); ?>">
                            <?php if(isset($bigposts[0]->image) && Storage::exists($bigposts[0]->image)): ?>
                            <img src="<?php echo e(URL::asset('storage/'.$bigposts[0]->image)); ?>" alt="<?php echo e($bigposts[0]->title); ?>" class="img-fluid">
                            <?php else: ?>
                            <img src="<?php echo e(URL::asset('front/images/ppn-logo.jpg')); ?>" alt="<?php echo e($bigposts[0]->title); ?>" class="img-fluid">
                            <?php endif; ?>
                            <h3><?php echo e($bigposts[0]->title); ?></h3>
                        </a>
                        <ul class="bullet-list">
                            <?php $__currentLoopData = $bigposts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bigpost): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <a href="<?php echo e(route('postdetail',[$bigpost->categories[0]->category->slug,$bigpost->slug])); ?>">
                                    <?php echo e($bigpost->title); ?>

                                </a>
                            </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="google-ad text-center">
                    
                    <div id="Ad1" class="carousel slide" data-ride="carousel"  data-interval="<?php echo e($adsetting->categorypagesidebar300x250time*1000); ?>">
                            <ol class="carousel-indicators">
                                <?php if(isset($sidebar300x250) && count($sidebar300x250)>0): ?>
                                <?php $__currentLoopData = $sidebar300x250; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sidebar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($sidebar->type=='custom'): ?>
                                <li data-target="#Ad1" data-slide-to="<?php echo e($loop->iteration); ?>" <?php if($loop->iteration=='1'): ?>
                                    class="active"
                                <?php endif; ?>></li>
                                <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            </ol>
                            <div class="carousel-inner">
                            <?php if(isset($sidebar300x250) && count($sidebar300x250)>0): ?>
                            <?php $__currentLoopData = $sidebar300x250; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sidebar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($sidebar->type=='custom'): ?>
                            <?php if($loop->iteration=='1'): ?>
                            <div class="carousel-item active">
                            <?php else: ?>
                            <div class="carousel-item">
                            <?php endif; ?>
                                <?php if(isset($sidebar->image) && Storage::exists($sidebar->image)): ?>
                                <a href="<?php echo e($sidebar->link); ?>"><img src="<?php echo e(URL::asset('storage/'.$sidebar->image)); ?>" class="img-fluid"></a>
                                <?php else: ?>
                                <img src="<?php echo e(URL::asset('front/images/300x250.jpg')); ?>" class="img-fluid">
                                <?php endif; ?>
                            </div>
                            <?php else: ?>
                            <?php echo $sidebar->code; ?>

                            <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                            <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script> <!-- Prakash-Prabhaw-Home-Square --> <ins class="adsbygoogle"      style="display:inline-block;width:300px;height:250px"      data-ad-client="ca-pub-8691037606832105"      data-ad-slot="7868777463"></ins> <script>      (adsbygoogle = window.adsbygoogle || []).push({}); </script>
                            <!--<img src="<?php echo e(URL::asset('front/images/300x250.jpg')); ?>" class="img-fluid">-->
                            <?php endif; ?>
                            </div>
                        </div>
                    
                </div>
                <div class="google-ad text-center">
                    
                    <div id="Ad2" class="carousel slide" data-ride="carousel"  data-interval="<?php echo e($adsetting->categorypagesidebar300x600time*1000); ?>">
                            <ol class="carousel-indicators">
                                <?php if(isset($sidebar300x600) && count($sidebar300x600)>0): ?>
                                <?php $__currentLoopData = $sidebar300x600; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sidebar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($sidebar->type=='custom'): ?>
                                <li data-target="#Ad2" data-slide-to="<?php echo e($loop->iteration); ?>" <?php if($loop->iteration=='1'): ?>
                                    class="active"
                                <?php endif; ?>></li>      
                                <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            </ol>
                            <div class="carousel-inner">
                            <?php if(isset($sidebar300x600) && count($sidebar300x600)>0): ?>
                            <?php $__currentLoopData = $sidebar300x600; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sidebar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($sidebar->type=='custom'): ?>
                            <?php if($loop->iteration=='1'): ?>
                            <div class="carousel-item active">
                            <?php else: ?>
                            <div class="carousel-item">
                            <?php endif; ?>
                                <?php if(isset($sidebar->image) && Storage::exists($sidebar->image)): ?>
                                <a href="<?php echo e($sidebar->link); ?>"><img src="<?php echo e(URL::asset('storage/'.$sidebar->image)); ?>" class="img-fluid"></a>
                                <?php else: ?>
                                <img src="<?php echo e(URL::asset('front/images/300x600.jpg')); ?>" class="img-fluid">
                                <?php endif; ?>
                            </div>
                            <?php else: ?>
                            <?php echo $sidebar->code; ?>

                            <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                            <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script> <!-- Prakash-Prabhaw-Home-Vertical --> <ins class="adsbygoogle"      style="display:block"      data-ad-client="ca-pub-8691037606832105"      data-ad-slot="3929532451"      data-ad-format="auto"      data-full-width-responsive="true"></ins> <script>      (adsbygoogle = window.adsbygoogle || []).push({}); </script>
                            <!--<img src="<?php echo e(URL::asset('front/images/300x600.jpg')); ?>" class="img-fluid">-->
                            <?php endif; ?>
                            </div>
                        </div>
                    
                </div>
            </div>
        </div>
    </div>
</main>
<?php echo $__env->make('front.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php /**PATH D:\web-mingo-project\prakashprabhaw\resources\views/front/category.blade.php ENDPATH**/ ?>