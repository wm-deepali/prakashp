<!DOCTYPE html>
<html lang="en">
<head>
	
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <!--Whats app SEO-->
    @if (isset($post))
    
    <title>{{ $post->metatitle }}</title>
    <meta name="description" content="{{ $post->metadescription }}">
    <meta name="keywords" content="{{ $post->metakeyword }}">
    <meta name="robots" content="max-snippet:-1, max-image-preview:large, max-video-preview:-1"/>
    <meta property="og:type" content="article" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:site_name" content="prakashprabhaw.com (PPN)" />
    <meta property="og:title" content="{{ $post->title }} - Prakash Prabhaw News (PPN)  "/>
    <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon">
    <link rel="icon" href="/favicon.ico" type="image/x-icon">
    <meta property="og:description" content="{{ Str::words($post->content, $words = 50, $end = '...') }}" />
    @if(isset($post->image) && Storage::exists($post->image))
        <meta property="og:image" content="{{ URL::asset('storage/'.$post->image) }}"/> 
    @else
        <meta property="og:image" content="{{ URL::asset('front/images/ppn-logo.jpg') }}"/> 
    @endif
        <meta property="og:image:width" content="600"/>
        <meta property="og:image:height" content="600"/>
    @elseif (isset($keyword))
        @if(isset($tag))
            <title>{{ $tag->metatitle }}</title>
            <meta name="description" content="{{ $tag->metadescription }}">
            <meta name="keywords" content="{{ $tag->metakeyword }}">
        @else
            <title>{{ $keyword }}</title>
            <meta name="description" content="Prakash Prabhaw">
            <meta name="keywords" content="Prakash Prabhaw">
        @endif
    @elseif (isset($subcategory))
    <title>{{ $subcategory->metatitle }}</title>
    <meta name="description" content="{{ $subcategory->metadescription }}">
    <meta name="keywords" content="{{ $subcategory->metakeyword }}">
    @elseif (isset($category))
    <title>{{ $category->metatitle }}</title>
    <meta name="description" content="{{ $category->metadescription }}">
    <meta name="keywords" content="{{ $category->metakeyword }}">
    @else
    <title>Prakash Prabhaw</title>
    @if(isset($uppertab1category) && isset($uppertab2category) && isset($uppertab3category) && isset($uppertab4category) && isset($otherwidgetcategory) && isset($mustreadcategory) && isset($youmaylikecategory) && isset($sidebartab1category) && isset($sidebartab2category) && isset($sidebartab3category) && isset($center1category) && isset($center2category) && isset($center3category) && isset($lower1category) && isset($lower2category) && isset($lower3category))
    <meta name="description" content="{{ $uppertab1category->metadescription }},{{ $uppertab2category->metadescription }},{{ $uppertab3category->metadescription }},{{ $uppertab4category->metadescription }},{{ $otherwidgetcategory->metadescription }},{{ $mustreadcategory->metadescription }},{{ $youmaylikecategory->metadescription }},{{ $sidebartab1category->metadescription }},{{ $sidebartab2category->metadescription }},{{ $sidebartab3category->metadescription }},{{ $center1category->metadescription }},{{ $center2category->metadescription }},{{ $center3category->metadescription }},{{ $lower1category->metadescription }},{{ $lower2category->metadescription }},{{ $lower3category->metadescription }}">
    <meta name="keywords" content="{{ $uppertab1category->metakeyword }},{{ $uppertab2category->metakeyword }},{{ $uppertab3category->metakeyword }},{{ $uppertab4category->metakeyword }},{{ $otherwidgetcategory->metakeyword }},{{ $mustreadcategory->metakeyword }},{{ $youmaylikecategory->metakeyword }},{{ $sidebartab1category->metakeyword }},{{ $sidebartab2category->metakeyword }},{{ $sidebartab3category->metakeyword }},{{ $center1category->metakeyword }},{{ $center2category->metakeyword }},{{ $center3category->metakeyword }},{{ $lower1category->metakeyword }},{{ $lower2category->metakeyword }},{{ $lower3category->metakeyword }}">
    @else
    <meta name="description" content="Prakash Prabhaw">
    <meta name="keywords" content="Prakash Prabhaw">
    @endif
    @endif
    
	<link rel="stylesheet" href="{{ URL::asset('front/css/library/bootstrap-v4/bootstrap.css') }}">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.12.1/css/all.min.css">
	<link rel="stylesheet" href="{{ URL::asset('front/css/style.css') }}">
	<link rel="stylesheet" href="{{ URL::asset('front/css/responsive.css') }}">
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

