 
<?php $__env->startSection('head_script'); ?>
<!-- FutureStarr Ad Campaign 1 -->

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

<section class="wow fadeIn cover-background background-position-top top-space" style="background-image:url(<?php echo e(asset('assets/images/blog-list-banner-one.png')); ?>);">
   <div class="opacity-medium bg-extra-dark-gray"></div>
   <div class="container">
 <div class="top-banner-ad"
     style="display:block; position:relative; width:100%; min-width:728px; min-height:90px; margin:0 auto;">
    <AdSenseAd :lazy="false" slot="3470356622" />
</div>





      <div class="row">
         <div class="col-md-12 col-sm-12 col-xs-12 display-table page-titlblog/news/what-happened-to-pink-diamonde-large">
            <div class="display-table-cell vertical-align-middle text-center padding-30px-tb">
               <!-- start page title -->
               <!-- <p class="alt-font text-white font-weight-700 mb-2 extra-str">FutureStarr</p> -->
               <h1 class="alt-font text-white font-weight-600 mb-2">FutureStarr</h1>
               <!-- end page title -->
               <!-- start sub title -->
               <span class="display-block text-white opacity6 alt-font">

               <?php echo e($blogData->meta_tags); ?>

               </span>
               <!-- end sub title -->
            </div>
         </div>
      </div>
   </div>
</section>
<!-- End banner  -->
<!-- start post content section -->

<section>
   <div class="container">
  
  <!-- In-Content Ad 1 -->
