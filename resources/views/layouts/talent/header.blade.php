@php
    // Use the View Composer's $site_config if it exists, otherwise provide a fallback.
    $site_config_phone = optional($site_config)->contact_number ?? '888-704-0504';
@endphp
<nav class="navbar navbar-inverse fixed-top navhide nmbar navbar-bottom">
    <div class="container-fluid h-font nmbar">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand @auth header-login-sec @endauth" href="/" title="Future Starr">
                <img loading="lazy" decoding="async" class="img-responsive sm-logo" alt="futurestarr logo"
                     src="{{ asset('assets/images/futurelogo.png')}}">
            </a>
        </div>
        <div class="collapse navbar-collapse" id="myNavbar">
            <ul class="nav navbar-nav navbar-right">
                <li class="{{ Route::currentRouteName() == 'home' ? 'active' : '' }}">
                    <a href="{{ route('home') }}">HOME</a>
                </li>

                @auth
                    @php
                        $dashboardRoute = 'home'; // Default fallback
                        if (Auth::user()->role_id == 1) $dashboardRoute = 'admin.dashboard';
                        if (Auth::user()->role_id == 3) $dashboardRoute = 'buyer.dashboard';
                        if (Auth::user()->role_id == 4) $dashboardRoute = 'seller.dashboard';
                    @endphp
                    <li class="{{ Route::currentRouteName() == $dashboardRoute ? 'active' : '' }}">
                        <a href="{{ route($dashboardRoute) }}">DASHBOARD</a>
                    </li>
                @endauth

                <li class="{{ Route::currentRouteName() == 'search.index' ? 'active' : '' }}">
                    <a href="{{ route('search.index')}}">STARR SEARCH</a>
                </li>
                <li class="{{ Route::currentRouteName() == 'talent.index' ? 'active' : '' }}">
                    <a href="{{ route('talent.index')}}">TALENT MALL</a>
                </li>
                <li class="{{ Route::currentRouteName() == 'social-buzz.index' ? 'active' : '' }}">
                    <a href="{{ route('social-buzz.index')}}">SOCIAL BUZZ</a>
                </li>
                <li class="{{ in_array(Route::currentRouteName(), ['blog.index', 'blog.detailed']) ? 'active' : '' }}">
                    <a href="{{ route('blog.index')}}">BLOG</a>
                </li>

                @auth
                    @if(Auth::user()->role_id == '3')
                        <li><a href="{{ route('blog.post') }}">Guest Blog</a></li>
                    @endif

                    @if(Auth::user()->role_id != '1')
                        <li class="dropdown">
                            <a role="button" data-toggle="dropdown">my Account <span class="caret"></span></a>
                            <ul class="dropdown-menu seller-menu">
                                @php
                                    $profileRoute = (Auth::user()->role_id == '4') ? 'seller.public.profile' : 'buyer.public.profile';
                                @endphp
                                <li><a href="{{ route($profileRoute, Auth::user()->public_profile) }}">Manage Public Profile</a></li>
                                <li><a href="{{ route('user.delete-account.view') }}">Delete Account</a></li>
                                <li role="separator" class="divider"></li>

                                @if(Auth::user()->role_id == '3') {{-- Buyer Menu --}}
                                    <li><a href="{{ route('buyer.edit')}}">Account Info</a></li>
                                    <li><a href="{{ route('buyer.billing.account')}}">Billing Account</a></li>
                                    <li><a href="{{ route('buyer.password.change')}}">Security</a></li>
                                    <li><a href="{{ route('buyer.t-shirt')}}">T-Shirt</a></li>
                                    <li><a href="{{ route('buyer.checkout.show')}}">T-Shirt-Checkout</a></li>
                                @else {{-- Seller Menu --}}
                                    <li><a href="{{ route('seller.edit')}}">Account Info</a></li>
                                    <li><a href="{{ route('seller.changePassword')}}">Security</a></li>
                                @endif

                                <li role="separator" class="divider"></li>
                                <li>
                                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
                                </li>
                            </ul>
                        </li>
                    @endif
                     @if(Auth::user()->role_id == '3')
                        <li>
                            <a data-toggle="tooltip" title="Shopping Cart" class="btn btn-danger btn-sm b-btn cart-btn cart-align" href="{{ route('cart.index')}}">
                                <span class="cart-count">{{ cartCount(Auth::user()->id) }}</span>
                                <span class="fa fa-shopping-cart"></span>
                            </a>
                        </li>
                    @endif
                @endauth

                <li class="{{ Route::currentRouteName() == 'contact-us.index' ? 'active' : '' }}">
                    <a href="{{ route('contact-us.index') }}" class="btn-customm">
                        <i class="fa fa-phone header-icon"></i> {{ $site_config_phone }}
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
