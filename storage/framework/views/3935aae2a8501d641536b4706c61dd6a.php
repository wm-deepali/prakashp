<!DOCTYPE html>
<html lang="en">
<head>
	
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>"/>
    <!--Whats app SEO-->
    <?php if(isset($post)): ?>
    
    <title><?php echo e($post->metatitle); ?></title>
    <meta name="description" content="<?php echo e($post->metadescription); ?>">
    <meta name="keywords" content="<?php echo e($post->metakeyword); ?>">
    <meta name="robots" content="max-snippet:-1, max-image-preview:large, max-video-preview:-1"/>
    <meta property="og:type" content="article" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:site_name" content="prakashprabhaw.com (PPN)" />
    <meta property="og:title" content="<?php echo e($post->title); ?> - Prakash Prabhaw News (PPN)  "/>
    <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <meta property="og:description" content="<?php echo e(Str::words($post->content, $words = 50, $end = '...')); ?>" />
    <?php if(isset($post->image) && Storage::exists($post->image)): ?>
        <meta property="og:image" content="<?php echo e(URL::asset('storage/'.$post->image)); ?>"/> 
    <?php else: ?>
        <meta property="og:image" content="<?php echo e(URL::asset('front/images/ppn-logo.jpg')); ?>"/> 
    <?php endif; ?>
        <meta property="og:image:width" content="600"/>
        <meta property="og:image:height" content="600"/>
    <?php elseif(isset($keyword)): ?>
        <?php if(isset($tag)): ?>
            <title><?php echo e($tag->metatitle); ?></title>
            <meta name="description" content="<?php echo e($tag->metadescription); ?>">
            <meta name="keywords" content="<?php echo e($tag->metakeyword); ?>">
        <?php else: ?>
            <title><?php echo e($keyword); ?></title>
            <meta name="description" content="Prakash Prabhaw">
            <meta name="keywords" content="Prakash Prabhaw">
        <?php endif; ?>
    <?php elseif(isset($subcategory)): ?>
    <title><?php echo e($subcategory->metatitle); ?></title>
    <meta name="description" content="<?php echo e($subcategory->metadescription); ?>">
    <meta name="keywords" content="<?php echo e($subcategory->metakeyword); ?>">
    <?php elseif(isset($category)): ?>
    <title><?php echo e($category->metatitle); ?></title>
    <meta name="description" content="<?php echo e($category->metadescription); ?>">
    <meta name="keywords" content="<?php echo e($category->metakeyword); ?>">
    <?php else: ?>
    <title>Prakash Prabhaw</title>
    <?php if(isset($uppertab1category) && isset($uppertab2category) && isset($uppertab3category) && isset($uppertab4category) && isset($otherwidgetcategory) && isset($mustreadcategory) && isset($youmaylikecategory) && isset($sidebartab1category) && isset($sidebartab2category) && isset($sidebartab3category) && isset($center1category) && isset($center2category) && isset($center3category) && isset($lower1category) && isset($lower2category) && isset($lower3category)): ?>
    <meta name="description" content="<?php echo e($uppertab1category->metadescription); ?>,<?php echo e($uppertab2category->metadescription); ?>,<?php echo e($uppertab3category->metadescription); ?>,<?php echo e($uppertab4category->metadescription); ?>,<?php echo e($otherwidgetcategory->metadescription); ?>,<?php echo e($mustreadcategory->metadescription); ?>,<?php echo e($youmaylikecategory->metadescription); ?>,<?php echo e($sidebartab1category->metadescription); ?>,<?php echo e($sidebartab2category->metadescription); ?>,<?php echo e($sidebartab3category->metadescription); ?>,<?php echo e($center1category->metadescription); ?>,<?php echo e($center2category->metadescription); ?>,<?php echo e($center3category->metadescription); ?>,<?php echo e($lower1category->metadescription); ?>,<?php echo e($lower2category->metadescription); ?>,<?php echo e($lower3category->metadescription); ?>">
    <meta name="keywords" content="<?php echo e($uppertab1category->metakeyword); ?>,<?php echo e($uppertab2category->metakeyword); ?>,<?php echo e($uppertab3category->metakeyword); ?>,<?php echo e($uppertab4category->metakeyword); ?>,<?php echo e($otherwidgetcategory->metakeyword); ?>,<?php echo e($mustreadcategory->metakeyword); ?>,<?php echo e($youmaylikecategory->metakeyword); ?>,<?php echo e($sidebartab1category->metakeyword); ?>,<?php echo e($sidebartab2category->metakeyword); ?>,<?php echo e($sidebartab3category->metakeyword); ?>,<?php echo e($center1category->metakeyword); ?>,<?php echo e($center2category->metakeyword); ?>,<?php echo e($center3category->metakeyword); ?>,<?php echo e($lower1category->metakeyword); ?>,<?php echo e($lower2category->metakeyword); ?>,<?php echo e($lower3category->metakeyword); ?>">
    <?php else: ?>
    <meta name="description" content="Prakash Prabhaw">
    <meta name="keywords" content="Prakash Prabhaw">
    <?php endif; ?>
    <?php endif; ?>
    
	<link rel="stylesheet" href="<?php echo e(URL::asset('front/css/library/bootstrap-v4/bootstrap.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(URL::asset('front/css/bootstrap.min.css')); ?>">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.12.1/css/all.min.css">
	<link rel="stylesheet" href="<?php echo e(URL::asset('front/css/style.css?v=').time()); ?>">
  <link rel="stylesheet" href="<?php echo e(URL::asset('front/css/style1.css?v=').time()); ?>">
	<link rel="stylesheet" href="<?php echo e(URL::asset('front/css/responsive.css')); ?>">
	<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css">
	<script data-ad-client="ca-pub-8691037606832105" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
	<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-173556815-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-173556815-1');
