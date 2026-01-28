{{-- 2026-optimized Buyer Message Dashboard (Blade) --}}
@extends('layouts.talent')

@section('title', 'Future Starr | Buyer Message Dashboard')

@section('content')

{{-- Banner --}}
<section
  class="wow fadeIn cover-background buyer-banner-sec socail-buzz background-position-top top-space"
  style="background-image:url({{ asset('assets/images/buyer/buyer-banner.png') }});"
>
  <div class="bg-extra-dark-gray"></div>
  <div class="container">
    <div class="row">
      <div class="col-12 display-table page-title-large">
        <div class="display-table-cell vertical-align-middle banner-heading text-center padding-30px-tb">
          <h2 class="text-white">Buyer</h2>
          <span class="display-block text-white opacity6 alt-font">Messages</span>
        </div>
      </div>
    </div>
  </div>
</section>

@push('styles')
<style>
  /* Keep legacy look but modernize structure, accessibility, and avoid inline styles */
  .ms-data { width:100%; }
  .ms-tabs { display:flex; gap:10px; align-items:center; justify-content:space-between; padding:8px 0; }
  .ms-tabs .nav-tabs { margin:0; border-bottom:0; display:flex; gap:10px; }
  .ms-tabs .nav-tabs > li { float:none; margin:0; }
  .ms-tabs .nav-tabs > li > a { border:0; border-radius:10px; padding:10px 12px; background:#f4f4f4; }
  .ms-tabs .nav-tabs > li > a.active,
  .ms-tabs .nav-tabs > li.active > a { background:#ff503f; color:#fff; }
  .ms-tabs .nav-tabs i { font-size:16px; }

  .message-search { width:100%; padding:10px 12px; border:1px solid #ddd; border-radius:10px; }
  .ms-filter { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
  .ms-filter a { color:#444; text-decoration:none; font-weight:600; }
  .ms-filter a.active { color:#ff503f; }
  .message-all-check { display:flex; align-items:center; gap:8px; margin:0; }
  .message-all-check .text { margin:0; font-weight:600; }

  .direct-chat-messages { min-height:420px; max-height:520px; overflow:auto; padding:10px; border:1px solid #eee; border-radius:12px; background:#fff; }
  .sec-btn textarea { width:100%; min-height:90px; border:1px solid #ddd; border-radius:12px; padding:10px 12px; resize:vertical; }
  .sec-btn .row { margin-top:10px; }

  .chat-actions { display:flex; gap:10px; align-items:center; justify-content:space-between; flex-wrap:wrap; }
  .chat-actions input[type="file"] { max-width: 100%; }
  .send-message { min-width: 120px; }

  .loding { margin:10px 0; }
  .sr-only { position:absolute; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0,0,0,0); border:0; }
</style>
@endpush

<section class="buyer-con-section">
  <div class="container">
    <div class="row">

      {{-- Left: Sidebar --}}
      <div class="col-md-3 col-sm-12 col-xs-12 get-all-users-first">
        <div id="lmi" class="sr-only" aria-hidden="true">0</div>

        @include('frontend.sidebar.message-sidebar')

        <div class="col-sm-12 message-sidebar ms-data">
          <div class="row padding-8 ms-datai">
            <div class="ms-tabs">
              <ul class="nav nav-tabs" role="tablist" aria-label="Message navigation">
                <li class="active" role="presentation">
                  <a href="#tab1" data-toggle="tab" id="option1-a" title="Message List" class="active" role="tab" aria-controls="tab1" aria-selected="true">
                    <div><i class="fa fa-envelope" aria-hidden="true"></i><span class="sr-only">Message List</span></div>
                  </a>
                </li>
                <li role="presentation">
                  <a href="#tab2" data-toggle="tab" id="option2-a" title="Contact List" role="tab" aria-controls="tab2" aria-selected="false">
                    <div><i class="fa fa-address-book" aria-hidden="true"></i><span class="sr-only">Contact List</span></div>
                  </a>
                </li>
                <li role="presentation">
                  {{-- keep id for legacy JS: select-delete --}}
                  <a href="javascript:void(0)" id="select-delete" title="Delete Message">
                    <div><i class="fa fa-trash" aria-hidden="true"></i><span class="sr-only">Delete</span></div>
                  </a>
                </li>
                <li role="presentation">
                  <a href="#tab4" data-toggle="tab" id="option4-a" title="Setting" role="tab" aria-controls="tab4" aria-selected="false">
                    <div><i class="fa fa-cog" aria-hidden="true"></i><span class="sr-only">Settings</span></div>
                  </a>
                </li>
              </ul>
            </div>
          </div>

          <div class="tab-content">

            {{-- Tab 1: Messages list --}}
            <div class="tab-pane active" id="tab1" role="tabpanel" aria-labelledby="option1-a">
              <div class="m-t-10">
                <label class="sr-only" for="messageSearch1">Search messages</label>
                <input id="messageSearch1" class="message-search" placeholder="Search" type="text" autocomplete="off">
              </div>

              <div class="m-t-10 filter tab-panel ms-filter" style="text-align:left;">
                <p style="margin:0;">
                  <a href="javascript:void(0);" class="active" id="allmsg">All</a> |
                  <a href="javascript:void(0);" id="readmsg">Read</a> |
                  <a href="javascript:void(0);" id="unrmsg">Unread</a>
                </p>

                <span class="message-all-check">
                  <p class="text">All</p>
                  <input name="ALL" type="checkbox" aria-label="Select all messages">
                </span>
              </div>

              <div class="m-t-10">
                <div class="row sidebar-message" aria-live="polite" aria-busy="false"></div>
              </div>
            </div>

            {{-- Tab 2: Contacts --}}
            <div class="tab-pane" id="tab2" role="tabpanel" aria-labelledby="option2-a">
              <div class="m-t-10">
                <label class="sr-only" for="messageSearch2">Search contacts</label>
                <input id="messageSearch2" class="message-search" placeholder="Search" type="text" autocomplete="off">
              </div>
              <div class="m-t-10" id="contactList"></div>
            </div>

            {{-- Tab 3 reserved (legacy) --}}
            <div class="tab-pane" id="tab3" role="tabpanel" aria-hidden="true"></div>

            {{-- Tab 4: Auto reply settings --}}
            <div class="tab-pane" id="tab4" role="tabpanel" aria-labelledby="option4-a">
              <form id="automatic-form" method="POST" novalidate>
                @csrf

                <label class="switch" style="display:block;">
                  <input
                    id="togBtn"
                    type="checkbox"
                    @if(!empty($profileData['auto_reply']) && $profileData['auto_reply']) checked @endif
                    aria-label="Toggle automatic replies"
                  >
                  <div class="slider round">
                    <span class="on">ON</span><span class="off">OFF</span>
                  </div>
                </label>

                <p style="margin:10px 0;">Send automatic replies to incoming messages</p>

                <label class="sr-only" for="automaticMessage">Automatic message</label>
                <textarea
                  id="automaticMessage"
                  class="automatictextarea"
                  name="message"
                  rows="3"
                >{{ $profileData['automatic_message'] ?? '' }}</textarea>

                <button type="submit" class="btn btn-danger" style="text-transform:uppercase; display:inline-block; padding:3px 30px; margin:10px auto; border-radius:4px; font-size:13px; font-weight:500;">
                  Save
                </button>
              </form>
            </div>

          </div>
        </div>
      </div>

      {{-- Middle: Chat --}}
      <div class="col-md-6 col-sm-12 col-xs-12 get-all-users-second">
        <div class="buyer-form">
          <h4>Messages -</h4>

          <form id="send-message-form" method="POST" action="#" enctype="multipart/form-data" novalidate>
            @csrf
            <input type="hidden" name="received_by" />

            <div class="row">
              <div class="col-md-12">
                <div class="form-sec direct-chat-success">

                  <div class="direct-chat-messages" role="log" aria-live="polite" aria-relevant="additions text">
                    {{-- message-chat-script populates this --}}
                  </div>

                  <div class="text-center">
                    <div class="loader1 loding" style="display:none;" aria-hidden="true"></div>
                  </div>

                </div>
              </div>
            </div>

            <div class="sec-btn" style="text-align:left;">
              <div class="form-group no-margin">
                <label class="sr-only" for="messageText">Type message</label>
                <textarea id="messageText" name="message" placeholder="Type Message Here" class="no-margin"></textarea>
              </div>

              <div class="chat-actions">
                <div>
                  <label class="sr-only" for="message_file">Attach a file</label>
                  <input type="file" name="message_file" id="message_file" />
                </div>
                <button type="submit" id="load_btn" class="btn btn-danger send-message pull-right">
                  Send
                </button>
              </div>
            </div>

          </form>
        </div>
      </div>

      {{-- Right: Inbox --}}
      <div class="col-md-3 col-sm-12 col-xs-12 get-all-users-third">
        <div class="message-sec side-sec">
          <h4>
            Inbox
            <span class="msg-count-out">(<span class="msg-count">0</span>)</span>
          </h4>
          <div class="row">
            <div class="col-md-12">
              <div class="inbox_chat" aria-live="polite"></div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

@push('scripts')
<script>
  // Keep this flag because message-chat-script likely depends on it.
  window.onlyMessageChatPage = 1;

  // 2026 small hardening: prevent empty submits at the DOM level (doesn't replace server validation)
  (function () {
    const form = document.getElementById('send-message-form');
    if (!form) return;

    form.addEventListener('submit', function (e) {
      const text = (document.getElementById('messageText')?.value || '').trim();
      const file = document.getElementById('message_file')?.files?.[0] || null;

      if (!text && !file) {
        e.preventDefault();
        if (window.toastr) toastr.error('Type a message or attach a file.');
      }
    });
  })();
</script>
@endpush

@endsection

{{-- Keep your existing JS partial (contains the actual message loading/sending logic) --}}
@include('message-chat-script')
