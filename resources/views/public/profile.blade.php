--- a/resources/views/public/profile.blade.php
+++ b/resources/views/public/profile.blade.php
@@
 @extends('layouts.talent')
 
 @section('title', ($user['username'] ?? 'Profile') . ' | Future Starr')
 
 @section('content')
 @php
@@
   $authedId = $isAuthed ? Auth::id() : null;
 @endphp
 
-@vite(['resources/css/pages/public-profile.css', 'resources/js/pages/public-profile.js'])
+{{-- app-v2 ONLY: this page boots via modules in resources/js/app-v2.js --}}
+{{-- Ensure layouts.talent includes @vite(['resources/css/app-v2.css','resources/js/app-v2.js']) --}}
 
 <div class="fs-profile"
+     data-module="public-profile"
+     data-profile-id="{{ $user['id'] ?? '' }}"
+     data-is-authed="{{ $isAuthed ? '1' : '0' }}"
+     data-authed-id="{{ $authedId ?? '' }}"
+>
   {{-- HERO / BANNER --}}
   <section class="fs-hero" style="background-image:url('{{ $bannerUrl }}');">
@@
             <div class="fs-actions">
               @if($isAuthed)
-                <button class="btn btn-primary" type="button" data-toggle="modal" data-target="#sendMessageModal">
+                <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#sendMessageModal">
                   Message
                 </button>
 
-                <button class="btn btn-outline-light" type="button" data-toggle="modal" data-target="#riderModal">
+                <button class="btn btn-outline-light" type="button" data-bs-toggle="modal" data-bs-target="#riderModal">
                   Riders
                 </button>
 
                 @if(!empty($seller_service))
-                  <button class="btn btn-outline-light" type="button" data-toggle="modal" data-target="#serviceModal">
+                  <button class="btn btn-outline-light" type="button" data-bs-toggle="modal" data-bs-target="#serviceModal">
                     Submit Price Quote
                   </button>
                 @endif
               @else
-                <button class="btn btn-primary" type="button" data-toggle="modal" data-target="#register_my_model">
+                <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#register_my_model">
                   Message
                 </button>
-                <button class="btn btn-outline-light" type="button" data-toggle="modal" data-target="#register_my_model">
+                <button class="btn btn-outline-light" type="button" data-bs-toggle="modal" data-bs-target="#register_my_model">
                   Riders
                 </button>
               @endif
             </div>
           </div>
         </div>
@@
           @if($isLive && $viewerStreamId)
             <div
               class="fs-live"
+              data-module="webrtc-calls"
               data-live="1"
               data-stream-id="{{ $viewerStreamId }}"
               data-ws-url="{{ config('app.fs_stream_ws', 'wss://futurestarr.com:3002') }}"
               data-viewcount-url="{{ route('stream-visitor') }}"
               data-comment-url="{{ route('liveviewer-Comment') }}"
               data-csrf="{{ csrf_token() }}"
             >
@@
               <div class="fs-live__chat">
                 <textarea id="fsLiveComment" class="form-control" rows="3" placeholder="Say something…"></textarea>
                 <button id="fsLiveSend" class="btn btn-danger btn-block" type="button">Send</button>
                 <small class="text-muted d-block mt-2">Live chat is rate-limited. Be respectful.</small>
               </div>
             </div>
@@
       <div class="fs-panel">
@@
         <div class="fs-panel__head fs-panel__head--row">
           <h2 class="fs-panel__title">{{ $displayName ?: 'Talent' }} — Products</h2>
@@
         <div class="fs-panel__body">
           @if(!empty($talents) && count($talents) > 0)
             <div class="fs-products" id="fsProductsGrid">
               @foreach($talents as $talent)
@@
                 <article class="fs-product" data-title="{{ strtolower($title) }}">
                   <a class="fs-product__media" href="{{ $url }}">
@@
                   </a>
@@
                 </article>
               @endforeach
             </div>
           @else
@@
       <div class="fs-panel">
@@
         <div class="fs-panel__body">
           @if(!empty($socialBuzzList) && count($socialBuzzList) > 0)
             <div class="fs-feed">
               @foreach($socialBuzzList as $post)
