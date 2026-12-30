<div class="col-sm-3 col-md-4 col-lg-3">
    <div class="google-ad">
        
        <div id="Ad4" class="carousel slide" data-ride="carousel"  data-interval="<?php echo e($adsetting->homepageuppersidebar300x250time*1000); ?>">
            <ol class="carousel-indicators">
                <?php if(isset($uppersidebar300x250) && count($uppersidebar300x250)>0): ?>
                <?php $__currentLoopData = $uppersidebar300x250; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uppersidebar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($uppersidebar->type=='custom'): ?>
                <li data-target="#Ad4" data-slide-to="<?php echo e($loop->index); ?>" <?php if($loop->index=='0'): ?>
                    class="active"
                <?php endif; ?>></li>      
                <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </ol>
            <div class="carousel-inner">
                <?php if(isset($uppersidebar300x250) && count($uppersidebar300x250)>0): ?>
                <?php $__currentLoopData = $uppersidebar300x250; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uppersidebar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($uppersidebar->type=='custom'): ?>
                <?php if($loop->index=='0'): ?>
                <div class="carousel-item active">
                <?php else: ?>
                <div class="carousel-item">
                <?php endif; ?>
                <?php if(isset($uppersidebar->image) && Storage::exists($uppersidebar->image)): ?>
                <a href="<?php echo e($uppersidebar->link); ?>"><img src="<?php echo e(URL::asset('storage/'.$uppersidebar->image)); ?>" class="img-fluid"></a>
                <?php else: ?>
                <img src="<?php echo e(URL::asset('front/images/300x250.jpg')); ?>" class="img-fluid">
                <?php endif; ?>
            </div>
            <?php else: ?>
            <?php echo $uppersidebar->code; ?>

            <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
            <img src="<?php echo e(URL::asset('front/images/300x250.jpg')); ?>" class="img-fluid">
            <?php endif; ?>
            </div>
        </div>
        
    </div>
    <?php if(isset($question)): ?>
    <div class="sidebar-articles">
        <div class="section-title-s">
          <h3 class="block_title"><span>AAPKI RAI</span></h3>
        </div>
        <div class="inner-poll">
        <form id="poll-form">
           <h3>Q. <?php echo e($question->question); ?></h3>
           <?php if(session('questionid')!= $question->id): ?>
           <ul>
               <li><label><input type="radio" name="option" value="option1"> <?php echo e($question->option1); ?></label></li>
               <li><label><input type="radio" name="option" value="option2"> <?php echo e($question->option2); ?></label></li>
               <li><label><input type="radio" name="option" value="option3"> <?php echo e($question->option3); ?></label></li>
               <!--<li><label><input type="radio" name="option" value="option4"> <?php echo e($question->option4); ?></label></li>-->
           </ul>
           <div class="text-danger" id="option-err"></div>
            <button class="btn btn-vote btn-sm add-poll-btn" type="button">Vote Now</button>
            <?php else: ?>
            <ul>
               <li><div style="width:<?php echo e(round(($question->option1vote/($question->option1vote+$question->option2vote+$question->option3vote))*100)); ?>%;"></div> <span><?php echo e($question->option1); ?></span><span><?php echo e(round(($question->option1vote/($question->option1vote+$question->option2vote+$question->option3vote))*100)); ?>%</span></li>
               <li><div style="width:<?php echo e(round(($question->option2vote/($question->option1vote+$question->option2vote+$question->option3vote))*100)); ?>%;"></div> <span><?php echo e($question->option2); ?></span><span><?php echo e(round(($question->option2vote/($question->option1vote+$question->option2vote+$question->option3vote))*100)); ?>%</span></li>
               <li><div style="width:<?php echo e(round(($question->option3vote/($question->option1vote+$question->option2vote+$question->option3vote))*100)); ?>%;"></div> <span><?php echo e($question->option3); ?></span><span><?php echo e(round(($question->option3vote/($question->option1vote+$question->option2vote+$question->option3vote))*100)); ?>%</span></li>
           </ul>
            <?php endif; ?>
        </div>
        </form>
    </div>
    <?php endif; ?>
     <div class="google-ad">
         
        <div id="Ad5" class="carousel slide" data-ride="carousel"  data-interval="<?php echo e($adsetting->homepagemiddlesidebar300x250time*1000); ?>">
            <ol class="carousel-indicators">
                <?php if(isset($middlesidebar300x250) && count($middlesidebar300x250)>0): ?>
                <?php $__currentLoopData = $middlesidebar300x250; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $middlesidebar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($middlesidebar->type=='custom'): ?>
                <li data-target="#Ad5" data-slide-to="<?php echo e($loop->index); ?>" <?php if($loop->index=='0'): ?>
                    class="active"
                <?php endif; ?>></li>
                <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </ol>
            <div class="carousel-inner">
                <?php if(isset($middlesidebar300x250) && count($middlesidebar300x250)>0): ?>
                <?php $__currentLoopData = $middlesidebar300x250; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $middlesidebar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($middlesidebar->type=='custom'): ?>
                <?php if($loop->index=='0'): ?>
                <div class="carousel-item active">
                <?php else: ?>
                <div class="carousel-item">
                <?php endif; ?>
                <?php if(isset($middlesidebar->image) && Storage::exists($middlesidebar->image)): ?>
                <a href="<?php echo e($middlesidebar->link); ?>"><img src="<?php echo e(URL::asset('storage/'.$middlesidebar->image)); ?>" class="img-fluid"></a>
                <?php else: ?>
                <img src="<?php echo e(URL::asset('front/images/300x250.jpg')); ?>" class="img-fluid">
                <?php endif; ?>
            </div>
            <?php else: ?>
            <?php echo $middlesidebar->code; ?>

            <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
            <img src="<?php echo e(URL::asset('front/images/300x250.jpg')); ?>" class="img-fluid">
            <?php endif; ?>
            </div>
        </div>
        
    </div>
    <div class="sidebar-articles">
        <div class="section-title-s">
          <h3 class="block_title"><span><?php echo e($sidebartab1category->name); ?></span></h3>
        </div>
        <div class="inner-sd-article">
            <?php if(isset($sidebartab1posts) && count($sidebartab1posts)>0): ?>
            <a href="<?php echo e(route('postdetail',[$sidebartab1category->slug,$sidebartab1posts[0]->slug])); ?>">
                <?php if(isset($sidebartab1posts[0]->image) && Storage::exists($sidebartab1posts[0]->image)): ?>
                <img src="<?php echo e(URL::asset('storage/'.$sidebartab1posts[0]->image)); ?>" class="img-fluid">
                <?php endif; ?>
                <h3><?php echo e($sidebartab1posts[0]->title); ?></h3>
            </a>
            <ul class="bullet-list">
                <?php $__currentLoopData = $sidebartab1posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sidebartab1post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><a href="<?php echo e(route('postdetail',[$sidebartab1category->slug,$sidebartab1post->slug])); ?>"><?php echo e($sidebartab1post->title); ?></a></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <?php endif; ?>
        </div>
    </div>
     <div class="google-ad">
         
        <div id="Ad6" class="carousel slide" data-ride="carousel"  data-interval="<?php echo e($adsetting->homepageuppersidebar300x600time*1000); ?>">
            <ol class="carousel-indicators">
                <?php if(isset($uppersidebar300x600) && count($uppersidebar300x600)>0): ?>
                <?php $__currentLoopData = $uppersidebar300x600; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uppersidebar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($uppersidebar->type=='custom'): ?>
                <li data-target="#Ad6" data-slide-to="<?php echo e($loop->index); ?>" <?php if($loop->index=='0'): ?>
                    class="active"
                <?php endif; ?>></li>      
                <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </ol>
            <div class="carousel-inner">
                <?php if(isset($uppersidebar300x600) && count($uppersidebar300x600)>0): ?>
                <?php $__currentLoopData = $uppersidebar300x600; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uppersidebar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($uppersidebar->type=='custom'): ?>
                <?php if($loop->index=='0'): ?>
                <div class="carousel-item active">
                <?php else: ?>
                <div class="carousel-item">
                <?php endif; ?>
                <?php if(isset($uppersidebar->image) && Storage::exists($uppersidebar->image)): ?>
                <a href="<?php echo e($uppersidebar->link); ?>"><img src="<?php echo e(URL::asset('storage/'.$uppersidebar->image)); ?>" class="img-fluid"></a>
                <?php else: ?>
                <img src="<?php echo e(URL::asset('front/images/300x600.jpg')); ?>" class="img-fluid">
                <?php endif; ?>
            </div>
            <?php else: ?>
            <?php echo $uppersidebar->code; ?>

            <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
            <img src="<?php echo e(URL::asset('front/images/300x600.jpg')); ?>" class="img-fluid">
            <?php endif; ?>
            </div>
        </div>
        
    </div>
   
    <div class="sidebar-articles">
        <div class="section-title-s">
          <h3 class="block_title"><span><?php echo e($sidebartab2category->name); ?></span></h3>
        </div>
        <div class="inner-sd-article">
            <?php if(isset($sidebartab2posts) && count($sidebartab2posts)>0): ?>
            <a href="<?php echo e(route('postdetail',[$sidebartab2category->slug,$sidebartab2posts[0]->slug])); ?>">
                <?php if(isset($sidebartab2posts[0]->image) && Storage::exists($sidebartab2posts[0]->image)): ?>
                <img src="<?php echo e(URL::asset('storage/'.$sidebartab2posts[0]->image)); ?>" class="img-fluid">
                <?php endif; ?>
                <h3><?php echo e($sidebartab2posts[0]->title); ?></h3>
            </a>
            <ul class="bullet-list">
                <?php $__currentLoopData = $sidebartab2posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sidebartab2post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><a href="<?php echo e(route('postdetail',[$sidebartab2category->slug,$sidebartab2post->slug])); ?>"><?php echo e($sidebartab2post->title); ?></a></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <?php endif; ?>
        </div>
    </div>

    <div class="google-ad">
        
        <div id="Ad7" class="carousel slide" data-ride="carousel"  data-interval="<?php echo e($adsetting->homepagemiddlesidebar300x250time*1000); ?>">
            <ol class="carousel-indicators">
                <?php if(isset($middlesidebar300x250) && count($middlesidebar300x250)>0): ?>
                <?php $__currentLoopData = $middlesidebar300x250; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $middlesidebar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($middlesidebar->type=='custom'): ?>
                <li data-target="#Ad7" data-slide-to="<?php echo e($loop->index); ?>" <?php if($loop->index=='0'): ?>
                    class="active"
                <?php endif; ?>></li>      
                <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </ol>
            <div class="carousel-inner">
            <?php if(isset($middlesidebar300x250) && count($middlesidebar300x250)>0): ?>
            <?php $__currentLoopData = $middlesidebar300x250; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $middlesidebar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($middlesidebar->type=='custom'): ?>
            <?php if($loop->index=='0'): ?>
            <div class="carousel-item active">
            <?php else: ?>
            <div class="carousel-item">
            <?php endif; ?>
                <?php if(isset($middlesidebar->image) && Storage::exists($middlesidebar->image)): ?>
                <a href="<?php echo e($middlesidebar->link); ?>"><img src="<?php echo e(URL::asset('storage/'.$middlesidebar->image)); ?>" class="img-fluid"></a>
                <?php else: ?>
                <img src="<?php echo e(URL::asset('front/images/300x250.jpg')); ?>" class="img-fluid">
                <?php endif; ?>
            </div>
            <?php else: ?>
            <?php echo $middlesidebar->code; ?>

            <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
            <img src="<?php echo e(URL::asset('front/images/300x250.jpg')); ?>" class="img-fluid">
            <?php endif; ?>
            </div>
        </div>
        
    </div>
    <div class="sidebar-articles">
        <div class="section-title-s">
          <h3 class="block_title"><span><?php echo e($sidebartab3category->name); ?></span></h3>
        </div>
        <div class="inner-sd-article">
            <?php if(isset($sidebartab3posts) && count($sidebartab3posts)>0): ?>
            <a href="<?php echo e(route('postdetail',[$sidebartab3category->slug,$sidebartab3posts[0]->slug])); ?>">
                <?php if(isset($sidebartab3posts[0]->image) && Storage::exists($sidebartab3posts[0]->image)): ?>
                <img src="<?php echo e(URL::asset('storage/'.$sidebartab3posts[0]->image)); ?>" class="img-fluid">
                <?php endif; ?>
                <h3><?php echo e($sidebartab3posts[0]->title); ?></h3>
            </a>
            <ul class="bullet-list">
                <?php $__currentLoopData = $sidebartab3posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sidebartab3post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><a href="<?php echo e(route('postdetail',[$sidebartab3category->slug,$sidebartab3post->slug])); ?>"><?php echo e($sidebartab3post->title); ?></a></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="google-ad">

        <div id="Ad8" class="carousel slide" data-ride="carousel"  data-interval="<?php echo e($adsetting->homepagelowersidebar300x250time*1000); ?>">
            <ol class="carousel-indicators">
                <?php if(isset($lowersidebar300x250) && count($lowersidebar300x250)>0): ?>
                <?php $__currentLoopData = $lowersidebar300x250; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lowersidebar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($lowersidebar->type=='custom'): ?>
                <li data-target="#Ad8" data-slide-to="<?php echo e($loop->index); ?>" <?php if($loop->index=='0'): ?>
                    class="active"
                <?php endif; ?>></li>      
                <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </ol>
            <div class="carousel-inner">
            <?php if(isset($lowersidebar300x250) && count($lowersidebar300x250)>0): ?>
            <?php $__currentLoopData = $lowersidebar300x250; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lowersidebar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($lowersidebar->type=='custom'): ?>
            <?php if($loop->index=='0'): ?>
            <div class="carousel-item active">
            <?php else: ?>
            <div class="carousel-item">
            <?php endif; ?>
                <?php if(isset($lowersidebar->image) && Storage::exists($lowersidebar->image)): ?>
                <a href="<?php echo e($lowersidebar->link); ?>"><img src="<?php echo e(URL::asset('storage/'.$lowersidebar->image)); ?>" class="img-fluid"></a>
                <?php else: ?>
                <img src="<?php echo e(URL::asset('front/images/300x250.jpg')); ?>" class="img-fluid">
                <?php endif; ?>
            </div>
            <?php else: ?>
            <?php echo $lowersidebar->code; ?>

            <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
            <img src="<?php echo e(URL::asset('front/images/300x250.jpg')); ?>" class="img-fluid">
            <?php endif; ?>
            </div>
        </div>

        
    </div>
    
    <div class="google-ad">

        <div id="Ad9" class="carousel slide" data-ride="carousel"  data-interval="<?php echo e($adsetting->homepagelowersidebar300x600number*1000); ?>">
            <ol class="carousel-indicators">
                <?php if(isset($lowersidebar300x600) && count($lowersidebar300x600)>0): ?>
                <?php $__currentLoopData = $lowersidebar300x600; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lowersidebar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($lowersidebar->type=='custom'): ?>
                <li data-target="#Ad9" data-slide-to="<?php echo e($loop->index); ?>" <?php if($loop->index=='0'): ?>
                    class="active"
                <?php endif; ?>></li>
                <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </ol>
            <div class="carousel-inner">
            <?php if(isset($lowersidebar300x600) && count($lowersidebar300x600)>0): ?>
            <?php $__currentLoopData = $lowersidebar300x600; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lowersidebar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($lowersidebar->type=='custom'): ?>
            <?php if($loop->index=='0'): ?>
            <div class="carousel-item active">
            <?php else: ?>
            <div class="carousel-item">
            <?php endif; ?>
                <?php if(isset($lowersidebar->image) && Storage::exists($lowersidebar->image)): ?>
                <a href="<?php echo e($lowersidebar->link); ?>"><img src="<?php echo e(URL::asset('storage/'.$lowersidebar->image)); ?>" class="img-fluid"></a>
                <?php else: ?>
                <img src="<?php echo e(URL::asset('front/images/300x600.jpg')); ?>" class="img-fluid">
                <?php endif; ?>
            </div>
            <?php else: ?>
            <?php echo $lowersidebar->code; ?>

            <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
            <img src="<?php echo e(URL::asset('front/images/300x600.jpg')); ?>" class="img-fluid">
            <?php endif; ?>
            </div>
        </div>

        

    </div>
</div>
<?php /**PATH D:\web-mingo-project\prakashprabhaw\resources\views/front/sidebar.blade.php ENDPATH**/ ?>