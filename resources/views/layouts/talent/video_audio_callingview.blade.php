{{--
    MODERNIZED VIDEO/AUDIO CALL BLADE
    -----------------------------------
    Key Improvements:
    1.  DRY Principle: The four separate modals for audio/video/sender/receiver
        have been combined into ONE reusable modal.
    2.  Modern JavaScript: All inline 'onclick' attributes have been removed
        and replaced with modern 'addEventListener'.
    3.  Centralized State: A 'callState' object now manages all call
        variables, preventing errors.
    4.  Consolidated API: All call status updates (start, reject, end) now
        use the single 'video.call.update' route we created.
    5.  Bug Fixes:
        - Wrapped auth-only inputs in @auth to fix 'property on null' error for guests.
        - Corrected all route name typos (e.g., 'video.callingCancel').
--}}

{{-- 1. Reusable Call Modal Container --}}
<div id="call-container" class="call-modal-container call-modal-hidden">
    <div class="call-modal">
        <p class="call-modal-title" id="call-modal-title">Video Call</p>
        
        {{-- Video Call UI (Shown for video calls) --}}
        <div id="video-ui" class="video-ui-container">
            <video muted id="local-video" class="local-video" autoplay playsinline></video>
            <video id="remote-video" class="remote-video" autoplay playsinline></video>
        </div>

        {{-- Audio Call UI (Shown for audio calls) --}}
        <div id="audio-ui" class="audio-ui-container">
            <img alt="User Avatar" class="audio-call-avatar" id="audio-call-avatar" src="{{ asset('assets/images/profile.png') }}">
            <span class="audio-call-username" id="audio-call-username">Connecting...</span>
        </div>

        {{-- Call Action Buttons --}}
        <div class="call-action-div">
            <button id="toggle-video-btn" class="call-action-btn" title="Toggle Video">
                <i class="fa fa-video-camera"></i>
            </button>
            <button id="toggle-mic-btn" class="call-action-btn" title="Toggle Mute">
                <i class="fa fa-microphone"></i>
                <i class="fa fa-microphone-slash" style="display: none;"></i>
            </button>
            <button id="end-call-btn" class="call-action-btn end-call-btn" title="End Call">
                <img class="img-responsive" alt="End Call" src="{{ asset('assets/images/Group_2.png') }}">
            </button>
        </div>
    </div>
</div>

{{-- 2. Container for Incoming Call Popups --}}
<div id="incoming-call-container"></div>

{{-- 3. Container for General Notifications (e.g., "Call Ended") --}}
<div id="notification-container"></div>

{{-- 4. Audio Elements & Hidden User Data --}}
<audio id="ringtone" src="{{ asset('Skype_ring.mp3') }}" preload="auto"></audio>

{{-- This @auth block fixes the 500 error for guest users --}}
@auth
    <input type="hidden" id="current-user-id" value="{{ Auth::id() }}">
    <input type="hidden" id="current-user-name" value="{{ Auth::user()->name }}">
    <input type="hidden" id="current-user-avatar" value="{{ optional(Auth::user())->profile_image ?? asset('assets/images/profile.png') }}">
@endauth


