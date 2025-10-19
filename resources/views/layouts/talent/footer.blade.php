{{-- =================================================================== --}}
{{-- CHAT MODULE --}}
{{-- =================================================================== --}}
@auth
    @if(Auth::user()->role_id != '1')
        <div class="chat-toggle-button" id="open-chat-window">
            <a href="javascript:void(0);">
                <img loading="lazy" decoding="async" alt="My Profile" src="{{ asset(Auth::user()->profile_pic ?? 'assets/images/star-logo.png') }}">
                <span><i class="fa fa-star text-success" aria-hidden="true"></i></span>
            </a>
        </div>

        @include('chat-module')
        @include('chat-box')
    @endif
@endauth


{{-- =================================================================== --}}
{{-- FOOTER --}}
{{-- =================================================================== --}}
<footer class="footer-main">
    <div class="container footer-s">
        <div class="row footer foot">

            <div class="col-sm-3">
                <h4>Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="/">Home</a></li>
                    <li><a href="{{ route('about-us') }}">About Us</a></li>
                    <li><a href="{{ route('search.index') }}">Starr Search</a></li>
                    <li><a href="{{ route('talent.index') }}">Talent Mall</a></li>
                    <li><a href="{{ route('blog.index') }}">Blog</a></li>
                    <li><a href="{{ route('contact-us.index') }}">Contact Us</a></li>
                </ul>
            </div>
        
            <div class="col-sm-3">
                <h4>Terms & Privacy</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('privacy-policy') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('term-conditions') }}">Terms and Conditions</a></li>
                    <li><a href="{{ route('refund-policy') }}">Refund Policy</a></li>
                </ul>
            </div>
        
            <div class="footer-s col-sm-3">
                <h4>Contact Us</h4>
                {{-- 
                    THE FIX:
                    Using optional($site_config) prevents the 500 error if $site_config
                    is null (e.g., on a fresh local database).
                --}}
                <ul class="footer-links">
                    <li><strong>Phone:</strong> <a href="tel:{{ optional($site_config)->contact_number }}">{{ optional($site_config)->contact_number ?? 'N/A' }}</a></li>
                    <li>{!! optional($site_config)->address !!}</li>
                </ul>
            </div>

            <div class="col-sm-3">
                <h4>Connect with Us</h4>
                <div class="footer-box">
                    <ul class="social-icon">
                        <li><a data-toggle="tooltip" title="Facebook" href="{{ optional($site_config)->facebook }}" target="_blank"><i class="fa fa-facebook"></i></a></li>
                        <li><a data-toggle="tooltip" title="Twitter" href="{{ optional($site_config)->twitter }}" target="_blank"><i class="fa fa-twitter"></i></a></li>
                        <li><a data-toggle="tooltip" title="LinkedIn" href="{{ optional($site_config)->linkedin }}" target="_blank"><i class="fa fa-linkedin"></i></a></li>
                        <li><a data-toggle="tooltip" title="News Feeds" href="https://feeds.feedburner.com/futurestarr/KCicQxJTEqv" target="_blank"><i class="fa fa-rss"></i></a></li>
                    </ul>
                    <a href="https://play.google.com/store/apps/details?id=com.futurestarrmarketplace&pli=1" target="_blank">
                        <img loading="lazy" decoding="async" alt="FutureStarr App on Google Play" title="FutureStarr App" src="{{ asset('assets/footer/google-play.png') }}">
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12 footer-m">
                <p>© {{ date('Y') }}, Future Starr Media LLC, All Rights Reserved</p>
            </div>
        </div>
    </div>
</footer>

{{-- =================================================================== --}}
{{-- SESSION MESSAGES & SCRIPTS --}}
{{-- =================================================================== --}}

<script>
    @if(Session::has('success'))
        toastr.success("{{ Session::get('success') }}", "");
    @elseif(Session::has('error'))
        toastr.error("{{ Session::get('error') }}");
    @elseif(Session::has('warning'))
        toastr.warning("{{ Session::get('warning') }}");
    @elseif(Session::has('info'))
        toastr.info("{{ Session::get('info') }}");
    @endif
</script> 

@auth
    @if(Auth::user()->role_id == '3')
        {{-- This script should be moved to your main app.js file --}}
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                fetch('{!! route('buyer.checkUserlogin') !!}', {
                    headers: { "X-Requested-With": "XMLHttpRequest" }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.checkUserlogin != null) {
                        jQuery("#account_change_modal").modal('show');
                    }
                })
                .catch(error => console.error('Error fetching user login status:', error));
            });
        </script>
    @endif
@endauth

<script defer src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
<script defer src="{{ asset('assets/js/wow.min.js') }}"></script>
<script defer src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
<script defer src="{{ asset('assets/lightbox.js') }}"></script>
<script defer src="{{ asset('assets/prod/js/main.min.js') }}"></script>
<script defer src="{{ asset('assets/js/more_scripts.js') }}"></script>