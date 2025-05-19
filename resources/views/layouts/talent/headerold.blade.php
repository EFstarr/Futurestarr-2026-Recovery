@php $site_config = site_config() @endphp
<nav class="navbar navbar-inverse fixed-top">
  @if (Auth::guest())
  <div class="container top-bg">
    <div class="container">
      <div class="row">
        <div id="navbar" class="col-sm-12">
          <ul class="social-media">
            <li><a href="{{ $site_config->facebook }}" target="_blank" data-toggle="tooltip" title="Facebook"><i class="fa fa-facebook-f"></i></a></li>
            <li><a href="{{ $site_config->twitter }}" target="_blank" data-toggle="tooltip" title="Twitter"><i class="fa fa-twitter"></i></a></li>
            <li><a href="https://vimeo.com/735545596" target="_blank" data-toggle="tooltip" title="Vimeo"><i class="fa fa-vimeo" aria-hidden="true"></i></a></li>
            <li><a href="javascript:void(0)" data-toggle="modal" data-target="#login">Login</a></li>
            <li style="color:#ffffff;">/</li>
            <li><a href="{{ route('register') }}">Register</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
  @endif

  <div class="container-fluid h-font nmbar">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      @php $className = Auth::check() ? 'navbar-brand header-login-sec' : 'navbar-brand'; @endphp
      <a class="{{$className}}" href="/" title="Future Starr" style="z-index: 9999;">
        <img loading="lazy" decoding="async" class="img-responsive sm-logo" alt="futurestarr logo" src="{{ asset('assets/images/futurelogo.png')}}">
      </a>
    </div>

    <div class="collapse navbar-collapse" id="myNavbar">
      <ul class="nav navbar-nav navbar-right">
        <li class="{{ Route::currentRouteName() == 'home' ? 'active' : '' }}"><a href="{{URL::to('/')}}">HOME</a></li>

        @if (!Auth::guest())
        @php
        $route = (auth()->user()->role_id == '3') ? route('buyer.dashboard') : ((auth()->user()->role_id == '4') ? route('seller.index') : route('admin.dashboard'));
        @endphp
        <li class="{{ Route::currentRouteName() == $route ? 'active' : '' }}"><a href="{{$route}}">DASHBOARD</a></li>
        @endif

        <li class="{{ Route::currentRouteName() == 'search.index' ? 'active' : '' }}"><a href="{{ route('search.index')}}">STARR SEARCH</a></li>
        <li class="{{ Route::currentRouteName() == 'talent.index' ? 'active' : '' }}"><a href="{{ route('talent.index')}}">TALENT MALL</a></li>
        <li class="{{ Route::currentRouteName() == 'social-buzz.index' ? 'active' : '' }}"><a href="{{ route('social-buzz.index')}}">SOCIAL BUZZ</a></li>
        <li class="{{ in_array(Route::currentRouteName(), ['blog.index', 'blog.detailed']) ? 'active' : '' }}"><a href="{{ route('blog.index')}}">BLOG</a></li>
        <li class="{{ Route::currentRouteName() == 'contact-us.index' ? 'active' : '' }}"><a href="{{ route('contact-us.index')}}">CONTACT US</a></li>

        @if(Route::currentRouteName() != 'home')
        <li><a href="javascript:void(0)" id="search-toggle">Search</a></li>
        @endif

        @if(Auth::check() && Auth::user()->role_id == '3')
        <li>
          <a data-toggle="tooltip" title="Shopping Cart" class="btn btn-danger btn-sm b-btn cart-btn" href="{{ route('cart.index')}}">
            <span class="cart-count">{{ cartCount(Auth::user()->id) }}</span>
            <span class="fa fa-shopping-cart"></span>
          </a>
        </li>
        @endif

        @if (!Auth::guest() && Auth()->user()->role_id !='1')
        <li class="dropdown">
          <a class="dropdown-margin" role="button" data-toggle="dropdown">
            my Account <span class="caret"></span>
          </a>
          <ul class="dropdown-menu seller-menu">
            @php
            $manage_profile_link = (Auth::user()->role_id == '4') ? route('seller.public.profile') : route('buyer.profile.show');
            @endphp
            <li><a href="{{ $manage_profile_link }}">Manage Public Profile</a></li>
            <li><a href="{{route('user.delete-account')}}">Delete Account</a></li>

            @if(Auth::user()->role_id == '3')
            <li><a href="{{ route('buyer.edit')}}">Account Info</a></li>
            <li><a href="{{ route('buyer.billing.account')}}">Billing Account</a></li>
            <li><a href="{{route('buyer.changePassword')}}">Security</a></li>
            <li><a href="{{route('buyer.t-shirt')}}">T-Shirt</a></li>
            <li><a href="{{route('buyer.checkout.show')}}">T-Shirt-Checkout</a></li>
            @else
            <li><a href="{{ route('seller.edit')}}">Account Info</a></li>
            <li><a href="{{route('seller.changePassword')}}">Security</a></li>
            @endif

            <li>
              <a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Logout</a>
              <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
            </li>
          </ul>
        </li>
        @endif
      </ul>
    </div>
  </div>
</nav>

@include('layouts.talent.video_audio_callingview')