<body>
	<header>
        <!-- top header -->
	    <!-- <div class="top-bar py-2">
			<div class="container">
				<div class="row">
                    <div class="col-lg-12">
                        <div class="d-flex justify-content-between">
                            <div class="">
                                <p class="datetime-head">
                                    @if (isset($headersetting->datetimeformat))
                                    {{ date($headersetting->datetimeformat) }}
                                    @else
                                    {{ date('D d F, Y h:i A') }}
                                    @endif
                                </p>
                            </div>
                            <div class=""> -->
                                <!--<div class="social-head">
                                    <ul>
                                        <li><a href="{{ $headersetting->facebook ?? '#' }}"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="{{ $headersetting->twitter ?? '#' }}"><i class="fab fa-twitter"></i></a></li>
                                        <li><a href="{{ $headersetting->youtube ?? '#' }}"><i class="fab fa-youtube"></i></a></li>
                                        <li><a href="{{ $headersetting->instagram ?? '#' }}"><i class="fab fa-instagram"></i></a></li>
                                    </ul>
                                </div>-->
                                <!-- <a href="{{ route('login') }}" class="btn btn-danger"><i class="far fa-user"></i> Login</a> -->
                                
                                <!-- <div class="search-head">
                                    <form action="{{ route('search') }}" method="GET">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Search here" aria-label="search" aria-describedby="basic-addon2" name="keyword">
                                            <div class="input-group-append">
                                                <button class="btn btn-danger" type="submit"><i class="fas fa-search"></i></button>
                                            </div>
                                        </div>
                                    </form>
                                </div> -->
                            <!-- </div>
                        </div>
                    </div>
				</div>
			</div>
		</div> -->
        <!-- main header -->
		<div class="main-header py-1">
			<div class="container">
				<div class="row">
					<div class="col-12">
                        <nav class="navbar navbar-expand-lg navbar-light">
                            <a class="navbar-brand"  href="{{ route('/') }}">
                                @if (isset($headersetting->image) && Storage::exists($headersetting->image))
                                <img src="{{ URL::asset('storage/'.$headersetting->image) }}" alt="{{ $headersetting->title ?? '' }}" alt="Prakash Prabhaw Logo" class="img-fluid main-logo">
                                @else
                                <img src="{{ URL::asset('front/images/logo1.jpg') }}" alt="Prakash Prabhaw Logo" class="img-fluid main-logo">
                                @endif
                            </a>
                            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>

                            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                <ul class="navbar-nav ml-auto">
                                    <li class="nav-item active">
                                        <a class="nav-link" href="{{ route('/') }}"><i class="fas fa-home"></i> होम <span class="sr-only">(current)</span></a>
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
                                    <li class="nav-item">
                                        <a href="{{ route('login') }}" class="nav-link dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="far fa-user-circle" style="font-size: 24px;"></i> </a>
                                        <div class="dropdown-menu" >
                                        <a class="dropdown-item py-0" href="#">
                                            <div id="loginDropdown">
                                                <a class="dropdown-inner-itemone"><i class="fas fa-user-circle profile-icon"></i> मेरा प्रोफाइल</a>
                                                <a class="dropdown-inner-itemtwo btn btn-warning">लॉगिन</a>
                                            </div>
                                        </a>
                                        <div role="separator" class="dropdown-divider"></div>
                                        <a class="dropdown-item py-0" href="#">
                                            <div id="loginDropdown">
                                                <a class="dropdown-inner-itemone">डार्क मोड</a>
                                                <a class="dropdown-inner-itemtwo">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input" id="customSwitch1">
                                                        <label class="custom-control-label" for="customSwitch1"></label>
                                                    </div>
                                                </a>
                                            </div>
                                        </a>
                                        <div role="separator" class="dropdown-divider"></div>
                                        <a class="dropdown-item py-0" href="#">
                                            <div id="loginDropdown">
                                                <a class="dropdown-inner-itemone">FAQ's</a>
                                                <a class="dropdown-inner-itemtwo"><i class="far fa-comment-alt profile-icons"></i></a>
                                            </div>
                                        </a>
                                        <div role="separator" class="dropdown-divider"></div>
                                        <a class="dropdown-item py-0" href="#">
                                            <div id="loginDropdown">
                                                <a class="dropdown-inner-itemone">फीडबैक दें</a>
                                                <a class="dropdown-inner-itemtwo"><i class="far fa-envelope profile-icons"></i></a>
                                            </div>
                                        </a>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </nav>
					</div>
				</div>
			</div>
		</div>

		<!-- <div class="navigation-menu">
			<div class="container">
				<nav class="navbar navbar-expand-lg">
					<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    					<span class="fas fa-bars"></span>
  					</button>
					<div class="collapse navbar-collapse" id="navbarSupportedContent">
						<ul class="navbar-nav mr-auto">
							<li class="nav-item">
								<a class="nav-link" href="{{ route('/') }}">होम</a>
                            </li>
                            @if (isset($headercategorieswithsubcategories) && count($headercategorieswithsubcategories)>0)
                            @foreach ($headercategorieswithsubcategories as $headercategorieswithsubcategory)
                            <li class="nav-item dropdown">
								<a class="nav-link dropdown-toggle" href="{{ route('postbycategory',$headercategorieswithsubcategory->slug) }}" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          							{{ $headercategorieswithsubcategory->name }}
        						</a>
								<ul class="dropdown-menu" aria-labelledby="navbarDropdown">
									@if (isset($headercategorieswithsubcategory->subcategories) && count($headercategorieswithsubcategory->subcategories)>0)
									@foreach ($headercategorieswithsubcategory->subcategories as $subcategory)
                                        <li class="dropdown-item"><a href="{{ route('postbycategory',[$headercategorieswithsubcategory->slug,$subcategory->slug]) }}">{{ $subcategory->name }}</a></li>
                                    @endforeach
                                    @elseif (isset($headercategorieswithsubcategory->posts) && count($headercategorieswithsubcategory->posts)>0)
                                    @foreach ($headercategorieswithsubcategory->posts as $post)
                                        <li class="dropdown-item"><a href="{{ route('postdetail',[$headercategorieswithsubcategory->slug,$post->slug]) }}">{{ $post->title }}</a></li>
                                    @endforeach
                                    @endif
								</ul>
                            </li>
                            @endforeach
                            @endif
                            @if (isset($headercategorieswithoutsubcategories) && count($headercategorieswithoutsubcategories)>0)
                            @foreach ($headercategorieswithoutsubcategories as $category)
							<li class="nav-item">
								<a class="nav-link" href="{{ route('postbycategory',$category->slug) }}">{{ $category->name }}</a>
							</li>
                            @endforeach
                            @endif
						</ul>
					</div>
				</nav>
			</div>
		</div> -->

		<!-- <div class="bottom-menu">
			<div class="container">
				<div class="extra-highlights">
					<ul>
                        @if (isset($tags) && count($tags)>0)
                        @foreach ($tags as $tag)
						<li>
							<form action="{{ route('search') }}" method="GET">
								<input type="hidden" name="tag" value="{{ $tag->slug }}">
								<button type="submit" class="btn btn-link">{{ $tag->name }}</button>
							</form>
						</li>
                        @endforeach
                        @endif
					</ul>
				</div>
			</div>
		</div> -->
		
		<!-- <div class="breaking-news">
		    <div class="container">
		        <div class="row">
                    <div class="col-sm-3 col-md-2">
                        <h3>Breaking News:</h3>
                    </div>
                    <div class="col-sm-9 col-md-10">
                        <marquee behavior="scroll" direction="left" onmouseover="this.stop();" onmouseout="this.start();"> 
                            <ul class="news-mar">
                                @if(isset($breakingnews) && count($breakingnews)>0)
                                @foreach($breakingnews as $breakingnew)
                                <li><a href="{{ route('postdetail',[$breakingnew->categories[0]->category->slug,$breakingnew->slug]) }}">{{ $breakingnew->title }}</a> <i class="far fa-star"></i></li>
                                @endforeach
                                @endif
                            </ul>
                        </marquee>
                    </div>
                </div>
		    </div>
		</div> -->
	</header>