<AdSenseAd slot="6773524425" />
   <div class="row">
      <main class="col-md-8 col-lg-9 mb-5 detail-blog-secss">
         <!-- <div class="text-extra-dark-gray margin-20px-bottom alt-font text-uppercase text-large font-weight-600 ">
            <h1 class="aside-title margin-0"><?php echo e($blogData->meta_tags); ?></h1>
         </div> -->
         <div class="blog-details-da border-all blog-details-text last-paragraph-no-margin text-center">
            <?php if(!empty($blogData->blog_img)): ?> 
            <img src="<?php echo e(asset($blogData->blog_img)); ?>" width="400" height="100"
               style="object-fit: cover;padding:15px;" alt="<?php echo e($blogData->alt ?? 'blog_img'); ?>"/>
            <?php else: ?> 
            <img style="height: 400px !important;width:1500px !important;" width="400" height="100" src="<?php echo e(asset('assets/images/defaultblog.png')); ?>" alt="Blog Banner"/>
            <?php endif; ?>
            <p class="pl-2 pr-2">  
               <?php echo $blogData->content; ?>

            </p>
            
         </div>
         
         <!-- In-Content Ad 3 -->
         <AdSenseAd slot="6965096111" />
         <div class="col-md-12 blog-sectionss social-icon-style-6 text-center border-all pt-5 border-top-none">
            <h2 class="pb-4">Share Article</h2>
            <ul class="extra-small-icon pb-4 sharebut">
               <li class="pl-3 pr-3">

                  <a class="facebook customer share" href="http://www.facebook.com/sharer.php?u=<?php echo e(Request::url()); ?>" shareButton="facebook" >
                  <i class="fa fa-facebook"></i>
                  </a>
               </li>
               <li class="pl-3 pr-3">
                  <a class="twitter customer share" href="http://twitter.com/share?text=share&url=<?php echo e(Request::url()); ?>&text=Share_talent&hashtags=FutureStarr" target="_blank" >
                  <i class="fa fa-twitter"></i>
                  </a>
               </li>
               <li class="pl-3 pr-3">
                  <a class="linkedin customer share" href="http://www.linkedin.com/shareArticle?mini=true&amp;url=<?php echo e(Request::url()); ?>" target="_blank">
                  <i class="fa fa-linkedin"></i>
                  </a>
               </li>
               
            </ul>
         </div>
         <div class="col-md-12 blog-sectionss border-all padd-15">
            <h3 class="pb-4 text-center">Related Articles</h3>
            <div class="demo">
               <ul id="lightSlider2">
                  <?php if(count($relatedBlogs) > 0): ?>
                  <?php $__currentLoopData = $relatedBlogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <li>
                     <div class="col-md-12 col-sm-12 blog-rela" style="padding:0px;">
                        <div class="card mb-2">
                           <img alt="Related Blog Image" width="350" height="100" alt="Futurestarr Banner" class="p-4" src="<?php echo e(asset( !empty($blog->blog_img) && file_exists($blog->blog_img) ? $blog->blog_img:'assets/images/default-ad-banner.png')); ?>" />
                           <div class="card-body">
                              <h4 class="card-title"><?php echo e($blog->meta_tags ?: ''); ?></h4>
                              <p style="margin: 15px 5px;" class="card-text"><?php echo Str::limit(strip_tags($blog->content), 105); ?></p>
                              <a href="<?php echo e(route('blog.detailed', [ $blog->getBlogCatagories['slug'], $blog->slug] )); ?>" class="btn btn-primary">Explorerrr</a>
                           </div>
                           <div class="col-md-12 border-top padd-15">
                              <div class="dt-au-lestar col-xs-2 col-md-3 star-author text-medium-gray text-extra-small text-uppercase alt-font">
                                 <img class="au-img-au" width="100" height="100" src="<?php echo e(asset( !empty($blog->author_image) && file_exists($blog->author_image) ?  str_replace(' ', '%20', $blog->author_image):'assets/images/aside-image-4.jpg')); ?>" alt="Author Profile Image">                                 
								
                              </div>
                              <div class="dt-au-le col-md-9 col-xs-9 txt-sm-f pt-5  text-left text-medium-gray text-extra-small text-uppercase alt-font">
                                <?php echo e(\Carbon\Carbon::parse($blog->date)->format('F d, Y')); ?>  &nbsp &nbsp  | &nbsp &nbsp
                                 <a href="javascript:void(0);" class="text-medium-gray margin-15px-top"> <?php echo e($blog->author_first_name ?: ''); ?>  </a> 
                                 <a href="javascript:void(0);" class="text-medium-gray margin-15px-top"> <?php echo e($blog->author_last_name ?: ''); ?> </a> 
                              </div>
                           </div>
                        </div>
                     </div>
                  </li>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  <?php else: ?>
                  <p class="text-danger text-center">
                     Sorry, Related article Found!
                  </p>
                  <?php endif; ?>
               </ul>
            </div>
          
            <script>
               $('#lightSlider2').lightSlider({
                 item: 2,
                 dots: true,
                 loop:true,
                 slideMargin: 5,
                 useCSS:true,
                 pager: true,
                 responsive : [
                 {
                   breakpoint:991,
                   settings: {
                     item:1,
                     slideMove:1
                  }
               }
               ],
                 
              });
           </script>
      </main>
      <aside class="col-md-4 col-lg-3">
      <div class="margin-45px-bottom xs-margin-25px-bottom">
      <div class="text-extra-dark-gray margin-20px-bottom alt-font font-weight-600 text-small text-center">
      <h2> Super Star Author</h2>
      </div>     
      <div class="row justify-content-between align-items-center">
      <div class="border-all bgcs">
      <div class="tag-cloud tt-au-data margin-20px-bottom">
      <img width="250" height="100" class="au-img-dd" src="<?php echo e(asset( !empty($blogData['author_image']) && file_exists($blogData['author_image']) ? str_replace(' ', '%20', $blogData->author_image) :'assets/images/aside-image-4.jpg')); ?>" alt="Profile Image Author">        
	         
      <br/>
      </div>
      <div class=" border-top pl-3 pr-3 pt-2 pb-t text-medium-gray text-small margin-5px-bottom text-uppercase alt-font">
      <a  href="javascript:void(0);"> <?php echo e($blogData['author_first_name']); ?> <?php echo e($blogData['author_last_name']); ?> <br/>
      <a href="javascript:void(0);">Posted on  <?php echo e(date('F d , Y' , strtotime($blogData['date']))); ?></a> 
      </a> 
      </div>
      <div class="border-top pt-4 social-icon-style-6 text-center">
      <h4 class="pb-4">Share Article</h4>
      <ul style="width: 100% !important;" class="extra-small-icon">
      <li class="pl-3 pr-3">
      <a class="facebook customer share" href="http://www.facebook.com/sharer.php?u=<?php echo e(Request::url()); ?>" shareButton="facebook" >
      <i class="fa fa-facebook"></i>
      </a>
      </li>
      <li class="pl-5 pr-3">
      <a class="twitter customer share" href="http://twitter.com/share?text=share&url=<?php echo e(Request::url()); ?>&text=FutureStarr-Blog-by-Star-author&hashtags=<?php echo e($blogData['author_first_name']); ?><?php echo e($blogData['author_last_name']); ?>" target="_blank" >
      <i class="fa fa-twitter"></i>
      </a>
      </li>
      <li class="pl-5 pr-3">
          
         <a class="linkedin customer share" href="http://www.linkedin.com/shareArticle?mini=true&url=<?php echo e(Request::url()); ?>" target="_blank" target="_blank"><i class="fa fa-linkedin"></i>
         </a>
         
      </li>
      
      
      </ul>
      </div>
      <div class="border-top pl-3 pr-3 pt-2 pb-t text-medium-gray text-small margin-5px-bottom text-uppercase alt-font">
			<div class="col-xs-12 pt-5">
				<div class="border-top border-light pt-4 mb-4">
					<div class="text-center">
						<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal-subscibed"><i class="fa fa-envelope-o" aria-hidden="true"></i>&nbsp Subscribe</button>
					</div>
				</div>
			</div>
		</div>
		<div id="myModal-subscibed" class="modal fade" role="dialog" data-backdrop="static" data-keyboard="false">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Subscribe to new trendy updates</h5>        
				</div>
				<div class="modal-body">
					<span class="text-danger" id="validation_error"></span>
					<form class="pt-4">
		<div class="form-group">
							<label for="exampleInputPassword1">First Name</label>
							<input type="text" class="form-control" id="subscribe-first-name" placeholder="First Name" name="first_name" value="<?php echo e(!empty(Auth::user()->first_name) ? Auth::user()->first_name : ''); ?>" required>
						</div>

						<div class="form-group">
							<label for="exampleInputPassword1">Last Name</label>
							<input type="text" class="form-control" id="subscribe-last-name" placeholder="Last Name" name="last_name" value="<?php echo e(!empty(Auth::user()->last_name) ? Auth::user()->last_name : ''); ?>" required>
						</div>
						<div class="form-group">
							<label for="exampleInputEmail1">Email address</label>
							<input type="email" class="form-control" id="subscribe-email" aria-describedby="emailHelp" name="email" value="<?php echo e(!empty(Auth::user()->email) ? Auth::user()->email : ''); ?>" placeholder="Enter email" required>
						</div>
                    		<input type="hidden" id="subscribe_author_token" value="<?php echo e($blogData->author_token); ?>" name="author_token">
						<small id="emailHelp" class="form-text text-muted">We may communicate with you about the information you’ve requested and other FutureStarr services. The use of your information is governed by FutureStarr privacy policy.
					    </small>
				 </form>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
					<button type="button" id="subscribe" class="btn btn-primary" >Save</button>
				</div>
			</div>
		</div>

	</div>
      </div>
      <div class="border-all bgc">
      <div class="blog-details-comments" *ngIf="blogComment && blogComment.length>0">
      <div class="width-100 margin-lr-auto text-center margin-four-tb sm-margin-50px-tb xs-margin-30px-tb">
      <div class="position-relative overflow-hidden width-100">
      <span class="text-medium text-outside-line-full alt-font font-weight-600 text-uppercase text-extra-dark-gray"><?php echo e($blogData['views']); ?> Views</span> </br>
      <span class="text-medium text-outside-line-full alt-font font-weight-600 text-uppercase text-extra-dark-gray"><?php echo e($totalSubscribers); ?> Subscribers</span>
      </div>
      <div class="position-relative overflow-hidden width-100">
      <span class="text-medium text-outside-line-full alt-font font-weight-600 text-uppercase text-extra-dark-gray"><?php echo e(count($blogData->getBlogComments)); ?>

      Comments</span>
      </div>
      </div>
      <ul class="blog-comment">
      <?php if(count($blogData->getBlogComments) > 0): ?>
      <?php $__currentLoopData = $blogData->getBlogComments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blogComment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <li>
      <div class="display-table width-100">
      <div class="display-table-cell width-100px xs-width-50px text-center vertical-align-top xs-display-block xs-margin-10px-bottom border-all">
      <a href="javascript::void(0)" target="_blank">
      <?php if(!empty($blogComment->getCommentUser['profile_pic'])  && file_exists($blogComment->getCommentUser['profile_pic'])): ?>
      <img class="rounded-circle width-85 xs-width-100" src="<?php echo e(asset($blogComment->getCommentUser->profile_pic)); ?>" alt="Profile Pic">
      <?php else: ?> 
      <img class="rounded-circle width-85 xs-width-100" src="<?php echo e(asset('assets/images/profile.png')); ?>" alt="Profile Pic">
      <?php endif; ?>
      </a>
      </div>
      <div class="border-all padding-20px-left display-table-cell vertical-align-top last-paragraph-no-margin xs-no-padding-left xs-display-block margin-30px-bottom">
      <?php echo e($blogComment->getCommentUser['first_name']); ?> <?php echo e($blogComment->getCommentUser['last_name']); ?>

      <div class="text-small text-medium-gray text-uppercase margin-10px-bottom"><?php echo e(date('F d, Y' , strtotime($blogComment->created_at))); ?></div>
      <p><?php echo e($blogComment->message); ?></p>
      </div>
      </div>
      </li>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php else: ?>
      <li>No Comment Found!!</li>
      <?php endif; ?>
      </ul>
      </div>
      <div class="margin-lr-auto pl-2 pr-2 text-center margin-four-tb sm-margin-50px-tb xs-margin-30px-tb">
      <div class="position-relative overflow-hidden width-100">
      <span class="text-small text-outside-line-full alt-font font-weight-600 text-uppercase text-extra-dark-gray">Write
      A Comment</span>
      </div>
      </div>
      <form class="pl-3 pr-3 pb-4" action="<?php echo e(route('comment.blog')); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <div class="row">
      <div class="col-md-12">
      <textarea placeholder="Enter your comment here.." rows="8" class="medium-textarea form-control" name="message" required></textarea>
      <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
      <span class="invalid-feedback" role="alert">
      <strong><?php echo e($message); ?></strong>
      </span>
      <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div class="col-md-12 text-center">
      <input type="hidden" name="category_id" value="<?php echo e(Request::segment(3)); ?>">
      <input type="hidden" name="blog_id" value="<?php echo e($blogData->id); ?>">
      <?php if($check =='true'): ?>
      <button class="btn btn-dark-gray btn-small margin-15px-top" type="submit">Send message</button>
      <?php else: ?>
      <button type="button" class="btn btn-dark-gray btn-small margin-15px-top" data-toggle="modal" data-target="#register_my_model">Send message</button>
      <?php endif; ?>
      </div>
      </div>
      </form>
      </div>
      </div>
      </div>
      <div class="diamond-div">
        <img style="display: block; margin: auto;" src="<?php echo e(asset('/assets/images/diamond.png')); ?>" width="300" height="100" alt="diamond">
      

        
        <?php if(Auth::check()): ?>
        <?php if(Auth::user()->role_id == 3): ?>
      <a href="javascript:void(0)" data-toggle="modal" data-target="#buyguestpostModal">Buy Guest Post</a>
        <?php endif; ?>
        <?php else: ?>
      <a href="javascript:void(0)" data-toggle="modal" data-target="#register_my_model">Buy Guest Post</a>
        <?php endif; ?>
        

        <form action="https://www.paypal.com/donate" method="post" target="_top" class="paypal-donate" id="paypalDonate">
            <input type="hidden" name="hosted_button_id" value="TGNTCSWLKKNJW" />
            <input type="image" src="https://pics.paypal.com/00/s/YWY5YzdmZDctNDczOC00YmNkLWFiYTYtNzdiMWM2YmM4OTQx/file.PNG" border="0" name="submit" title="PayPal - The safer, easier way to pay online!" alt="Donate with PayPal button" />
        </form>
      </div>
      
      <div class="side-ad-desktop" id="sideAdDesktop">
        <!-- Sidebar Ad -->
        <AdSenseAd slot="1452080838" />
      </div>
      </div>
      </aside>
      </div>
      

   </div>
      <!-- Sticky Footer Ad -->
      <AdSenseAd slot="5937771705" />
   <div class="sticky-footer-ad">
   