{{-- 5. Optimized JavaScript Module --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    // Exit script if user is not logged in
    const currentUserIdInput = document.getElementById('current-user-id');
    if (!currentUserIdInput) {
        return;
    }

    // ------------------------------------------
    //  1. STATE MANAGEMENT & CONFIGURATION
    // ------------------------------------------
    const callState = {
        peerConnection: null,
        localStream: null,
        isMuted: false,
        isVideoEnabled: true,
        activeCall: false,
        callType: 'video',
        targetUserId: null,
        targetUserName: '',
        targetUserAvatar: '',
        currentUser: {
            id: currentUserIdInput.value,
            name: document.getElementById('current-user-name').value,
            avatar: document.getElementById('current-user-avatar').value
        }
    };

    const ICE_SERVERS = {
        iceServers: [{
            urls: [
                "stun:stun.l.google.com:19302",
                "stun:stun1.l.google.com:19302"
            ]
        }]
    };

    const socket = new WebSocket("wss://futurestarr.com:3002");

    // ------------------------------------------
    //  2. DOM ELEMENT SELECTORS
    // ------------------------------------------
    const elems = {
        callContainer: document.getElementById('call-container'),
        callTitle: document.getElementById('call-modal-title'),
        videoUI: document.getElementById('video-ui'),
        audioUI: document.getElementById('audio-ui'),
        localVideo: document.getElementById('local-video'),
        remoteVideo: document.getElementById('remote-video'),
        audioAvatar: document.getElementById('audio-call-avatar'),
        audioUsername: document.getElementById('audio-call-username'),
        toggleMicBtn: document.getElementById('toggle-mic-btn'),
        toggleVideoBtn: document.getElementById('toggle-video-btn'),
        endCallBtn: document.getElementById('end-call-btn'),
        ringtone: document.getElementById('ringtone'),
        notificationContainer: document.getElementById('notification-container'),
        incomingCallContainer: document.getElementById('incoming-call-container'),
    };

    // ------------------------------------------
    //  3. EVENT LISTENERS
    // ------------------------------------------
    socket.onmessage = (event) => handleSignaling(JSON.parse(event.data));
    socket.onopen = () => {
        console.log("WebSocket connection established.");
        sendSignal({ type: "store_user" }); // Announce user's presence
    };

    elems.toggleMicBtn.addEventListener('click', toggleMute);
    elems.toggleVideoBtn.addEventListener('click', toggleVideo);
    elems.endCallBtn.addEventListener('click', () => endCall('ended'));

    // ** IMPORTANT **
    // You must now call `startCall` from your chat.js or other files.
    // Example: document.getElementById('my-video-call-btn').onclick = () => startCall('video', 123, 'John Doe', 'avatar.png');
    // Example: document.getElementById('my-audio-call-btn').onclick = () => startCall('audio', 123, 'John Doe', 'avatar.png');

    // ------------------------------------------
    //  4. CORE WEBRTC & CALL LOGIC
    // ------------------------------------------

    /**
     * Public function to initiate a call.
     * This is now called from your main chat UI.
     */
    window.startCall = async (type, targetId, targetName, targetAvatar) => {
        if (callState.activeCall) {
            return showNotification("You are already in a call.", "error");
        }
        
        callState.callType = type;
        callState.targetUserId = targetId;
        callState.targetUserName = targetName;
        callState.targetUserAvatar = targetAvatar;
        
        try {
            await setupMedia(type);
            await createPeerConnection();
            
            const offer = await callState.peerConnection.createOffer();
            await callState.peerConnection.setLocalDescription(offer);
            
            sendSignal({ type: 'store_offer', offer: offer });
            updateCallAPI('initiated', 1); // 1 = calling
            showCallUI(callState.currentUser, 'Calling');

        } catch (error) {
            console.error("Error starting call:", error);
            showNotification("Could not access camera or microphone.", "error");
            cleanupCall();
        }
    }

    async function setupMedia(type) {
        const constraints = {
            video: type === 'video',
            audio: true
        };
        callState.localStream = await navigator.mediaDevices.getUserMedia(constraints);
        elems.localVideo.srcObject = callState.localStream;
    }

    async function createPeerConnection() {
        callState.peerConnection = new RTCPeerConnection(ICE_SERVERS);
        
        // Add local stream tracks to the connection
        callState.localStream.getTracks().forEach(track => {
            callState.peerConnection.addTrack(track, callState.localStream);
        });

        // Handle incoming remote stream
        callState.peerConnection.ontrack = (event) => {
            elems.remoteVideo.srcObject = event.streams[0];
        };
        
        callState.peerConnection.onicecandidate = (event) => {
            if (event.candidate) {
                sendSignal({ type: "store_candidate", candidate: event.candidate });
            }
        };
    }

    async function handleSignaling(data) {
        switch (data.type) {
            case "offer":
                callState.targetUserId = data.username;
                callState.callType = data.callType || 'video'; // Default to video
                showIncomingCallUI(data);
                
                await setupMedia(callState.callType);
                await createPeerConnection();
                await callState.peerConnection.setRemoteDescription(new RTCSessionDescription(data.offer));
                break;
            case "answer":
                await callState.peerConnection.setRemoteDescription(new RTCSessionDescription(data.answer));
                break;
            case "candidate":
                if (callState.peerConnection) {
                    await callState.peerConnection.addIceCandidate(new RTCIceCandidate(data.candidate));
                }
                break;
            case "call_ended":
                cleanupCall("Call ended by user.");
                break;
            case "call_rejected":
                cleanupCall("Call was declined.");
                break;
        }
    }
    
    async function acceptCall() {
        if (callState.activeCall) {
            sendSignal({ type: "reject_call" });
            return;
        }
        
        elems.incomingCallContainer.innerHTML = '';
        elems.ringtone.pause();
        
        const answer = await callState.peerConnection.createAnswer();
        await callState.peerConnection.setLocalDescription(answer);
        
        sendSignal({ type: 'send_answer', answer: answer });
        updateCallAPI('answered', 2); // 2 = connected
        showCallUI(callState.currentUser, 'Connected');
    }
    
    function endCall(reason = 'ended') {
        const signalType = (reason === 'ended') ? 'end_call' : 'reject_call';
        const apiStatus = (reason === 'ended') ? 4 : 3; // 4=ended, 3=rejected
        
        updateCallAPI(reason, apiStatus);
        
        // Only send signal if we have a target
        if (callState.targetUserId) {
            sendSignal({ type: signalType });
        }
        
        cleanupCall(`Call ${reason}.`);
    }

    function cleanupCall(message = null) {
        if (callState.localStream) {
            callState.localStream.getTracks().forEach(track => track.stop());
        }
        if (callState.peerConnection) {
            callState.peerConnection.close();
        }
        
        callState.peerConnection = null;
        callState.localStream = null;
        callState.activeCall = false;
        callState.targetUserId = null;

        elems.callContainer.classList.add('call-modal-hidden');
        elems.ringtone.pause();
        elems.incomingCallContainer.innerHTML = '';
        
        if (message) {
            showNotification(message, "info");
        }
    }

    // ------------------------------------------
    //  5. UI & UTILITY FUNCTIONS
    // ------------------------------------------

    function showCallUI(user, statusText) {
        callState.activeCall = true;
        elems.callContainer.classList.remove('call-modal-hidden');
        
        if (callState.callType === 'video') {
            elems.callTitle.textContent = `Video Call - ${statusText}`;
            elems.videoUI.style.display = 'block';
            elems.audioUI.style.display = 'none';
            elems.toggleVideoBtn.style.display = 'inline-block';
        } else {
            elems.callTitle.textContent = `Audio Call - ${statusText}`;
            elems.videoUI.style.display = 'none';
            elems.audioUI.style.display = 'block';
            elems.toggleVideoBtn.style.display = 'none';
            
            // Populate audio UI
            elems.audioAvatar.src = callState.targetUserAvatar || '{{ asset('assets/images/profile.png') }}';
            elems.audioUsername.textContent = callState.targetUserName || 'Connecting...';
        }
    }
    
    function showIncomingCallUI(data) {
        elems.ringtone.play();
        const notificationHTML = `
            <div class="incoming-call-notice">
                <p>${data.callerName || 'Someone'} is ${data.callType || 'video'} calling...</p>
                <button id="accept-call-btn" class="call-action-btn">Accept</button>
                <button id="reject-call-btn" class="call-action-btn end-call-btn">Decline</button>
            </div>
        `;
        elems.incomingCallContainer.innerHTML = notificationHTML;
        document.getElementById('accept-call-btn').addEventListener('click', acceptCall);
        document.getElementById('reject-call-btn').addEventListener('click', () => endCall('rejected'));
    }

    function toggleMute() {
        callState.isMuted = !callState.isMuted;
        callState.localStream.getAudioTracks()[0].enabled = !callState.isMuted;
        
        elems.toggleMicBtn.querySelector('.fa-microphone').style.display = callState.isMuted ? 'none' : 'inline';
        elems.toggleMicBtn.querySelector('.fa-microphone-slash').style.display = callState.isMuted ? 'inline' : 'none';
    }

    function toggleVideo() {
        if (callState.callType !== 'video') return;
        callState.isVideoEnabled = !callState.isVideoEnabled;
        callState.localStream.getVideoTracks()[0].enabled = callState.isVideoEnabled;
    }

    function showNotification(message, type = "info") {
        const notif = document.createElement('div');
        notif.className = `notification-bubble notification-${type}`;
        notif.textContent = message;
        elems.notificationContainer.appendChild(notif);
        setTimeout(() => notif.remove(), 5000);
    }
    
    // ------------------------------------------
    //  6. API & SIGNALING
    // ------------------------------------------

    function sendSignal(data) {
        if (!callState.currentUser.id) return; // Don't send if no user
        data.username = callState.currentUser.id;
        data.callerName = callState.currentUser.name;
        data.callType = callState.callType;
        data.target = callState.targetUserId;
        socket.send(JSON.stringify(data));
    }

    /**
     * Updates the backend via AJAX about the call status.
     * This single function replaces all the old, separate AJAX calls.
     */
    function updateCallAPI(statusMessage, statusCode) {
        if (!callState.targetUserId) return; // Don't send API update for a failed call start

        const data = {
            _token: "{{ csrf_token() }}",
            sender_id: callState.currentUser.id,
            receiver_id: callState.targetUserId,
            status: statusCode, // e.g., 1, 2, 3, 4
            status_type: statusMessage, // e.g., 'calling', 'answered', 'rejected'
            type: callState.callType
        };

        fetch("{{ route('video.call.update') }}", {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => console.log('API Update Success:', data))
        .catch(error => console.error('API Update Error:', error));
    }
});
</script>
@endpush