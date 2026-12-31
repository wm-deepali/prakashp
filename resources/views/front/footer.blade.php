<div id="loader" class="modal" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog loader">
        <div class="modal-content">
            <div class="modal-body">
                <img src="{{ URL::asset('front/images/loader.gif') }}" alt="loader">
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
						<a href="{{ route('/') }}" class="d-inline-block">
							<img src="{{ URL::asset('front/icons/logo.png') }}" alt="" width="290"  class="logo-img">
						</a>
						<div class="top-footer-social-media">
							<a href="{{ $footersetting->twitter ?? '#' }}" class="social-icon" ><i class="fab fa-twitter"></i></a>
							<a href="{{ $footersetting->facebook ?? '#' }}" class="social-icon" ><i class="fab fa-facebook-f"></i></a>
							<!--a href="{{ $footersetting->rss ?? '#' }}" class="social-icon" ><i class="fa fa-rss-square"></i></a-->
							<a href="https://www.instagram.com/prakashprabhaw/" class="social-icon" ><i class="fab fa-instagram"></i></a>
						</div>
					</div>
					
            		<div class="top-footer-right">
						<form method="POST" action="{{ route('add-subscriber') }}">
						@csrf
                			<h5 class="text-white">न्यूज़लेटर प्राप्त करें !</h5>
                			<div class="d-flex">
                  				<input class="email form-control me-2" type="email"  placeholder="Enter Your Email" name="email" required>
								<button class="btn btn-subscribe" type="submit" style="width: 24px; height: 24px; position: relative; right: 38px; top: 6px;border: none;">
                  					<img src="{{ URL::asset('front/icons/send.png') }}" alt="" style="width: 24px; height: 24px; position: relative; right: 19px; top: -9px;" />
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
                            <a href="{{ route('/') }}"><span class="foo-logo">
                            @if (isset($footersetting->image) && Storage::exists($footersetting->image))
                            <img src="{{ URL::asset('storage/'.$footersetting->image) }}" class="img-fluid"></span>
                            @else
                            <img src="{{ URL::asset('front/images/logo.png') }}" class="img-fluid"></span>
                            @endif
                            </a>
                        </li>-->
						<li><a href="{{ route('about-us') }}">About PPN</a></li>
						<li><a href="{{ route('become-a-reporter') }}">Become a Reporter</a></li>
						<li><a href="{{ route('contact-us') }}">Contact Us</a></li>
						<li><a href="{{ route('our-team') }}">Our Team</a></li>
						<li><a href="{{ route('e-paper') }}">E-Paper</a></li>
						<!--li><a href="{{ $footersetting->rss ?? '#' }}">RSS</a></li-->
						<li><a href="{{ $footersetting->twitter ?? '#' }}">Twitter</a></li>
						<li><a href="{{ $footersetting->facebook ?? '#' }}">Facebook</a></li>
					</ul>
				</div>
				<div class="col-sm-3 col-md-4">
					<ul>
						<li class="title">SECTION</li>
                        <li><a href="{{ route('/') }}" title="Front Page">Front Page</a></li>
                        @if (isset($footercategories) && count($footercategories)>0)
                        @foreach ($footercategories as $footercategory)
                        <li><a href="{{ route('postbycategory',$footercategory->slug) }}" title="{{ $footercategory->name }}">{{ $footercategory->name }}</a></li>
                        @endforeach
                        @endif
					</ul>
				</div>
				<div class="col-sm-3 col-md-4">
					<ul>
						  <li class="title">PLUS</li>
                          @if (isset($footercategories) && count($footercategories)>0)
                          @foreach ($footercategories as $footercategory)
                          <li><a href="{{ route('postbycategory',$footercategory->slug) }}" title="{{ $footercategory->name }}">{{ $footercategory->name }}</a></li>
                          @endforeach
                          @endif
					</ul>
				</div>
				
			</div>
		</div>
	</div>
	<div class="bottom-footer pt-3">
		<p>{{ $footersetting->content ?? 'Copyright © 2020 Prakash Prabhaw News. - All Right Reserved' }} <a href="{{ route('terms-of-use') }}">Terms of Use</a> <a href="{{ route('privacy-policy') }}">Privacy Policy</a> <a href="{{ route('cookie-policy') }}">Cookie Policy</a></p>
    </div>
	
</footer>
<script src="{{ URL::asset('front/js/library/jquery/jquery.js') }}" type="text/javascript"></script>
<script src="{{ URL::asset('front/js/library/jquery/poppers.js') }}" type="text/javascript"></script>
<script src="{{ URL::asset('front/js/library/bootstrap.bundle.min.js') }}"></script>
<script src="{{ URL::asset('front/js/library/bootstrap-v4/bootstrap.js') }}" type="text/javascript"></script>
<script src="{{ URL::asset('front/js/custom.js') }}" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
</body>
</html>
