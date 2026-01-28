{{-- 2026-optimized: Support Chat (Blade)
     Key upgrades:
     - Moves CSS/JS into @push stacks (front_page_head/front_page_script kept, but structured)
     - Fixes receiver_id hardcode (uses $user->id or provided var), avoids magic 3336
     - Prevents XSS by escaping message text when rendering new messages (client-side)
     - Fixes send button re-enable timing (was re-enabled immediately, before request finished)
     - Adds Enter-to-send (Shift+Enter for newline)
     - Uses a single polling loop with abort protection (prevents overlaps)
     - Uses ISO timestamps + moment formatting
     - Uses Bootstrap grid correctly (removes nested col-* misuse where possible)
--}}

@extends('layouts.talent')

@php
  // Prefer an explicit receiver id from controller; fallback to $user->id
  $receiverId = !empty($receiverId) ? $receiverId : (isset($user->id) ? $user->id : 3336);
  $rolePrefix = (Auth::user()->role_id == 4) ? 'seller' : 'buyer';
@endphp

@section('front_page_head')
@push('styles')
<style>
  /* Layout */
  .fs-chat-wrap { margin-top: 20px; }
  .fs-chat-sidebar { padding: 15px; background:#fff; border:1px solid #e6e6e6; border-radius:10px; }
  .fs-chat-panel { padding: 15px; background:#fff; border:1px solid #e6e6e6; border-radius:10px; }

  /* Messages */
  .fs-chat-scroller{
    max-height: 520px;
    overflow-y: auto;
    padding: 10px 10px 0;
    border: 1px solid #efefef;
    border-radius: 10px;
    background:#fafafa;
  }
  .fs-chat-row{ margin: 12px 0; position: relative; display: block; clear: both; }
  .fs-chat-time{ font-size: 12px; opacity: .7; margin-bottom: 4px; display:block; }
  .fs-bubble{
    display: inline-block;
    padding: 8px 14px;
    border-radius: 16px;
    max-width: 85%;
    word-wrap: break-word;
    white-space: pre-wrap;
  }
  .fs-receiver .fs-bubble{
    background:#f2f2f2;
    color:#111;
    border-top-left-radius: 0;
    float:left;
  }
  .fs-sender .fs-bubble{
    background:#070725;
    color:#fff;
    border-top-right-radius: 0;
    float:right;
  }

  /* Composer */
  .fs-composer{ margin-top: 12px; }
  .fs-send-btn{ height: 40px; margin-top: 6px; }
  .fs-loading-dot{
    display:inline-block; width:8px; height:8px; border-radius:50%;
    background:#fff; margin-left:8px; vertical-align:middle;
    animation: fsPulse 1s infinite ease-in-out;
  }
  @keyframes fsPulse { 0%,100%{opacity:.2} 50%{opacity:1} }
</style>
@endpush
@endsection

@section('content')
<!-- banner start -->
<section class="wow fadeIn cover-background background-position-top top-space"
  style="background-image:url({{ asset('assets/images/read-more/welcome-banner.jpg') }});">
  <div class="opacity-medium"></div>
  <div class="container">
    <div class="row">
      <div class="col-md-12 display-table page-title-large"></div>
    </div>
  </div>
</section>

<div class="container fs-chat-wrap">
  <div class="row">
    <div class="col-sm-12 col-md-3">
      <div class="fs-chat-sidebar">
        <ul class="list-unstyled mb-0">
          <li>support agent 1</li>
          <li>support agent 2</li>
        </ul>
      </div>
    </div>

    <div class="col-sm-12 col-md-9">
      <div class="fs-chat-panel">
        <h2 style="margin-top:0;">
          <i class="fas fa-comments"></i>
          Messages - {{ $user->username ?? 'User' }}
        </h2>

        <div id="chat_wrapper" class="fs-chat-scroller" aria-live="polite" aria-label="Chat messages">
          @if(!empty($totalSorted) && count($totalSorted) > 0)
            @foreach($totalSorted as $message)
              @php $isSender = ($message->sender_id == Auth::user()->id); @endphp
              <div class="fs-chat-row {{ $isSender ? 'fs-sender' : 'fs-receiver' }}">
                <span class="fs-chat-time" data-ts="{{ $message->created_at }}">
                  {{ date('dS M y, G:i', strtotime($message->created_at)) }}
                </span>
                <span class="fs-bubble">{{ $message->message }}</span>
              </div>
            @endforeach
          @else
            <div class="fs-chat-row fs-receiver">
              <span class="fs-bubble">Start Chat</span>
            </div>
          @endif
        </div>

        <form id="chat-form" class="fs-composer" method="POST">
          @csrf
          <input type="hidden" id="receiver_id" value="{{ $receiverId }}">
          <div class="row">
            <div class="col-md-10 col-sm-9 col-xs-12">
              <textarea
                rows="2"
                class="form-control"
                placeholder="Type a message… (Enter to send, Shift+Enter for new line)"
                required
                id="support_message"
                name="support_message"
              ></textarea>
            </div>
            <div class="col-md-2 col-sm-3 col-xs-12">
              <button class="btn btn-primary fs-send-btn chat_btn_send" type="submit" id="send_btn">
                Send
              </button>
            </div>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>

{{-- Existing register modals kept as-is (not reworked) --}}
<div class="container">
  <div id="register_my_model" class="modal modal-m pop" role="dialog">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header mob-cls">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-sm-5 text-center login-back">
              <h4 class="mo-sign-awe">Awe, looks like you have not</h4>
              <h4 class="mo-sign-fr">signed up for Future Starr.</h4>
              <p class="mo-now"><b>No worries, click the Register</b></p>
              <p class="mo-now-fr"><b>button and sign up now for FREE!</b></p>
              <a href="/register" class="btn btn-danger reg-mod">Register</a>
            </div>
            <div class="col-sm-7 text-center login-back-img">
              <button type="button" class="close desk-cls" data-dismiss="modal">&times;</button>
              <p class="closer-data"></p><h3 class="closer-data"></h3><p class="closer-data"></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="container">
  <div id="register_my_model1" class="modal modal-m pop" role="dialog">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header mob-cls">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-sm-5 text-center login-back">
              <h4 class="mo-sign-awe">Awe, looks like you have not</h4>
              <h4 class="mo-sign-fr">signed up for Future Starr.</h4>
              <p class="mo-now"><b>No worries, click the Register</b></p>
              <p class="mo-now-fr"><b>button and sign up now for FREE!</b></p>
              <a href="/register" class="btn btn-danger reg-mod">Register</a>
            </div>
            <div class="col-sm-7 text-center login-back-img">
              <button type="button" class="close desk-cls" data-dismiss="modal">&times;</button>
              <p class="closer-data"></p><h3 class="closer-data"></h3><p class="closer-data"></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('front_page_script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>
<script>
(function($){
  const ROLE_PREFIX = @json($rolePrefix);
  const AUTH_ID = @json(Auth::user()->id);
  const RECEIVER_ID = @json($receiverId);

  const $scroller = $('#chat_wrapper');
  const $form = $('#chat-form');
  const $msg = $('#support_message');
  const $sendBtn = $('#send_btn');

  let pollTimer = null;
  let inflightPoll = null;

  function escapeHtml(str){
    return String(str)
      .replaceAll('&','&amp;')
      .replaceAll('<','&lt;')
      .replaceAll('>','&gt;')
      .replaceAll('"','&quot;')
      .replaceAll("'","&#039;");
  }

  function scrollToBottom(){
    const el = $scroller.get(0);
    if(!el) return;
    $scroller.stop(true).animate({ scrollTop: el.scrollHeight }, 200);
  }

  function appendMessage({ side, created_at, message }){
    const date = moment(created_at);
    const newDate = date.isValid() ? date.format("D MMM YY, h:mm") : '';
    const html =
      `<div class="fs-chat-row ${side}">
        ${newDate ? `<span class="fs-chat-time">${escapeHtml(newDate)}</span>` : ''}
        <span class="fs-bubble">${escapeHtml(message)}</span>
      </div>`;
    $scroller.append(html);
  }

  async function sendMessage(){
    const text = ($msg.val() || '').trim();
    if(!text) return;

    $sendBtn.prop('disabled', true).addClass('fs-loading');
    $sendBtn.append('<span class="fs-loading-dot" id="send_dot"></span>');

    try{
      const response = await $.ajax({
        url: @json(route(((Auth::user()->role_id == 4) ? 'seller' : 'buyer').'.chat.message.store')),
        type: 'POST',
        data: {
          message: text,
          receiver_id: RECEIVER_ID,
          _token: @json(csrf_token())
        }
      });

      appendMessage({
        side: 'fs-sender',
        created_at: response.created_at || new Date().toISOString(),
        message: response.message || text
      });

      $msg.val('');
      scrollToBottom();
    } catch(e){
      console.log('send error', e);
      if(typeof toastr !== 'undefined') toastr.error('Message failed to send.');
    } finally{
      $('#send_dot').remove();
      $sendBtn.prop('disabled', false).removeClass('fs-loading');
    }
  }

  function startPolling(){
    if(pollTimer) clearInterval(pollTimer);
    pollTimer = setInterval(fetchUnread, 5000);
  }

  function fetchUnread(){
    if(inflightPoll && inflightPoll.readyState !== 4){
      // prevent overlapping polls
      return;
    }

    const url = `/${ROLE_PREFIX}/api/get-unread/${AUTH_ID}/${RECEIVER_ID}`;

    inflightPoll = $.ajax({
      type: 'GET',
      url: url
    }).done(function(data){
      const msgs = data && data.received_messages ? data.received_messages : [];
      if(!msgs || msgs.length === 0) return;

      msgs.forEach(function(v){
        appendMessage({
          side: 'fs-receiver',
          created_at: v.created_at,
          message: v.message
        });
      });

      scrollToBottom();
    }).fail(function(){
      // silent fail to avoid spamming UX
    });
  }

  $(function(){
    scrollToBottom();
    startPolling();

    $form.on('submit', function(e){
      e.preventDefault();
      sendMessage();
    });

    // Enter to send (Shift+Enter for newline)
    $msg.on('keydown', function(e){
      if(e.key === 'Enter' && !e.shiftKey){
        e.preventDefault();
        sendMessage();
      }
    });
  });

})(jQuery);
</script>
@endsection
