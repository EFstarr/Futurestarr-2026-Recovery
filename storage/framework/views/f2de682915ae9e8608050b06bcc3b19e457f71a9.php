 
<?php $__env->startSection('content'); ?>

<style>
   .sta-r i.fa.fa-star 
   {
   position: unset;
   }
   .input-sec 
   {
   position: relative;
   }
   .chose_product select 
   {
   margin-top: 5px!important;
   }
   .sta-r i.fa.fa-star 
   {
   color: red;
   }
   .extra-str 
   {
    font-size: 22px !important;
    font-size: 30px !important;
    line-height: 50px !important;
   }
   .remove-preview
   {
    position: absolute;
    right: 180px;
    font-size: 14px;
    cursor:pointer;
    z-index: 10000;
   }
   .label-upload
   {
      background-color:#80808063;
      color:black !important;
   }
   /*New Added Css*/
   .nmbar
   {
      background-color: rgb(21, 24, 41);
   }
   nav{
      background-color: rgb(21, 24, 41)!important;
   }
   .top-bg
   {
      background-color: rgb(21, 24, 41);
   }
   .knowledge-section 
   {
    margin: 100px 0;
   }
   
</style>
<section class="knowledge-section">
   <div class="container">
      <div class="row">
         <div class="col-md-3 col-sm-3 col-xs-12">
            <div class="dash-heading colorClass">
               <h3>Trending</h3>
            </div>
            <div class="sidebar-nav knowledge">
               <div class="well">
                  <ul class="nav nav-list">
                     <?php if(count($talentCategories) > 0): ?>
                     <?php $requestSegment =  Request::segment(2) ?>
                     <?php if(empty($requestSegment)): ?>
                     <?php  $categorySelect = $firstCategory['id'] ?>
                     <?php else: ?>
                     <?php  $categorySelect = $category_id ?>
                     <?php endif; ?>
                     <?php $__currentLoopData = $talentCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                     <li class="<?php if($category->id == $categorySelect){ echo 'active'; }?>">
                        <a href="<?php echo e(url('/social-buzz/'.$category->slug)); ?>">
                           <div class="row">
                              <div class="col-md-12">
                                 <img style="padding: 0 5px 0 0;" src="<?php echo e(asset('assets/'.$category->tarending_catagory_sidebar_icon )); ?>" alt="<?php echo e($category->category_alt_social_buzz); ?>">
                                 <?php echo e($category->name); ?>

                              </div>
                              <div class="col-md-9">
                                
                              </div>
                           </div>
                       <!--  <img src="<?php echo e(asset('assets/'.$category->tarending_catagory_sidebar_icon )); ?>" alt="<?php echo e($category->category_alt_social_buzz); ?>"> <h4><?php echo e($category->name); ?></h4> -->
                        </a>
                     </li>
                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                     <?php else: ?>
                     <li>No Categories Found!!</li>
                     <?php endif; ?>
                  </ul>
               </div>
            </div>
         </div>
         <div class="col-sm-7 col-md-7 buzz-middle new">
            <div class="dash-heading">
              <h1 class="extra-str"><?php echo e($categoryInfo->name); ?></h1>
            </div>
            <div class="listing-buzz row">
               <div class="col-md-12">
                  <div class="main-sec-listinhg" style="padding: 20px; display:flex;">
                      
                    
                          <?php if(!empty(Auth::user()->profile_pic) && file_exists(Auth::user()->profile_pic)): ?>
                          <img class="fa-icon-font" src="<?php echo e(asset(Auth::user()->profile_pic)); ?>" alt="star icon" style="border-radius: 50%; height: 51px; width:51px; padding: 0px 0px 0px 0;object-fit: cover;">
                          <?php else: ?>
                          <img  class="icon-images fa-icon-font" src="<?php echo e(asset('assets/images/fstarr-logo.png')); ?>" alt="starsearch icon">
                          <?php endif; ?>
                          &nbsp;
                         <div class="blogpost" data-toggle="modal" data-target="#blogpostModal">Start a post</div>
                      
                  </div>
                <div id="social-buzz-list">
                  <?php if(count($socialBuzzList) >0 ): ?>
                  <?php $i = 1; 
                     $j = 1;
                     $k = 0;
                     $c= 1;
                     ?>
                  <?php $__currentLoopData = $socialBuzzList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $socialbuzzList): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <?php
                  $socialbuzzList->comment = str_replace('https://', '', $socialbuzzList->comment);
                  $socialbuzzList->comment = str_replace('http://', '', $socialbuzzList->comment);
                  $socialbuzzList->comment = str_replace('www.', '', $socialbuzzList->comment);
                  ?>
                  <?php if(isset($socialbuzzList->getUserData['id'])): ?>
                  <?php if(Auth::check() && $socialbuzzList->getUserData['role_id'] == '4'): ?>
                  <?php 
                  $profile_link = route('seller-public-profile', $socialbuzzList->getUserData['public_profile'] )
                  ?>
                  <?php elseif(Auth::check() && $socialbuzzList->getUserData['role_id'] == '3'): ?>
                  <?php 
                  $profile_link = route('buyer-public-profile', $socialbuzzList->getUserData['public_profile'] ) 
                  ?>
                  <?php else: ?>
                  <?php $profile_link = '#' ?>
                  <?php endif; ?>
                  <div class="main-sec-listinhg">
                       <?php if(Auth::check() == true): ?>
                        <input class="user_id_check" type="hidden" value="<?php echo e(Auth::user()->id); ?>" name="">
                       <?php endif; ?>
                     <div class="comment-sec align-sec">
                        <?php if(!empty($socialbuzzList->getUserData['profile_pic']) && file_exists($socialbuzzList->getUserData['profile_pic'])): ?>

                        <a <?php if(Auth::check()): ?> target="_blank" <?php else: ?> data-toggle="modal" data-target="#login" <?php endif; ?> href="<?php echo e($profile_link); ?>" alt="public-profile">
                        <img class="soc-image" src="<?php echo e(asset($socialbuzzList->getUserData['profile_pic'])); ?>" alt="Profile Image Future Starr">
                        </a>
                        <?php else: ?>
                        <img class="soc-image" src="<?php echo e(asset('assets/images/social-buzz/logo-listing.png')); ?>" alt="Future star favicon">
                        <?php endif; ?>
                        <span><?php echo e($socialbuzzList->getUserData['username'] ?: ''); ?></span>
                        <?php if(Auth::check()  && Auth::user()->id == $socialbuzzList->posted_by): ?>
                        <div class="pull-right">
                           <a class="text-danger" href="javascript::void(0);" data-toggle="modal" data-target="#edit_social_buzz<?php echo $i; ?>">
                           <i class="fa fa-pencil" title="Edit Social Buzz"></i>
                           </a>
                        </div>
                        <?php endif; ?>
                     </div>
                     <div class="message-box align-sec">