@@
                 <article class="fs-post" id="post-{{ $postId }}">
@@
                   <div class="fs-post__actions">
                     @if(!empty($check) && $check === true)
-                      <button class="btn btn-sm btn-outline-secondary" type="button" data-toggle="modal" data-target="#commentModal-{{ $postId }}">
+                      <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#commentModal-{{ $postId }}">
                         Comments ({{ count($post->getSocialBuzzComments ?? []) }})
                       </button>
 
-                      <button class="btn btn-sm btn-outline-secondary" type="button" data-toggle="modal" data-target="#shareModal-{{ $postId }}">
+                      <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#shareModal-{{ $postId }}">
                         Share
                       </button>
 
                       <button class="btn btn-sm btn-danger" type="button"
-                        @if($productLink) data-toggle="modal" data-target="#purchaseModal-{{ $postId }}" @else disabled @endif>
+                        @if($productLink) data-bs-toggle="modal" data-bs-target="#purchaseModal-{{ $postId }}" @else disabled @endif>
                         Purchase
                       </button>
                     @else
-                      <button class="btn btn-sm btn-outline-secondary" type="button" data-toggle="modal" data-target="#register_my_model">
+                      <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#register_my_model">
                         Comments
                       </button>
-                      <button class="btn btn-sm btn-outline-secondary" type="button" data-toggle="modal" data-target="#register_my_model">
+                      <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#register_my_model">
                         Share
                       </button>
-                      <button class="btn btn-sm btn-danger" type="button" data-toggle="modal" data-target="#register_my_model">
+                      <button class="btn btn-sm btn-danger" type="button" data-bs-toggle="modal" data-bs-target="#register_my_model">
                         Purchase
                       </button>
                     @endif
@@
                 {{-- COMMENT MODAL (unique IDs, no collisions) --}}
-                <div class="modal fade" id="commentModal-{{ $postId }}" role="dialog" data-keyboard="false" data-backdrop="static">
+                <div class="modal fade" id="commentModal-{{ $postId }}" role="dialog" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
                   <div class="modal-dialog">
                     <div class="modal-content">
                       <div class="modal-header">
-                        <button type="button" class="close" data-dismiss="modal">&times;</button>
+                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                         <h4 class="modal-title">Leave a comment</h4>
                       </div>
@@
                       <div class="modal-footer">
                         <button class="btn btn-danger" type="button"
                           data-action="save-comment"
                           data-url="{{ route('social-buzz.storeComments') }}"
                           data-post-id="{{ $postId }}"
                           data-csrf="{{ csrf_token() }}"
                         >Save</button>
-                        <button class="btn btn-default" data-dismiss="modal" type="button">Cancel</button>
+                        <button class="btn btn-default" data-bs-dismiss="modal" type="button">Cancel</button>
                       </div>
                     </div>
                   </div>
                 </div>
 
                 {{-- SHARE MODAL --}}
-                <div class="modal fade" id="shareModal-{{ $postId }}" role="dialog" data-keyboard="false" data-backdrop="static">
+                <div class="modal fade" id="shareModal-{{ $postId }}" role="dialog" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
                   <div class="modal-dialog">
                     <div class="modal-content">
                       <div class="modal-header">
-                        <button type="button" class="close" data-dismiss="modal">&times;</button>
+                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                         <h4 class="modal-title">Share</h4>
                       </div>
@@
                       <div class="modal-footer">
-                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
+                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancel</button>
                       </div>
                     </div>
                   </div>
                 </div>
 
                 {{-- PURCHASE MODAL --}}
-                <div class="modal fade" id="purchaseModal-{{ $postId }}" role="dialog" data-keyboard="false" data-backdrop="static">
+                <div class="modal fade" id="purchaseModal-{{ $postId }}" role="dialog" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
                   <div class="modal-dialog">
                     <div class="modal-content">
                       <div class="modal-header">
-                        <button type="button" class="close" data-dismiss="modal">&times;</button>
+                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                         <h4 class="modal-title">Purchase</h4>
                       </div>
