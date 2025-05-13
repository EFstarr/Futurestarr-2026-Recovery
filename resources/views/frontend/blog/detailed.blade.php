@extends('layouts.talent')
@section('content')

<!-- Blog Post Banner -->
<section class="wow fadeIn cover-background background-position-top top-space" style="background-image:url({{ asset('assets/images/blog-list-banner-one.png')}});">
   <div class="opacity-medium bg-extra-dark-gray"></div>
   <div class="container text-center">
      <h1 class="alt-font text-white font-weight-600 mb-2">{{ $blogData->meta_tags }}</h1>
      <span class="text-white opacity6 alt-font">Posted on {{ \Carbon\Carbon::parse($blogData->date)->format('F d, Y') }} by {{ $blogData->author_first_name }} {{ $blogData->author_last_name }}</span>
   </div>
</section>

<!-- Main Blog Content -->
<section>
   <div class="container">
      <!-- AdSense Top Leaderboard -->
      <ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-5874817565023470" data-ad-slot="3470356622" data-ad-format="auto" data-full-width-responsive="true"></ins>
      <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>

      <div class="row">
         <!-- Blog Post Body -->
         <main class="col-md-8 col-lg-9 mb-5">
            <article class="blog-details-da border-all blog-details-text">
               @if(!empty($blogData->blog_img))
               <img src="{{ asset($blogData->blog_img) }}" class="img-fluid mb-3" alt="{{ $blogData->alt ?? 'blog_img' }}" style="max-height: 450px; object-fit: cover;">
               @endif

               <!-- GPT_INSERT_SLOT:meta -->
               <h2>{{ $blogData->meta_tags }}</h2>

               <!-- AdSense In-Content Unit 1 -->
               <ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-5874817565023470" data-ad-slot="6773524425" data-ad-format="auto"></ins>
               <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>

               <!-- Blog Content -->
               <div class="content pt-3">
                  <!-- GPT_INSERT_SLOT:content -->
                  {!! $blogData->content !!}
               </div>

               <!-- AdSense In-Content Unit 2 -->
               <ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-5874817565023470" data-ad-slot="6965096111" data-ad-format="auto"></ins>
               <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>

               <!-- Share Buttons -->
               <div class="text-center pt-4">
                  <h3>Share This Article</h3>
                  <ul class="list-inline">
                     <li class="list-inline-item"><a href="http://www.facebook.com/sharer.php?u={{Request::url()}}" target="_blank"><i class="fa fa-facebook"></i></a></li>
                     <li class="list-inline-item"><a href="http://twitter.com/share?url={{Request::url()}}" target="_blank"><i class="fa fa-twitter"></i></a></li>
                     <li class="list-inline-item"><a href="http://www.linkedin.com/shareArticle?mini=true&amp;url={{Request::url()}}" target="_blank"><i class="fa fa-linkedin"></i></a></li>
                  </ul>
               </div>
            </article>
         </main>

         <!-- Sidebar with Sticky Ad -->
         <aside class="col-md-4 col-lg-3">
            <div class="side-ad-desktop sticky-top">
               <ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-5874817565023470" data-ad-slot="1452080838" data-ad-format="auto"></ins>
               <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
            </div>
         </aside>
      </div>
   </div>
</section>

<!-- Sticky Footer Ad -->
<ins class="adsbygoogle" style="display:block" data-ad-client="ca-pub-5874817565023470" data-ad-slot="5937771705" data-ad-format="auto"></ins>
<script>(adsbygoogle = window.adsbygoogle || []).push({});</script>

@endsection