<!--                         <div class="dash-heading colorClass">
                           
                          
                           <h3><?php echo e($socialbuzzList->comment); ?></h3>
                        </div> -->
                        <div class="dash-heading colorClass">
                           <h3 style="text-transform: none;" data-emojiable="true" data-emoji-input="unicode"><?php echo e($socialbuzzList->comment); ?>

                           </h3>
                        </div>
                        
                        <?php if(strpos($socialbuzzList->product_img_path, '.jpg') !== false || strpos($socialbuzzList->product_img_path, '.jpeg') !== false || strpos($socialbuzzList->product_img_path, '.png') !== false || strpos($socialbuzzList->product_img_path, '.jfif') !== false): ?> 
                           <?php if(!empty($socialbuzzList->product_img_path) && file_exists($socialbuzzList->product_img_path)): ?> 
                                <img data-id="<?php echo e($socialbuzzList->id); ?>" class="img-fluid js-click-video" src="<?php echo e(URL::asset($socialbuzzList->product_img_path)); ?>" alt="Social Media Images">
                           <?php endif; ?>
                        <?php endif; ?>

                        <?php if(strpos($socialbuzzList->product_img_path, '.mp4') !== false): ?>
                        <video data-id="<?php echo e($socialbuzzList->id); ?>" muted autoplay loop id="my-player-<?php echo e($socialbuzzList->id); ?>" class="js-click-video" poster="<?php echo e(asset('assets/images/music-background.png')); ?>" controls>
                        <source src="<?php echo e(asset($socialbuzzList->product_img_path)); ?>" type="video/mp4">
                        <source src="<?php echo e(asset($socialbuzzList->product_img_path)); ?>" type="video/ogg">
                        Your browser does not support
                        HTML5 video.
                        </video>
                        <?php endif; ?>
                        <?php if(strpos($socialbuzzList->product_img_path, '.mp3') !== false): ?>
                        <video muted autoplay loop id="my-player" poster="<?php echo e(asset('assets/images/talent-mall/audio-bg.png')); ?>" controls preload="auto" autobuffer>
                           <source src="<?php echo e(asset($socialbuzzList->product_img_path)); ?>" type="audio/mp3">
                           <source src="<?php echo e(asset($socialbuzzList->product_img_path)); ?>" type="audio/ogg">
                           Your browser does not support
                           HTML5 video.
                        </video>
                        <?php endif; ?>
                     </div>
                     <div class="socail-box">
                        <ul>
                           <?php if($check==true): ?>
                           <a href="javascript:void(0);" data-toggle="modal" data-target="#giveAward<?php echo $i; ?>">
                              <li><img src="<?php echo e(asset('assets/images/social-buzz/cup.png')); ?>" alt="award">&nbsp;<?php echo e(count($socialbuzzList->getSocialBuzzAwards)); ?>&nbsp;Awards</li>
                           </a>
                           <?php else: ?> 
                           <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                              <li><img src="<?php echo e(asset('assets/images/social-buzz/cup.png')); ?>" alt="award">&nbsp;<?php echo e(count($socialbuzzList->getSocialBuzzAwards)); ?>&nbsp;Awards</li>
                           </a>
                           <?php endif; ?>
                           <?php if($check==true): ?> 
                           <a href="javascript:void(0);" data-toggle="modal" data-target="#comment<?php echo $i; ?>">
                              <li><img src="<?php echo e(asset('assets/images/social-buzz/chat.png')); ?>" alt="chat">&nbsp;<?php echo e(count($socialbuzzList->getSocialBuzzComments)); ?>&nbsp;Comments</li>
                           </a>
                           <a href="javascript:void(0);" data-toggle="modal" data-target="#shareModal<?php echo $i; ?>">
                              <li><img src="<?php echo e(asset('assets/images/social-buzz/share.png')); ?>" alt="Share"> Share</li>
                           </a>
                           <?php 
                           $url = $socialbuzzList->product_link;
                           $host = explode('/',$url); 
                           $talent_id = !empty($host[5])?$host[5]:'';
                           ?>
                           <a href="javascript:void(0);" data-toggle="modal" data-target="#purchaseModal<?php echo $i; ?>">
                              <li><img src="<?php echo e(asset('assets/images/social-buzz/cart.png')); ?>" alt="Cart"> <?php $count = totalPurchasePerTalent($talent_id) ?> <?php echo e($count); ?> Purchase</li>
                           </a>
                           <a href="javascript:void(0);" data-toggle="modal" data-target="#ridersModal<?php echo $i; ?>">
                              <li><img class="riders" alt="commercial Ads" class="hover-images" src="<?php echo e(asset('assets/images/rider-green.png')); ?>">&nbsp;<?php echo e(count($socialbuzzList->getSocialBuzzRiders)); ?>&nbsp;Riders</li>
                           </a>
                           <a href="javascript:void(0);" data-toggle="modal" data-target="#viewsModal<?php echo $i; ?>">
                              <li><img class="riders" alt="commercial Ads" class="hover-images" src="<?php echo e(asset('assets/images/view.png')); ?>">&nbsp;<?php echo e(count($socialbuzzList->getSocialBuzzViewcount)); ?>&nbsp;Views</li>
                           </a>
                           <?php else: ?> 
                           <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                              <li><img src="<?php echo e(asset('assets/images/social-buzz/chat.png')); ?>" alt="chat">&nbsp;<?php echo e(count($socialbuzzList->getSocialBuzzComments)); ?>&nbsp; Comments</li>
                           </a>
                           <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                              <li><img src="<?php echo e(asset('assets/images/social-buzz/share.png')); ?>" alt="Share"> Share</li>
                           </a>
                           <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                              <li><img src="<?php echo e(asset('assets/images/social-buzz/cart.png')); ?>" alt="Cart"> Purchase</li>
                           </a>
                           <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                              <li><img class="riders" alt="commercial Ads" class="hover-images" src="<?php echo e(asset('assets/images/rider-green.png')); ?>">&nbsp;<?php echo e(count($socialbuzzList->getSocialBuzzRiders)); ?>&nbsp;Riders</li>
                           </a>
                            <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                              <li><img class="riders" alt="commercial Ads" class="hover-images" src="<?php echo e(asset('assets/images/view.png')); ?>">&nbsp;<?php echo e(count($socialbuzzList->getSocialBuzzViewcount)); ?>&nbsp;Views</li>
                           </a>
                           <?php endif; ?>    
                        </ul>
                        <div class="report-sec">
                           <?php if($check==true): ?>
                           <a href="javascript:void(0);" data-toggle="modal" data-target="#reportUser<?php echo $i; ?>">
                           <img src="<?php echo e(asset('assets/images/social-buzz/flag.png')); ?>" alt="Report"> Report
                           </a>
                           <?php else: ?>
                           <a href="javascript:void(0);" data-toggle="modal" data-target="#register_my_model">
                           <img src="<?php echo e(asset('assets/images/social-buzz/flag.png')); ?>" alt="Report"> Report
                           </a>
                           <?php endif; ?>
                        </div>
                     </div>                
                  </div>
                  <!-- Edit Social Buzz Modal Start-->
                  <div class="modal fade report-user" id="edit_social_buzz<?php echo $j; ?>" role="dialog" data-keyboard="false" data-backdrop="static">
                     <div class="modal-dialog">
                        <!-- Modal content-->
                        <div class="modal-content">
                           <div class="modal-header">
                              <button type="button" class="close" data-dismiss="modal">&times;</button>
                              <h4 class="modal-title">Edit Social Buzz</h4>
                           </div>
                           <div class="modal-body">
                              <div class="centered-modal-body">
                                 <form id="edit_scoial_buzz_form<?php echo e($socialbuzzList->id); ?>"  method="post" enctype="multipart/form-data">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="social_buzz_id" value="<?php echo e($socialbuzzList->id); ?>">
                                    <div class="form-group">
                                       <textarea class="form-control" name="comment" id="comment<?php echo e($socialbuzzList->id); ?>" required rows="3" cols="4" ><?php echo e($socialbuzzList->comment); ?></textarea>
                                    </div>
                                    <div class="form-group">
                                       <select class="form-control" id="product_link<?php echo e($socialbuzzList->id); ?>" name="product_link">
                                          <option value="">Please choose product</option>
                                          <?php if(!empty($products)): ?>
                                          <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                          <option value="<?php echo e(url('talent-mall/product-info/'.$value->id)); ?>" <?php echo e($socialbuzzList->product_link == url('talent-mall/product-info/'.$value->id) ? 'selected' : ''); ?>><?php echo e($value->title); ?></option>
                                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                          <?php else: ?> 
                                          <option value="" style="color:red;">No Product Available</option>
                                          <?php endif; ?>
                                       </select>
                                    </div>
                                    <div class="form-group">
                                       <input class="form-control" type="file" data-toggle="tooltip" title="Add Image(jpeg,png,jpg), Audio(Mp3),Video(Mp4 ,Max-duration: 1-30 minutes)" id="chooseFile_edit<?php echo e($socialbuzzList->id); ?>" name="social_buzz_file" class="mb-0 p-0 tooltip">
                                    </div>
                                    <input type="hidden" name="previous_file" value="<?php echo e($socialbuzzList->product_img_path); ?>">
                                    <img style="height:150px !important;width:300px !important;" id="show_image_edit<?php echo e($socialbuzzList->id); ?>" src="#" alt="image preview"></br>
                                    <audio id="sound_edit<?php echo e($socialbuzzList->id); ?>" controls></audio>
                                    <video autoplay="true" height="400" width="400" controls id="video_here1_edit<?php echo e($socialbuzzList->id); ?>">
                                       <source src="" id="video_here_edit<?php echo e($socialbuzzList->id); ?>">
                                       Your browser does not support HTML5 video.
                                    </video>
                                    <input type="submit" name="submit" value="save" id="edit_button<?php echo e($socialbuzzList->id); ?>" class="pi-btn">
                                    <div id="loader<?php echo e($socialbuzzList->id); ?>" style='display: none;'>
                                       <p>Your file is uploading
                                          <img src="<?php echo e(asset('assets/images/loading.gif')); ?>" width='32px' height='32px' alt="Loading Gif" loading="lazy">
                                       </p>
                                    </div>
                                 </form>
                              </div>
                           </div>
                        </div>
                        </form>
                     </div>
                  </div>
                  <!-- Edit Social Buzz Modal End-->
                 
                  <!-- Comment Modal -->
                  <div class="modal fade" id="comment<?php echo $j;?>" role="dialog" data-keyboard="false" data-backdrop="static">
                     <div class="modal-dialog">
                        <!-- Modal content-->
                        <div class="modal-content">
                           <div class="modal-header">
                              <button type="button" class="close" data-dismiss="modal">&times;</button>
                              <h4 class="modal-title">Leave a comment</h4>
                           </div>
                           <div class="modal-body">
                              <div class="centered-modal-body">
                                 <textarea class="form-control" name="comment" id="comment_txt<?php echo e($socialbuzzList->id); ?>"  class ="adsd" placeholder="Your Comment.. "></textarea>
                                 <div class="row">
                                    <div class="col-md-12" style="height:250px;overflow-y: scroll;">
                                       <?php if(count($socialbuzzList->getSocialBuzzComments) > 0): ?>
                                       <?php $__currentLoopData = $socialbuzzList->getSocialBuzzComments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                       <?php if(empty($comment->commentBy)): ?>
                                          <?php continue; ?>
                                       <?php else: ?>
                                       <?php if(Auth::check() && $comment->commentBy['role_id'] = '3'): ?>
                                       <?php $c_p_link=  route('buyer-public-profile', $comment->commentBy['public_profile']) ?>
                                       <?php elseif(Auth::check() && $comment->commentBy['role_id'] = '4'): ?>
                                       <?php $c_p_link=  route('seller-public-profile', $comment->commentBy['public_profile']) ?>
                                       <?php else: ?>
                                       <?php $c_p_link = 'javascript::void(0)' ?>
                                       <?php endif; ?>
                                       <div class="pop-content">
                                          <a target="_blank" href="<?php echo e($c_p_link); ?>" alt="profile link">
                                          <img  class="circular img-40" src="<?php echo e(!empty($comment->commentBy['profile_pic']) && file_exists($comment->commentBy['profile_pic']) ? asset($comment->commentBy['profile_pic']) : asset('assets/images/profile.png')); ?>">
                                          </a>
                                          <div class="content-sec-pop">
                                             <?php if(empty($comment->commentBy)): ?>
                                                <?php continue; ?>
                                             <?php else: ?>
                                             <h6>
                                                <?php echo e($comment->commentBy['first_name']); ?> <?php echo e($comment->commentBy['last_name']); ?></h6>
                                             <span> <?php echo e($comment->post_comment); ?> </span>
                                             <?php endif; ?>
                                          </div>
                                       </div>
                                       <?php endif; ?>
                                       <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> 
                                       <?php else: ?>
                                       <div class="pop-content">
                                          <p>No Comment Yet.</p>
                                       </div>
                                       <?php endif; ?>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div  class="modal-footer">
                              <button class="btn btn-default btn-d" type="button" id="social-comment<?php echo e($socialbuzzList->id); ?>" onclick="commentSave('<?php echo e($socialbuzzList->id); ?>')">SAVE</button>
                              <button class="btn btn-default btn-d" data-dismiss="modal" type="button">CANCEL</button>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- Comment Modal End-->

                  <!--- Awards Modal Start --->
                  <div class="modal fade" id="giveAward<?php echo $j;?>" role="dialog" data-keyboard="false" data-backdrop="static">
                     <div class="modal-dialog">
                        <form>
                           <?php echo csrf_field(); ?>
                           <!-- Modal content-->
                           <div class="modal-content">
                              <div class="modal-header">
                                 <button type="button" class="close" data-dismiss="modal">&times;</button>
                                 <h5 class="pull-right">
                                    <i class="fa fa-trophy"></i>
                                    <span style="color:black">( <?php echo e(count($socialbuzzList->getSocialBuzzAwards)); ?> )</span>&nbsp;Awards
                                 </h5>
                                 <h4 class="modal-title"> Awards </h4>
                              </div>
                              <div class="modal-body">
                                 <div class="centered-modal-body">
                                    <?php if(count($socialbuzzList->alreadyAwarded) > 0): ?>
                                    <div>
                                       <span class=emoji>&#x1F44D;</span>
                                       <h4>You have already awarded this talent.</h4>
                                    </div>
                                    <?php elseif($socialbuzzList->getUserData['role_id'] == 3): ?>
                                       <h4>This is buyer product. User can only award seller products</h4>
                                    <?php else: ?>
                                    <div>
                                       <h4>Are you sure to award this talent?</h4>
                                       <button type="button" class="btn btn-danger" onclick="addAward('<?php echo e($socialbuzzList->id); ?>')">SAVE</button>
                                       <button type="button" class="btn btn-default btn-d" data-dismiss="modal">CANCEL</button>  
                                    </div>
                                    <?php endif; ?>
                                 </div>
                                 <div class="modal-footer-awards">
                                    <div class="fanbase-background">
                                       <h5>Fan Base</h5>
                                    </div>
                                    <?php if(count($socialbuzzList->getSocialBuzzAwards) > 0): ?>
                                    <?php $__currentLoopData = $socialbuzzList->getSocialBuzzAwards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fanbase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if(empty($fanbase->awardBy)): ?>
                                     <?php continue; ?>
                                    <?php else: ?>
                                    <?php if(Auth::check() && $fanbase->awardBy['role_id'] = '3'): ?>
                                    <?php $a_p_link=  route('buyer-public-profile', $fanbase->awardBy['public_profile']) ?>
                                    <?php elseif(Auth::check() && $fanbase->awardBy['role_id'] = '4'): ?>
                                    <?php $a_p_link=  route('seller-public-profile', $fanbase->awardBy['public_profile']) ?>
                                    <?php else: ?>
                                    <?php $a_p_link = 'javascript::void(0)' ?>
                                    <?php endif; ?>
                                    <div class="pop-content">
                                       <a target="_blank" href="<?php echo e($a_p_link); ?>" alt="profile link">
                                       <img  class="circular img-40" src="<?php echo e(!empty($fanbase->awardBy['profile_pic']) && file_exists($fanbase->awardBy['profile_pic']) ? asset($fanbase->awardBy['profile_pic']) : asset('assets/images/profile.png')); ?>">
                                       </a>
                                       <div class="content-sec-pop">
                                          <?php if(empty($fanbase->awardBy)): ?>
                                            <?php continue; ?>
                                            <?php else: ?>
                                          <h6> <?php echo e($fanbase->awardBy['first_name']); ?> <?php echo e($fanbase->awardBy['last_name']); ?> </h6>
                                          <?php endif; ?>
                                       </div>
                                    </div>
                                    <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                    <div class="no-fanbase-data-found">
                                       <h5>No one awarded this talent yet!</h5>
                                    </div>
                                    <?php endif; ?>
                                 </div>
                              </div>
                           </div>
                        </form>
                     </div>
                  </div>
                  <!--- Awards Modal End --->

                  <!--- Riders Modal Start --->
                  <div class="modal fade" id="ridersModal<?php echo $j; ?>" role="dialog" data-keyboard="false" data-backdrop="static">
                     <div class="modal-dialog">
                        <form>
                           <?php echo csrf_field(); ?>
                           <!-- Modal content-->
                           <div class="modal-content">
                              <div class="modal-header">
                                 <button type="button" class="close" data-dismiss="modal">&times;</button>
                                 <h5 class="pull-right">
                                    <span style="color:black">( <?php echo e(count($socialbuzzList->getSocialBuzzRiders)); ?> )</span>&nbsp;Riders
                                 </h5>
                                 <h4 class="modal-title"> Riders </h4>
                              </div>
                              <div class="modal-body">
                                 <div class="centered-modal-body">
                                
                                <?php if(count($socialbuzzList->selfRider) > 0): ?>
                                 
                                    <div>
                                       <span class=emoji>&#x1F44D;</span>
                                       <h4>You are already a rider to this talent.</h4>
                                    </div>
                                    <?php else: ?> 
                                    <div>
                                       <h4>Are you ready to ride?</h4>
                                       <button type="button" class="btn btn-danger" onclick="addRider('<?php echo e($socialbuzzList->id); ?>')">SAVE</button>
                                       <button type="button" class="btn btn-default btn-d" data-dismiss="modal">CANCEL</button>
                                    </div>
                                     <?php endif; ?>
                                    
                                   
                                 </div>
                                 <div class="modal-footer-awards">
                                    <div class="fanbase-background">
                                       <h5>Fan Base</h5>
                                    </div>
                                    <?php if(count($socialbuzzList->getSocialBuzzRiders) > 0): ?>
                                    <?php $__currentLoopData = $socialbuzzList->getSocialBuzzRiders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fanbase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if(empty($fanbase->rideBy)): ?>
                                    <?php continue; ?>
                                    <?php else: ?>
                                    <?php if(Auth::check() && $fanbase->rideBy['role_id'] = '3'): ?>
                                    <?php $r_p_link=  route('buyer-public-profile', $fanbase->rideBy['public_profile']) ?>
                                    <?php elseif(Auth::check() && $fanbase->rideBy['role_id'] = '4'): ?>
                                    <?php $r_p_link=  route('seller-public-profile', $fanbase->rideBy['public_profile']) ?>
                                    <?php else: ?>
                                    <?php $r_p_link = 'javascript::void(0)' ?>
                                    <?php endif; ?>
                                    <div class="pop-content">
                                       <a target="_blank" href="<?php echo e($r_p_link); ?>" alt="profile link">
                                       <img  class="circular img-40" src="<?php echo e(!empty($fanbase->rideBy['profile_pic']) && file_exists($fanbase->rideBy['profile_pic']) ? asset($fanbase->rideBy['profile_pic']) :asset('assets/images/profile.png')); ?>">

                                       </a>
                                       <div class="content-sec-pop">
                                          <?php if(empty($fanbase->rideBy)): ?>
                                            <?php continue; ?>
                                          <?php else: ?>
                                          <h6><?php echo e($fanbase->rideBy['first_name']); ?> <?php echo e($fanbase->rideBy['last_name']); ?></h6>
                                          <?php endif; ?>
                                       </div>
                                    </div>
                                    <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                    <div class="no-fanbase-data-found">
                                       <h5>No Riders yet!</h5>
                                    </div>
                                    <?php endif; ?>
                                   
                                     

                                 </div>
                              </div>
                           </div>
                        </form>
                     </div>
                  </div>
                  <!--- Riders Modal End --->

                  <!-- Views Modal Start -->
                  <div class="modal fade" id="viewsModal<?php echo $j; ?>" role="dialog" data-keyboard="false" data-backdrop="static">
                     <div class="modal-dialog">
                        <form>
                           <?php echo csrf_field(); ?>
                           <!-- Modal content-->
                           <div class="modal-content">
                              <div class="modal-header">
                                 <button type="button" class="close" data-dismiss="modal">&times;</button>
                                 <h5 class="pull-right">
                                    <span style="color:black">( <?php echo e(count($socialbuzzList->getSocialBuzzViewcount)); ?> )</span>&nbsp;Views
                                 </h5>
                                 <h4 class="modal-title">Views</h4>
                              </div>
                              <div class="modal-body">
                                 <div class="modal-footer-awards">
                                    
                                    <?php if(count($socialbuzzList->getSocialBuzzViewcount) > 0): ?>
                                    <?php $__currentLoopData = $socialbuzzList->getSocialBuzzViewcount; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fanbase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                  
                                    <?php if(empty($fanbase->viewBy)): ?>
                                    <?php continue; ?>
                                    <?php else: ?>
                                    <?php if(Auth::check() && $fanbase->viewBy['role_id'] = '3'): ?>
                                    <?php $r_p_link=  route('buyer-public-profile', $fanbase->viewBy['public_profile']) ?>
                                    <?php elseif(Auth::check() && $fanbase->viewBy['role_id'] = '4'): ?>
                                    <?php $r_p_link=  route('seller-public-profile', $fanbase->viewBy['public_profile']) ?>
                                    <?php else: ?>
                                    <?php $r_p_link = 'javascript::void(0)' ?>
                                    <?php endif; ?>
                                    <div class="pop-content">
                                       <a target="_blank" href="<?php echo e($r_p_link); ?>" alt="profile link">
                                       <img alt="propic<?php echo '-'.$fanbase->viewBy['id'].'-'.$j; ?>" class="circular img-40" src="<?php echo e(!empty($fanbase->viewBy['profile_pic']) && file_exists($fanbase->viewBy['profile_pic']) ? asset($fanbase->viewBy['profile_pic']) :asset('assets/images/profile.png')); ?>">

                                       </a>
                                       <div class="content-sec-pop">
                                          <?php if(empty($fanbase->viewBy)): ?>
                                            <?php continue; ?>
                                          <?php else: ?>
                                          <h6><?php echo e($fanbase->viewBy['first_name']); ?> <?php echo e($fanbase->viewBy['last_name']); ?></h6>
                                          <?php endif; ?>
                                       </div>
                                    </div>
                                    <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                    <div class="no-fanbase-data-found">
                                       <h5>No Views yet!</h5>
                                    </div>
                                    <?php endif; ?>
                                   
                                  </div>
                              </div>
                           </div>
                        </form>
                     </div>
                  </div>
                  <!-- Views Modal End -->

                  <!-- Report User Modal Start-->
                  <div class="modal fade report-user" id="reportUser<?php echo $j; ?>" role="dialog" data-keyboard="false" data-backdrop="static">
                     <div class="modal-dialog">
                        <form>
                           <!-- Modal content-->
                           <div class="modal-content">
                              <div class="modal-header">
                                 <button type="button" class="close" data-dismiss="modal">&times;</button>
                                 <h4 class="modal-title"> Report </h4>
                              </div>
                              <div class="modal-body">
                                 <div class="centered-modal-body">
                                    <?php if($socialbuzzList->report =='1'): ?>
                                    <h4>Flag this user for inappropriate behaviour</h4>
                                    <button type="button" class="btn btn-danger" onclick="reportUser('<?php echo e($socialbuzzList->id); ?>','<?php echo e($socialbuzzList->user_id); ?>')">YES</button>
                                    <button type="button" class="btn btn-default btn-d" data-dismiss="modal">CANCEL</button>
                                    <?php else: ?>
                                    <h4>You have already flag this user for inappropriate behaviour.</h4>
                                    <?php endif; ?>
                                 </div>
                              </div>
                           </div>
                        </form>
                     </div>
                  </div>
                  <!-- Report User Modal End-->

                  <!-- Purchase Modal Start-->
                  <div class="modal fade report-user" id="purchaseModal<?php echo $j; ?>" role="dialog" data-keyboard="false" data-backdrop="static">
                     <div class="modal-dialog">
                        <form>
                           <!-- Modal content-->
                           <div class="modal-content">
                              <div class="modal-header">
                                 <button type="button" class="close" data-dismiss="modal">&times;</button>
                                 <h4 class="modal-title"> Purchase </h4>
                              </div>
                              <div class="modal-body">
                                 <?php if(!empty($socialbuzzList->product_link)): ?>
                                 <div class="centered-modal-body">
                                    <h4>Would you like to purchase?</h4>
                                      
                                      <a href="#"  class="btn btn-danger" style="margin-top: 10px;">YES</a>

                                    <button type="button" class="btn btn-default btn-d" data-dismiss="modal">CANCEL</button>
                                 </div>
                                 <?php else: ?>
                                 <div class="centered-modal-body">
                                    <h4>No product added to purchase..Keep exploring on <b class="text-danger">Future Starr Social Buzz</b></h4>
                                 </div>
                                 <?php endif; ?>
                              </div>
                              <div class="modal-footer">
                                 <!-- <button type="submit" class="btn btn-danger">SHARE</button> -->
                                 <button type="button" class="btn btn-default btn-d" data-dismiss="modal">CANCEL</button>
                              </div>
                           </div>
                        </form>
                     </div>
                  </div>
                  <!-- Purchase Modal End-->

                  <!-- Send Message Modal End-->
                  <div class="social-buzz-modals">
                     <div class="modal fade share-modal" id="shareModal<?php echo $j; ?>" role="dialog" data-keyboard="false" data-backdrop="static">
                        <div class="modal-dialog">
                        
                           <div class="modal-content">
                              <div class="modal-header">
                                 <button type="button" class="close" data-dismiss="modal">&times;</button>
                                 <h4 class="modal-title"> Share </h4>
                              </div>
                              <div class="modal-body">
                           
                                 <?php if(!empty($socialbuzzList->product_link)): ?>
                                 <div class="form-group">
                                    <div class="btn-group btn-icons" role="group">
                                       <br />
                                       <ul class="nav">
                                          <li class="list-item-facebook">
                                             <a href="http://www.facebook.com/sharer.php?u=<?php echo e($socialbuzzList->product_link); ?>" target="_blank" class="social-btn-facebook btn modal-btn btn-bg customer share">
                                             <i class="fa fa-facebook"> </i>
                                             <span class="separator"></span> FACEBOOK</a>
                                          </li>
                                          <li class="list-item-instagram">
                                             <a href="https://plus.google.com/share?url=<?php echo e($socialbuzzList->product_link); ?>" target="_blank" class="social-btn-instagram btn modal-btn btn-bg customer share">
                                             <i class="fa fa-google-plus"></i>
                                             <span class="separator"></span> GOOGLE +</a>
                                          </li>
                                          <li class="list-item-twitter">
                                             <a href="http://twitter.com/share?text=share&url=<?php echo e($socialbuzzList->product_link); ?>

                                             " target="_blank" class="social-btn-twitter btn modal-btn btn-bg customer share">
                                             <i class="fa fa-twitter"></i>
                                             <span class="separator"></span> TWITTER</a>
                                          </li>
                                          <li class="list-item-linkedin">
                                             <a href="http://www.linkedin.com/shareArticle?mini=true&amp;url=<?php echo e($socialbuzzList->product_link); ?>" target="_blank" class="social-btn-linkedin btn modal-btn btn-bg customer share">
                                             <i class="fa fa-linkedin" aria-hidden="true"></i>
                                             <span class="separator"></span> LINKEDIN</a>
                                          </li>
                                       </ul>
                                    </div>
                                 </div>
                                 <?php else: ?>
                                 <h4 class="text-center">No product added to share..Keep exploring on <b class="text-danger">Future Starr Social Buzz</b></h4>
                                 <?php endif; ?>
                              </div>
                              <div class="modal-footer">
                                 <!-- <button type="submit" class="btn btn-danger">SHARE</button> -->
                                 <button type="button" class="btn btn-default btn-d" data-dismiss="modal">CANCEL</button>
                              </div>
                           </div>
                          
                        </div>
                     </div>
                  </div>
                  <!-- Share Modal End-->

                  <?php
                  $i++;
                  $j++; 
                  $k++;
                  $c++;
                  ?>
                  <?php endif; ?>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  <?php else: ?>
                  <h2 class="text-danger text-center extra-str" style="margin-top: 5pc; margin-bottom: 5pc;">No Social Buzz available. </h2>
                  <?php endif; ?>
                  </div>           
               </div>
               <div class="pagination-n">
                  <!-- Pagination links goes here --->
                  <?php if($socialBuzzCount > 10): ?>
                  <a href="javascript:void(0);" id="<?php echo e($socialbuzzList->id); ?>" class="show_more btn text-center" style="background:#b43e38;border-radius: 6px;color: #fff"  title="Load more posts" data-category="<?php echo e($categoryInfo->id); ?>">Show more</a>

                  <span class="loding btn btn-success text-center" style="display: none;">
                     <span class="loding_txt">Loading...</span>
                  </span>
                  <?php endif; ?>

               </div>
            </div>
         </div>

         <div class="col-md-2 col-sm-2 sidebar-sec">
            <?php if(count($ads) > 0 ): ?>
            <?php $__currentLoopData = $ads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
            $allowedMimeTypes = ['image/jpeg','image/gif','image/png','image/bmp','image/svg+xml','video/mp4', 'video/mkv', 'video/.wav'];
            $contentType = ($ad->video_path);
            if(strstr($contentType, "video/")) {
            $video = explode(".",$ad->video_path);
            if(strtolower(end($video)) =="mp4" || strtolower(end($video)) =="ogv"){
            ?>
            <div class="buzz-side-sec" onclick="addAdView('<?php echo e($ad->ad_id); ?>')" data-id="<?php echo e($ad->ad_id); ?>">
               <a target="_blank" href="<?php echo e(route('talent.productInfo',$ad->product_id)); ?>">
                  <video id="my-player" style="width: 100%" controls>
                     <source src="<?php echo e(asset($ad->video_path)); ?>" type="video/mp4">
                     <source src="<?php echo e(asset($ad->video_path)); ?>" type="video/ogg">
                     Your browser does not support
                     HTML5 video.
                  </video>
               </a>
            </div>
            <?php } else if(strtolower(end($video)) =="mkv") { ?>  
            <div class="buzz-side-sec" onclick="addAdView('<?php echo e($ad->ad_id); ?>')" data-id="<?php echo e($ad->ad_id); ?>">
               <a target="_blank" href="<?php echo e(route('talent.productInfo',$ad->product_id)); ?>">
                  <video id="my-player" style="width: 100%" controls>
                     <source src="<?php echo e(asset($ad->video_path)); ?>" type="video/x-matroska">
                     <source src="<?php echo e(asset($ad->video_path)); ?>" type="video/x-matroska">
                     Your browser does not support
                     HTML5 video.
                  </video>
               </a>
            </div>
            <?php
            }
            } else if(strstr($contentType, "image/")){
            if(! in_array($contentType, $allowedMimeTypes) ){
            $adImage= 'assets/images/social-buzz/ad.png'; ?>
            <div class="buzz-side-sec" onclick="addAdView('<?php echo e($ad->ad_id); ?>')" data-id="<?php echo e($ad->ad_id); ?>">
               <a target="_blank" href="<?php echo e(route('talent.productInfo',$ad->product_id)); ?>">
               <img src="<?php echo e(asset($adImage)); ?>">
               </a>
            </div>
            <?php } else { ?>
            <div class="buzz-side-sec" onclick="addAdView('<?php echo e($ad->ad_id); ?>')" data-id="<?php echo e($ad->ad_id); ?>">
               <a target="_blank" href="<?php echo e(route('talent.productInfo',$ad->product_id)); ?>">
               <img src="<?php echo e(asset($ad->video_path)); ?>">
               </a>
            </div>
            <?php }
            }
            ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
            <?php for($i = 0; $i <= 4; $i++): ?>
            <?php if(Auth::check() && Auth::user()->role_id =='4'): ?>
            <div class="place_ad_here">
               <a href="<?php echo e(route('seller.commercial-ads-dashboard')); ?>">
               <img class="place_ad_here-image" src="<?php echo e(asset('assets/images/social-buzz/Place-Ad.jpg')); ?>" alt="place_ad_here-image"></a>
               </a>
            </div>
            <?php elseif(Auth::guest() || Auth::user()->role_id == '3'): ?>
            <div class="place_ad_here">
               <a href="javascript:void();" data-toggle="modal" data-target="#place_ad_here">
               <img class="place_ad_here-image" src="<?php echo e(asset('assets/images/social-buzz/Place-Ad.jpg')); ?>" alt="place_ad_here-image"></a>
               </a>
            </div>
            <?php endif; ?>
            <?php endfor; ?> 
            <?php endif; ?>
         </div>
      </div>
   </div>
   </div>
