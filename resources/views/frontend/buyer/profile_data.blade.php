@extends('layouts.talent')

@extends('layouts.talent') 

@section('title', 'Future Starr | Buyer Manage Public Profile')

@section('content')

<!-- Banner Start -->
<section class="wow fadeIn cover-background social-buzz background-position-top top-space buyer-banner-sec dash" style="background-image:url({{ asset('assets/images/buyer/buyer-banner.jpg')}});">
    <div class="bg-extra-dark-gray"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-12 display-table page-title-large">
                <div class="display-table-cell vertical-align-middle text-center padding-30px-tb"></div>
            </div>
        </div>
    </div>
</section>

<!-- Buyer Section Start -->
<section class="buyer-con-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="buyer-form buyer-product-trophy">
                    <h4>Manage Public Profile</h4>
                    <hr>
                    <div class="row">
                        <form id="public-profile-form" action="{{ route('buyer.profile.store') }}" method="POST" enctype="multipart/form-data" style="padding:15px;">
                            @csrf

                            <div class="form-group col-md-12">
                                <label>Cover Picture:&nbsp;<small class="text-danger">jpg, png, jpeg format allowed.</small></label>
                                <input type="file" name="banner_image" class="form-control" id="banner-image" accept='.jpg, .jpeg, .png'>

                                <img id="preview-banner" src="{{ !empty($data['banner_image']) ? asset($data['banner_image']) : asset('userImage/banner/placeholder.gif') }}" alt="preview" style="display: block;"/>

                                <div class="col-md-10 show-cropper" style="display:none;border-right:1px solid #ddd;">
                                    <div id="image-preview"></div>
                                    <button type="button" class="btn btn-success crop_image">Crop Image</button>
                                </div>

                                <input type="hidden" name="encode_image" id="encode_image">
                                <input type="hidden" name="db-banner-image" value="{{ !empty($data['banner_image']) ? $data['banner_image'] : '' }}">
                            </div>

                            <div class="form-group col-md-12">
                                <label>Video Bio:&nbsp;<small class="text-danger">Allowed formats: Mp4, max duration 1min 30sec.</small></label>
                                <input type="file" name="video_bio" class="form-control" id="video-bio" accept='.mp4'>

                                <video width="400" height="300" controls autoplay>
                                    <source src="{{ asset($data['bio_video']) }}" id="video_here">
                                    Your browser does not support HTML5 video.
                                </video>

                                <input type="hidden" name="db-video-name" value="{{ !empty($data['bio_video']) ? $data['bio_video'] : '' }}">
                            </div>

                            <div class="form-group col-md-12">
                                <label>Bio Information:&nbsp;<small class="text-danger">(Max 160 characters)</small></label>
                                <textarea id="bio_info" name="bio_info" rows="4" cols="50">{{ old('bio_info', $data['description']) }}</textarea>
                                <span id="charter-left" class="text-danger" style="display: none;">
                                    You have&nbsp;<span id="my-textarea-length-left"></span>&nbsp;characters left.
                                </span>
                            </div>

                            <div class="form-group col-md-12">
                                <button type="submit" class="btn btn-primary" id="upload-profile" style="background-color: #FF503F; color: #fff; font-weight: bold;">Upload</button>
                            </div>

                            <div class="form-group col-md-12" id="loader-profile" style="display: none;">
                                <button class="btn btn-primary" type="button" disabled>
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    Processing...
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('javascript')
<script src="{{ asset('assets/admin/js/croppie.js') }}"></script>
<script>
$(document).ready(function(){
    $('#bio_info').keyup(function(){
        const len = $(this).val().length;
        $("#charter-left").show();
        $('#my-textarea-length-left').text(160 - len);
        if(len >= 160) $(this).val($(this).val().substring(0, 160));
    });

    $('#public-profile-form').submit(function() {
        $("#loader-profile").show();
        $("#upload-profile").hide();
        return true;
    });

    $('#video-bio').change(function(){
        const file = this.files[0];
        if(file.type !== "video/mp4" || file.size > 10485760){
            toastr.error('Invalid file or exceeds 10MB');
            $(this).val('');
            return;
        }
    });

    $image_crop = $('#image-preview').croppie({
        enableExif:false,
        viewport:{width:600,height:200,type:'square'},
        boundary:{width:900,height:200}
    });

    $('#banner-image').change(function(){
        const fileType = this.files[0].type;
        if(!['image/png', 'image/jpeg', 'image/jpg'].includes(fileType)){
            toastr.error('Invalid image format.');
            $(this).val('');
            return;
        }
        toastr.info('Crop the image before submitting.');
        var reader = new FileReader();
        reader.onload = event => {
            $image_crop.croppie('bind', {url: event.target.result});
        };
        reader.readAsDataURL(this.files[0]);
    });

    $('.crop_image').click(function(){
        $image_crop.croppie('result', {type:'canvas',size:{width:1200,height:280}})
        .then(response => {
            toastr.success('Image cropped successfully!');
            $('#encode_image').val(response);
            $('#upload-profile').prop('disabled', false);
        });
    });
});
</script>
@endsection
<!-- banner start -->
<section class="wow fadeIn cover-background socail-buzz background-position-top top-space buyer-banner-sec dash" style="background-image:url({{ asset('assets/images/buyer/buyer-banner.jpg')}});">
   <div class="bg-extra-dark-gray"></div>
   <div class="container">
      <div class="row">
         <div class="col-md-12 col-sm-12 col-xs-12 display-table page-title-large">
            <div class="display-table-cell vertical-align-middle text-center padding-30px-tb">
            </div>
         </div>
      </div>
   </div>
