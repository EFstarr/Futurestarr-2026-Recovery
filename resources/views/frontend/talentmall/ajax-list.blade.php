@if(count($talents) > 0)
  @foreach($talents as $talent)
  <li class="design web photography grid-item wow fadeInUp last-paragraph-no-margin">
    <figure>
      @php
          $defaultImage = asset('assets/images/star-logo.png');
          $mediaPath = $talent->commercialMedia[0]->image_path ?? $talent->sampleMedia[0]->image_path ?? null;
          $allowedImages = ['image/jpeg', 'image/png', 'image/gif', 'image/bmp', 'image/svg+xml'];
          $allowedVideos = ['mp4', 'ogv', 'mkv'];
          $allowedAudios = ['mp3', 'mpeg'];

          $contentType = null;
          $extension = null;

          if ($mediaPath && file_exists(public_path($mediaPath))) {
              $extension = strtolower(pathinfo($mediaPath, PATHINFO_EXTENSION));
              $contentType = mime_content_type(public_path($mediaPath));
          }
      @endphp

      @if(in_array($extension, $allowedVideos))
          <video muted autoplay loop controls style="width: 100%;">
              <source src="{{ asset($mediaPath) }}" type="video/{{ $extension === 'mkv' ? 'x-matroska' : ($extension === 'ogv' ? 'ogg' : 'mp4') }}">
              Your browser does not support HTML5 video.
          </video>
      @elseif(in_array($extension, $allowedAudios))
          <audio controls style="width: 100%;">
              <source src="{{ asset($mediaPath) }}" type="audio/mpeg">
              Your browser does not support HTML5 audio.
          </audio>
      @elseif(in_array($contentType, $allowedImages))
          <a href="javascript:void(0);" class="cursor position-relative">
              <img class="optional_video_live{{ $talent['getUserData']['id'] }}" alt="productInfo" src="{{ asset($mediaPath) }}" style="width: 100%;">
              @php $liveCount = 0; @endphp
              @foreach($livestream_data_get as $livestream)
                  @if($livestream->user_id == $talent['getUserData']['id'] && $livestream->status == 1)
                      @php $liveCount++; @endphp
                      <div class="user_live{{ $talent['getUserData']['id'] }}" style="display: none; position: absolute; padding: 0 6px; background-color: #ef174f; border-radius: 2px; text-transform: uppercase; left:5px; top:5px; color: white; font-weight: 600;">Live</div>
                      <video class="remote-video-stream-view{{$livestream->user_id}}" autoplay style="min-height: 16vw; width: 95%;"></video>
                      <input type="hidden" value="{{ $livestream->user_id }}" class="live_page_userid">
                      <input type="hidden" class="loop_stream_count" value="{{ $liveCount }}">
                  @endif
              @endforeach
          </a>
      @else
          @php
              $sampleImagePath = 'assets/images/star-logo.png';
              if (!empty($talent->sampleMedia[0]->image_path) && file_exists(public_path($talent->sampleMedia[0]->image_path))) {
                  $sampleContentType = mime_content_type(public_path($talent->sampleMedia[0]->image_path));
                  if(in_array($sampleContentType, $allowedImages)) {
                      $sampleImagePath = $talent->sampleMedia[0]->image_path;
                  }
              }
          @endphp
          <a href="javascript:void(0);" class="cursor">
              <img src="{{ asset($sampleImagePath) }}" alt="productInfo" style="width: 100%;">
          </a>
      @endif

      <figcaption class="bg-white p-3 border border-top-0">
        <div class="portfolio-hover-main">
          <div class="portfolio-hover-box">
            <div class="portfolio-hover-content position-relative text-left">
              <a href="{{ route('talent.productInfo', $talent->slug )}}">
                <span class="line-height-normal font-weight-600 text-small margin-5px-bottom text-extra-dark-gray display-block pro-tit">{{ $talent->title }}</span>
              </a>
              <p class="text-medium-gray text-extra-small mb-0 pro-info">{{ Str::limit($talent->product_info,35) }}</p>
              <p class="d-flex justify-content-between text-primary pt-1 mt-2 pro-pri">
                <strong>${{ $talent->price }}</strong>
                <a class="pro-more text-uppercase text-small" href="{{ route('talent.productInfo', $talent->slug )}}">View more <i class="fa fa-arrow-right"></i></a>
              </p>
              <p class="trophy-cust">
                @for($i = 1; $i <= 5; $i++)
                  <i class="fa fa-trophy {{ $talent->get_talent_awards_count >= $i ? 'gold' : 'grey' }}"></i>
                @endfor
                <span class="cmt-count">({{ $talent->get_talent_awards_count }})</span>
                <a class="moreless-button" data-id="{{$talent->id}}" href="javascript:void(0)">Read more</a>
                <p class="moretext{{$talent->id}}" style="display: none; margin-top: 30px; text-align: justify;">{{$talent->product_info}}</p>
              </p>
            </div>
          </div>
        </div>
      </figcaption>
    </figure>
  </li>
  @endforeach
