$(document).ready(function() {
    
    // 1. Handle Video Modal
    $('#seller-video').on('click', function(){
        let src = $(this).attr('data-src');
        $('#seller-video-modal video').attr('src', src);
        $('#seller-video-modal').modal('show');
    });

    $(document).on('click', '#vidstop', function() {
        var vid = document.getElementById("my-player");
        if(vid) vid.pause();
    });

    // 2. Handle Stripe Modal (from Session)
    if (typeof openStripeModal !== 'undefined' && openStripeModal === 'true') {
        $('#stripeModal').modal('show');
    }

    // 3. Social Share Popup Logic
    $('.customer.share').on("click", function(e) {
        e.preventDefault();
        var width = 500;
        var height = 400;
        var left = (screen.width - width) / 2;
        var top = (screen.height - height) / 2;
        var url = $(this).attr('href');
        var title = $(this).attr('title') || 'Social Share';
        
        window.open(url, title, 'width=' + width + ',height=' + height + ',top=' + top + ',left=' + left);
    });

    // 4. Live Stream Logic
    const liveUserId = $('#live_page_userid').val();
    if (liveUserId) {
        const webSocket = new WebSocket("wss://futurestarr.com:3002");
        let peerConn;

        webSocket.onmessage = (event) => {
            handleSignaling(JSON.parse(event.data));
        };

        function handleSignaling(data) {
            if (data.type === "offer") {
                peerConn.setRemoteDescription(data.offer);
                createAnswer();
            } else if (data.type === "candidate") {
                peerConn.addIceCandidate(data.candidate);
            }
        }

        function createAnswer() {
            peerConn.createAnswer((answer) => {
                peerConn.setLocalDescription(answer);
                sendData({ type: "send_answer", answer: answer });
            }, error => console.error(error));
        }

        function sendData(data) {
            data.username = liveUserId;
            webSocket.send(JSON.stringify(data));
        }

        function joinCall() {
            $('.user_live').show();
            const config = { 
                iceServers: [{ urls: "stun:stun.l.google.com:19302" }] 
            };
            peerConn = new RTCPeerConnection(config);
            
            peerConn.onaddstream = (e) => {
                document.getElementById("remote-video-stream-view").srcObject = e.stream;
            };
            
            peerConn.onicecandidate = (e) => {
                if (e.candidate) sendData({ type: "send_candidate", candidate: e.candidate });
            };
            
            sendData({ type: "join_call" });
        }
        
        // Start joining after 3 seconds
        setTimeout(joinCall, 3000);
    }
});