</section>

<div class="container">
   <!-- Modal -->
   
</div>
<div class="social-buzz-modals">
   <div class="modal fade share-modal" id="place_ad_here" role="dialog">
      <div class="modal-dialog">
         <form #social="ngForm" (ngSubmit)="shareOnSocialMedia(social)">
         <div class="modal-content">
            <div class="modal-header">
               <button type="button" class="close" data-dismiss="modal">&times;</button>
               <h4 class="modal-title"> Place Ad here </h4>
            </div>
            <div class="modal-body">
               <h4 class="text-center">Seller can only post ads.</h4>
               <h5 class="text-center">Please login into your Seller's account or Register a new account.</h5>
            </div>
            <div class="modal-footer">
               <!-- <button type="submit" class="btn btn-danger">SHARE</button> -->
               <!-- <button type="button" class="btn btn-default btn-d" data-dismiss="modal">CANCEL</button> -->
            </div>
         </div>
         </form>
      </div>
   </div>
</div>
<div class="messageContainer"></div>



   <!-- Modal -->
<div class="modal fade" id="blogpostModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="margin-top: 140px;">
    <div class="modal-content">
      <div class="">
         <div class="listing-buzz row">
               <div class="col-md-12">
                  <div class="main-sec-listinhg">
         <div class="comment-sec align-sec">
            <img src="<?php echo e(asset('assets/images/social-buzz/logo-listing.png')); ?>" alt="Future star favicon">
            <span>Start Promoting!</span>
            <button type="button" class="" style="float: right;border: 1px solid;border-radius: 5px;padding-right: 10px;" data-dismiss="modal">
               <span><i class="fa fa-times text-danger" aria-hidden="true"></i></span></button>
         </div>
          <form  id="social-buzz-form" method="POST" enctype="multipart/form-data" action="<?php echo e(route('social-buzz.store')); ?>">
                        <?php echo csrf_field(); ?>
            <div class="message-box align-sec">
               <textarea class="form-control <?php $__errorArgs = ['comment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="exampleFormControlTextarea1" rows="3" placeholder="Enter text here..." name="comment" data-emojiable="true"
                              data-emoji-input="unicode"required style="border: 3px solid #fff41c; height:140px;"></textarea>
               <?php $__errorArgs = ['comment'];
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
                        <input type="hidden" name="category_id" value="<?php echo e($categorySelect); ?>">
                        <div class="input-sec" style="padding: 20px;padding-top: 0px;padding-bottom: 0px;">
                           <div class="chose_product">
                              <label class="label_pro" >
                              <span class="sta-r"><i class="fa fa-star" aria-hidden="true"></i></span> 
                              Seller only
                              <span class="sta-r"><i class="fa fa-star" aria-hidden="true"></i></span>
                              </label>
                              <select style="margin-top: 20px; border: 3px solid #fff41c;width: 100%;" class="form-control" id="product_link" name="product_link">
                                 <option value="">Please choose product</option>
                                 <?php if(!empty($products)): ?>
                                 <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                 <option value="<?php echo e(url('talent-mall/product-info/'.$value->slug)); ?>"><?php echo e($value->title); ?></option>
                                 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                 <?php else: ?> 
                                 <option value="" style="color: red;">No Product Available</option>
                                 <?php endif; ?>
                              </select>
                           </div>
                           <span class="file-input d-flex align-items-center" >
                           <img src="<?php echo e(asset('assets/images/social-buzz/camera-clip.webp')); ?>">
                           <label style="font-size: 14px; color: #979797; font-weight: normal; margin-top: 9px; padding: 6px; border-radius: 9px;" id="upload_label">Upload Image/Video</label>
                           <input required="required" type="file" title="Add Image(jpeg,png,jpg), Audio(Mp3),Video(Mp4 ,Max-duration: 1-30 minutes)" id="chooseFile" name="profile_pic" class="mb-0 p-0 tooltip">
                           <?php $__errorArgs = ['profile_pic'];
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
                           </span>
                        </div>
                        <div class="social_buzz_submit_box" style="padding: 20px;">
                           <?php if($check==true): ?>
                           <button type="submit" class="hide-off">Send</button>
                           <button  id='loader-button' style='display: none;' class="btn btn-primary sp" type="button" disabled >
                           <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                           Sending
                           </button>
                           <?php else: ?>
                           <button type="button" data-toggle="modal" data-target="#register_my_model">Send</button>
                           <?php endif; ?>
                        </div>
                        <span >
                        <div class="row" >
                           <div class="col-lg-12">
                           <i onclick="removePreviewvalue()" class="fa fa-times text-danger remove-preview" style="display:none;" aria-hidden="true"></i>
                           </div>
                        </div>
                        <img style="height:150px !important; padding:8px; border:1px solid #ddd; border-radius:10px;width:300px !important; display: none;margin-left: 24px;" id="show_image" src="#" alt="image preview"></br>
                        <audio id="sound" controls style="display: none;"></audio>
                        <video autoplay="true" width="300" controls id="video_here1" style="width: 47% !important; margin-top: -28px;margin-left: 24px; display: none;">
                           <source src="" id="video_here">
                           Your browser does not support HTML5 video.
                        </video>
                     </span>
                     </form>
                  </div>
               </div></div></div>
    </div>
  </div>