@endif
   @foreach($talents as $talent)
   <li class="design web photography grid-item wow fadeInUp last-paragraph-no-margin">                              
      <figure>

                                 @if(!empty($talent->commercialMedia[0]->image_path))
                                 @php 
                                    $video = explode(".",$talent->commercialMedia[0]->image_path) 
                                 @endphp
                                  
                                 @if(strtolower(end($video)) =="mp4" || strtolower(end($video)) =="ogv")

                                    <video muted autoplay loop id="my-player" poster=""  controls>
                                       <source src="{{asset($talent->commercialMedia[0]->image_path)}}" type="video/mp4">
                                       <source src="{{asset($talent->commercialMedia[0]->image_path)}}" type="video/oggy">
                                       Your browser does not support
                                       HTML5 video.
                                    </video>

                                 @endif

                                 @if(strtolower(end($video)) =="mkv")

                                    <video muted autoplay loop id="my-player" poster=""  controls>
                                       <source src="{{asset($talent->commercialMedia[0]->image_path)}}" type="video/x-matroska">
                                       <source src="{{asset($talent->commercialMedia[0]->image_path)}}" type="video/x-matroska">
                                       Your browser does not support
                                       HTML5 video.
                                    </video>

                                 @endif

                                 @if(strtolower(end($video)) =="mp3" || strtolower(end($video)) =="mpeg")
                                    <video muted autoplay loop poster="{{asset('assets/images/talent-mall/audio-bg.png')}}"  controls>
                                       <source src="{{asset($talent->commercialMedia[0]->image_path)}}" type="video/mp3">
                                       <source src="{{asset($talent->commercialMedia[0]->image_path)}}" type="video/ogg">
                                       Your browser does not support
                                       HTML5 mp3.
                                    </video>
                                 @endif

                                 @if(strtolower(end($video)) =="png" || strtolower(end($video)) =="jpg" || strtolower(end($video)) =="jpeg")
                                 @if(file_exists($talent->commercialMedia[0]->image_path))
                                  
                                    @php 
                                        $image = $talent->commercialMedia[0]->image_path 
                                    @endphp
                                 @else
                                      
                                      @php  $image = 'assets/images/star-logo.png'; @endphp
                                 @endif
                                  <a href="javascript:void(0);"  class="cursor">
                                    <img class="optional_video_live{{ $talent['getUserData']['id'] }}" alt="productInfo" src="{{ asset($image)}}"/>
                                    @php
                                      $count = 0; //Initialize variable
                                    @endphp
                                    @foreach($livestream_data_get as $livestream_data)
                                       @if( ($livestream_data->user_id == $talent['getUserData']['id']) && ($livestream_data->status == 1))
                                       @php
                                         $count ++;
                                       @endphp
                                      
                                       <div class="user_live{{ $talent['getUserData']['id'] }}" style="display: none; position: absolute;padding: 0px 6px;background-color: #ef174f;border-radius: 2px;text-transform: uppercase;left:5px;top:5px;color: white;font-weight: 600;">Live</div>
                                      <video style="min-height: 16vw!important; width: 95%;" class="remote-video-stream-view{{$livestream_data->user_id}}" autoplay>
                                      </video>
                                      <input type="hidden" value="{{ $livestream_data->user_id }}" class="live_page_userid">
                                       <input type="hidden" class="loop_stream_count" value="{{($count)}}" name="">
                                       
                                      
                                      @endif
                                    @endforeach

                                 </a>
                                 @endif

                                 @elseif(!empty($talent->sampleMedia[0]->image_path))

                                 @php
                                 $allowedMimeTypes = ['image/jpeg','image/gif','image/png','image/bmp','image/svg+xml'];
                                 $contentType = mime_content_type($talent->sampleMedia[0]->image_path);
                                 if(in_array($contentType, $allowedMimeTypes) && file_exists($talent->sampleMedia[0]->image_path))
                                 {
                                    $imagePath = $talent->sampleMedia[0]->image_path;       
                                 } 
                                 else 
                                 {
                                    $imagePath= 'assets/images/star-logo.png';       
                                 }
                                 @endphp

                                 <div class="portfolio-img bg-extra-dark-gray position-relative text-center overflow-hidden border border-bottom-0">
                                    <a href="javascript:void(0);"  class="cursor">
                                      <img src="{{ asset($imagePath)}}" alt="productInfo"/>
                                    </a>
                                 </div>
                                 @else 

                                 <div class="portfolio-img bg-extra-dark-gray position-relative text-center overflow-hidden border border-bottom-0">
                                    <a href="javascript:void(0);"  class="cursor">
                                    <img src="{{ asset('assets/images/star-logo.png')}}" alt="logo"/>
                                    </a>
                                 </div>
                                 @endif
                                 <figcaption class="bg-white p-3 border border-top-0">
                                    <div class="portfolio-hover-main">
                                       <div class="portfolio-hover-box">
                                          <div class="portfolio-hover-content position-relative text-left">
                                             <a href="{{ route('talent.productInfo', $talent->slug )}}" >
                                             <span  class="line-height-normal font-weight-600 text-small margin-5px-bottom text-extra-dark-gray display-block pro-tit">{{$talent->title}}
                                             </span>
                                             </a>
                                             <p  class="text-medium-gray text-extra-small mb-0 pro-info">{{ Str::limit($talent->product_info,35) }}
                                             </p>
                                             <p class="d-flex justify-content-between text-primary pt-1 mt-2 pro-pri"><strong>${{$talent->price}}</strong>   
                                                <a class="pro-more" href="{{ route('talent.productInfo', $talent->slug )}}" class="text-uppercase text-small">View more <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
                                             </p>
                                             <p class="trophy-cust">
                                                <i class="fa fa-trophy {{ $talent->get_talent_awards_count >= 1 ? 'gold' : 'grey' }}" aria-hidden="true"></i>
                                                <i class="fa fa-trophy {{ $talent->get_talent_awards_count >= 2 ? 'gold' : 'grey' }}" aria-hidden="true"></i>
                                                <i class="fa fa-trophy {{ $talent->get_talent_awards_count >= 3 ? 'gold' : 'grey' }}" aria-hidden="true"></i>
                                                <i class="fa fa-trophy {{ $talent->get_talent_awards_count >= 4 ? 'gold' : 'grey' }}" aria-hidden="true"></i>
                                                <i class="fa fa-trophy {{ $talent->get_talent_awards_count >= 5 ? 'gold' : 'grey' }}" aria-hidden="true"></i>
                                                <span class="cmt-count">({{$talent->get_talent_awards_count}})</span>

                                               <!--  <a class="pro-more" style="float: right;" href="javascript:void(0);" data-toggle="modal" data-target="#myModal-desc" class="text-uppercase text-small">Read more <i class="fa fa-arrow-right" aria-hidden="true"></i></a> -->
                                               <a class="moreless-button" data-id="{{$talent->id}}" href="javascript: void(0)">Read more</a>
                                                <p style="display: none;margin-top: 30px; text-align: justify;" class="moretext{{$talent->id}}">{{$talent->product_info}}</p>
                                             </p>
                                          </div>
                                       </div>
                                    </div>
                                 </figcaption>
                              </figure>
