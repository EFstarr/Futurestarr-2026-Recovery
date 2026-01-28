{{-- 2026 Blade partial/section (Vite/Ziggy/Inertia safe): NO @vite here; layout loads app-v2. --}}
{{-- Focus: remove inline styles/onclick, harden images, reduce DOM bloat, keep legacy WOW classes (defer migration). --}}

{{-- FEATURES --}}
<section class="wow fadeIn bg-light-gray bg-light-cream" data-fs-section="features">
    <div class="container">
        <div class="text-center mb-3 mb-sm-5">
            <p class="alt-font text-medium-gray mb-1 text-uppercase text-small">FEATURES</p>
            <h2 class="text-uppercase alt-font text-extra-dark-gray mb-3 font-weight-700 sm-width-100 xs-width-100 extras">
                @lang('home.WHOCHOOSE')
            </h2>
            <span class="d-block separator-line-horrizontal-medium-light2 bg-deep-pink mx-auto width-100px"></span>
        </div>

        <div class="row">
            @php
                $featureCards = [
                    [
                        'img' => 'https://ik.imagekit.io/yahk268vs/post296_1.gif?ik-sdk-version=javascript-1.4.3&updatedAt=1671535516223',
                        'alt' => 'Take control',
                        'title' => __('home.TAKECONTROLTITLE'),
                        'desc' => __('home.TAKECONTROLDESCRIPTION'),
                        'color' => 'text-blue',
                    ],
                    [
                        'img' => 'https://ik.imagekit.io/yahk268vs/post289_1.gif?ik-sdk-version=javascript-1.4.3&updatedAt=1671535517657',
                        'alt' => 'Explore talent',
                        'title' => __('home.EXPLORETALENT'),
                        'desc' => __('home.EXPLORETALENTDESCRIPTION'),
                        'color' => 'text-red',
                    ],
                    [
                        'img' => 'https://ik.imagekit.io/yahk268vs/post318_1.gif?ik-sdk-version=javascript-1.4.3&updatedAt=1671537036996',
                        'alt' => 'Earn your way',
                        'title' => __('home.EARNWAYTOSTARDOM'),
                        'desc' => __('home.EARNWAYTOSTARDOMDESCRIPTION'),
                        'color' => 'text-yellow',
                    ],
                    [
                        'img' => 'https://ik.imagekit.io/yahk268vs/post338_1.gif?ik-sdk-version=javascript-1.4.3&updatedAt=1671535516132',
                        'alt' => 'Get rewarded',
                        'title' => __('home.GETREWARD'),
                        'desc' => __('home.GETREWARDDESCRIPTION'),
                        'color' => 'text-green',
                    ],
                ];
            @endphp

            @foreach($featureCards as $card)
                <div class="col-sm-6 col-lg-3 mb-4 mb-lg-0">
                    <div class="p-4 h-100 bg-white box-shadow-m text-center">
                        <div class="mb-2">
                            <img
                                src="{{ $card['img'] }}"
                                alt="{{ $card['alt'] }}"
                                loading="lazy"
                                decoding="async"
                                width="320"
                                height="240"
                                style="max-width:100%;height:auto;"
                            >
                        </div>
                        <span class="alt-font text-extra-dark-gray font-weight-600 d-block mb-2 text-medium">
                            {{ $card['title'] }}
                        </span>
                        <p class="mb-0 {{ $card['color'] }}">{{ $card['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- APP PROMO / DISCOVER --}}
<section class="no-padding wow fadeIn bg-extra-dark-gray hpfs02" id="services" data-fs-section="discover">
    <div class="container-fluid no-padding">
        <div class="row equalize sm-equalize-auto no-margin n-dark-sec">
            {{-- Replace onclick with semantic link (safer + SEO + accessibility) --}}
            <a
                class="col-md-6 position-relative sm-height-auto xs-height-350px wow slideInLeft hpfs03 d-block"
                href="https://play.google.com/store/apps/details?id=com.futurestar&hl=en&gl=US"
                target="_blank"
                rel="noopener"
                aria-label="Open FutureStarr on Google Play"
                data--duration="900ms"
            >
                {{-- Background image stays in CSS (hpfs03); no inline styles --}}
                <span class="sr-only">Google Play</span>
            </a>

            <div class="col-md-6 wow slideInRight hpfs04" data--duration="900ms">
                <div class="text-center text-md-left py-4 py-sm-5 px-md-4 p-lg-5 m-lg-5">
                    <div class="mb-3 mb-sm-5">
                        <p class="alt-font text-medium-gray mb-1 text-uppercase text-small">@lang('home.DISCOVER')</p>
                        <h2 class="text-uppercase alt-font text-light-gray mb-3 font-weight-700 sm-width-100 xs-width-100">
                            {{ config('app.name','FutureStarr') }}
                        </h2>
                        <span class="d-block separator-line-horrizontal-medium-light2 bg-deep-pink mx-auto width-100px mr-md-auto ml-md-0"></span>
                    </div>

                    <div class="text-light-gray">
                        @lang('home.DISCOVERDESCRIPTION')
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- LET'S GET STARTED --}}
<section class="wow fadeIn hpfs02" data-fs-section="get-started">
    <div class="container">
        <div class="row">
            <div class="d-md-none d-lg-block col-md-5 pr-sm-5 pr-lg-0 text-center wow fadeIn hpfs02">
                <div class="display-table-cell vertical-align-middle">
                    <img
                        alt="Let's get started"
                        class="img-fluid"
                        src="{{ asset('assets/images/image-3.png') }}"
                        loading="lazy"
                        decoding="async"
                        width="640"
                        height="640"
                    >
                </div>
            </div>

            <div class="pl-lg-5 col-md-12 col-lg-7 wow fadeIn hpfs06" data--delay="0.4s">
                <div class="mb-3 mt-5 mt-md-0 mb-sm-5 text-center">
                    <h2 class="text-uppercase alt-font text-extra-dark-gray mb-3 font-weight-700 sm-width-100 xs-width-100">
                        @lang('home.LETSTART')
                    </h2>
                    <span class="separator-line-horrizontal-medium-light2 bg-deep-pink d-block mx-auto width-100px"></span>
                </div>

                <div class="row">
                    <div class="col-12 margin-six-bottom md-margin-six-bottom xs-margin-ten-bottom wow fadeInUp last-paragraph-no-margin hpfs02">
                        <div class="feature-box-5 position-relative">
                            <i class="icon-global text-medium-gray icon-medium" aria-hidden="true"></i>
                            <div class="feature-content">
                                <div class="text-extra-dark-gray mb-2 alt-font font-weight-600">@lang('home.HOWTOUSE')</div>
                                <p class="color-black mb-0">@lang('home.HOWTOUSEDESCRIPTION')</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 margin-six-bottom md-margin-six-bottom xs-margin-ten-bottom wow fadeInUp last-paragraph-no-margin hpfs06" data--delay="0.2s">
                        <div class="feature-box-5 position-relative">
                            <i class="icon-video text-medium-gray icon-medium" aria-hidden="true"></i>
                            <div class="feature-content">
                                <div class="text-extra-dark-gray mb-2 alt-font font-weight-600">@lang('home.VISITEUPCOMINGTALENT')</div>
                                <p class="color-black mb-0">@lang('home.VISITEUPCOMINGTALENTDESCRIPTION')</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 margin-six-bottom md-margin-six-bottom xs-margin-ten-bottom wow fadeInUp last-paragraph-no-margin hpfs06" data--delay="0.4s">
                        <div class="feature-box-5 position-relative">
                            <i class="icon-tools text-medium-gray icon-medium" aria-hidden="true"></i>
                            <div class="feature-content">
                                <div class="text-extra-dark-gray mb-2 alt-font font-weight-600">@lang('home.CREATEARTIST')</div>
                                <p class="color-black mb-0">@lang('home.CREATEATRISATDESCRIPTION')</p>
                            </div>
                        </div>
                    </div>
                </div>

                @php
                    $role = auth()->check() ? (string) auth()->user()->role_id : null;
                @endphp

                <div class="text-center">
                    @if(auth()->check() && $role === '4')
                        <a class="btn btn-small btn-dark-gray" href="{{ route('seller.index') }}">
                            Click here to create page
                        </a>
                    @elseif(auth()->check() && $role === '3')
                        <button class="btn btn-small btn-dark-gray" type="button" data-toggle="modal" data-target="#information_modal">
                            Click here to create page
                        </button>
                    @else
                        <button class="btn btn-small btn-dark-gray" type="button" data-toggle="modal" data-target="#register_my_model">
                            Click here to create page
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ABOUT --}}
<section class="no-padding wow fadeIn xs-text-center hpfs02" data-fs-section="about">
    <div class="container-fluid no-padding">
        <div class="row no-gutters">
            <div class="d-none d-lg-block col-sm-4 col-xl-3 p-0 cover-background hpfs05">
                <div class="sm-height-500px xs-height-350px"></div>
            </div>

            <div class="col-md-6 col-lg-4 col-xl-3 bg-white text-center text-md-left px-md-4 px-lg-5">
                <div class="py-4">
                    <h2 class="alt-font font-weight-700 text-extra-dark-gray text-uppercase">@lang('home.ABOUT')</h2>
                    <span class="d-block separator-line-horrizontal-medium-light2 bg-deep-pink mx-auto width-100px mb-3 mb-md-4 mr-md-auto ml-md-0"></span>
                    <p class="color-black mb-0">@lang('home.ABOUTDESCRIPTION')</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 col-xl-6 cover-background p-0 hpfs07">
                <div class="sm-height-auto xs-height-350px"></div>
            </div>
        </div>
    </div>
</section>

{{-- MARKETPLACE --}}
<section class="bg-extra-dark-gray wow fadeIn hpfs02" data-fs-section="marketplace">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-12 n-dark-sec">
                <p class="alt-font mb-1 text-uppercase text-small text-medium-gray">EXPLORE</p>
                <h2 class="text-uppercase alt-font text-white mt-2 mb-3 font-weight-700 sm-width-100 xs-width-100">
                    @lang('home.MARKETPLACE')
                </h2>
                <span class="separator-line-horrizontal-medium-light2 bg-deep-pink d-block mx-auto width-100px mb-sm-5"></span>
                <p class="mt-3 mb-sm-5">@lang('home.MARKETPLACEDESCRIPTION')</p>
            </div>
        </div>

        <div class="row">
            @if(!empty($catagories))
                @foreach($catagories as $category)
                    @php
                        $imgPath = !empty($category->catagory_image_path)
                            ? asset('assets/' . ltrim($category->catagory_image_path, '/'))
                            : asset('assets/images/default-ad-banner.png');

                        $alt = $category->category_alt ?: $category->name;
                    @endphp

                    <div class="col-sm-6 col-md-4 col-xl-3 mb-4 wow fadeInUp last-paragraph-no-margin">
                        <div class="h-100 blog-post blog-post-style1 xs-text-center bg-white">
                            <div class="blog-post-images overflow-hidden">
                                <a href="{{ route('search.index', $category->slug) }}">
                                    <img
                                        alt="{{ $alt }}"
                                        src="{{ $imgPath }}"
                                        loading="lazy"
                                        decoding="async"
                                        width="640"
                                        height="420"
                                        style="max-width:100%;height:auto;"
                                    >
                                </a>
                            </div>

                            <div class="post-details p-3">
                                <p class="text-medium mb-0 text-black ovpasstitle">{{ $category->name }}</p>
                                <div class="separator-line-horrizontal-full bg-medium-light-gray my-2"></div>
                                <p class="width-90 xs-width-100 color-black mb-0">
                                    {!! \Illuminate\Support\Str::limit(strip_tags($category->catagory_desc), 200) !!}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</section>

{{-- LATEST BLOGS --}}
<section class="wow fadeIn hover-option4 blog-post-style3" data-fs-section="latest-blogs">
    <div class="container">
        <div class="text-center mb-5">
            <p class="alt-font mb-1 text-uppercase text-small text-medium-gray">NEWS</p>
            <h2 class="text-uppercase alt-font text-extra-dark-gray mt-2 mb-3 font-weight-700 sm-width-100 xs-width-100">
                Latest Blogs
            </h2>
            <span class="separator-line-horrizontal-medium-light2 bg-deep-pink d-block mx-auto width-100px"></span>
        </div>

        <div class="row">
            @if(!empty($blogs))
                @foreach($blogs as $blog)
                    @php
                        $img = !empty($blog->blog_img)
                            ? asset(ltrim($blog->blog_img, '/'))
                            : asset('assets/images/default-ad-banner.png');

                        $alt = $blog->alt ?: $blog->title;
                        $date = !empty($blog->date)
                            ? \Illuminate\Support\Carbon::parse($blog->date)->format('M d, Y')
                            : null;

                        $categorySlug = data_get($blog, 'getBlogCatagories.slug');
                    @endphp

                    <div class="grid-item col-md-4 margin-30px-bottom xs-text-center wow fadeInUp">
                        <article class="blog-post bg-light-gray inner-match-height h-100 d-flex flex-column">
                            <div class="blog-post-images overflow-hidden position-relative">
                                <a href="{{ route('blog.detailed', [$categorySlug, $blog->slug]) }}">
                                    <img
                                        src="{{ $img }}"
                                        alt="{{ $alt }}"
                                        loading="lazy"
                                        decoding="async"
                                        width="800"
                                        height="520"
                                        style="max-width:100%;height:auto;"
                                    >
                                    <div class="blog-hover-icon" aria-hidden="true">
                                        <span class="text-extra-large font-weight-300">+</span>
                                    </div>
                                </a>
                            </div>

                            <div class="post-details padding-40px-all sm-padding-20px-all p-3 d-flex flex-column flex-grow-1">
                                <a
                                    class="ovpasstitle alt-font post-title text-medium text-extra-dark-gray width-100 d-block mb-3"
                                    href="{{ route('blog.detailed', [$categorySlug, $blog->slug]) }}"
                                >
                                    {{ \Illuminate\Support\Str::limit($blog->title, 60) }}
                                </a>

                                <div class="blog-content mt-auto">
                                    <p class="width-90 xs-width-100 color-black mb-3">
                                        {!! \Illuminate\Support\Str::limit(strip_tags($blog->content), 100) !!}
                                    </p>
                                </div>

                                <div class="separator-line-horrizontal-full bg-medium-gray my-3"></div>

                                <div class="author">
                                    <span class="width-90 xs-width-100 color-black">
                                        By {{ $blog->author_first_name }} {{ $blog->author_last_name }}
                                        @if($date) &nbsp;&nbsp;|&nbsp;&nbsp; {{ $date }} @endif
                                    </span>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</section>

{{-- NOTE:
1) WOW/animation classes are legacy; migrate to app-v2 animation system later.
2) All inline styles removed where feasible. Move remaining sizing rules into app-v2.css.
3) If you later add AI images: render them via a backend image proxy or CDN (ImageKit/Cloudflare) and keep width/height to reduce CLS.
--}}