</div>
</section>
<!-- end blog content section -->

<!-- ASK TO LOGIN -->
  <div id="web_link_model" class="modal modal-m" role="dialog">
      <div class="modal-dialog">
          <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" style="color: #000 !important;">&times;</button>
            <div class="content">
              <img src="<?php echo e(asset('assets/images/user-link-img.png')); ?>" alt="user link">
              <p class="head">Add your company website/link</p>
              <p class="text">to this blog page for only <span>$40</span> Purchase now!</p>
              <a href="javascript:void(0)" class="cont-btn" data-toggle="modal" data-target="#web_link_model_form" data-dismiss="modal">Continue</a>
            </div>
          </div>
       </div>
      </div>
   	</div>
    <div id="web_link_model_after_submit" class="modal modal-m" role="dialog">
      <div class="modal-dialog">
          <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" style="color: #000 !important;">&times;</button>
            <div class="content">
              <img style="width: 108px; margin: auto; display: block;" src="<?php echo e(asset('images/loading.gif')); ?>" alt="loading" width="100" height="100">
              <h4 class="mt-5">Processing...</h4>              
            </div>
          </div>
      </div>
    </div>
   </div>
     <div id="web_link_model_form" class="modal modal-m" role="dialog">
      <div class="modal-dialog">
          <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" style="color: #000 !important;">&times;</button>
            <div class="content">
              <h2>Website link info</h2>
              <form>
                <input type="hidden" name="blog_id" id="blog_id_x" value="<?php echo e($blogData->id); ?>">
                <div class="form-group">
                  <label>Anchor Text</label>
                  <input type="text" name="anchor" id="anchor" placeholder="Anchor Text">
                </div>
                <div class="form-group">
                  <label>Website</label>
                  <input type="text" name="website" id="website" placeholder="Website">
                </div>
                <div class="form-group">
                  <label>Copy/Paste FutureStarr blog url</label>
                  <input type="text" name="link" id="link" placeholder="Copy/Paste FutureStarr blog url">
                </div>
                <div class="form-group">
                  <label style="cursor: pointer; font-size: 14px;"><input type="checkbox" name="term" id="term" style="width: auto;"> Terms: We do not accept links from "Adult sites, Gambling, Affiliate marketing, Erotica or Violent sites". All links must be relative to the article page.</label>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
              </form>             
            </div>
          </div>
         </div>
      </div>
    </div>

   <style type="text/css">
      .diamond-div{
      display: block;
      margin: 20px auto;
     }
    .diamond-div a{
      display: block;
      background: #f5e315;
      text-align: center;
      padding: 12px 0;
      font-weight: 600;
      color: #000000;
      border-radius: 8px;
      font-size: 15px;
      margin-top: 20px;
     }
      #web_link_model_form .content{
      padding: 30px;
      margin: auto;
     }
     #web_link_model_after_submit .content{
     	padding: 40px;
     	margin:auto;
     }
     #web_link_model_form .content h2{
            margin-bottom: 27px !important;
    font-size: 25px;
    color: #777;
    font-weight: 500;
    letter-spacing: 1px;
     }
     #web_link_model_form .content label{
          font-size: 16px;
    font-weight: 500;
     }
     #web_link_model_form .content input{
      margin-bottom: 0;
     }
     #web_link_model .content{
      padding: 40px 30px 30px 30px;
      margin: auto;
     }
     #web_link_model img{
        display: block;
        width: 150px;
        margin: auto;
     }
     #web_link_model .content .head{
      font-size: 22px !important;
      text-align: center;
      margin-top: 20px;
     }
     #web_link_model .content .text{
      text-align: center;
     }
     #web_link_model .content .text span{
      color: #ff0000;
     }
     #web_link_model .content .cont-btn{
      background: #ff0000;
      color: #ffffff;
      padding: 8px 15px;
      border-radius: 6px;
      margin: 30px auto auto;
      width: 102px;
      display: block;
      text-align: center;
     }
     .paypal-donate{
      margin-top: 30px;
     }
    .sticky-footer-ad {
        position: fixed;
        bottom: 0;
        width: 100%;
        background: #fff;
        z-index: 1000;
        text-align: center;
        display: none; /* Hide by default */
        max-height: 120px; /* Set a reasonable max height for mobile */
        overflow: hidden;
    }
      .side-ad-desktop {
      width: 100%;
      margin: 32px auto;
      position: sticky;
      top: 100px;
      height: fit-content;
      display: block;
   }
   @media (max-width: 1024px) {
      .side-ad-desktop {
         display: none;
      }
   }
   .fixed-side-ad {
      position: fixed !important;
      top: 100px;
      right: 0;
      width: 300px;
      z-index: 1001;
   }
    /* Show only on screens smaller than 768px (mobile devices) */
    @media  screen and (max-width: 768px) {
        .sticky-footer-ad {
            display: block;
        }
    }
   </style>
        