@@
                           <div class="text-center">
                             <div class="mb-3">Continue to purchase?</div>
                             <a class="btn btn-danger" href="{{ $productLink }}" target="_blank" rel="noopener">Yes</a>
-                            <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
+                            <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancel</button>
                           </div>
                         @else
                           <div class="text-muted text-center">No product available for purchase.</div>
                         @endif
                       </div>
                       <div class="modal-footer">
-                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
+                        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                       </div>
                     </div>
                   </div>
                 </div>
@@
 {{-- RIDERS MODAL --}}
-<div class="modal fade" id="riderModal" role="dialog">
+<div class="modal fade" id="riderModal" role="dialog" tabindex="-1" aria-hidden="true">
   <div class="modal-dialog">
     <div class="modal-content">
       <div class="modal-header">
-        <button type="button" class="close" data-dismiss="modal">&times;</button>
+        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         <h4 class="modal-title">Riders</h4>
       </div>
@@
         @if(!$isAuthed)
           <div class="text-center">
             <div class="mb-2">Login required.</div>
-            <button class="btn btn-primary" type="button" data-toggle="modal" data-target="#register_my_model" data-dismiss="modal">Sign up / Login</button>
+            <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#register_my_model" data-bs-dismiss="modal">Sign up / Login</button>
           </div>
@@
                   <button
                     id="fsAddRiderBtn"
                     type="button"
                     class="btn btn-danger"
                     data-url="{{ route('public.profile.rider.add') }}"
                     data-to="{{ Crypt::encryptString($user['id']) }}"
                     data-from="{{ $authedId }}"
                     data-csrf="{{ csrf_token() }}"
                   >Save</button>
-                  <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
+                  <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancel</button>
                 </div>
               @endif
             </div>
           @endif
@@
 {{-- SEND MESSAGE MODAL --}}
-<div class="modal fade" id="sendMessageModal" role="dialog">
+<div class="modal fade" id="sendMessageModal" role="dialog" tabindex="-1" aria-hidden="true">
   <div class="modal-dialog">
     <div class="modal-content">
       <div class="modal-header">
-        <button type="button" class="close" data-dismiss="modal">&times;</button>
+        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         <h4 class="modal-title">Send Message</h4>
       </div>
@@
         @if(!$isAuthed)
           <div class="text-center">
             <div class="mb-2">Login required.</div>
-            <button class="btn btn-primary" type="button" data-toggle="modal" data-target="#register_my_model" data-dismiss="modal">Sign up / Login</button>
+            <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#register_my_model" data-bs-dismiss="modal">Sign up / Login</button>
           </div>
@@
       <div class="modal-footer">
         @if($isAuthed && (int)($user['id'] ?? 0) !== (int)$authedId)
           <button
             id="fsSendMessageBtn"
             type="button"
             class="btn btn-danger"
             data-url="{{ route('public.profile.message.send') }}"
             data-to="{{ Crypt::encryptString($user['id']) }}"
             data-from="{{ $authedId }}"
             data-csrf="{{ csrf_token() }}"
           >Send</button>
         @endif
-        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
+        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
       </div>
     </div>
   </div>
 </div>
@@
 {{-- SERVICE MODAL --}}
 @if($isAuthed && !empty($seller_service))
-<div class="modal fade" id="serviceModal" role="dialog">
+<div class="modal fade" id="serviceModal" role="dialog" tabindex="-1" aria-hidden="true">
   <div class="modal-dialog">
     <div class="modal-content">
       <div class="modal-header">
-        <button type="button" class="close" data-dismiss="modal">&times;</button>
+        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         <h4 class="modal-title">Submit Price Quote</h4>
       </div>
@@
       <div class="modal-footer">
-        <button type="button" class="btn btn-danger" data-dismiss="modal">Send</button>
-        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
+        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Send</button>
+        <button type="button" class="btn btn-default" data-bs-dismiss="modal">Cancel</button>
       </div>
     </div>
   </div>
 </div>
 @endif

