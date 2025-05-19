<style>
   .view{
	   border: none !important;
	   background: transparent !important;
	   color: black !important;
   }

.sidebar-btn div {
    flex-basis: 47%;
    font-weight: 700 !important;
    background: #fff;
    display: block;
    padding: 3px;
    width: 100%;
    color: #ff503f;
    margin: 10px auto;
    border: 2px solid #ff503f;
    border-radius: 4px;
    font-size: 12px;
    text-decoration: none;
}
.sidebar-btn a {
    font-weight: 700 !important;
    background: #fff;
    display: block;
    padding: unset;
    width: 100%;
    color: #ff503f;
    margin: 10px auto;
    border: none;
    border-radius: 4px;
    text-decoration: none;
}
.sidebar-btn div a {
    padding: 0!important;
    height: 100%;
    margin: 0!important;
    display: flex;
    justify-content: center!important;
    align-items: center!important;
}

.sidebar-btn div:hover {
    background: #ff503f;
    color: #fff;
}
.sidebar-btn {
    flex-wrap: wrap;
    display: flex;
    flex-direction: row;
    justify-content: space-between;
}
</style>

<div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
  <h3 class="user-indentify"><span class="user-icon"><i class="fa fa-user" aria-hidden="true"></i></span> {{ Auth::user()->username }}</h3>
  <div class="buyer-sidebar">

    <a class="custom-button" href="{{ route('buyer.chatMessagees') }}">
      <i class="fa fa-eye" aria-hidden="true"></i> <span>Views  ({{ profileViews(Auth::user()->id) }})</span> 
    </a>

    <a class="custom-button">
      <i class="fa fa-shopping-cart"></i>
      <span>Purchases (${{ buyerTotalPurchase(Auth::user()->id) }})</span>
    </a>

    <a class="custom-button" data-toggle="modal" data-target="#exampleModalLong">
      <i class="fa fa-users"></i>
      <span>Riders ({{ count(riders(Auth::check() ? Auth::user()->id : '')) }})</span>
    </a>

    <a class="custom-button" data-toggle="modal" data-target="#user-rider">
      <i class="fa fa-user-plus"></i>
      <span>Following ({{ count(following(Auth::check() ? Auth::user()->id : '')) }})</span>
    </a>

    <a class="custom-button" href="javascript:void(0)" data-toggle="modal" data-target="#profile-imageModal">
      <i class="fa fa-picture-o" aria-hidden="true"></i>
      <span>Profile Picture</span>
    </a>

    <a class="custom-button" href="{{ route('buyer.edit') }}">
      <i class="fa fa-pencil-square" aria-hidden="true"></i>
      <span>Edit Account</span>
    </a>

    <a class="custom-button" href="{{ route('buyer.chatMessagees') }}">
      <i class="fa fa-comments"></i>
      <span>Messages</span>
    </a>

    <a class="custom-button" href="{{ route('buyer.profile.show') }}" alt="public-profile">
      <i class="fa fa-id-card"></i>
      <span>Manage Public Profile</span>
    </a>

    <div class="sidebar-btn">
      <a style="background: #0f1d6b; color: white; padding: 10px; font-weight: bold; border-radius: 5px;" target="_blank" href="{{ route('buyer-public-profile', Auth::user()->public_profile ) }}">See Public Profile</a>
    </div>

  </div>
</div>

@include('frontend.sidebar.riders')
