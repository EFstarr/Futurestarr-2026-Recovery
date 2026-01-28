// Custom JS from talent.blade.php
jQuery(document).ready(function() {
    // Set active class on navbar links
    jQuery(".nav.navbar-nav.navbar-right li").each(function() {
        if(jQuery(this).find('a').attr('href') == window.location.href) {
            jQuery('.nav.navbar-nav.navbar-right li').removeClass('active');
            jQuery(this).addClass('active');
        }
    });
});