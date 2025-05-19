// =====================
// FutureStarr Cleaned Script - Optimized (May 2025)
// =====================

var token = jQuery('meta[name="csrf-token"]').attr("content"),
    site_url = jQuery('meta[name="site-url"]').attr("content");

// Remove any intrusive modals from Google or HelpCrunch (failsafe)
setInterval(() => {
  const fcModal = document.querySelector('.fc-monetization-dialog-container');
  if (fcModal) fcModal.remove();

  const helpcrunchFrame = document.querySelector('.helpcrunch-iframe-wrapper');
  if (helpcrunchFrame) helpcrunchFrame.remove();
}, 1000);

// Login User AJAX
function LoginUser(e) {
    e.preventDefault();
    const s = {
        _token: token,
        email: jQuery("input[name=email]").val(),
        password: jQuery("input[name=password]").val(),
        remember: jQuery("input[name=remember]").val()
    };
    jQuery.ajax({
        type: "post",
        url: `${site_url}/login/user`,
        data: s,
        beforeSend: () => jQuery("#loader").show(),
        success: function(res) {
            if (res.status === "success") {
                eraseCookie("user_id");
                eraseCookie("username");
                eraseCookie("image");
                eraseCookie("profile_link");
                eraseCookie("onoff");
                eraseCookie("email");
                toastr.success(res.message);
                window.location.href = res.url;
            } else if (res.status === "error") {
                jQuery("#login-button").show();
                jQuery("#cred_error").html(res.message);
            }
        },
        complete: () => jQuery("#loader").hide(),
        error: function(err) {
            if (err.responseJSON) {
                jQuery("#email").html(err.responseJSON.validation_errors.email);
                jQuery("#password").html(err.responseJSON.validation_errors.password);
            }
        }
    });
    return false;
}

// Cookie Utility Functions
function setCookie(name, value, days) {
    const o = new Date();
    o.setTime(o.getTime() + 24 * days * 60 * 60 * 1000);
    document.cookie = `${name}=${value};expires=${o.toUTCString()}`;
}
function getCookie(name) {
    const r = document.cookie.match("(^|;) ?" + name + "=([^;]*)(;|$)");
    return r ? r[2] : null;
}
function eraseCookie(name) {
    setCookie(name, "", -1);
}

// Add additional AJAX-based functionality below (unchanged for now)

// TO BE CONTINUED: insert other optimized functions from original file if needed.