@endforeach
@endif
<script>
   $(document).ready(function() 
   {
       //const live_page_userid = $('#live_page_userid').val();
      
       // Start Live Page View Code
         
      const webSocketstreamview = new WebSocket("wss://futurestarr.com:3000");

    webSocketstreamview.onmessage = (event) => {
        handleSignallingDatastreamview(JSON.parse(event.data))
    }

function handleSignallingDatastreamview(data) 
{
    switch (data.type) 
    {
        case "offer":
             // console.log(data.offer,'offer')
            peerConnstreamview.setRemoteDescription(data.offer)
            createAndSendAnswerstreamview()
            break
        case "candidate":
             // console.log(data.candidate,'candidate')
            peerConnstreamview.addIceCandidate(data.candidate)
    }
}

function createAndSendAnswerstreamview () 
{
    peerConnstreamview.createAnswer((answer) => {
        peerConnstreamview.setLocalDescription(answer)
        sendDatastreamview({
            type: "send_answer",
            answer: answer
        })
    }, error => {
        console.log(error)
    })
}

function sendDatastreamview(data) 
{
     data.username = username;
    webSocketstreamview.send(JSON.stringify(data));
}


let localStreamstreamview
let peerConnstreamview

function joinCallstreamview() 
{
    var live_page_userid_new = $(".live_page_userid");

       console.log($(live_page_userid_new[0]).val(),'new data');
        //var arrayids = [];
      for(var i = 0; i < live_page_userid_new.length; i++) 
         {
            var ids = $(live_page_userid_new[i]).val();

              // var obj = {};
              // obj.username = ids
              // arrayids.push(obj);

            $(".optional_video_live"+ids).hide();
            $(".user_live"+ids).show();
           
            console.log(ids,'get ids username');
            username = ids;
         }
    // console.log(arrayids,"username get")

    let configuration = {
            iceServers: [
                {
                    "urls": ["stun:stun.l.google.com:19302", 
                    "stun:stun1.l.google.com:19302", 
                    "stun:stun2.l.google.com:19302"]
                }
            ]
        }
    peerConnstreamview = new RTCPeerConnection(configuration)
    //peerConn.addStream(localStream)

    peerConnstreamview.onaddstream = (e) => {
                
                for(var i = 0; i < live_page_userid_new.length; i++) 
                {
                  var remoteStream = e.stream;
                  const videoEle = $('.remote-video-stream-view'+username)[i];
                  videoEle.srcObject = remoteStream;
                }
               console.log(remoteStream,"remote Stream set");
              // document.getElementById("remote-video-stream-view").srcObject = e.stream
                
               
         };

    peerConnstreamview.onicecandidate = ((e) => {
            if (e.candidate == null)
                return
            
            sendDatastreamview({
                type: "send_candidate",
                candidate: e.candidate
            })
        })

        sendDatastreamview({ type: "join_call" })

         peerConnstreamview.canTrickleIceCandidates = () => {
            console.log('connected stream');
        }
}
          
 setTimeout(joinCallstreamview, 3000);
      // End Live Page View code


     $('#customRange1, [id^="checkbox"], [id^="star-check"]').change(function(){ 
      console.log('Yes check checkbox Set');
      var hasClass = $("#talent_list").hasClass('talent_list');
      if(hasClass) 
      {
         $("#talent_list").removeClass('talent_list');
      }
      var getid = $(this).data('cat-id');
      var hasClass = $('#list-checkbox'+getid).hasClass('custom-active-talent-li');
      if(hasClass == true) 
      {
          $('#list-checkbox'+getid).removeClass('custom-active-talent-li');
      }
      var price = $("#customRange1").val();
      $("#priceValue").text(price);
      var category = [];
   
      $('[id^="checkbox"]:checked').each(function() 
      {
            category.push($(this).data('cat-id'));
            $('#list-checkbox'+$(this).data('cat-id')).addClass('custom-active-talent-li');
      }); 
      var star = [];
        $('[id^="star-check"]:checked').each(function() 
        {
            star.push($(this).data('star'));
        }); 
      var selected_values = category;
      var star_values = star;
      var url = "{!! route('talent.show') !!}";
      $.ajax({
              type: "post",
              url: url,
              data: {
                    "_token": "{{ csrf_token() }}",
                    "price":price,  
                    "categories" : selected_values,
                    "stars" : star_values 
              },
              success: function(response){
                 console.log('talent response', response);
                 if(response) {
                   
                   if(response.customClass == true) {
                     var addClass = 'talent_list';
                     console.log('blank checked');
                   } else {
                     var addClass = '';
                     // $('input:checkbox').removeAttr('checked');
                   
                   }
                   $("#talent_list").html(response.talnets).fadeIn(2000).addClass(addClass);
                   $("#talent_list").addClass(response.customClass);
                   $(".pagination").html(response.load_more);

                 }
              },
              error: function(data){
                  
              }
          });
     });
   });

   $(function()
   {

      $('.moreless-button').click(function() 
         {
            var moreless_id = $(this).data('id');
            console.log(moreless_id,"test");
           $('.moretext'+moreless_id).slideToggle();
           if ($('.moreless-button').text() == "Read more") 
           {
             $(this).text("Read less")
           } 
           else 
           {
             $(this).text("Read more")
           }
         });

      $(document).on('click', '.show_more', function() {
            var talent_id = $(this).attr('id');
            var price = $("#customRange1").val();
            var category = [];
            $('[id^="checkbox"]:checked').each(function() {
                  category.push($(this).data('cat-id'));
                  $('#list-checkbox'+$(this).data('cat-id')).addClass('custom-active-talent-li');
            }); 
            var star = [];
            $('[id^="star-check"]:checked').each(function() {
               star.push($(this).data('star'));
            }); 
            var url = '{!! route('show.more.talent') !!}';
            $('.show_more').hide();
            $('.loding').show();

            $.ajax({
                  type: "post",
                  url: url,
                  data: {
                     "_token" : "{{ csrf_token() }}",
                     "price" : price,  
                     "categories" : category,
                     "stars" : star,
                     'talent_id' : talent_id 
                  },
                  success: function(response) 
                  {
                      $('.loding').remove();
                      $(".show_more").remove();
                      if(response.customClass == true) 
                      {
                        var addClass = 'talent_list';
                      } 
                      else 
                      {
                        var addClass = '';
                      }
                      $("#talent_list").append(response.talnets);
                      $(".pagination").html(response.load_more);
                  }, 
                  error: function(error) 
                  {

                  }
            });
      });
   });
</script>