<!-- Modal -->
<div class="modal fade" id="buyguestpostModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="width: 425px;">
      <div class="modal-header">
        <h5 style="text-align: center;" class="modal-title" id="exampleModalLabel">Purchase & Start Posting</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
    <div id="donate-button-container">
      <img style="max-height: 75px;" src="<?php echo e(asset('assets/images/futurestarr_logo.jpg')); ?>" alt="Blog Banner" width="100" height="100"/>
      <h5 style="text-align: center;padding: 24px;font-size: 18px;">Donate to Future Starr</h5>
      <p style="font-size: 14px!important;text-align: center;" class="buy_post_para">Please Donate No Less than $20 to help keep our site up and running.</p>
      <p style="font-size: 13px!important; text-align: center;" class="buy_post_para">Login access will be Emailed within 24hrs or less after purchase.</p>
      <p style="font-size: 13px!important;text-align: center;" class="buy_post_para">You will have access to account for up to 24hrs. Thank You! </p>
      <div id="donate-button"></div>
      <p style="font-size: 14px!important;text-align: center; margin-top: 40px;">Notice : We do not accept blogs that has discrimination, porn, casino or illegal related content.</p>
      <script src="https://www.paypalobjects.com/donate/sdk/donate-sdk.js" charset="UTF-8">
      </script>
      <script>
        PayPal.Donation.Button({
        env:'production',
        hosted_button_id:'24DYFDVH327KG',
        image: {
        src:'https://www.paypalobjects.com/en_US/i/btn/btn_donateCC_LG.gif',
        alt:'Donate with PayPal button',
        title:'PayPal - The safer, easier way to pay online!',
        }
        }).render('#donate-button');
      </script>
    </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>




  <div class="container">
   <!-- Modal -->
   