</div>




<?php echo $__env->make('frontend.talent.login', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<a class="scroll-top-arrow" href="javascript:void(0);" style="display: inline;"><i  class="ti-arrow-up"></i></a>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('javascript'); ?>
  <script src="https://futurestarr.com/public/assets/admin/plugins/moment/moment.min.js" ></script>
   
   <link rel="stylesheet" href="<?php echo e(asset('assets/css/emojionearea.min.css')); ?>">
   <script src="<?php echo e(asset('assets/js/emojionearea.min.js')); ?>" type="text/javascript"></script>

<script type="text/javascript">
  
      function removePreviewvalue()
      {
         console.log("file value clear")
         document.getElementById('video_here1').remove()
         document.getElementById('chooseFile').value=''
      }
      
   $(document).ready(function()
   {
     //Changed By Chetan
     $('#exampleFormControlTextarea1').emojioneArea({
         useSprite: false,
         pickerPosition: "top"
      });

       $(document).on('click','.show_more',function()
       {
           var ID = $(this).attr('id');
           var category_id = $(this).data('category');
           
           $('.show_more').hide();
           $('.loding').show();
           $.ajax({
                 url: '<?php echo route('social-buzz.index'); ?>',
                 type: 'GET',
                 data: 
                 {
                     "_token": "<?php echo e(csrf_token()); ?>",
                     "category": category_id,
                     "social_buzz_id":ID
                 },
                 success: function(response) 
                 {
                      $('.loding').remove();
                      $("#social-buzz-list").append(response.social_buzz);
                      $(".show_more").remove();
                      if(response.count  > 10) 
                      {
                        $(".pagination-n").append(response.category);  
                      } 
                  },
                 error:function(error) 
                 {
                    console.log('error', error);
                 }
           });
       });

       $(document).on('mouseover','.js-click-video',function()
       {  
        var userId_check = $('.user_id_check').val();
         var postId = $(this).data('id');
         if (userId_check != null) 
         {
         var url = '<?php echo route('social-buzz.storeViewcount'); ?>';
         $.ajax({
            type: "post",
            url: url,
            data: 
            {
                  "_token": "<?php echo e(csrf_token()); ?>",
                  "post_id":postId
            },
           
            success: function(response)
            {
               console.log(response);
            },
            
            error: function(data)
            {
              if(data)
              {
                toastr.error('Bad Request.');
              }
            }
         });
       }
      });
   });
   function commentSave(postId) 
   {
         var url = '<?php echo route('social-buzz.storeComments'); ?>';
         var comment = $("textarea#comment_txt"+postId).val();
         //Disable our button
          $("#social-comment"+postId).prop('disabled',true);

         $.ajax({
            type: "post",
            url: url,
            data: {
                  "_token": "<?php echo e(csrf_token()); ?>",
                  "comment": comment,
                  "post_id":postId
            },
           
            success: function(response)
            {
                 $("#social-comment").prop('disabled',false);
                 if(response.validation_error) 
                 {
                    $("#social-comment").show();
                    toastr.warning(response.validation_error);
                    $('[id^="comment_txt"]').css('border-color', '#ff503f');
                 }
                 if(response.success) 
                 {
                    toastr.success(response.success);
                       setTimeout(function(){ window.location.reload() }, 2000);
                        setTimeout(function() {
                      $('#social-comment').removeAttr('disabled');},2000);
                      
                 }
                  if(response.error) 
                  {
                     $("#social-comment").prop('disabled',false);
                     toastr.error(response.error);
                  }
            },
            
            error: function(data)
            {
              if(data)
              {
                toastr.error('Bad Request.');
              }
            }
        });
   }
   function addAward(postId)
   {
         $('[id^="giveAward"]').modal('hide');
         var url = '<?php echo route('social-buzz.storeAward'); ?>';     
         $.ajax({
            type: "post",
            url: url,
            data: {
                  "_token": "<?php echo e(csrf_token()); ?>",
                  "post_id":postId
            },
            success: function(response)
            {
                 if(response.validation_error) 
                 {
                    toastr.warning(response.validation_error);
                 }
                 if(response.success) 
                 {
                    toastr.success(response.success);
                       setTimeout(function(){ window.location.reload() }, 1000);
                 }
                  if(response.error) 
                  {
                    toastr.error(response.error);
                  }
            },
            error: function(data)
            {
              if(data)
              {
                toastr.error('Bad Request.');
              }
            }
        });
   }
   
   function addRider(postId)
   {
         $('[id^="ridersModal"]').modal('hide');
         var url = '<?php echo route('social-buzz.storeRider'); ?>';     
         $.ajax({
            type: "post",
            url: url,
            data: {
                  "_token": "<?php echo e(csrf_token()); ?>",
                  "post_id":postId
            },
            success: function(response)
            {
              console.log(response);
                 if(response.validation_error) 
                 {
                    toastr.warning(response.validation_error);
                 }
                 if(response.status == 200) 
                 {
                     // console.log('addRider')
                    toastr.success(response.success);
                       setTimeout(function(){ window.location.reload() }, 500);
                 }
                  if(response.error) 
                  {
                    toastr.error(response.error);
                  }
                  if(response.info) 
                  {
                     toastr.info(response.info);
                  }
            },
            error: function(data)
            {
              if(data)
              {
                console.log(data);
                toastr.error('Bad Request.');
              }
            }
        });
      }
   function goToPurchaseProduct(productLink)
   {
    if(productLink) 
    {
        $('[id^="purchaseModal"]').modal('hide');
        window.open(productLink);
    }
   }
   function reportUser(postId, userId)
   {
         $('[id^="reportUser"]').modal('hide');
         var url = '<?php echo route('social-buzz.reportUser'); ?>';     
         $.ajax({
            type: "post",
            url: url,
            data: {
                  "_token": "<?php echo e(csrf_token()); ?>",
                  "post_id":postId,
                  "user_id":userId
            },
            success: function(response){
                 if(response.validation_error) {
                    toastr.warning(response.validation_error);
                 }
                 if(response.success) {
                    toastr.success(response.success);
                       setTimeout(function(){ window.location.reload() }, 1000);
                 }
                 if(response.error) {
                    toastr.error(response.error);
                 }
            },
            error: function(data){
              if(data){
                toastr.error('Bad Request.');
              }
            }
        });
   }

   
</script>
<script type="text/javascript">
   $(document).ready(function(){
       var value = '<?php Session::get('isOpen') ?>';
       if(value == true) {
         $('#stripeModal').modal('show');  
       }
   });
   
   
   ;(function($){
   
   /**
   * jQuery function to prevent default anchor event and take the href * and the title to make a share popup
   *
   * @param    {[object]} e           [Mouse event]
   * @param    {[integer]} intWidth   [Popup width defalut 500]
   * @param    {[integer]} intHeight  [Popup height defalut 400]
   * @param    {[boolean]} blnResize  [Is popup resizeabel default true]
   */
   $.fn.customerPopup = function (e, intWidth, intHeight, blnResize) {
   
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
   
   $(document).ready(function ($) {
   $('.customer.share').on("click", function(e) {
       $(this).customerPopup(e);
   });
   });
   
   }(jQuery));
</script>
<script type="text/javascript">
   function addAdView(adId) {
        var url = '<?php echo route('social-buzz.add-ad-views'); ?>';     
         $.ajax({
            type: "post",
            url: url,
            data: {
                  "_token": "<?php echo e(csrf_token()); ?>",
                  "ad_id":adId
            },
            success: function(response){
            /*     if(response.validation_error) {
                    toastr.warning(response.validation_error);
                 }
                 if(response.success) {
                    toastr.success(response.success);
                       setTimeout(function(){ window.location.reload() }, 1000);
                 }
                  if(response.error) {
                    toastr.error(response.error);
                  }*/
            },
            error: function(data){
              /*  toastr.error('Bad Request.')*/;
            }
        });
   }
</script>
<script type="text/javascript">
   $(document).ready(function(){
       $('#show_image').hide();
       $('.remove-preview').hide();
       $('#sound').hide();
       $('#video_here1').hide();
    });
   function readSocialBuzzURL(input) {
     if (input.files && input.files[0]) {
       var reader = new FileReader();
      
       reader.onload = function(e) {
          //console.log(e.target.result);
          var hasString = e.target.result
          if (hasString.indexOf('data:image/jpeg') > -1 || hasString.indexOf('data:image/png') > -1 || hasString.indexOf('data:image/jpg') > -1){
              $('#sound').hide();
              $('#video_here1').hide();
              $('#show_image').show();
              $('#show_image').attr('src', e.target.result);
              $('#upload_label').removeClass("label-upload");
         } else if(hasString.indexOf('data:audio/mp3') > -1 || hasString.indexOf('data:audio/mpeg') > -1){
              $('#show_image').hide();
              $('#video_here1').hide();
              var sound = document.getElementById('sound');
              sound.src = URL.createObjectURL(input.files[0]);
              sound.onend = function(e) {
                URL.revokeObjectURL(input.src);
              }
              $('#sound').show();
              $('#upload_label').removeClass("label-upload");
         } else if(hasString.indexOf('data:video/mp4') > -1){
              $('#sound').hide();
              $('#show_image').hide();
              var $source = $('#video_here');
              $source[0].src = URL.createObjectURL(input.files[0]);
              $source.parent()[0].load();
              $('#video_here1').show();
              $('#upload_label').removeClass("label-upload");
         }  else {
             
         }
         $('.remove-preview').show();
       }
       reader.readAsDataURL(input.files[0]);
     }
     $(document).on("click",".remove-preview",function() {
         $('#show_image').hide();
         $('#sound').hide();
         $('#video_here1').hide();
         $('#upload_label').addClass("label-upload");
         $(this).hide();
         $('[id^="chooseFile_edit"]').val('');
     });
   }
   
   jQuery(document).on('change', "#chooseFile", function() {
      console.log('image upload')
       var fileName = $('#chooseFile')[0].files[0].name;
          var file = $('#chooseFile')[0].files[0];
          var fileType = file["type"];
          
          var checkFileSize =  $('#chooseFile')[0].files[0].size/ 1024;
          if(checkFileSize > 40000)
          {
            toastr.info('Future Starr accepts videos at 3 seconds to 60 seconds long only.');
            jQuery("#chooseFile").val('');
            return false;
          }
          if(fileType == "video/mp4"){
               var vid = document.createElement('video');
               var fileURL = URL.createObjectURL(file);
               vid.src = fileURL;
             // wait for duration to change from NaN to the actual duration
               vid.ondurationchange = function() {
                   var duration = this.duration;
                   if(duration > 1800 || duration < 1) {
                      jQuery("#chooseFile").val('');
                      toastr.error('Invalid video duration.Video duration should be between 1-30 minutes.');
                      jQuery("#chooseFile").val('');
                      return false;
                   }
               };
          } else {
              var validImageTypes = ["image/jpg" ,"image/jpeg", "image/png", "audio/mp3", "audio/mpeg", "video/mp4"];

              if ($.inArray(fileType, validImageTypes) > 0) {    
                  $("#noFile1").text(fileName);
              } else {
                  $("#chooseFile").val('');
                  toastr.error('Invalid Image, Audio or video format.');
              }  
           }
          
     readSocialBuzzURL(this);
   });
   
</script>
<!---------  Social Buzz Edit Script Start ---------->
<script type="text/javascript">
   $(document).ready(function(){
      
    $('[id^="show_image_edit"]').hide();
    $('[id^="sound_edit"]').hide();
    $('[id^="video_here1_edit"]').hide();
   });
   function readSocialBuzzURLEdit(input) {
      console.log('in read')
   if (input.files && input.files[0]) {
    var reader = new FileReader();
   
    reader.onload = function(e) {
      // console.log(e.target.result);
       var hasString = e.target.result
       if (hasString.indexOf('data:image/jpeg') > -1 || hasString.indexOf('data:image/png') > -1 || hasString.indexOf('data:image/jpg') > -1){
           $('[id^="sound_edit"]').hide();
           $('[id^="video_here1_edit"]').hide();
           $('[id^="show_image_edit"]').show();
           $('[id^="show_image_edit"]').attr('src', e.target.result);
      } else if(hasString.indexOf('data:audio/mp3') > -1 || hasString.indexOf('data:audio/mpeg') > -1){
           $('[id^="show_image_edit"]').hide();
           $('[id^="video_here1_edit"]').hide();
           var sound = document.getElementById('sound');
           sound.src = URL.createObjectURL(input.files[0]);
           sound.onend = function(e) {
             URL.revokeObjectURL(input.src);
           }
           $('[id^="sound_edit"]').show();
      } else if(hasString.indexOf('data:video/mp4') > -1){
           $('[id^="sound_edit"]').hide();
           $('[id^="show_image_edit"]').hide();
           var $source = $('[id^="video_here_edit"]');
           $source[0].src = URL.createObjectURL(input.files[0]);
           $source.parent()[0].load();
           $('[id^="video_here1_edit"]').show();
      }  else {
          
      }
    }
    reader.readAsDataURL(input.files[0]);
   }
   }
   
   jQuery(document).on('change', '[id^="chooseFile_edit"]', function() {
      // console.log('sfgsdfsdfdsfsdf');
    var fileName = $('[id^="chooseFile_edit"]')[0].files[0].name;
       var file = $('[id^="chooseFile_edit"]')[0].files[0];
       var fileType = file["type"];
       var checkFileSize =  $('[id^="chooseFile_edit"]')[0].files[0].size/ 1024;
       if(checkFileSize > 10000){
         toastr.info('FutureStarr accept maximum file size of 10MB.');
         $('[id^="chooseFile_edit"]').val('');
         return false;
       }
       if(fileType == "video/mp4"){
            var vid = document.createElement('video');
            var fileURL = URL.createObjectURL(file);
            vid.src = fileURL;
          // wait for duration to change from NaN to the actual duration
            vid.ondurationchange = function() {
                var duration = this.duration;
                if(duration > 1800 || duration < 1) {
                   $('[id^="chooseFile_edit"]').val('');
                   toastr.error('Invalid video duration.Video duration should be between 1-30 minutes.');
                   return false;
                }
            };
       } else {
           var validImageTypes = ["image/jpg" ,"image/jpeg", "image/png", "audio/mp3", "audio/mpeg", "video/mp4"];
           if ($.inArray(fileType, validImageTypes) > 0) {    
               $("#noFile1_edit").text(fileName);
           } else {
               $('[id^="chooseFile_edit"]').val('');
               toastr.error('Invalid Image, Audio or video format.');
           }  
        }
       
   readSocialBuzzURLEdit(this);
   });
</script>
<script type="text/javascript">

   $('[id^="edit_scoial_buzz_form"]').on('submit', function(event){
   event.preventDefault();
   $.ajax({
   url:"<?php echo route('edit-scoial-buzz'); ?>",
   method:"POST",
   data:new FormData(this),
   dataType:'JSON',
   contentType: false,
   cache: false,
   processData: false,
   beforeSend: function(){
    // Show image container
    $('[id^="loader"]').show();
    $('[id^="edit_button"]').hide();
   },
   success:function(response) {
      console.log(response);
       if(response.success) {
          $('[id^="edit_social_buzz"]').modal('hide');
           toastr.success(response.success);
              setTimeout(function(){ window.location.reload(); }, 1000);
        }
        if(response.error) {
         toastr.error(response.error);
        }
        if(response.warning) {
           toastr.warning(response.warning);
        }
   },
    complete:function(data){
       // Hide image container
       $('[id^="loader"]').hide();
   }, error:function(data) {
       $('[id^="edit_button"]').show();
   }
   })
   });
   
   $(function(){
      $('.modal').on('hidden.bs.modal', function(){
          $('[id^="chooseFile_edit"]').val('');
          $('[id^="show_image_edit"]').hide();
          $('[id^="sound_edit"]').hide();
          $('[id^="video_here1_edit"]').hide();
   });
   });
   
   $(function(){
    $('#social-buzz-form').submit(function() {
        $('#loader-button').show(); 
        $(".hide-off").hide();
      return true;
    });
   });
function fileload() {
     $('#fileload').hide();

}



</script>
<!---------  Social Buzz Edit Script End ---------->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.talent', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/customer/www/staging2.futurestarr.com/resources/views/frontend/socialbuzz/index.blade.php ENDPATH**/ ?>