</section>
<!--SideBar-Start---->
<section class="buyer-con-section">
   <div class="container">
   <div class="row">

   </div>

   <div class="row">

      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <div class="buyer-form buyer-product-trophy">
            <h4>Manage Public Profile</h4>
			<hr>
			<div class="row">
			  <form id="public-profile-form" action="{{ route('buyer.public.profile.store') }}" method="POST" enctype="multipart/form-data" style="padding:15px;">
               @csrf
                  
                  <div class="form-group col-md-12">
                    <label>Cover Picture:&nbsp;<small class="text-danger">jpg, png, jpeg format allowed.</small></label>
                    <input type="file" name="banner_image" class="form-control" id="banner-image" accept='.jpg, .jpeg, .png,'>

                    <img id="preview-banner" src="{{ !empty($data['banner_image']) ? asset($data['banner_image']) : asset('userImage/banner/placeholder.gif') }}" alt="author preview image"  style="display: block;"/>

                     <div class="col-md-10 show-cropper" style="display:none;border-right:1px solid #ddd;">
                            <div id="image-preview"></div>
                            <button type="button" class="btn btn-success crop_image">Crop Image</button>
                    </div>

                    <img id="encode_image_img" src="">
                    <input type="hidden" name="encode_image" id="encode_image" val="">
                    <input type="hidden" name="db-banner-image" value="{{ !empty($data['banner_image']) ? $data['banner_image'] : '' }}">

                  </div>

                 <div class="form-group col-md-12">
                    <label>Video Bio:&nbsp;<small class="text-danger">Allowed formats: Mp4 and video duration of max 1min 30 sec.</small></label>
                    <input type="file" name="video_bio" class="form-control" id="video-bio" accept='.mp4'>


                    <video width="400" height="300" controls autoplay>
          					  <source src="{{ asset($data['bio_video']) }}" id="video_here">
          					    Your browser does not support HTML5 video.
          					</video>

                       <input type="hidden" name="db-video-name" value="{{ !empty($data['bio_video']) ? $data['bio_video'] : '' }}">

                  </div>
				  
                          <div class="form-group col-md-12">
                    <label class="mb-0">Bio Information:</small></label>
                    <br>
                   <label><small class="text-danger">(Maximum 160 characters allowed.)</small></label>
                    <textarea id="bio_info" name="bio_info" rows="4" cols="50">{{ old('bio_info', $data['description']) }}</textarea>
                    <span id="charter-left" class="text-danger" style="display: none;">
                      You have&nbsp;<span id="my-textarea-length-left"></span>&nbsp; characters left.
                    </span>
                  </div>

                   <div class="form-group col-md-12">
                      <button type="submit" class="btn btn-primary hide-off" id="upload-profile" style="background-color: #FF503F; color: #fff; font-weight: bold;">Upload</button>
                   </div>

                    <div class="form-group col-md-12" id="loader-profile" style="display: none;">
                        <button class="btn btn-primary" type="button" disabled>
                         <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            Please wait! we are processing your request.
                       </button>
                     </div>
			         </form>
            </div>
         </div>
      </div>
   </div>