</div>

<div class="modal-ask-to-login fade" id="askToLogin" role="dialog">
   <div class="modal-dialog">
      <form>
         <!-- Modal content-->
         <div class="ask-to-login">
            <div class="modal-body">
               <div class="form-group text-spinner">
                  <h3 class="deleteConfirmation">Please login to use this feature! </h3>
                  <i class="fa fa-circle-o-notch fa-spin"></i>
               </div>
            </div>
         </div>
      </form>
   </div>
</div>
<!-- Ask to join as Seller -->
<div class="container">
   <!-- Modal -->

   
</div>
<a class="scroll-top-arrow" href="javascript:void(0);"><i   class="ti-arrow-up"></i></a>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('javascript'); ?>
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.3/modernizr.min.js" type="text/javascript"></script>-->
<!--<script src="https://futurestarr.b-cdn.net/modernizr.min.js" type="text/javascript"></script>-->
<script type="text/javascript">   
   ;(function($)
   {
    
     /**
     * jQuery function to prevent default anchor event and take the href * and the title to make a share popup
     *
     * @param    {[object]} e           [Mouse event]
     * @param    {[integer]} intWidth   [Popup width defalut 500]
     * @param    {[integer]} intHeight  [Popup height defalut 400]
     * @param    {[boolean]} blnResize  [Is popup resizeabel default true]
     */
     $.fn.customerPopup = function (e, intWidth, intHeight, blnResize) 
     {
      
       // Prevent default anchor event
       e.preventDefault();
       
       // Set values for window
       intWidth = intWidth || '500';
       intHeight = intHeight || '400';
       strResize = (blnResize ? 'yes' : 'no');
       
       // Set title and open popup with focus on it
       var strTitle = ((typeof this.attr('title') !== 'undefined') ? this.attr('title') : 'Social Share'),
       strParam = 'width=' + intWidth + ',height=' + intHeight + ',resizable=' + strResize,            
       objWindow = window.open(this.attr('href'), strTitle, strParam).focus();
     }
   
   /* ================================================== */
   
     $(document).ready(function ($) 
     {
       $('.customer.share').on("click", function(e) 
       {
           $(this).customerPopup(e);
       });
     });
   
   }

   (jQuery));

   $(".blog-popup .popup-inner .close-btn").click(function()
   {
      $(".blog-popup").hide();
   });

