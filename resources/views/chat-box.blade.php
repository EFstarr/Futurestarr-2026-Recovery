{{-- Chat widget partial (2026 compliant): NO @vite here. Keep app-v2 in the layout only. --}}
{{-- This partial is legacy-HTML + legacy-jQuery driven. We isolate scripts for controlled loading. --}}

{{-- 1) Styles: move to app-v2 where possible; keep legacy CSS temporarily if required --}}
@once
    {{-- TEMP keep: legacy emoji CSS (migrate into app-v2 later) --}}
    <link rel="stylesheet" href="{{ asset('assets/css/emojionearea.min.css') }}">
@endonce

{{-- 2) Audio: keep; add preload + accessible controls --}}
<audio id="chat-alert-sound" preload="auto" class="d-none" aria-hidden="true">
    <source src="{{ asset('sound/zapsplat_musical.mp3') }}" type="audio/mpeg" />
</audio>

{{-- 3) Chat container: remove inline style; use utility class for hidden --}}
<div id="chat_box" class="chat_box pull-right chat_data_commu d-none" data-fs-component="chat-box">
    <div class="row">
        <div class="col-xs-12 col-md-12">
            <div class="panel panel-default">
                <div class="card-header msg_head">
                    <div class="d-flex bd-highlight">
                        <div class="img_cont"></div>

                        <div class="user_info main_chat">
                            <span><i class="chat-user"></i></span>
                        </div>

                        <div class="video_cam">
                            {{-- Use buttons (a11y + prevents accidental navigation); JS hooks stay the same --}}
                            <button type="button" class="btn btn-link p-0" data-toggle="modal" onclick="startCall()" aria-label="Start video call">
                                <i class="fa fa-video-camera" aria-hidden="true"></i>
                            </button>
                            <button type="button" class="btn btn-link p-0" data-toggle="modal" onclick="audioStartCall()" aria-label="Start audio call">
                                <i class="fa fa-phone" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <button type="button" class="action_menu_btn" id="action_menu_btn" data-id="" aria-label="Open chat menu">
                        <i class="fas fa-ellipsis-v" aria-hidden="true"></i>
                    </button>

                    <div class="action_menu" role="menu" aria-label="Chat actions">
                        <ul>
                            <li role="none">
                                <a role="menuitem" href="{{ route('contact-us.index') }}" target="_blank" rel="noopener" aria-label="Customer care">
                                    <i class="fas fa-user-circle" aria-hidden="true"></i> Customer care
                                </a>
                            </li>

                            <li class="profile_link" role="none">
                                <a role="menuitem" target="_blank" rel="noopener" href="javascript:void(0);">
                                    <i class="fas fa-user-circle" aria-hidden="true"></i> View profile
                                </a>
                            </li>

                            <li role="none">
                                <a role="menuitem" href="javascript:void(0);" data-userid="" id="add-fav-user">
                                    <i class="fas fa-users" aria-hidden="true"></i> Add as super star
                                </a>
                            </li>

                            <li role="none">
                                <a role="menuitem" href="javascript:void(0);" data-toggle="modal" data-target="#deleteusermodel" class="deleteusermodel">
                                    <i class="fa fa-trash" aria-hidden="true"></i> Delete
                                </a>
                            </li>

                            <li role="none">
                                <a role="menuitem" href="javascript:void(0);" class="close-chat" data-id="">
                                    <i class="fas fa-remove" aria-hidden="true"></i> Close tab
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="panel-body chat-area" aria-live="polite" aria-label="Chat messages"></div>

                <div class="panel-footer">
                    <div class="lascall"></div>

                    <div class="input-group form-controls" style="min-height: 70px;">
                        <label class="sr-only" for="inputEmoji">Message</label>
                        <textarea
                            id="inputEmoji"
                            class="form-control input-sm chat_input inputEmoji emoji-for-footer"
                            placeholder="Write your message here..."
                            rows="1"
                        ></textarea>

                        <span class="input-group-btn">
                            <button
                                class="btn btn-primary btn-sm btn-chat"
                                type="button"
                                data-to-user=""
                                data-status=""
                                data-useremail=""
                                disabled
                            >
                                <i class="fa fa-paper-plane" aria-hidden="true"></i>
                                Send
                            </button>
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <input type="hidden" id="to_user_id" value="" />
</div>

{{-- Delete user modal --}}
<div
    class="modal fade"
    id="deleteusermodel"
    role="dialog"
    data-keyboard="false"
    data-backdrop="static"
    style="z-index: 9999 !important;"
    aria-modal="true"
>
    <div class="modal-dialog">
        <form>
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">×</button>
                    <h4 class="modal-title">User Name</h4>
                </div>

                <div class="modal-body">
                    <div class="centered-modal-body">
                        <div>
                            <h4>Are you sure you want to delete this user?</h4>
                            <button type="button" class="btn btn-danger bydc" data-userid="" data-dismiss="modal">Yes</button>
                            <button type="button" class="btn btn-default btn-d" data-dismiss="modal">No</button>
                        </div>
                    </div>
                    <div class="modal-footer-awards"></div>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- 4) Legacy scripts: DO NOT hard-load here in 2026.
     Instead, register them for the app-v2 legacy loader to load once, safely.
     This prevents double-init under Inertia navigation. --}}
@push('legacy:scripts')
    {{-- Emoji area depends on jQuery (ensure jQuery is loaded globally in legacy boot if needed) --}}
    <script>
        window.__fsLegacy = window.__fsLegacy || {};
        window.__fsLegacy.chat = window.__fsLegacy.chat || {};
        window.__fsLegacy.chat.scripts = [
            @json(asset('assets/js/jquery.emojiarea.js')),
            @json(asset('assets/js/emojionearea.min.js')),
            @json(url('assets/admin/plugins/moment/moment.min.js')), // prefer relative; avoid hard-coded domain
        ];
    </script>
@endpush