</section>

@endsection
@section('javascript')

<script src="{{ asset('assets/admin/js/croppie.js')}}"></script>

<script type="text/javascript">
      $('#bio_info').keyup(function(event){ 
        $("#charter-left").show();
        var $field = $('#bio_info');
        var $left = $('#my-textarea-length-left');
        var len = $field.val().length;
        if (len >= 160) {
            $field.val( $field.val().substring(0, 159) );
            $left.text(0);
            if (event.which != 8) {
                return false;
            }
        }
        $left.text(160 - len);
      });

      
    $(function(){
	    $('#public-profile-form').submit(function() {
	        //$(".hide-off").prop('disabled', true);
	        //$(".hide-off").text('uploading...');
           $("#loader-profile").css('display', 'block');
           $("#upload-profile").hide();
	      return true;
	    });
    });

$(document).on("change", "#video-bio", function(evt) {
         
        var file = this.files[0];
        var fileType = this.files[0].type;
        var fileSize = this.files[0].size;
        if(fileType == "video/mp4" || fileType == "video/wav") {

          var checkFileSize = fileSize / 1024; 

          if(checkFileSize < 10000 ) {
                    
                    var videoDuration = '';
                    var file = file,                
                    mime = file.type,                                       
                    rd = new FileReader();                               
                
                  rd.onload = function(e) {                                   
                    
                    var blob = new Blob([e.target.result], {type: mime}),     
                        url = (URL || webkitURL).createObjectURL(blob),       
                        video = document.createElement("video");              

                    video.preload = "metadata";                               
                    video.addEventListener("loadedmetadata", function() {    
                       videoDuration =  video.duration;

                       if(videoDuration > 90 ){
                            toastr.error('Video can be max of 1min 30sec duration.');
                            $("#video-bio").val('');
                            return false;
                       } else {
                            var $source = $('#video_here');
                            $source[0].src = url;
                            $source.parent()[0].load();
                            $("#video_here").css("display","block");
                       }
                      (URL || webkitURL).revokeObjectURL(url);               

                    });
                    video.src = url;                                          
                  };
                  rd.readAsArrayBuffer(file);
          } else {
                 toastr.info('FutureStarr accept maximum file size of 10MB.');
                 $("#video-bio").val('');
          } 
        } else {
            toastr.error('Invalid file format.');
            $("#video-bio").val('');
        }
    });

$(document).ready(function(){

  $image_crop = $('#image-preview').croppie({
    enableExif:false,
    customClass: '',
    viewport:{
      width:600,
      height:200,
      type:'square'
    },
    boundary:{
      width:900,
      height:200
    }
  });

  $('#banner-image').change(function(){

    $("#preview-banner").css({'display':'none'});
    $(".show-cropper").css({'display':'block'});
    $("#upload-profile").prop('disabled', true);
    $("#upload-profile").attr('title', 'Crop the image first or refresh the page');

    var file_type = this.files[0].type;
    if(file_type =='image/png' || file_type =='image/jpeg' || file_type =='image/jpg' || file_type =='image/gif' ) {
       
      toastr.info('Please crop the image before submit by clicking crop button.');
      var reader = new FileReader();
      reader.onload = function(event){
        $image_crop.croppie('bind', {
          url:event.target.result
        }).then(function(){
          //console.log('jQuery bind complete');
        });
      }
      reader.readAsDataURL(this.files[0]);

      $("#blah").css({'display':'none'});
    }  else {
      toastr.error('Only jpg, jpeg, png format allowed.');
      $("#banner-image").val('');
      $(".show-cropper").css({'display':'none'});
      $("#preview-banner").css({'display':'block'});
    }
  });

  $('.crop_image').click(function(event){
    $image_crop.croppie('result', {
      type:'canvas',
      size:{
        width:1200,
        height:280
    }
    }).then(function(response){
      if(response) {
         toastr.success('Image cropped successfully!');
         $("#upload-profile").prop('disabled', false);
         $("#upload-profile").attr('title', '');
         $("#encode_image").val(response);
         $("#encode_image_img").attr('src', response);
          return true;
      } else {
         toastr.success('Technical error.');
      }
       
    });
  });
  
});
</script>
@stop

