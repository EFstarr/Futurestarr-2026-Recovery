@extends('layouts.talent')

@section('title', $user['username'] . ' | Future Starr')

@section('content')

<style>
  .seller-profile { padding: 24px 0; }
  .profile-banner { height: 350px; background-position: center; background-size: cover; }
  .profile-image, .bio-video, .live-stream { border-radius: 8px; }
  .profile-image { width: 250px; }
  .stats-list li { list-style: none; padding: 10px; font-size: 16px; display: flex; align-items: center; }
  .stats-list img { margin-right: 10px; }
  .action-btn { margin-top: 10px; }
  .live-indicator { position: absolute; top: 10px; left: 10px; background: red; color: white; padding: 5px; border-radius: 4px; }
</style>

<section class="profile-banner" style="background-image: url('{{ !empty($user['banner_image']) ? asset($user['banner_image']) : asset('assets/images/maxresdefault.jpg') }}');"></section>

<section class="seller-profile">
  <div class="container">
    <div class="row align-items-center">

      <div class="col-lg-4 text-center">
        @php
          $profilePic = !empty($user['profile_pic']) && file_exists($user['profile_pic']) ? $user['profile_pic'] : 'assets/images/star-logo.png';
        @endphp
        <img src="{{ asset($profilePic) }}" class="profile-image" alt="Profile Picture">
        <h2 class="mt-3">{{ $user['first_name'] }} {{ $user['last_name'] }}</h2>
        <p>{{ $user['city'] }}{{ (!empty($user['city']) && !empty($user['state'])) ? ', ' . $user['state'] : '' }}</p>
      </div>

      <div class="col-lg-8">
        <h3>Video Bio</h3>

        @if(!empty($livestream_data_get) && $livestream_data_get->status == 1)
          <div class="position-relative">
            <video id="remote-video-stream-view" class="live-stream" autoplay></video>
            <div class="live-indicator">Live</div>
          </div>
          <textarea class="form-control mt-3 stream-comment" placeholder="Enter Your Comment"></textarea>
          <button class="btn btn-danger mt-2 streamCommentSend">Send</button>

        @elseif(!empty($user['bio_video']) && file_exists($user['bio_video']))
          <video class="bio-video" muted autoplay loop controls poster="{{ asset('assets/images/futurestarrlogo.jpg') }}">
            <source src="{{ asset($user['bio_video']) }}" type="video/mp4">
            Your browser does not support HTML5 video.
          </video>

        @else
          <p>No video available.</p>
        @endif

      </div>

    </div>
  </div>
</section>

<section class="stats-section py-4 bg-light">
  <div class="container">
    <ul class="stats-list">
      <li><img src="{{ asset('assets/images/view.png') }}"> Views ({{ $profile_views }})</li>
      <li><img src="{{ asset('assets/images/saler_saler_red_star.png') }}"> SALES ({{ getSellerSale($user['id']) }})</li>
      <li><img src="{{ asset('assets/images/sales_award_yellow_star.png') }}"> AWARDS ({{ getSellerTalentAward($user['id']) }})</li>
      <li><img src="{{ asset('assets/images/star_green.png') }}"> RIDERS ({{ count($riders) }})</li>
      <li><img src="{{ asset('assets/images/star_blue.png') }}"> FOLLOWING ({{ $following }})</li>
    </ul>
  </div>
</section>

<section class="bio-info-section py-4">
  <div class="container">
    <h3>Bio Information</h3>
    <p>{{ $user['description'] ?: 'User has not uploaded their bio.' }}</p>

    @auth
      <button class="btn btn-primary action-btn" data-toggle="modal" data-target="#sendMessage">Message me</button>
      <button class="btn btn-success action-btn" data-toggle="modal" data-target="#riderModal">Riders</button>
      @if(!empty($seller_service))
        <button class="btn btn-info action-btn" data-toggle="modal" data-target="#getServices">Submit Price Quote</button>
      @endif
    @else
      <button class="btn btn-primary action-btn" data-toggle="modal" data-target="#register_my_model">Message me</button>
      <button class="btn btn-success action-btn" data-toggle="modal" data-target="#register_my_model">Riders</button>
    @endauth
  </div>
</section>

@endsection

@section('javascript')
<script>
  document.querySelector('.streamCommentSend').addEventListener('click', function() {
    const comment = document.querySelector('.stream-comment').value;
    const userId = '{{ $user['id'] }}';

    fetch('{{ route('liveviewer-Comment') }}', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({ stream_id: userId, stream_comment: comment })
    })
    .then(response => response.json())
    .then(data => alert('Comment sent successfully!'))
    .catch(error => alert('Error sending comment'));
  });
</script>
@endsection