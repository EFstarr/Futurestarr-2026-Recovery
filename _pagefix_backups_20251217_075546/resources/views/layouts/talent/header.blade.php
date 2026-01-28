@php
    // Ensure $site_config exists to prevent "Undefined variable" errors.
    // If the ViewServiceProvider hasn't passed it, we default to null.
    $site_config = $site_config ?? null;
    
    // Create a safe fallback for the phone number
    $site_config_phone = optional($site_config)->contact_number ?? '888-704-0504';
@endphp

<style>
    .btn-customm {
      margin-top: 5px !important;
      display: inline-block;
      padding: 10px 15px !important;
      color: white;
      background-color: transparent;
      border: 2px solid white;
      border-radius: 10px !important;
      text-align: center;
      text-decoration: none;
      font-size: 12px !important;
      font-weight: bold;
      transition: all 0.3s ease;
      line-height: 13px !important;
    }

    .btn-customm:hover {
      background-color: white;
      color: #007bff;
      text-decoration: none;
    }

    .btn-customm .header-icon {
      margin-right: 8px;
      display: inline-block;
      vertical-align: middle;
    }
</style>

<nav class="navbar navbar-inverse fixed-top navhide nmbar navbar-bottom">
  <div class="container-fluid h-font nmbar">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      @php $className = Auth::check() ? 'navbar-brand header-login-sec' : 'navbar-brand'; @endphp
      <a class="{{$className}}" href="/" title="Future Starr">
        <img loading="lazy" decoding="async" class="img-responsive sm-logo" alt="futurestarr logo" 
          src="{{ asset('assets/images/futurelogo.png')}}" style="{{ Auth::guest() ? 'margin: -24px !important; margin-left: 9px !important;' : 'margin: 3px !important;' }}">
      </a>
    </div>

    <div class="collapse navbar-collapse" id="myNavbar">
      <ul class="nav navbar-nav navbar-right" style="padding: 5px; align-items: center;">
        <li class="{{ Route::currentRouteName() == 'home' ? 'active' : '' }}">
          <a href="{{URL::to('/')}}">HOME</a>
        </li>

        @if (!Auth::guest())
          @php
            $route = 'home'; // Default fallback
            if (auth()->user()->role_id =='3') $route = route('buyer.dashboard');
            if (auth()->user()->role_id =='4') $route = route('seller.index');
            if (auth()->user()->role_id =='1') $route = route('admin.dashboard');
          @endphp
          <li class="{{ Route::currentRouteName() == $route ? 'active' : '' }}">
            <a href="{{$route}}">DASHBOARD</a>
          </li>
        @endif

        <li class="{{ Route::currentRouteName() == 'search.index' ? 'active' : '' }}">
          <a href="{{ url('/star-search')}}">STARR SEARCH</a>
        </li>
        <li class="{{ Route::currentRouteName() == 'talent.index' ? 'active' : '' }}">
          <a href="{{ route('talent.index')}}">TALENT MALL</a>
        </li>
        <li class="{{ Route::currentRouteName() == 'social-buzz.index' ? 'active' : '' }}">
          <a href="{{ (Route::has('social-buzz.index') ? route('social-buzz.index') : '#')}}">SOCIAL BUZZ</a>
        </li>
        <li class="{{ in_array(Route::currentRouteName(), ['blog.index', 'blog.detailed']) ? 'active' : '' }}">
          <a href="{{ route('blog.index')}}">BLOG</a>
        </li>

        @if(Auth::check() && Auth::user()->role_id == '3')
          <li>
            <a href="{{ route('blog.post') }}">Guest Blog</a>
          </li>
        @endif

        @if (!Auth::guest() && Auth()->user()->role_id != '1')
          <li class="dropdown">
            <a role="button" data-toggle="dropdown">my Account <span class="caret"></span></a>
            <ul class="dropdown-menu seller-menu">
              @php
                $manage_profile_link = (Auth::user()->role_id == '4') ? route('seller.public.profile', Auth::user()->public_profile) : route('buyer.public.profile', Auth::user()->public_profile);
              @endphp
              <li><a href="{{ $manage_profile_link }}">Manage Public Profile</a></li>
              <li><a href="{{route('user.delete-account.view')}}">Delete Account</a></li>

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

        <li class="{{ Route::currentRouteName() == 'contact-us.index' ? 'active' : '' }}">
          <a href="{{ route('contact-us.index') }}" class="btn-customm">
            <div class="header-icon"><i class="fas fa-phone"></i></div> {{ $site_config_phone }}
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
