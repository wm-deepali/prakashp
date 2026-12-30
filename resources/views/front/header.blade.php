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
  <link rel="stylesheet" href="{{ URL::asset('front/css/bootstrap.min.css') }}">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.12.1/css/all.min.css">
	<link rel="stylesheet" href="{{ URL::asset('front/css/style.css?v=').time() }}">
  <link rel="stylesheet" href="{{ URL::asset('front/css/style1.css?v=').time() }}">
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
                @if (isset($headersetting->datetimeformat))
                                    {{ date($headersetting->datetimeformat) }}
                                    @else
                                    {{ date('D d F, Y h:i A') }}
                                    @endif
                  
                </li>
                <li class="top-header-items e-paper py-2">
                  <a href="{{ route('e-paper') }}" class="text-dark mx-2">ई-पत्रों</a>
                  <a href="{{ route('become-a-reporter') }}" class="text-dark mx-2">Become a Reporter</a>
                </li>
                <li class="top-header-items">
                  <a href="{{ route('login') }}" class="text-white py-2 px-3 d-inline-block" style="background: #E31616;"><span class="sign-in">Sign In </span>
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
                        
                        <a class="navbar-brand d-inline-block"  href="{{ route('/') }}">
                            @if (isset($headersetting->image) && Storage::exists($headersetting->image))
                            <img src="{{ URL::asset('storage/'.$headersetting->image) }}" alt="{{ $headersetting->title ?? '' }}" alt="Prakash Prabhaw Logo" class="img-fluid main-logo logo-img">
                            @else
                            <img src="{{ URL::asset('front/images/logo1.jpg') }}" alt="Prakash Prabhaw Logo" class="img-fluid main-logo logo-img">
                            @endif
                        </a>
               
                        <a href="#"  class="navbar-toggler text-white border-0 text-decoration-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent1" aria-controls="navbarSupportedContent1" aria-expanded="false" aria-label="Toggle navigation"><i class="fas fa-bars text-white fs-1"></i>
                        </a>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent1">
                            <ul class="nevigation-left navbar-nav me-auto mb-2 mb-lg-0">
                                <li class="nav-item">
                                <a href="{{ route('postbycategory','khabar-hatke') }}" class="nav-link midd">खबरें हटके</a>
                                </li>
                                <li class="nav-item">
                                <a href="{{ route('postbycategory','taza-khabar') }}" class="nav-link midd">ताज़ा खबर</a>
                                </li>
                                <li class="nav-item">
                                <a href="{{ route('postbycategory','election-2024') }}" class="nav-link midd">चुनाव 2024</a>
                                </li>
                                <li class="nav-item">
                                <a href="{{ route('postbycategory','videos') }}" class="nav-link midd">वीडियो</a>
                                </li>
                                <li class="nav-item">
                                <a href="{{ route('postbycategory','uttar-pradesh') }}" class="nav-link midd">उत्तर प्रदेश</a>
                                </li>
                                <li class="nav-item">
                                 <a href="{{ route('postbycategory','madhy-pradesh') }}" class="nav-link midd">मध्यप्रदेश
                                </a>
                                </li>
                                
                                <li class="nav-item">
                                <a href="{{ route('postbycategory','uttarakhand') }}" class="nav-link midd">
                                उत्तराखंड
                                </a> 
                                </li>
                                <li class="nav-item">
                                <!--a href="#" class="nav-link midd"><i class="fas fa-bell"></i></a-->
                                    <div class="search-head">
            					        <form action="{{ route('search') }}" method="GET">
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
                        <a class="nav-link active" aria-current="page" href="{{ route('postbycategory','desh') }}">देश</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="{{ route('postbycategory','videsh') }}">विदेश</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="{{ route('postbycategory','rajneeti') }}">राजनीति</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="{{ route('postbycategory','rajya') }}">राज्य</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="{{ route('postbycategory','manoranjan') }}">मनोरंजन</a>
                      </li>
                      
                      <li class="nav-item">
                        <a class="nav-link" href="{{ route('postbycategory','khel') }}">खेल</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="{{ route('postbycategory','crime') }}">क्राइम</a>
                      </li>
           
                      <li class="nav-item">
                        <a class="nav-link" href="{{ route('postbycategory','health') }}">हेल्थ</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="{{ route('postbycategory','sahataya') }}">साहित्य/लेख</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="{{ route('postbycategory','technology') }}">टेक्नोलॉजी</a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" href="{{ route('postbycategory','accident') }}">एक्सीडेंट</a>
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
                @if(latestpost() !=='' && count(latestpost()) >0)
                @php
                $markposts = latestpost();
                @endphp
                @foreach($markposts as $markpost)
                <li class=""><span style="color:red;">●</span> 
                <a href="{{ route('postdetail',[$markpost->categories[0]->category->slug,$markpost->slug]) }}" style="color:#000;">{{$markpost->title}}</a>
                </li>
                @endforeach
                @endif
              </ul>
            </marquee>
          </div>
        </div>
      </div>
    </div>
  </section>	
	</header>
