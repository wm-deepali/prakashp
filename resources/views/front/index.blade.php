@include('front.header')
<!--<style>
    .close-popup{
        position:absolute;
        top:10px;
        right:10px;
    }
</style>
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">
    <!-- Modal content-->
   <!-- <div class="modal-content  position-relative">
        <button type="button" class="close close-popup" data-dismiss="modal">&times;</button>
      <img src="{{ URL::asset('front/images/august-popup.jpg') }}" alt="Independence Day" class="img-fluid">
    </div>

  </div>
</div> -->

<style>
    div.content_bdy > * { 
    font-size: 13px !important; 
  } 
   .nav-link {
        padding: 1rem 1rem;
        color: #000;
        font-weight: 600;
   } 
</style>
 <!-- Banner -->
 <section class="banner">
    <div class="container-fluid">
      <div class="row">
      <div class="col-xl-8 col-lg-6 col-md-6 col-sm-12 mb-3">
          <div class="banner-wrapper">
            <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="false">
              <div class="carousel-indicators d-none">
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
              </div>
              <div class="carousel-inner">
                <div class="carousel-item active">
                @if (isset($catalogueposts[2]))
                  <a href="{{ route('postdetail',[$catalogueposts[2]->categories[0]->category->slug,$catalogueposts[2]->slug]) }}" class="nav-link">
                    @if (isset($catalogueposts[2]->image) && Storage::exists($catalogueposts[2]->image))
                    <img src="{{ URL::asset('storage/'.$catalogueposts[2]->image) }}" alt="{{ $catalogueposts[2]->title }}" class="d-block w-100 banner-img" width="100%" />
                    @else
                    <img src="{{ URL::asset('front/images/icons/ppn-logo.jpg') }}" alt="{{ $catalogueposts[2]->title }}" class="id-block w-100 banner-img" width="100%" />
                    @endif
                  </a>
                  <div class="carousel-caption d-block">
                    <h2 class="text-white">{{ $catalogueposts[2]->title }}</h2>
                    <p>{{ date('D d F, Y', strtotime($catalogueposts[2]->created_at)) }}</p>
                  </div>
                @endif
                </div>
                <div class="carousel-item">
                @if (isset($catalogueposts[2]))
                  <a href="{{ route('postdetail',[$catalogueposts[2]->categories[0]->category->slug,$catalogueposts[2]->slug]) }}" class="nav-link">
                    @if (isset($catalogueposts[2]->image) && Storage::exists($catalogueposts[2]->image))
                    <img src="{{ URL::asset('storage/'.$catalogueposts[2]->image) }}" alt="{{ $catalogueposts[2]->title }}" class="d-block w-100 banner-img" width="100%" />
                    @else
                    <img src="{{ URL::asset('front/images/icons/ppn-logo.jpg') }}" alt="{{ $catalogueposts[2]->title }}" class="id-block w-100 banner-img" width="100%" />
                    @endif
                  </a>
                  <div class="carousel-caption d-block">
                    <h2 class="text-white">{{ $catalogueposts[2]->title }}</h2>
                    <p>{{ date('D d F, Y', strtotime($catalogueposts[2]->created_at)) }}</p>
                  </div>
                @endif
                </div>
                
                <div class="carousel-item active">
                @if (isset($catalogueposts[2]))
                  <a href="{{ route('postdetail',[$catalogueposts[2]->categories[0]->category->slug,$catalogueposts[2]->slug]) }}" class="nav-link">
                    @if (isset($catalogueposts[2]->image) && Storage::exists($catalogueposts[2]->image))
                    <img src="{{ URL::asset('storage/'.$catalogueposts[2]->image) }}" alt="{{ $catalogueposts[2]->title }}" class="d-block w-100 banner-img" width="100%" />
                    @else
                    <img src="{{ URL::asset('front/images/icons/ppn-logo.jpg') }}" alt="{{ $catalogueposts[2]->title }}" class="id-block w-100 banner-img" width="100%" />
                    @endif
                  </a>
                  <div class="carousel-caption d-block">
                    <h2 class="text-white">{{ $catalogueposts[2]->title }}</h2>
                    <p>{{ date('D d F, Y', strtotime($catalogueposts[2]->created_at)) }}</p>
                  </div>
                @endif
                </div><div class="carousel-item active">
                @if (isset($catalogueposts[2]))
                  <a href="{{ route('postdetail',[$catalogueposts[2]->categories[0]->category->slug,$catalogueposts[2]->slug]) }}" class="nav-link">
                    @if (isset($catalogueposts[2]->image) && Storage::exists($catalogueposts[2]->image))
                    <img src="{{ URL::asset('storage/'.$catalogueposts[2]->image) }}" alt="{{ $catalogueposts[2]->title }}" class="d-block w-100 banner-img" width="100%" />
                    @else
                    <img src="{{ URL::asset('front/images/icons/ppn-logo.jpg') }}" alt="{{ $catalogueposts[2]->title }}" class="id-block w-100 banner-img" width="100%" />
                    @endif
                  </a>
                  <div class="carousel-caption d-block">
                    <h2 class="text-white">{{ $catalogueposts[2]->title }}</h2>
                    <p>{{ date('D d F, Y', strtotime($catalogueposts[2]->created_at)) }}</p>
                  </div>
                @endif
                </div>
              </div>
              <button class="carousel-control-prev d-none" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
              </button>
              <button class="carousel-control-next d-none" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
              </button>
            </div>
          </div>
        </div>
        
        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 mb-3">
          <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
              <div class="banner-right">
                <div class="card mb-2 border-0">
                  <div class="box g-0 d-flex">
                    <div class="box-inner">
                      @if (isset($catalogueposts[0]))
                      <a href="{{ route('postdetail',[$catalogueposts[0]->categories[0]->category->slug,$catalogueposts[0]->slug]) }}" class="nav-link">
                        @if (isset($catalogueposts[0]->image) && Storage::exists($catalogueposts[0]->image))
                        <img src="{{ URL::asset('storage/'.$catalogueposts[0]->image) }}" alt="{{ $catalogueposts[0]->title }}" class="box-img img-fluid rounded-0"/>
                        @else
                        <img src="{{ URL::asset('front/images/icons/ppn-logo.jpg') }}" alt="{{ $catalogueposts[0]->title }}" class="box-img img-fluid rounded-0"/>
                        @endif
                      </a>
                      @endif
                    </div>
                    <div class="box-inner-two">
                      <div class="card-body py-0 content_bdy">
                        <h5 class="card-title">{{(isset($catalogueposts[0])) ? $catalogueposts[0]->title : ''}}</h5>
                        @php
                        $content = isset($catalogueposts[0]) ? strip_tags($catalogueposts[0]->content, '<p><br>') : '';
                        $content =  (strlen($content) > 100) ? substr($content,0,100).'...' : $content;
                        @endphp
                        <p class="card-text box-head-two">{!! mb_convert_encoding($content, 'UTF-8', 'UTF-8') !!}</p>
                        <a href="{{ route('postdetail',[$catalogueposts[0]->categories[0]->category->slug,$catalogueposts[0]->slug]) }}">पूरा पढ़ें...</a>
                        
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12">
              <div class="banner-right">
                <div class="card mb-2 border-0">
                  <div class="box g-0 d-flex">
                    <div class="box-inner">
                      @if (isset($catalogueposts[1]))
                      <a href="{{ route('postdetail',[$catalogueposts[1]->categories[0]->category->slug,$catalogueposts[1]->slug]) }}" class="nav-link">
                        @if (isset($catalogueposts[1]->image) && Storage::exists($catalogueposts[1]->image))
                        <img src="{{ URL::asset('storage/'.$catalogueposts[1]->image) }}" alt="{{ $catalogueposts[1]->title }}" class="box-img img-fluid rounded-0" />
                        @else
                        <img src="{{ URL::asset('front/images/icons/ppn-logo.jpg') }}" alt="{{ $catalogueposts[1]->title }}" class="box-img img-fluid rounded-0"/>
                        @endif
                      </a>
                      @endif
                    </div>
                    <div class="box-inner-two">
                      <div class="card-body py-0 content_bdy">
                        <h5 class="card-title">{{(isset($catalogueposts[1])) ? $catalogueposts[1]->title : ''}}</h5>
                        @php
                        $content = isset($catalogueposts[1]) ? strip_tags($catalogueposts[1]->content, '<p><br>') : '';
                        $content =  (strlen($content) > 100) ? substr($content,0,100).'...' : $content;
                        @endphp
                        <p class="card-text box-head-two">{!! $content !!}</p>
                        <a href="{{ route('postdetail',[$catalogueposts[1]->categories[0]->category->slug,$catalogueposts[1]->slug]) }}">पूरा पढ़ें...</a>
                        
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="col-lg-12 col-md-12 col-sm-12">
              <div class="banner-right">
                <div class="card mb-2 border-0">
                  <div class="box g-0 d-flex">
                    <div class="box-inner">
                      @if (isset($catalogueposts[3]))
                      <a href="{{ route('postdetail',[$catalogueposts[3]->categories[0]->category->slug,$catalogueposts[3]->slug]) }}" class="nav-link">
                        @if (isset($catalogueposts[3]->image) && Storage::exists($catalogueposts[3]->image))
                        <img src="{{ URL::asset('storage/'.$catalogueposts[3]->image) }}" alt="{{ $catalogueposts[3]->title }}" class="box-img img-fluid rounded-0" />
                        @else
                        <img src="{{ URL::asset('front/images/icons/ppn-logo.jpg') }}" alt="{{ $catalogueposts[3]->title }}" class="box-img img-fluid rounded-0"/>
                        @endif
                      </a>
                      @endif
                    </div>
                    <div class="box-inner-two">
                      <div class="card-body py-0 content_bdy">
                        <h5 class="card-title">{{(isset($catalogueposts[3])) ? $catalogueposts[3]->title : ''}}</h5>
                        @php
                        $content = isset($catalogueposts[3]) ? strip_tags($catalogueposts[3]->content, '<p><br>') : '';
                        $content =  (strlen($content) > 100) ? substr($content,0,100).'...' : $content;
                        @endphp
                        <p class="card-text box-head-two">{!! mb_convert_encoding($content, 'UTF-8', 'UTF-8') !!}</p>
                        <a href="{{ route('postdetail',[$catalogueposts[3]->categories[0]->category->slug,$catalogueposts[3]->slug]) }}">पूरा पढ़ें...</a>
                        
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

  
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Tranding News -->
  <section class="trendin-news">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12">
         <div class="d-flex justify-content-between">
          <h3 class="fw-bold">ट्रेंडिंग न्यूज़</h3>
         </div>
        </div>
      </div>
      <div class="row">
      @if (isset($trendingposts) && count($trendingposts)>0)
      @foreach ($trendingposts->chunk(3) as $trending)
      @foreach ($trending as $post)
        <div class="col-lg-4 col-md-4 col-sm-4 mb-3">
          <div class="card border-0">
            <a href="{{ route('postdetail',[$post->categories[0]->category->slug,$post->slug]) }}" class="nav-link">
              @if (isset($post->image) && Storage::exists($post->image))
              <img src="{{ URL::asset('storage/'.$post->image) }}" alt="{{ $post->title }}" class="card-img-top rounded-0" width="100%" style="height: 246px;"/>
              @else
              <img src="{{ URL::asset('front/images/icons/ppn-logo.jpg') }}" alt="{{ $post->title }}" class="card-img-top rounded-0" width="100%" />
              @endif
            </a>
            
            <div class="card-body px-0 content_bdy">
            <a href="{{ route('postdetail',[$post->categories[0]->category->slug,$post->slug]) }}" class="nav-link">
             <h3 class="card-title fw-bold">{{$post->title}}</h3>
            </a>
              @php
               $content = strip_tags($post->content, '<br>');
               $content = strlen($content) > 425 ? substr($content,0,425).'...' : $content;
              @endphp
              <p class="card-text" style="padding: 0 1rem;">{!! mb_convert_encoding($content, 'UTF-8', 'UTF-8') !!}</p>
              <div class="d-flex justify-content-start" style="padding: 0 1rem;">
              <a href="{{ route('postdetail',[$post->categories[0]->category->slug,$post->slug]) }}">पूरा पढ़ें...</a>
              </div>
            </div>
          </div>
        </div>
        @break
      @endforeach
      @endforeach
      @endif
        
        
      </div>
    </div>
  </section>
  <!-- Media -->
  @if (isset($center2posts) && count($center2posts)>0)

  <section class="Media-news">
    <div class="container-fluid">
      <div class="row">
        <div class="col-xl-8 col-lg-6 col-md-6 col-sm-12 mb-3">
          <h3 class="fw-bold">मीडिया और मनोरंजन</h3>
          <div class="row">
          @foreach ($center2posts as $center2post)
            <div class="col-lg-6">
              <div class="banner-right">
                <div class="card mb-2 border-0">
                  <div class="box g-0 d-flex">
                    <div class="box-inner">
                      <a href="{{ route('postdetail',[$center2category->slug,$center2post->slug]) }}">
                        <div class="postbycat-img">
                            @if (isset($center2post->image) && Storage::exists($center2post->image))
                            <img src="{{ URL::asset('storage/'.$center2post->image) }}" alt="{{ $center2post->title }}" class="box-img img-fluid rounded-0" style="height:58px !important;width: 100%;">
                            @else
                            <img src="{{ URL::asset('front/images/icons/ppn-logo.jpg') }}" alt="{{ $center2post->title }}" class="box-img img-fluid rounded-0" style="height:58px !important;width: 100%;">
                            @endif
                            
                        </div>
                        <h3></h3>
                      </a>
                    </div>
                    <div class="box-inner-two">
                      <div class="card-body py-0">
                        <h5 class="card-title">{{ $center2post->title }}</h5>
                        <a href="{{ route('postdetail',[$center2category->slug,$center2post->slug]) }}">पूरा पढ़ें...</a>
                        
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 mb-3">
          <div class="social-wrapper">
            <div class="card border-0 mb-3">
              <h3 class="fw-bold mb-0">सोशल मीडिया पर फॉलो करें</h3>
              <hr class="mt-2 mb-3" style="border-top: 1px solid #000;">
              <div class="social-media">
                <a target="_blank" href="{{ $footersetting->twitter ?? '#' }}" class="social-icon text-decoration-none" style="background: #55ACEF;"><i class="fab fa-twitter"></i>Twitter</a>
                <a target="_blank" href="{{ $footersetting->facebook ?? '#' }}" class="social-icon text-decoration-none" style="background: #0088CC;"><i class="fab fa-facebook-f"></i>Facebook</a>
                <a target="_blank" href="https://api.whatsapp.com/send?text={{ url('/')}}" class="social-icon text-decoration-none" style="background: #23C761;"><i class="fab fa-whatsapp"></i>Whatsapp</a>
                <a target="_blank" href="https://www.instagram.com/prakashprabhaw/" class="social-icon text-decoration-none" style="background: #C110084;"><i class="fab fa-instagram"></i>Instagram</a>
                <a target="_blank" href="https://m.dailyhunt.in/profile/ppnnews" class="social-icon text-decoration-none" style="background: #000;"> <img src="{{ URL::asset('front/dailyhunt.png') }}" alt="Dailyhunt" style="width: 28px;padding: 6px;border: 1px solid #fff;border-radius: 50%;">&nbsp;&nbsp;Dailyhunt</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  @endif
  <!-- New Collection -->
  <section class="new-collection Media-news page-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-9 col-md-8 col-lg-9">
          <div class="google-ad text-center">
            <div id="Ad1" class="carousel slide" data-ride="carousel"  data-interval="{{ $adsetting->homepageupperbanner728x90time*1000 }}">
                <ol class="carousel-indicators">
                    @if (isset($upperbanner728x90) && count($upperbanner728x90)>0)
                    @foreach ($upperbanner728x90 as $upperbanner)
                    @if($upperbanner->type=='custom')
                    <li data-target="#Ad1" data-slide-to="{{ $loop->index }}" @if ($loop->index=='0')
                        class="active"
                    @endif></li>
                    @endif
                    @endforeach
                    @endif
                </ol>
                <div class="carousel-inner">
                  @if (isset($upperbanner728x90) && count($upperbanner728x90)>0)
                    @foreach ($upperbanner728x90 as $upperbanner)
                      @if($upperbanner->type=='custom')
                        @if ($loop->index=='0')
                            <div class="carousel-item active">
                        @else
                            <div class="carousel-item">
                        @endif
                        @if (isset($upperbanner->image) && Storage::exists($upperbanner->image))
                            <a href="{{ $upperbanner->link }}"><img src="{{ URL::asset('storage/'.$upperbanner->image) }}" class="img-fluid"></a>
                        @else
                            <img src="{{ URL::asset('front/images/728x90.jpg') }}" class="img-fluid">
                        @endif
                          </div>
                        @else
                          {!! $upperbanner->code !!}
                      @endif
                    @endforeach
                @else
                    <img src="{{ URL::asset('front/images/728x90.jpg') }}" class="img-fluid">
                @endif
              </div>
            </div>
          </div>

          <div class="google-ad text-center">
            <div id="Ad2" class="carousel slide" data-ride="carousel"  data-interval="{{ $adsetting->homepagemiddlebanner728x90time*1000 }}">
              <ol class="carousel-indicators">
                  @if (isset($middlebanner728x90) && count($middlebanner728x90)>0)
                      @foreach ($middlebanner728x90 as $middlebanner)
                          @if($middlebanner->type=='custom')
                              <li data-target="#Ad2" data-slide-to="{{ $loop->index }}" @if ($loop->index=='0')
                              class="active"
                              @endif></li>      
                          @endif
                      @endforeach
                  @endif
              </ol>
              <div class="carousel-inner">
                  @if (isset($middlebanner728x90) && count($middlebanner728x90)>0)
                      @foreach ($middlebanner728x90 as $middlebanner)
                          @if($middlebanner->type=='custom')
                              @if ($loop->index=='0')
                                  <div class="carousel-item active">
                              @else
                                  <div class="carousel-item">
                              @endif
                              @if (isset($middlebanner->image) && Storage::exists($middlebanner->image))
                                  <a href="{{ $middlebanner->link }}"><img src="{{ URL::asset('storage/'.$middlebanner->image) }}" class="img-fluid"></a>
                              @else
                                  <img src="{{ URL::asset('front/images/728x90.jpg') }}" class="img-fluid">
                              @endif
                              </div>
                          @else
                          {!! $middlebanner->code !!}
                          @endif
                      @endforeach
                  @else
                      <img src="{{ URL::asset('front/images/728x90.jpg') }}" class="img-fluid">
                  @endif
              </div>
            </div> 
          </div>
          <div class="slider-section">
            <div id="slider" class="carousel slide" data-ride="carousel">
              <!-- Indicators -->
              <ul class="carousel-indicators">
                @if (isset($sliderposts) && count($sliderposts)>0)
                @foreach ($sliderposts as $sliderpost)
                  <li data-target="#slider" data-slide-to="{{ $loop->index }}" @if ($loop->index=='0')
                      class="active"
                  @endif></li>
                @endforeach
                @endif
              </ul>
              <!-- The slideshow -->
              <div class="carousel-inner">
                @if (isset($sliderposts) && count($sliderposts)>0)
                @foreach ($sliderposts as $sliderpost)
                @if ($loop->index=='0')
                <div class="carousel-item active">
                @else
                <div class="carousel-item">
                @endif
                  @if (isset($sliderpost->image) && Storage::exists($sliderpost->image))
                  <img src="{{ URL::asset('storage/'.$sliderpost->image) }}" alt="{{ $sliderpost->title }}" class="img-fluid">
                  @else
                  <img src="{{ URL::asset('front/images/icons/ppn-logo.jpg') }}" alt="{{ $sliderpost->title }}" class="img-fluid">
                  @endif
                  <div class="carousel-caption">
                    <h3>
                        @if(isset($sliderpost->categories) && count($sliderpost->categories)>0)
                        <a href="{{ route('postdetail',[$sliderpost->categories->first()->category->slug,$sliderpost->slug]) }}">
                            {{ $sliderpost->title }}
                        </a>
                        @else
                            {{ $sliderpost->title }}
                        @endif
                    </h3>
                  </div>
                </div>
                @endforeach
                @endif
              </div>
              <!-- Left and right controls -->
              <a class="carousel-control-prev" href="#slider" data-slide="prev"> <span class="carousel-control-prev-icon"></span> </a> <a class="carousel-control-next" href="#slider" data-slide="next"> <span class="carousel-control-next-icon"></span> </a> </div>
            </div>
          
          <div class="google-ad text-center">
            
                <div id="Ad3" class="carousel slide" data-ride="carousel"  data-interval="{{ $adsetting->homepagelowerbanner728x90time*1000 }}">
                <ol class="carousel-indicators">
                    @if (isset($lowerbanner728x90) && count($lowerbanner728x90)>0)
                    @foreach ($lowerbanner728x90 as $lowerbanner)
                    @if($lowerbanner->type=='custom')
                    <li data-target="#Ad3" data-slide-to="{{ $loop->index }}" @if ($loop->index=='0')
                        class="active"
                    @endif></li>      
                    @endif
                    @endforeach
                    @endif
                </ol>
                <div class="carousel-inner">
                    @if (isset($lowerbanner728x90) && count($lowerbanner728x90)>0)
                        @foreach ($lowerbanner728x90 as $lowerbanner)
                            @if($lowerbanner->type=='custom')
                                @if ($loop->index=='0')
                                    <div class="carousel-item active">
                                @else
                                    <div class="carousel-item">
                                @endif
                                @if (isset($lowerbanner->image) && Storage::exists($lowerbanner->image))
                                    <a href="{{ $lowerbanner->link }}"><img src="{{ URL::asset('storage/'.$lowerbanner->image) }}" class="img-fluid"></a>
                                @else
                                    <img src="{{ URL::asset('front/images/728x90.jpg') }}" class="img-fluid">
                                @endif
                                </div>
                            @else
                                {!! $lowerbanner->code !!}
                            @endif
                        @endforeach
                    @else
                        <img src="{{ URL::asset('front/images/728x90.jpg') }}" class="img-fluid">
                    @endif
                </div>
              </div>
            </div>
            <div class="video-article">
              <div class="section-title">
                  <h3 class="block_title"><span>Videos</span></h3>
              </div>
              <ul class="nav nav-tabs" id="myTab" role="tablist">
                  @if (isset($videocategories) && count($videocategories)>0)
                  @foreach ($videocategories as $videocategory)
                  <li class="nav-item">
                      <a @if ($loop->index=='0')
                          class="nav-link active"
                          @else
                          class="nav-link"
                      @endif id="{{ $videocategory->slug }}-tab" data-toggle="tab" href="#{{ $videocategory->slug }}" role="tab" aria-controls="{{ $videocategory->slug }}" aria-selected="false">{{ $videocategory->name }}</a>
                      </li>
                  @endforeach
                  @endif
              </ul>
              <div class="tab-content" id="myTabContent">
                @if (isset($videocategories) && count($videocategories)>0)
                @foreach ($videocategories as $videocategory)
                <div
                @if ($loop->index=='0')
                class="tab-pane fade show active"
                @else
                class="tab-pane fade"
                @endif
                id="{{ $videocategory->slug }}" role="tabpanel" aria-labelledby="{{ $videocategory->slug }}-tab">
                <div class="row">
                  @if (isset($videocategory->videoposts) && count($videocategory->videoposts)>0)
                  @foreach ($videocategory->videoposts as $video)
                  <div class="col-sm-4">
                    <div class="video-tabs-m">
                        <a href="{{ route('postdetail',[$videocategory->slug,$video->slug]) }}" title="{{ $video->title }}">
                            @if (isset($video->image) && Storage::exists($video->image))
                            <img src="{{ URL::asset('storage/'.$video->image) }}" alt="{{ $video->title }}" class="img-fluid">
                            @else
                            <img src="{{ URL::asset('front/images/icons/ppn-logo.jpg') }}" alt="{{ $video->title }}" class="img-fluid">
                            @endif
                            <h5>{{ $video->title }}</h5>
                        </a>
                    </div>
                  </div>
                  @endforeach
                  @endif
                </div>
              </div>
              @endforeach
              @endif
            </div>
            <div class="more-videos">
              <a href="javascript:void(0)">More Videos 
               <i class="fas fa-chevron-right"></i>
              </a> 
            </div></div>
            <div class="health-article">
              <div class="section-title">
                  <h3 class="block_title"><span>{{ $otherwidgetcategory->name }}</span></h3>
              </div>
              <div class="row">
                @if (isset($otherwidgetposts) && count($otherwidgetposts)>0)
                @foreach ($otherwidgetposts as $otherwidgetpost)
                <div class="col-sm-3">
                  <div class="mr-main">
                      <a href="{{ route('postdetail',[$otherwidgetcategory->slug,$otherwidgetpost->slug]) }}">
                          @if (isset($otherwidgetpost->image) && Storage::exists($otherwidgetpost->image))
                          <img src="{{ URL::asset('storage/'.$otherwidgetpost->image) }}" alt="{{ $otherwidgetpost->title }}" class="img-fluid">
                          @else
                          <img src="{{ URL::asset('front/images/icons/ppn-logo.jpg') }}" alt="{{ $otherwidgetpost->title }}" class="img-fluid">
                          @endif
                          <h3>{{ $otherwidgetpost->title }}</h3>
                      </a>
                  </div>
                </div>
                @endforeach
                @endif
              </div>
            </div>
            <div class="google-ad text-center">
            
            <div id="Ad8" class="carousel slide" data-ride="carousel"  data-interval="{{ $adsetting->homepagelowestbanner728x90time*1000 }}">
              <ol class="carousel-indicators">
                  @if (isset($lowestbanner728x90) && count($lowestbanner728x90)>0)
                  @foreach ($lowestbanner728x90 as $lowestbanner)
                  @if($lowestbanner->type=='custom')
                  <li data-target="#Ad8" data-slide-to="{{ $loop->index }}" @if ($loop->index=='0')
                      class="active"
                  @endif></li>      
                  @endif
                  @endforeach
                  @endif
              </ol>
              <div class="carousel-inner">
                @if (isset($lowestbanner728x90) && count($lowestbanner728x90)>0)
                  @foreach ($lowestbanner728x90 as $lowestbanner)
                      @if($lowestbanner->type=='custom')
                          @if ($loop->index=='0')
                              <div class="carousel-item active">
                          @else
                              <div class="carousel-item">
                          @endif
                          @if (isset($lowestbanner->image) && Storage::exists($lowestbanner->image))
                              <a href="{{ $lowestbanner->link }}"><img src="{{ URL::asset('storage/'.$lowestbanner->image) }}" class="img-fluid"></a>
                          @else
                              <img src="{{ URL::asset('front/images/728x90.jpg') }}" class="img-fluid">
                          @endif
                          </div>
                      @else
                          {!! $lowestbanner->code !!}
                      @endif
                    @endforeach
                @else
                  <img src="{{ URL::asset('front/images/728x90.jpg') }}" class="img-fluid">
                @endif
              </div>
            </div>
          </div>
          
        </div>
        @include('front.sidebar')
        
      </div>
      <div class="row">
          <div class="col-sm-12">
            <div class="youmay-article">
              <div class="section-title">
                <h3 class="block_title"><span>You May Like</span></h3>
              </div>
              <div class="row">
                @if (isset($youmaylikeposts) && count($youmaylikeposts)>0)
                @foreach ($youmaylikeposts as $youmaylikepost)
                <div class="col-sm-3">
                    <div class="mr-main">
                        <a href="{{ route('postdetail',[$youmaylikecategory->slug,$youmaylikepost->slug]) }}">
                            @if (isset($youmaylikepost->image) && Storage::exists($youmaylikepost->image))
                            <img src="{{ URL::asset('storage/'.$youmaylikepost->image) }}" alt="{{ $youmaylikepost->title }}" class="img-fluid">
                            @else
                            <img src="{{ URL::asset('front/images/icons/ppn-logo.jpg') }}" alt="{{ $youmaylikepost->title }}" class="img-fluid">
                            @endif
                            <h3>{{ $youmaylikepost->title }}</h3>
                        </a>
                    </div>
                </div>
                @endforeach
                @endif
              </div>
            </div>
          </div>
      </div>
    </div>
  </section>



  
  <!---section class="ppn-strip">
    <div class="ppn-strip-inner">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12 ppn-strips">
            <div class="ppn-strip-wrapper">
              <div class="card border-0">
                <div class="row g-2">
                  <div class="col-md-4">
                    <div class="ppn-strip-wrapper-inner">
                      <div class="ppn-strip-left">
                        <i class="fa-brands fa-twitter"></i>
                      </div>
                      <div class="ppn-strip-middle-one">
                        <div class="wraping">
                          <h5 class="fw-bold my-0">PPN</h5>
                          <p class="my-0">@ppn_news</p>
                        </div>
                      </div>
                      <div class="ppn-strip-middle-two">
                        <p class="title">#RakeshSachan (@Rakesh_Sachan_), cabinet minister in the #YogiAdityanath government.....</p>
                      </div>
                      <div class="ppn-strip-right">
                        <i class="fa-regular fa-heart"></i>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="ppn-strip-wrapper-inner">
                      <div class="ppn-strip-left">
                        <i class="fa-brands fa-twitter"></i>
                      </div>
                      <div class="ppn-strip-middle-one">
                        <div class="wraping">
                          <h5 class="fw-bold my-0">PPN</h5>
                          <p class="my-0">@ppn_news</p>
                        </div>
                      </div>
                      <div class="ppn-strip-middle-two">
                        <p class="title">#RakeshSachan (@Rakesh_Sachan_), cabinet minister in the #YogiAdityanath government.....</p>
                      </div>
                      <div class="ppn-strip-right">
                        <i class="fa-regular fa-heart"></i>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="ppn-strip-wrapper-inner">
                      <div class="ppn-strip-left">
                        <i class="fa-brands fa-twitter"></i>
                      </div>
                      <div class="ppn-strip-middle-one">
                        <div class="wraping">
                          <h5 class="fw-bold my-0">PPN</h5>
                          <p class="my-0">@ppn_news</p>
                        </div>
                      </div>
                      <div class="ppn-strip-middle-two">
                        <p class="title">#RakeshSachan (@Rakesh_Sachan_), cabinet minister in the #YogiAdityanath government.....</p>
                      </div>
                      <div class="ppn-strip-right">
                        <i class="fa-regular fa-heart"></i>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section--->
@include('front.footer')
<script>
	$.ajaxSetup({
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		}
	});
	$( document ).ajaxStart(function() {
		$("#loader").modal('show');
	});
	$( document ). ajaxComplete(function() {
		$("#loader").modal('hide');
	});
	$(document).ready(function(){
		$(document).on('click','.add-poll-btn',function(event){
			$('#option-err').html('');
			$.ajax({
				url:"{{ URL::to('submit-poll') }}",
				type:'POST',
				dataType:'json',
				data:$('#poll-form').serialize(),
				success:function(result){
					if(result.msgCode === '200') {
						toastr.success(result.msgText);
						window.location = "{{ URL::to('/') }}";
					} else if (result.msgCode === '401') {
						if(result.errors.option) {
							$('#option-err').html(result.errors.option[0]);
						}
					} else {
						toastr.error('error encountered '+result.msgText);
					}
					$("#loader").modal('hide');
				},
				error:function(error){
					toastr.error('error encountered '+error.statusText);
					$("#loader").modal('hide');
				}
			});
		});
	});
</script>

<script>
    $(document).ready(function(){       
   $('#myModal').modal('show');
    }); 
</script>