</script>

<script type="text/javascript">
	$(document).ready(function() 
	{
		$(".blog-popup .popup-inner .close-btn").click(function(){
			$(".blog-popup").hide();
		});
         $("#subscribe").click(function(e)
         {
         	  e.preventDefault(); 
            $("#validation_error").text('');
		     var url  = '<?php echo route("blog.subscribe.store"); ?>';
		     var first_name = $("#subscribe-first-name").val();
		     var last_name = $("#subscribe-last-name").val();
		     var email = $("#subscribe-email").val();
		     var author_token = $("#subscribe_author_token").val();
		     var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;

			 if(!regex.test(email))
			 {
				toastr.error('','You have entered an invalid email address');
				return false;
			 }

         $("#subscribe").prop('disabled',true);

		     $.ajax({
		     	 type: 'POST',
                 url: url,
		             data: {
		                  "_token": "<?php echo e(csrf_token()); ?>",
		                  "first_name":first_name,
		                  "last_name":last_name,
		                  "email":email,
		                  "author_token":author_token
		            },
	            success:function(response) 
	            {
	            	console.log(response);
	               $("#subscribe").prop('disabled',false);
                   if(response.success) 
                   {
	                   toastr.success(response.success);
	                  }
	               if(response.error) 
	               {
	               	    $("#subscribe").prop('disabled',false);
	                    toastr.error(response.error);
	                    if(response.status) 
	                    {
	                    	$("#validation_error").text(response.error);
	                    }
	                }
	               if(response.info) 
	               {
	               	  toastr.info(response.info);
	                }
		        },
		        complete:function(data)
		        {
		        	 $("#subscribe").prop('disabled',false);
                     $("#loader").hide();
            },
	
		     });

        });

      document.addEventListener('DOMContentLoaded', function() {
         var ad = document.getElementById('sideAdDesktop');
         var donate = document.getElementById('paypalDonate');
         var stickyClass = 'fixed-side-ad';

         function checkSticky() {
            if (!ad || !donate) return;
            var donateRect = donate.getBoundingClientRect();
            // If the bottom of the donate button is above the top of the viewport
            if (donateRect.bottom < 100) {
                  ad.classList.add(stickyClass);
            } else {
                  ad.classList.remove(stickyClass);
            }
         }

         window.addEventListener('scroll', checkSticky);
         window.addEventListener('resize', checkSticky);
         checkSticky();
      });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.talent', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/customer/www/staging2.futurestarr.com/resources/views/frontend/blog/detailed.blade.php ENDPATH**/ ?>