</script>

</head>
<style>
    .search-head {
    width: 85% !important;
    float: left !important;
}
</style>
<body>
<header class="header ">
    <!-- Top Header sticky-top  -->
    <div class="top-header">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
            <div class="top-header-wrapper">
              <ul class="top-header-list list-unstyled d-flex justify-content-between mb-0">
                <li class="top-header-items py-2">
                <?php if(isset($headersetting->datetimeformat)): ?>
                                    <?php echo e(date($headersetting->datetimeformat)); ?>

                                    <?php else: ?>
                                    <?php echo e(date('D d F, Y h:i A')); ?>

                                    <?php endif; ?>
                  
                </li>
                <li class="top-header-items e-paper py-2">
                  <a href="<?php echo e(route('e-paper')); ?>" class="text-dark mx-2">ई-पत्रों</a>
                  <a href="<?php echo e(route('become-a-reporter')); ?>" class="text-dark mx-2">Become a Reporter</a>
                </li>
                <li class="top-header-items">
                  <a href="<?php echo e(route('login')); ?>" class="text-white py-2 px-3 d-inline-block" style="background: #E31616;"><span class="sign-in">Sign In </span>
                    <i class="fas fa-user mx-2"></i>
                  </a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Middle Header -->
    <div class="middle-header py-2">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
            <div class="middle-header-wrapper">
                <nav class="navbar navbar-expand-lg">
                    <div class="container-fluid-fluid px-0  middle-header-list d-flex">
                        
                        <a class="navbar-brand d-inline-block"  href="<?php echo e(route('/')); ?>">
                            <?php if(isset($headersetting->image) && Storage::exists($headersetting->image)): ?>
                            <img src="<?php echo e(URL::asset('storage/'.$headersetting->image)); ?>" alt="<?php echo e($headersetting->title ?? ''); ?>" alt="Prakash Prabhaw Logo" class="img-fluid main-logo logo-img">
                            <?php else: ?>
                            <img src="<?php echo e(URL::asset('front/images/logo1.jpg')); ?>" alt="Prakash Prabhaw Logo" class="img-fluid main-logo logo-img">
                            <?php endif; ?>
                        </a>
               
                        <a href="#"  class="navbar-toggler text-white border-0 text-decoration-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent1" aria-controls="navbarSupportedContent1" aria-expanded="false" aria-label="Toggle navigation"><i class="fas fa-bars text-white fs-1"></i>
                        </a>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent1">
                            <ul class="nevigation-left navbar-nav me-auto mb-2 mb-lg-0">
                                <li class="nav-item">
                                <a href="<?php echo e(route('postbycategory','khabar-hatke')); ?>" class="nav-link midd">खबरें हटके</a>
                                </li>
                                <li class="nav-item">
                                <a href="<?php echo e(route('postbycategory','taza-khabar')); ?>" class="nav-link midd">ताज़ा खबर</a>
                                </li>
                                <li class="nav-item">
                                <a href="<?php echo e(route('postbycategory','election-2024')); ?>" class="nav-link midd">चुनाव 2024</a>
                                </li>
                                <li class="nav-item">
                                <a href="<?php echo e(route('postbycategory','videos')); ?>" class="nav-link midd">वीडियो</a>
                                </li>
                                <li class="nav-item">
                                <a href="<?php echo e(route('postbycategory','uttar-pradesh')); ?>" class="nav-link midd">उत्तर प्रदेश</a>
                                </li>
                                <li class="nav-item">
                                 <a href="<?php echo e(route('postbycategory','madhy-pradesh')); ?>" class="nav-link midd">मध्यप्रदेश
                                </a>
                                </li>
                                
                                <li class="nav-item">
                                <a href="<?php echo e(route('postbycategory','uttarakhand')); ?>" class="nav-link midd">
                                उत्तराखंड
                                </a> 
                                </li>
                                <li class="nav-item">
                                <!--a href="#" class="nav-link midd"><i class="fas fa-bell"></i></a-->
                                    <div class="search-head">
            					        <form action="<?php echo e(route('search')); ?>" method="GET">
            								<div class="input-group">
            									<input type="text" class="form-control" placeholder="Search here" aria-label="search" aria-describedby="basic-addon2" name="keyword">
            									<div class="input-group-append">
            										<button class="btn btn-danger" type="submit"><i class="fas fa-search"></i></button>
            									</div>
            								</div>
            							</form>
            					    </div>
                                </li>
               
                                <!--li class="nav-item">
                                <a href="#" class="nav-link midd"><i class="fas fa-search"></i> </a>
                                </li-->
                                
                            </ul>
                        </div>
                
                    </div>
                
                
               
                
                
               
                
                <!--div class="dropdown icons">
                  <a class="dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-bars text-white"></i>
                  </a>
                  <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">डार्क मोड</a>
                  </li>
                    <li><a class="dropdown-item" href="#">FAQ's</a></li>
                    <li><a class="dropdown-item" href="#">फीडबैक दें</a></li>
                  </ul>
                </div-->
              </nav>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Main Header -->
    <div class="main-header" style="border-bottom: none;">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
            <div class="main-header-wrapper">
              <nav class="navbar navbar-expand-lg">
                <div class="container-fluid-fluid px-0">
                  <!-- <a class="navbar-brand" href="#">Navbar</a> -->
                  <a href="#"  class="navbar-toggler text-white border-0 text-decoration-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><i class="fas fa-bars text-white fs-1"></i>
                  </a>
                  <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="nevigation-left navbar-nav me-auto mb-2 mb-lg-0">
                      <li class="nav-item">
                        <a class="nav-link fw-bold" href="#"><i class="fas fa-desktop"></i> Live PPN</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="<?php echo e(route('postbycategory','desh')); ?>">देश</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('postbycategory','videsh')); ?>">विदेश</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('postbycategory','rajneeti')); ?>">राजनीति</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('postbycategory','rajya')); ?>">राज्य</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('postbycategory','manoranjan')); ?>">मनोरंजन</a>
                      </li>
                      
                      <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('postbycategory','khel')); ?>">खेल</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('postbycategory','crime')); ?>">क्राइम</a>
                      </li>
           
                      <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('postbycategory','health')); ?>">हेल्थ</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('postbycategory','sahataya')); ?>">साहित्य/लेख</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('postbycategory','technology')); ?>">टेक्नोलॉजी</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('postbycategory','accident')); ?>">एक्सीडेंट</a>
                      </li>
                      
                    </ul>
                  </div>
                </div>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="main-header py-1" style="border-bottom: none;">
			<div class="container">
				<div class="row">
					<div class="col-12">
             </div>
      </div>
    </div>
    </div>
 
        
        <!-- main header -->
		<!--div class="main-header py-1">
			<div class="container">
				<div class="row">
					<div class="col-12">
                        <nav class="navbar navbar-expand-lg navbar-light">
                            <a class="navbar-brand"  href="<?php echo e(route('/')); ?>">
                                <?php if(isset($headersetting->image) && Storage::exists($headersetting->image)): ?>
                                <img src="<?php echo e(URL::asset('storage/'.$headersetting->image)); ?>" alt="<?php echo e($headersetting->title ?? ''); ?>" alt="Prakash Prabhaw Logo" class="img-fluid main-logo">
                                <?php else: ?>
                                <img src="<?php echo e(URL::asset('front/images/logo1.jpg')); ?>" alt="Prakash Prabhaw Logo" class="img-fluid main-logo">
                                <?php endif; ?>
                            </a>
                            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>

                            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                <ul class="navbar-nav ml-auto">
                                    <li class="nav-item active">
                                        <a class="nav-link" href="<?php echo e(route('/')); ?>"><i class="fas fa-home"></i> होम <span class="sr-only">(current)</span></a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="#"><i class="fas fa-play-circle"></i> वीडियो</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link"><i class="fas fa-search"></i> सर्च</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link"><i class="fas fa-mobile-alt"></i> वेब स्टोरीज</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link"><i class="far fa-newspaper"></i> ई-पेपर</a>
                                    </li>
                                    
                                    
                                </ul>
                            </div>
                        </nav>
					</div>
				</div>
			</div>
		</div-->

	  <section class="breaking-news py-2 my-2">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12">
          <div class="breaking-news-wrapper d-flex">
            <span class="primary-heading mx-3">महत्वपूर्ण खबर:</span>
            <marquee>
              <ul class="d-inline mb-0">
                <?php if(latestpost() !=='' && count(latestpost()) >0): ?>
                <?php
                $markposts = latestpost();
                ?>
                <?php $__currentLoopData = $markposts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $markpost): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class=""><span style="color:red;">●</span> 
                <a href="<?php echo e(route('postdetail',[$markpost->categories[0]->category->slug,$markpost->slug])); ?>" style="color:#000;"><?php echo e($markpost->title); ?></a>
                </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
              </ul>
            </marquee>
          </div>
        </div>
      </div>
    </div>
  </section>	
	</header>
<?php /**PATH D:\web-mingo-project\prakashprabhaw\resources\views/front/header.blade.php ENDPATH**/ ?>