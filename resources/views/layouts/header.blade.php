<div class="top-header-area" id="sticker">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-sm-12 text-center">
					<div class="main-menu-wrap">
						<!-- logo -->
						<div class="site-logo">
							<a href="index.html">
								<img src="{{ asset('assets/img/logo.png') }}" alt="logo">
							</a>
						</div>
						<!-- logo -->

						<!-- menu start -->
						<nav class="main-menu" dir="rtl">
							<ul>
                                {{-- <li style="color: white;">{{ auth()->user()->name }}</li> --}}

                                @auth


								<li ><a href="/">الرئيسية</a>
                                    @if (Auth::user()&&Auth::user()->role=='admin')
                                        <li ><a href="{{ route('admin.index') }}">لوحة التحكم</a>
                                    @endif

								</li>
								<li><a href="/product">المنتجات</a></li>
                                <li><a href="/ajax-offers/offers">العروض</a></li>
                                <li><a href="/category">الأقسام</a></li>
                                <li><a href="/reviews">الأراء</a></li>
                                @if (Auth::user()&&Auth::user()->role=='admin')
                                <li><a href="/add_product">اضافة منتج</a></li>
                                <li><a href="/ajax-offers/insert">اضافة عرض</a></li>
                                <li><a href="/add_category">اضافة قسم</a></li>


                                @endif

                                <li><a href="/review"> اضف رأيك</a></li>



									<ul class="sub-menu">
										<li><a href="news.html">News</a></li>
										<li><a href="single-news.html">Single News</a></li>
									</ul>
								</li>
								<li><a href="{{ route('show.contact') }}">تواصل معنا</a></li>
                                {{-- <li><a>{{ Auth::user()->name }}</a></li> --}}

                                  @endauth
                                @guest
                                @if (Route::has('login'))
                                    <li>
                                        <a href="{{ route('login') }}">{{ __('تسجيل الدخول') }}</a>
                                    </li>
                                @endif

                                @if (Route::has('register'))
                                    <li>
                                        <a href="{{ route('register') }}">{{ __('انشاء حساب') }}</a>
                                    </li>
                                @endif
                            @else
                                <li>


                                    <div >
                                        <a href="{{ route('logout') }}"
                                           onclick="event.preventDefault();
                                                         document.getElementById('logout-form').submit();">
                                            {{ __('تسجيل الخروج') }}
                                        </a>

                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                            @csrf
                                        </form>
                                    </div>
                                </li>
                            @endguest

								<li>
									<div class="header-icons">
										<a class="shopping-cart" href="{{ route('cart') }}"><i class="fas fa-shopping-cart"></i></a>
										<a class="mobile-hide search-bar-icon" href="#"><i class="fas fa-search"></i></a>
									</div>
								</li>
							</ul>
						</nav>
						<a class="mobile-show search-bar-icon" href="#"><i class="fas fa-search"></i></a>
						<div class="mobile-menu"></div>
						<!-- menu end -->
					</div>
				</div>
			</div>
		</div>
	</div>
