{{-- resources/views/seller/messages/index.blade.php (2026 Vite+Ziggy+Inertia hybrid safe) --}}
@extends('layouts.talent')

@push('head')
<style>
  /* NOTE: move into app-v2.css when convenient */
  .ms-datai ul li a.active { border-bottom: 2px solid #ff503f; background: #fff; }
  .ms-datai ul li a.active i { color: #ff503f; }
  .unread-msg { background: #69d569db; padding: 3px; border-radius: 50%; color: #000; }
</style>
@endpush

@section('content')
<section class="wow fadeIn cover-background buyer-banner-sec socail-buzz background-position-top top-space"
         style="background-image:url({{ asset('assets/images/buyer/buyer-banner.png') }});">
  <div class="bg-extra-dark-gray"></div>
  <div class="container">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12 display-table page-title-large">
        <div class="display-table-cell vertical-align-middle banner-heading text-center padding-30px-tb">
          <h2 class="text-white">Seller</h2>
          <span class="display-block text-white opacity6 alt-font">Messages</span>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="buyer-con-section">
  <div class="container">
    <div class="row">
      <div class="col-md-6"></div>
      <div class="col-md-6">
        <a href="{{ route('seller.index') }}" class="pull-right back-btn seller-graph-back-btn" title="Go Back">
          <i class="ti-arrow-left" aria-hidden="true"></i>
        </a>
      </div>
      <div id="lmi" style="display:none;">0</div>
    </div>

    <div class="row">
      {{-- LEFT: tabs + list --}}
      <div class="col-md-3 col-sm-4 col-xs-12">
        @include('frontend.sidebar.message-seller')

        <div class="col-sm-12 message-sidebar ms-datai" style="height:400px; overflow-y:scroll; overflow-x:hidden;">
          <div class="row padding-8" style="margin-top:5px;">
            <ul class="nav nav-tabs" id="fsMsgTabs">
              <li><a href="#tab1" data-toggle="tab" id="option1-a" title="Message List" class="active"><div><i class="fa fa-envelope"></i></div></a></li>
              <li><a href="#tab2" data-toggle="tab" id="option2-a" title="Contact List"><div><i class="fa fa-address-book"></i></div></a></li>
              <li><a href="javascript:void(0)" id="select-delete" title="Delete Message"><div><i class="fa fa-trash"></i></div></a></li>
              <li><a href="#tab4" data-toggle="tab" id="option4-a" title="Setting"><div><i class="fa fa-cog"></i></div></a></li>
            </ul>
          </div>

          <div class="tab-content">
            <div class="tab-pane active" id="tab1">
              <div class="m-t-10">
                <input class="message-search" id="fsMsgSearch" placeholder="search" type="text" autocomplete="off">
              </div>

              <div class="m-t-10 filter tab-panel" style="text-align:left">
                <p>
                  <a href="javascript:void(0);" class="active" id="allmsg">All</a> |
                  <a href="javascript:void(0);" id="readmsg">Read</a> |
                  <a href="javascript:void(0);" id="unrmsg">Unread</a>
                </p>
                <span class="message-all-check">
                  <p class="text">All</p>
                  <input name="ALL" type="checkbox" id="fsSelectAllMsgs">
                </span>
              </div>

              <div class="m-t-10">
                <div class="row sidebar-message" id="fsSidebarMessageList"></div>
              </div>
            </div>

            <div class="tab-pane" id="tab2">
              <div class="m-t-10">
                <input class="message-search" id="fsContactSearch" placeholder="search" type="text" autocomplete="off">
              </div>
              <div id="fsContactList"></div>
            </div>

            <div class="tab-pane" id="tab3"></div>

            <div class="tab-pane" id="tab4">
              <form id="automatic-form" method="POST" action="{{ route('seller.auto-reply.update') ?? '#' }}">
                @csrf
                <label class="switch">
                  <input id="togBtn" type="checkbox" {{ !empty($profileData['auto_reply']) ? 'checked' : '' }}>
                  <div class="slider round"><span class="on">ON</span><span class="off">OFF</span></div>
                </label>
                <p>Send automatic replies to Incoming messages</p>
                <textarea class="automatictextarea" name="message" rows="3" style="margin:0;">{{ $profileData['automatic_message'] ?? '' }}</textarea>
                <br>
                <button type="submit" class="btn btn-danger" style="text-transform:uppercase; display:inline-block; padding:3px 30px; margin:10px auto; border-radius:4px; font-size:13px; font-weight:500;">
                  save
                </button>
              </form>
            </div>

          </div>
        </div>
      </div>

      {{-- CENTER: chat --}}
      <div class="col-md-6 col-sm-6 col-xs-12">
        <div class="buyer-form">
          <h4>Messages -</h4>

          <form id="send-message-form" method="POST" action="{{ route('seller.messages.send') ?? '#' }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="received_by" id="received_by" value="">

            <div class="row">
              <div class="col-md-12">
                <div class="form-sec direct-chat-success">
                  <div class="direct-chat-messages" id="fsChatMessages"></div>

                  <div style="display:flex; justify-content:center;">
                    <div class="loader1 loding" id="fsChatLoading" style="display:none;"></div>
                  </div>
                </div>
              </div>
            </div>

            <div class="sec-btn" style="text-align:left;">
              <div class="form-group no-margin">
                <textarea placeholder="Type Message Here" class="no-margin" name="message" id="fsChatInput"></textarea>
              </div>

              <div class="row">
                <div class="col-md-12">
                  <input type="file" name="message_file" id="message_file" style="margin:10px 0 0 0; float:left; width:auto; border:0; padding:0;" />
                  <button type="submit" id="load_btn" class="btn btn-danger send-message pull-right">Send</button>
                </div>
              </div>
            </div>

          </form>
        </div>
      </div>

      {{-- RIGHT: inbox summary --}}
      <div class="col-md-3 col-sm-3 col-xs-12">
        <div class="message-sec side-sec">
          <h4>Inbox <span class="msg-count-out">(<span class="msg-count" id="fsInboxCount">0</span>)</span></h4>
          <div class="row">
            <div class="col-md-12">
              <div class="inbox_chat" id="fsInboxPreviewList"></div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

@include('frontend.talent.login')
<a class="scroll-top-arrow" href="javascript:void(0);"><i class="ti-arrow-up"></i></a>
@endsection

@push('scripts')
<script>
/**
 * 2026 stabilization:
 * - Removes inline globals except one controlled flag.
 * - Keeps page “legacy chat” compatible while you migrate to Inertia later.
 * - Avoids adding @vite here; layouts.talent must load app-v2.
 * - Provides a single global hook used by legacy include if needed.
 */
window.FutureStarr = window.FutureStarr || {};
window.FutureStarr.onlyMessageChatPage = 1;
</script>
@endpush

{{-- Keep legacy include, but ensure the include itself does NOT contain @vite('resources/css/app.css') etc. --}}
@include('message-chat-script')

{{-- REQUIRED IN layouts.talent.blade.php:
@routes
@vite(['resources/css/app-v2.css','resources/js/app-v2.js'])
@stack('head')
...
@stack('scripts')
--}}
