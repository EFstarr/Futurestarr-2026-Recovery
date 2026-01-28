/**
 * Future Starr - Custom Scripts
 *
 * This file contains various jQuery-based functions for handling
 * user interactions, AJAX calls, and UI logic across the site.
 *
 * It has been re-formatted, modernized (using let/const),
 * and consolidated from a merged file.
 */

// --- Global Setup ---
const token = jQuery('meta[name="csrf-token"]').attr("content");
const site_url = jQuery('meta[name="site-url"]').attr("content");

let lmi = 0; // Last Message ID
let imvar = 0; // Note: 'imvar' appears to be unused.

// --- Helper Functions ---

/**
 * Shows an info toast for features that are not yet implemented.
 */
function inProgress(e) {
    const message = (e == 0)
        ? "Video function not updated yet."
        : "Audio Call function not updated yet.";
    toastr.info(message);
    return true;
}

/**
 * Sets a browser cookie.
 */
function setCookie(e, r, t) {
    let o = new Date;
    o.setTime(o.getTime() + 24 * t * 60 * 60 * 1e3);
    document.cookie = e + "=" + r + ";expires=" + o.toUTCString();
}

/**
 * Gets a browser cookie by name.
 */
function getCookie(e) {
    let r = document.cookie.match("(^|;) ?" + e + "=([^;]*)(;|$)");
    return r ? r[2] : null;
}

/**
 * Erases a browser cookie by setting its expiration to the past.
 */
function eraseCookie(e) {
    setCookie(e, getCookie(e), "-1");
}

/**
 * Reads a file (like an image) from an input event and displays it in a preview element.
 * Used for the main profile picture modal.
 */
function readURL(e) {
    if (e.files && e.files[0]) {
        let r = new FileReader;
        r.onload = function(e) {
            jQuery("#profile-image").attr("src", e.target.result);
        };
        r.readAsDataURL(e.files[0]);
    }
}

/**
 * Reads a file from an input event and displays it in a preview element.
 * Used for the blog/product upload form.
 */
function readURL1(e) {
    if (e.files && e.files[0]) {
        jQuery("#showImage").show();
        let r = new FileReader;
        r.onload = function(e) {
            jQuery("#showImage").attr("src", e.target.result);
        };
        r.readAsDataURL(e.files[0]);
    }
}

/**
 * Displays a file preview for image, audio, or video uploads.
 */
function showUploadVideo(e) {
    if (e.files && e.files[0]) {
        let r = new FileReader;
        r.onload = function(r) {
            let t = r.target.result;
            if (t.indexOf("data:image/jpeg") > -1 || t.indexOf("data:image/png") > -1 || t.indexOf("data:image/jpg") > -1) {
                $("#sound").hide();
                $("#video_here1").hide();
                $("#show_image").show().attr("src", r.target.result);
                $("#upload_label").removeClass("label-upload");
            } else if (t.indexOf("data:audio/mp3") > -1 || t.indexOf("data:audio/mpeg") > -1) {
                $("#show_image").hide();
                $("#video_here1").hide();
                let o = document.getElementById("sound");
                o.src = URL.createObjectURL(e.files[0]);
                o.onend = function(r) {
                    URL.revokeObjectURL(e.src);
                };
                $("#sound").show();
                $("#upload_label").removeClass("label-upload");
            } else if (t.indexOf("data:video/mp4") > -1) {
                $("#sound").hide();
                $("#show_image").hide();
                let s = $("#video_here");
                s[0].src = URL.createObjectURL(e.files[0]);
                s.parent()[0].load();
                $("#video_here1").show();
                $("#upload_label").removeClass("label-upload");
            }
            $(".remove-preview").show();
        };
        r.readAsDataURL(e.files[0]);
    }
}

/**
 * Generates a random 6-character captcha string.
 */
function captchaGenerator() {
    let e = "ABCDEFGHIJKLMNOPQRSTUVWXTZ0123456789abcdefghiklmnopqrstuvwxyz0123456789",
        r = "",
        t = 0;
    for (t = 0; t < 6; t++) {
        let o = Math.floor(Math.random() * e.length);
        r += e.substring(o, o + 1);
    }
    jQuery(".cap-text-string").text(r);
    jQuery(".captcha-recall-assign").val(r);
}

/**
 * Toggles the "Read More" / "Read Less" text and a CSS class for an element.
 */
function desopen(e) {
    document.getElementById(e).classList.toggle("star-search-textdd");
    let r = document.getElementById("read_button");
    "Read More" === r.innerHTML ? r.innerHTML = "Read Less" : r.innerHTML = "Read More";
}

// --- Modal Controls ---

function openForgetPasswordModal() {
    jQuery("#login").modal("hide");
    jQuery("#forgotPasswordModal").modal("show");
}

function openLoginModal() {
    jQuery("#register_my_model").modal("hide");
    jQuery("#login").modal("show");
}

function closeRegister() {
    jQuery("#register_my_model").modal("hide");
    jQuery("#login").modal("show");
}

function openNextTab() {
    jQuery("#account_change_modal").modal("hide");
    jQuery("#account_change_modal1").modal("show");
}

function openPrevousTab() {
    jQuery("#account_change_modal1").modal("hide");
    jQuery("#account_change_modal").modal("show");
}

// --- AJAX Functions ---

/**
 * Handles the main user login form submission.
 */
function LoginUser(e) {
    e.preventDefault();
    let r = jQuery("input[name=email]").val(),
        t = jQuery("input[name=password]").val(),
        o = jQuery("input[name=remember]").val(),
        s = {
            _token: token,
            email: r,
            password: t,
            remember: o
        },
        a = site_url + "/login/user";
    return jQuery.ajax({
        type: "post",
        url: a,
        data: s,
        beforeSend: function() {
            jQuery("#loader").show();
        },
        success: function(e) {
            if ("success" == e.status) {
                eraseCookie("user_id");
                eraseCookie("username");
                eraseCookie("image");
                eraseCookie("profile_link");
                eraseCookie("onoff");
                eraseCookie("email");
                toastr.success(e.message);
                setTimeout(function() {
                    window.location.reload();
                }, 1000);
            } else if ("error" == e.status) {
                return jQuery("#login-button").show(), jQuery("#cred_error").html(e.message), !1;
            }
        },
        complete: function(e) {
            jQuery("#loader").hide();
        },
        error: function(e) {
            e && e.responseJSON && e.responseJSON.validation_errors && (jQuery("#email").html(e.responseJSON.validation_errors.email), jQuery("#password").html(e.responseJSON.validation_errors.password));
        }
    }), !1;
}

/**
 * Handles the "Forgot Password" form submission.
 */
function forgotPassword() {
    let e = site_url + "/forgot-password",
        r = jQuery("#forget_email").val();
    jQuery.ajax({
        type: "post",
        url: e,
        data: {
            _token: token,
            email: r
        },
        success: function(e) {
            e.validation_error && toastr.warning(e.validation_error);
            e.success && (toastr.success(e.success), setTimeout((function() {
                window.location.reload();
            }), 1e3));
            e.error && toastr.error(e.error);
            e.warning && toastr.warning(e.warning);
        },
        error: function(e) {
            toastr.error("Bad Request.");
        }
    });
}

/**
 * Submits a message from a buyer to a seller.
 */
function addBuyerMessage(e) {
    let r = site_url + "/buyer/add-buyer-message",
        t = jQuery("#message_title" + e).val(),
        o = jQuery("textarea#message" + e).val();
    jQuery.ajax({
        type: "post",
        url: r,
        data: {
            _token: token,
            talent_id: e,
            message_title: t,
            message: o
        },
        success: function(e) {
            e.success && (jQuery('[id^="myModal-message"]').modal("hide"), toastr.success(e.success), setTimeout((function() {
                window.location.reload();
            }), 1e3));
            e.error && toastr.error(e.error);
        },
        error: function(r) {
            r && r.responseJSON && r.responseJSON.validation_errors && (jQuery("#title_error" + e).html(r.responseJSON.validation_errors.message_title), jQuery("#message_error" + e).html(r.responseJSON.validation_errors.message));
        }
    });
}

/**
 * Deletes a product from a buyer's account.
 */
function deleteBuyerProduct(e, r) {
    jQuery('[id^="myModal-del"]').modal("hide");
    let t = site_url + "/buyer/delete-buyer-product";
    jQuery.ajax({
        type: "post",
        url: t,
        data: {
            _token: token,
            id: e,
            talent_id: r
        },
        success: function(e) {
            e.success && (toastr.success(e.success), setTimeout((function() {
                window.location.reload();
            }), 1e3));
            e.error && toastr.error(e.error);
            e.warning && toastr.warning(e.warning);
        },
        error: function(e) {
            toastr.error("Bad Request.");
        }
    });
}

/**
 * Adds a rating from a buyer to a talent.
 */
function addRating(e) {
    let r = site_url + "/buyer/add-buyer-rating",
        t = jQuery('input[name="rating"]:checked').val(),
        o = jQuery("textarea#comment" + e).val();
    jQuery.ajax({
        type: "post",
        url: r,
        data: {
            _token: token,
            talent_id: e,
            award_to_talent: t,
            comment: o
        },
        success: function(e) {
            e.success && (jQuery('[id^="myModal-tro"]').modal("hide"), toastr.success(e.success), setTimeout((function() {
                window.location.reload();
            }), 1e3));
            e.error && toastr.error(e.error);
        },
        error: function(r) {
            r && r.responseJSON && r.responseJSON.validation_errors && (jQuery("#rating" + e).html(r.responseJSON.validation_errors.award_to_talent), jQuery("#messagerating" + e).text(r.responseJSON.validation_errors.comment));
        }
    });
}

/**
 * Adds a comment to a talent.
 */
function addCommentToTalent(e) {
    let r = site_url + "/buyer/add-comment-to-talent",
        t = jQuery("textarea#leaveComment" + e).val();
    jQuery.ajax({
        type: "post",
        url: r,
        data: {
            _token: token,
            talent_id: e,
            comment: t
        },
        success: function(e) {
            e.success && (jQuery('[id^="myModal-coment"]').modal("hide"), toastr.success(e.success), setTimeout((function() {
                window.location.reload();
            }), 1e3));
            e.error && toastr.error(e.error);
        },
        error: function(r) {
            r && r.responseJSON && r.responseJSON.validation_errors && jQuery("#commentError" + e).html(r.responseJSON.validation_errors.comment);
        }
    });
}

/**
 * Initiates a product download for a buyer.
 */
function downloadProduct(e) {
    let r = site_url + "/buyer/download-buyer-product";
    jQuery.ajax({
        type: "post",
        url: r,
        data: {
            _token: token,
            talent_id: e
        },
        success: function(e) {
            e.zip && (jQuery('[id^="myModal"]').modal("hide"), window.open("", "_blank").location.href = e.zip.download_url);
        },
        error: function(e) {
            toastr.error("Bad Request");
        }
    });
}

/**
 * Edits a seller's promoted product.
 */
function editPromoteProduct(e) {
    let r = jQuery('input[name="media"]:checked').val(),
        t = jQuery("#s-title" + e).val(),
        o = jQuery("textarea#commentToShare" + e).val(),
        s = site_url + "/seller/edit-promote-product";
    jQuery.ajax({
        type: "post",
        url: s,
        data: {
            _token: token,
            promote_id: e,
            title: t,
            message: o,
            social_name: r
        },
        success: function(e) {
            e.success && (jQuery('[id^="myModal-editPromoteProduct"]').modal("hide"), toastr.success(e.success), setTimeout((function() {
                window.location.reload();
            }), 1e3));
            e.error && toastr.error(e.error);
        },
        error: function(r) {
            r && r.responseJSON && r.responseJSON.validation_errors && (jQuery("#titleError" + e).text(r.responseJSON.validation_errors.title), jQuery("#messageError" + e).text(r.responseJSON.validation_errors.message), jQuery("#socialNameError" + e).text(r.responseJSON.validation_errors.social_name));
        }
    });
}

/**
 * Submits the "Contact Us" form for a seller.
 */
function postSellerContact(e) {
    let r = site_url + "/seller/post-seller-contact",
        t = jQuery("#name").val(),
        o = jQuery("input[type='email']#seller_email").val(),
        s = jQuery("textarea#seller_message").val();
    jQuery.ajax({
        type: "post",
        url: r,
        data: {
            _token: token,
            name: t,
            email: o,
            message: s
        },
        success: function(e) {
            e.success && (jQuery('[id^="myModal-product"]').modal("hide"), toastr.success(e.success), setTimeout((function() {
                window.location.reload();
            }), 1e3));
            e.error && toastr.error(e.error);
        },
        error: function(e) {
            e && e.responseJSON && e.responseJSON.validation_errors && (jQuery("#nameError").text(e.responseJSON.validation_errors.name), jQuery("#emailError").text(e.responseJSON.validation_errors.email), jQuery("#messageError").text(e.responseJSON.validation_errors.message));
        }
    });
}

/**
 * Submits a custom ad plan for a seller.
 */
function postCustomPlan(e) {
    let r = site_url + "/seller/custom-plan",
        t = jQuery("textarea#custom_plan").val();
    jQuery.ajax({
        type: "post",
        url: r,
        data: {
            _token: token,
            custom_plan: t
        },
        success: function(e) {
            e.success && (jQuery("textarea#custom_plan").val(""), toastr.success(e.success), setTimeout((function() {
                window.location.reload();
            }), 1e3));
            e.error && toastr.error(e.error);
        },
        error: function(e) {
            e && e.responseJSON && e.responseJSON.validation_errors && (jQuery("textarea#custom_plan").css("border-color", "red"), toastr.error(e.responseJSON.validation_errors.custom_plan));
        }
    });
}

/**
 * Soft-deletes a seller's product.
 */
function deleteSellerProduct(e) {
    jQuery('[id^="myModal-del"]').modal("hide");
    let r = site_url + "/seller/delete-my-product";
    jQuery.ajax({
        type: "post",
        url: r,
        data: {
            _token: token,
            talent_id: e
        },
        success: function(e) {
            e.success && (toastr.success(e.success), setTimeout((function() {
                window.location.reload();
            }), 1e3));
            e.error && toastr.error(e.error);
            e.warning && toastr.warning(e.warning);
        },
        error: function(e) {
            toastr.error("Bad Request.");
        }
    });
}

/**
 * Deletes a seller's promoted product.
 */
function deleteSellerPromoteProduct(e) {
    jQuery('[id^="myModal-del"]').modal("hide");
    let r = site_url + "/seller/delete-promote-product";
    jQuery.ajax({
        type: "post",
        url: r,
        data: {
            _token: token,
            promote_id: e
        },
        success: function(e) {
            e.success && (toastr.success(e.success), setTimeout((function() {
                window.location.reload();
            }), 1e3));
            e.error && toastr.error(e.error);
            e.warning && toastr.warning(e.warning);
        },
        error: function(e) {
            toastr.error("Bad Request.");
        }
    });
}

/**
 * Filters seller products by date range.
 */
function filter(e) {
    let r = ("" != e.value)
        ? site_url + "/seller/my-product/days/" + e.value
        : site_url + "/seller/my-product";
    window.location.href = r;
}

/**
 * Filters deleted seller products by date range.
 */
function filterDeletedProducts(e) {
    let r = ("" != e.value)
        ? site_url + "/seller/my-deleted-product/days/" + e.value
        : site_url + "/seller/my-deleted-product";
    window.location.href = r;
}

/**
 * Filters promoted seller products by date range.
 */
function filterPromotedProduct(e) {
    let r = ("" != e.value)
        ? site_url + "/seller/promote-product/days/" + e.value
        : site_url + "/seller/promote-product";
    window.location.href = r;
}

/**
 * Gives an award to a talent.
 */
function awardTalent(e) {
    jQuery('[id^="giveAward"]').modal("hide");
    let r = site_url + "/talent-mall/give-talent-award";
    jQuery.ajax({
        type: "post",
        url: r,
        data: {
            _token: token,
            talent_id: e
        },
        success: function(e) {
            e.success && (toastr.success(e.success), setTimeout((function() {
                window.location.reload();
            }), 1e3));
            e.error && toastr.error(e.error);
            e.info && toastr.info(e.info);
        },
        error: function(e) {
            toastr.error("Bad Request.");
        }
    });
}

/**
 * Adds the current user as a "Rider" to a talent.
 */
function addRiderToTalent(e) {
    jQuery('[id^="giveAward"]').modal("hide");
    let r = site_url + "/talent-mall/add-rider";
    jQuery.ajax({
        type: "POST",
        url: r,
        data: {
            _token: token,
            talent_id: e
        },
        success: function(e) {
            e.success && (toastr.success(e.success), setTimeout((function() {
                window.location.reload();
            }), 1e3));
            e.error && toastr.error(e.error);
            e.info && toastr.info(e.info);
        },
        error: function(e) {
            toastr.error("Bad Request.");
        }
    });
}

/**
 * Submits the "Contact" message form on a talent's profile.
 */
function addBuyerContactMessage(e) {
    let r = site_url + "/talent-mall/add-buyer-contact-message",
        t = jQuery("#title").val(),
        o = jQuery("textarea#message").val();
    jQuery.ajax({
        type: "post",
        url: r,
        data: {
            _token: token,
            talent_id: e,
            message_title: t,
            message: o
        },
        success: function(e) {
            e.success && (jQuery('[id^="sendMessage"]').modal("hide"), toastr.success(e.success), setTimeout((function() {
                window.location.reload();
            }), 1e3));
            e.error && toastr.error(e.error);
        },
        error: function(e) {
            e && e.responseJSON && e.responseJSON.validation_errors && (jQuery("#title_error").html(e.responseJSON.validation_errors.message_title), jQuery("#message_error").html(e.responseJSON.validation_errors.message));
        }
    });
}

/**
 * Adds a talent/product to the shopping cart.
 */
function addToCart(e) {
    let r = site_url + "/talent-mall/add-talent-to-cart";
    jQuery.ajax({
        type: "post",
        url: r,
        data: {
            _token: token,
            talent_id: e
        },
        success: function(e) {
            e.success && (toastr.success(e.success), setTimeout((function() {
                window.location.reload();
            }), 500));
            e.error && toastr.error(e.error);
            e.info && toastr.info(e.info);
        },
        error: function(e) {
            toastr.error("Bad Request.");
        }
    });
}

// --- Chat & Messaging Functions ---

function auto_reply() {
    jQuery.ajax({
        type: "GET",
        url: site_url + "/buyer-seller/auto-reply",
        error: function(e) {
            toastr.error("Bad Request.");
        }
    });
}

function get_inbox_users() {
    jQuery.ajax({
        type: "GET",
        url: site_url + "/buyer-seller/inbox-message/same",
        success: function(e) {
            if (0 == e.state) {
                jQuery(".inbox_chat").html("<p class='no-msg'>0 Messages</p>");
                jQuery(".msg-count").html(0);
            } else {
                jQuery(".msg-count").html(e.count);
                jQuery(".inbox_chat").html(e.messages);
            }
        },
        error: function(e) {
            toastr.error("Bad Request.");
        }
    });
}

function get_all_contact_delete() {
    jQuery.ajax({
        type: "GET",
        url: site_url + "/buyer-seller/getalluser",
        success: function(e) {
            let r = e,
                t = "";
            jQuery.each(r, (function(e, r) {
                if (r.first_name) {
                    let profile_pic = r.profile_pic ? r.profile_pic : "assets/images/profile.png";
                    let message = r.message ? r.message.substring(0, 20) : "";
                    
                    t += '<div class="row m-t-10">';
                    t += '<div class="col-sm-2 col-md-2 col-xs-3 no-padding-right get-all-users-de1"><img class="sidebar-pic" src="/' + profile_pic + '"></div>';
                    t += '<div class="col-sm-10 col-md-10 col-xs-9 get-all-users-de2"><div class="row no-margin">';
                    t += '<div class="col-sm-9 col-md-9 col-xs-9 text-left no-padding get-all-users-de22"><span><b style="font-size: 13px;">' + r.first_name + " " + r.last_name + ' </b></span><p class="faded-text">' + message + "</p></div>";
                    t += '<div class="col-sm-3 col-md-3 col-xs-3 text-right get-all-users-de222"></div>';
                    t += "</div></div></div>";
                }
            }));
            jQuery("#tab3").html(t);
        },
        error: function(e) {
            toastr.error("Bad Request.");
        }
    });
}

function get_read_users() {
    jQuery.ajax({
        type: "GET",
        url: site_url + "/buyer-seller/getallreaduser",
        success: function(e) {
            jQuery("#tab1 .filter a").removeClass("active");
            jQuery("#readmsg").addClass("active");
            jQuery("#tab1 .sidebar-message").html(e);
        },
        error: function(e) {
            toastr.error("Bad Request.");
        }
    });
}

function get_unread_users() {
    jQuery.ajax({
        type: "GET",
        url: site_url + "/buyer-seller/getallunreaduser",
        success: function(e) {
            if (0 == e.state) {
                jQuery("#unrmsg").css({ background: "", padding: "", "border-radius": "" });
                jQuery("#tab1 .sidebar-message").html("<p class='no-msg'>0 Messages</p>");
            } else {
                jQuery("#unrmsg").css({ background: "rgba(255, 0, 0, .09)", padding: "1px 5px", "border-radius": "7px" });
                jQuery("#tab1 .sidebar-message").html(e);
            }
        },
        error: function(e) {
            toastr.error("Bad Request.");
        }
    });
}

function get_all_users() {
    jQuery.ajax({
        type: "GET",
        url: site_url + "/buyer-seller/getalluser",
        success: function(e) {
            jQuery("#tab1 .sidebar-message").html(e);
        },
        error: function(e) {
            toastr.error("Bad Request.");
        }
    });
}

function sendMessage(e, r) {
    jQuery('#send-message-form input[name="received_by"]').val(e);
    jQuery(".direct-chat-messages").html("");
    jQuery(".buyer-form > h4").html("Message - " + r);
    if (e) {
        getMessage(r, e);
    } else {
        jQuery("html, body").animate({ scrollTop: jQuery(".buyer-form").offset().top - 80 }, 100);
    }
}

function getMessage(e, r) {
    jQuery("#load").css("visibility", "visible");
    let t = site_url + "/buyer-seller/chat-message/" + r;
    jQuery.ajax({
        type: "GET",
        url: t,
        success: function(r) {
            if ("" != r) {
                jQuery("#lmi").html(r.lmi);
                lmi = jQuery("#lmi").text();
                get_read_users();
                jQuery(".direct-chat-messages").html(r.html);
                jQuery(".buyer-form > h4").html("Message - " + e);
                jQuery("html, body").animate({ scrollTop: jQuery(".buyer-form").offset().top - 80 }, 100);
                jQuery("#load").css("visibility", "hidden");
                jQuery('#send-message-form input[name="received_by"]').val(r.receiver_id);
                jQuery(".direct-chat-messages").scrollTop(jQuery(".direct-chat-messages")[0].scrollHeight);
            }
        },
        error: function(e) {
            toastr.error("Bad Request.");
            jQuery("#load").css("visibility", "hidden");
        }
    });
}

function deletemessage(e, r) {
    if (true === confirm("Are you sure delete this message")) {
        jQuery("#load").css("visibility", "visible");
        jQuery.ajax({
            type: "GET",
            url: site_url + "/buyer-seller/delete-message/" + r,
            success: function(e) {
                get_all_contact_delete();
                get_all_users();
                jQuery("#load").css("visibility", "hidden");
            },
            error: function(e) {
                toastr.error("Bad Request.");
            }
        });
    }
}

function deleteMessageSelected(e, r) {
    if (true === confirm("Are you sure delete this message")) {
        jQuery("#load").css("visibility", "visible");
        jQuery.ajax({
            type: "GET",
            url: site_url + "/buyer-seller/delete-message/" + r,
            success: function(e) {
                get_all_users();
                jQuery("#load").css("visibility", "hidden");
            },
            error: function(e) {
                toastr.error("Bad Request.");
            }
        });
    }
}

// --- Main $(document).ready() ---
// All jQuery event listeners and initializations are consolidated here.

jQuery(document).ready(function($) {

    // --- Initializations ---
    if ($("#lightSlider").length) {
        $("#lightSlider").lightSlider();
    }
    $('[data-toggle="tooltip"]').tooltip();

    if (typeof lightbox !== 'undefined') {
        lightbox.option({
            resizeDuration: 200,
            wrapAround: true,
            fitImagesInViewport: true,
            minHeight: 700,
            minWidth: 700
        });
    }

    if (1 === window.onlyMessageChatPage) { // Check if this variable is defined globally
        get_unread_users();
        get_inbox_users();
        setTimeout(function() {
            get_all_users();
        }, 1000);
        setTimeout(function() {
            auto_reply();
        }, 20000);
    }
    
    captchaGenerator();
    $("#showImage").hide();
    $(".search-results").css({ display: "none" });
    $(".scroll-top-arrow").fadeOut();
    
    // --- Event Listeners ---

    // Show/Hide Password
    $(document).on("click", ".show-pass-login", function() {
        $(this).toggleClass("fa-eye fa-eye-slash");
        let input = $(this).siblings(".password");
        input.attr("type") === "password" ? input.attr("type", "text") : input.attr("type", "password");
    });
    
    // Back to Top Arrow
    $(window).scroll(function() {
        $(this).scrollTop() > 100 ? $(".scroll-top-arrow").fadeIn() : $(".scroll-top-arrow").fadeOut();
    });

    $(".scroll-top-arrow").click(function() {
        $("html, body").animate({
            scrollTop: 0,
            behavior: "smooth"
        }, "slow");
        return false;
    });

    // Header Search Toggle
    $(document).on("click", "#search-toggle", function(e) {
        e.preventDefault();
        $(".search-box-div").toggleClass("show").find(".search-input").focus();
        $(".search-re.show-re").css({ display: "none", opacity: "0" });
    });

    // Header Search Input AJAX
    $(document).on("keyup", ".search-box .text.search-input", function() {
        let e = $(this).val();
        if (e) {
            $.ajax({
                type: "POST",
                url: site_url + "/search",
                data: {
                    search: e,
                    _token: token
                },
                success: function(e) {
                    if (e) {
                        $(".search-re").css({ display: "block", opacity: "1" }).show().addClass("show-re").html(e.searhlist);
                    } else {
                        $(".search-re").css({ display: "none", opacity: "0" }).removeClass("show-re").html("");
                    }
                }
            });
        }
    });

    // Main Page Search Input AJAX
    $("#search").keyup(function() {
        $(".search-results").css({ display: "block", opacity: "1" });
        let e = $(this).val();
        if (e) {
            $.ajax({
                type: "POST",
                url: site_url + "/search",
                data: {
                    search: e,
                    _token: token
                },
                success: function(e) {
                    e ? $(".search-results").show().html(e.searhlist) : $(".search-results").css({ display: "none", opacity: "0" }).html("");
                }
            });
        }
    });

    // Profile Picture Modal
    $("#profile_pic").change(function() {
        readURL(this);
        let e = $("#profile_pic")[0].files[0].name,
            r = $("#profile_pic")[0].files[0].type;
        $.inArray(r, ["image/gif", "image/jpeg", "image/png"]) > 0 ? $("#noFile2").text(e) : (toastr.error("File size should be less than or equal to 2MB."), $("#profile_pic").val(""), $("#noFile2").text(""));
    });

    $("#profile-imageModal").on("hidden.bs.modal", function() {
        $("#profile-image").attr("src", "");
        $("#noFile2").val("");
        toastr.info("No changes done to profile picture.");
        window.location.reload();
    });

    $("#upload_form").on("submit", function(e) {
        e.preventDefault();
        $.ajax({
            url: site_url + "/image-upload",
            method: "POST",
            data: new FormData(this),
            dataType: "JSON",
            contentType: false,
            cache: false,
            processData: false,
            success: function(e) {
                e.success && (toastr.success(e.success), setTimeout((function() {
                    window.location.reload();
                }), 1e3));
                e.error && toastr.error(e.error);
                e.warning && toastr.warning(e.warning);
            }
        });
    });

    // Switch Account (Buyer/Seller)
    $(".change_account").click(function() {
        let e = $(this).data("id");
        if (e) {
            $("#account_change_modal2").modal("show");
            let r = site_url + "/buyer/update-user-account";
            $.ajax({
                type: "POST",
                url: r,
                data: {
                    _token: token,
                    role: e
                },
                success: function(e) {
                    e.success && (toastr.success(e.success), setTimeout((function() {
                        window.location.reload();
                    }), 1e3));
                    e.error && toastr.error(e.error);
                    e.warning && toastr.warning(e.warning);
                },
                error: function(e) {
                    toastr.error("Bad Request.");
                }
            });
        }
    });

    // Unfollow User
    $('[id^="un-follow-"]').click(function() {
        let e = $(this).data("url"),
            r = { _token: token };
        const t = Swal.mixin({
            customClass: {
                confirmButton: "btn btn-success",
                cancelButton: "btn btn-danger"
            },
            buttonsStyling: !1
        });
        t.fire({
            title: "Are you sure?",
            text: "You want to unfollow this user",
            icon: "warning",
            showCancelButton: !0,
            confirmButtonText: "Yes, Unfollow!",
            cancelButtonText: "No, cancel!",
            reverseButtons: !0
        }).then((o => {
            o.value ? $.ajax({
                type: "POST",
                url: e,
                data: r,
                success: function(e) {
                    e.success ? Swal.fire({
                        icon: "success",
                        title: "Unfollow!",
                        text: e.success
                    }).then((e => {
                        e.value && window.location.reload();
                    })) : Swal.fire({
                        icon: "error",
                        title: e.error,
                        text: "Not able to proecess your request"
                    }).then((e => {
                        e.value && window.location.reload();
                    }));
                }
            }) : o.dismiss === Swal.DismissReason.cancel && t.fire("Cancelled", "Your imaginary file is safe :)", "error");
        }));
    });

    // Main Slider (Homepage)
    if ($(".main-slider").length > 0) {
        $(".main-slider").owlCarousel({
            items: 1,
            mouseDrag: !0,
            loop: !0,
            touchDrag: !0,
            autoplay: !0,
            dots: !0,
            autoplayTimeout: 2500,
            animateOut: "fadeOut",
            autoplayHoverPause: !0,
            smartSpeed: 250
        });
    }

    // Quick Reminder Modal
    $('a[data-toggle="tab"]').on("click", function(e) {
        event.preventDefault();
        "#bbb" == $(e.target).attr("href") && $("#quick-reminder").modal("show");
    });

    // Blog Image Preview
    $("#uploadBtn").change(function() {
        readURL1(this);
    });

    // --- Bulk Delete Checkboxes ---
    $(document).on("click", "#select_all", function() {
        $(".emp_checkbox").prop("checked", this.checked);
        $("#select_count").html($("input.emp_checkbox:checked").length + " Selected");
    });

    $(document).on("click", ".emp_checkbox", function() {
        $(".emp_checkbox:checked").length == $(".emp_checkbox").length ? $("#select_all").prop("checked", !0) : $("#select_all").prop("checked", !1);
        $("#select_count").html($("input.emp_checkbox:checked").length + " Selected");
    });

    // Bulk Delete Action
    $("#delete_records").on("click", function(e) {
        let r = [];
        $(".emp_checkbox:checked").each((function() {
            r.push($(this).data("emp-id"));
        }));
        if (r.length <= 0) {
            toastr.warning("Please select products to delete.");
        } else if (confirm("Are you sure you want to delete " + (r.length > 1 ? "these" : "this") + " products?")) {
            let t = r.join(",");
            $.ajax({
                type: "POST",
                url: site_url + "/seller/bulk-delete-my-product",
                cache: !1,
                data: {
                    talent_id: t,
                    _token: token
                },
                success: function(e) {
                    e.success && (toastr.success(e.success), setTimeout((function() {
                        window.location.reload();
                    }), 1e3));
                    e.error && toastr.error(e.error);
                    e.warning && toastr.warning(e.warning);
                },
                error: function(e) {
                    toastr.error("Bad Request.");
                }
            });
        } else {
            toastr.info("All information related to these products are safe.");
            $("#select_all").prop("checked", !1);
            $(".emp_checkbox").prop("checked", !1);
        }
    });

    // Bulk Undo Action
    $("#delete_records_undo").on("click", function(e) {
        let r = [];
        $(".emp_checkbox:checked").each((function() {
            r.push($(this).data("emp-id"));
        }));
        if (r.length <= 0) {
            toastr.warning("Please select products to undo.");
        } else if (confirm("Are you sure you want to undo " + (r.length > 1 ? "these" : "this") + " products?")) {
            let t = r.join(",");
            $.ajax({
                type: "POST",
                url: site_url + "/seller/my-deleted-product-undo",
                cache: !1,
                data: {
                    talent_id: t,
                    _token: token
                },
                success: function(e) {
                    e.success && (toastr.success(e.success), setTimeout((function() {
                        window.location.href = "my-product";
                    }), 1e3));
                    e.error && toastr.error(e.error);
                    e.warning && toastr.warning(e.warning);
                },
                error: function(e) {
                    toastr.error("Bad Request.");
                }
            });
        } else {
            toastr.info("All information related to these products are safe.");
            $("#select_all").prop("checked", !1);
            $(".emp_checkbox").prop("checked", !1);
        }
    });

    // Bulk Delete Permanently Action
    $("#delete_records_permanently").on("click", function(e) {
        let r = [];
        $(".emp_checkbox:checked").each((function() {
            r.push($(this).data("emp-id"));
        }));
        if (r.length <= 0) {
            toastr.warning("Please select products to delete permanently.");
        } else if (confirm("Are you sure you want to delete permanently " + (r.length > 1 ? "these" : "this") + " products?")) {
            let t = r.join(",");
            $.ajax({
                type: "POST",
                url: site_url + "/seller/bulk-deleted-my-product-permanently",
                cache: !1,
                data: {
                    talent_id: t,
                    _token: token
                },
                success: function(e) {
                    e.success && (toastr.success(e.success), setTimeout((function() {
                        window.location.href = "seller/my-product";
                    }), 1e3));
                    e.error && toastr.error(e.error);
                    e.warning && toastr.warning(e.warning);
                },
                error: function(e) {
                    toastr.error("Bad Request.");
                }
            });
        } else {
            toastr.info("All information related to these products are safe.");
            $("#select_all").prop("checked", !1);
            $(".emp_checkbox").prop("checked", !1);
        }
    });

    // --- Chat & Messaging Event Handlers ---

    $(document).on("click", ".get-all-users .get-all-users-mob2", function() {
        let name = $(this).find(".ttlusr").text();
        let sid = $(this).parents(".get-all-users").find(".message-check input").data("sid");
        get_unread_users();
        getMessage(name, sid);
        get_inbox_users();
    });

    let emojiArea = null;
    if ($("#send-message-form textarea").length) {
        emojiArea = $("#send-message-form textarea").emojioneArea({
            pickerPosition: "left"
        });
    }

    $(".message-sidebar .nav-tabs a").on("click", function() {
        let id = $(this).attr("id");
        if ("option1-a" == id) {
            get_all_users();
        } else if ("option2-a" == id) {
            let e = site_url + '/api/message/get_all_contact/1"'; // Note: Typo in original URL?
            $.ajax({
                type: "GET",
                url: e,
                success: function(e) {
                    let r = e, t = "";
                    $.each(r, (function(e, r) {
                        let profile_picnew = "assets/images/profile.png";
                        if (null != r.profile_pic) {
                            t += '<div class="row margin-bottom-5 margin-top-5"><div class="col-sm-2 col-md-2 col-xs-3 get-all-users-anc1"><a href="#"><img class="sidebar-pic circular" src="/' + r.profile_pic + '"></a></div><div class="col-sm-10 col-md-10 col-xs-9 get-all-users-anc2"><div style="text-align: left; font-size: 14px;"><span class="cursor-pointer" onClick="return sendMessage(' + r.id + ", '" + r.first_name + " " + r.last_name + "');\"><b>" + r.first_name + " " + r.last_name + " </b></span></div></div></div>";
                        } else {
                            t += '<div class="row margin-bottom-5 margin-top-5"><div class="col-sm-2 col-md-2 col-xs-3 get-all-users-anc1"><a href="#"><img class="sidebar-pic circular" src="/' + profile_picnew + '"></a></div><div class="col-sm-10 col-md-10 col-xs-9 get-all-users-anc2"><div style="text-align: left; font-size: 14px;"><span class="cursor-pointer" onClick="return sendMessage(' + r.id + ", '" + r.first_name + " " + r.last_name + "');\"><b>" + r.first_name + " " + r.last_name + " </b></span></div></div></div>";
                        }
                    }));
                    $("#tab2 div").next("div").html(t);
                },
                error: function(e) {
                    toastr.error("Bad Request.");
                }
            });
        } else if ("option3-a" == id) {
            get_all_contact_delete();
        }
    });

    $("#tab1 .filter a").on("click", function() {
        let id = $(this).attr("id");
        $("#tab1 .filter a").removeClass("active");
        $(this).addClass("active");
        if ("allmsg" == id) get_all_users();
        if ("readmsg" == id) get_read_users();
        if ("unrmsg" == id) get_unread_users();
    });

    $(document).on("keydown", "#send-message-form", function(e) {
        13 == e.which && $("#send-message-form").submit();
    });

    $("#send-message-form").submit(function(r) {
        r.preventDefault();
        let message = emojiArea[0].emojioneArea.getText();
        if ("" == message.trim()) {
            message = $("#send-message-form .emojionearea-editor").text();
        }
        if ("" != message.trim() || 0 != $("#message_file")[0].files.length) {
            $("#send-message-form textarea").val("");
            emojiArea[0].emojioneArea.setText("");
            $("#load").css("visibility", "visible");
            let t = new FormData(this);
            document.getElementById("message_file").value = "";
            t.append("message", message);
            t.append("currentUser", ""); // Note: 'currentUser' is empty.
            let btn = $("#send-message-form button");
            
            if ($('input[name="received_by"]').val().length > 0) {
                $(".loding").show();
                $.ajax({
                    url: site_url + "/buyer-seller/chat-message",
                    type: "POST",
                    data: t,
                    dataType: "json",
                    cache: !1,
                    contentType: !1,
                    processData: !1,
                    beforeSend: function() {
                        btn.button("loading");
                    },
                    success: function(r) {
                        $(".loding").hide();
                        $("#lmi").text(r.lmi);
                        $("#load").css("visibility", "hidden");
                        $("#message_file").val("");
                        $(".direct-chat-messages").append(r.html);
                        $(".direct-chat-messages").scrollTop($(".direct-chat-messages")[0].scrollHeight);
                    },
                    error: function(r) {
                        toastr.error("Bad Request.");
                    }
                });
            }
        }
    });

    $("#automatic-form").submit(function(e) {
        e.preventDefault();
        let r = new FormData(this);
        $("#togBtn").is(":checked") ? r.append("auto_reply", 1) : r.append("auto_reply", 0);
        r.append("user_id", ""); // Note: 'user_id' is empty
        $.ajax({
            url: site_url + "/api/autoreply-setting",
            type: "POST",
            data: r,
            dataType: "json",
            cache: !1,
            contentType: !1,
            processData: !1,
            success: function(e) {
                e.success && toastr.success("Setting Saved.");
            },
            error: function(e) {
                toastr.error("Bad Request.");
            }
        });
    });

    // Message Search
    $("#tab1 .message-search").on("keyup", function() {
        let e = $(this).val().toLowerCase(),
            r = $("#tab1 .get-all-users");
        for (i = 0; i < r.length; i++) r[i].innerText.toLowerCase().includes(e) ? r[i].style.display = "block" : r[i].style.display = "none";
    });
    $("#tab2 .message-search").on("keyup", function() {
        let e = $(this).val().toLowerCase(),
            r = $("#tab2 .row");
        for (i = 0; i < r.length; i++) r[i].innerText.toLowerCase().includes(e) ? r[i].style.display = "block" : r[i].style.display = "none";
    });

    // Message Bulk Check
    $(document).on("click", ".message-all-check input", function() {
        let isChecked = $(this).prop("checked");
        $(".get-all-users .message-check input").each(function() {
            $(this).prop("checked", isChecked);
        });
    });

    // Message Bulk Delete
    $(document).on("click", "#select-delete", function() {
        let e = [];
        $(".get-all-users .message-check input").each(function() {
            1 == $(this).prop("checked") && -1 === $.inArray($(this).data("mid"), e) && e.push($(this).data("mid"));
        });
        if (e.length > 0 && true === confirm("Are you sure delete this message")) {
            $("#load").css("visibility", "visible");
            $.ajax({
                type: "POST",
                url: site_url + "/buyer-seller/check-delete-message",
                data: {
                    _token: token,
                    sid: e
                },
                success: function() {
                    get_all_users();
                    $("#load").css("visibility", "hidden");
                },
                error: function(e) {
                    toastr.error("Bad Request.");
                }
            });
        }
    });

    // --- T-Shirt & Product Forms ---

    // Add Product Form (with upload progress)
    $(document).on("submit", "#add-product-form", function(e) {
        let r = 0;
        e.preventDefault();
        $(this).ajaxForm({
            url: site_url + "/seller/store-product",
            beforeSubmit: function() {
                $(".error-pop.upload-process").show();
            },
            uploadProgress: function(e, t, o, s) {
                let a = s + "%";
                $(".upload-percentage .c100").removeClass("p" + r).addClass("p" + s);
                $(".upload-percentage .c100 span").text(a);
                r = s;
                if (100 == s) {
                    setTimeout(function() {
                        $(".error-pop.upload-process").hide();
                        $(".error-pop.send-to-approval").show();
                        window.location.href = site_url + "/seller/my-product";
                    }, 1500);
                }
            },
            error: function(e, r, t) {
                alert("Oops something went wrong.");
            },
            complete: function(e) {
                e.responseText && "error" != e.responseText ? $("#outputImage").html(e.responseText) : ($("#outputImage").show().html("<div class='error'>Problem in uploading file.</div>"), $("#progressBar").stop());
            }
        });
    });

    // T-Shirt Swatch selection
    $(document).on("click", "section.t-shirts .inner-t-s .swatch ul.swa-body li span", function() {
        $(this).parents("section.t-shirts .inner-t-s .swatch ul.swa-body li").siblings("li").find("span").removeClass("active");
        $(this).addClass("active");
    });

    // T-Shirt Order Button
    $(document).on("click", "section.t-shirts .inner-t-s button.order-shirt", function() {
        let swatch = {};
        $("section.t-shirts .inner-t-s .swatch ul.swa-body li span.active").each(function(e) {
            null != $(this).data("gender") && (swatch.gender = $(this).data("gender"));
            null != $(this).data("neck") && (swatch.neck = $(this).data("neck"));
            null != $(this).data("color") && (swatch.color = $(this).data("color"));
            null != $(this).data("size") && (swatch.size = $(this).data("size"));
        });
        $.ajax({
            url: site_url + "/buyer/t-shirt",
            type: "post",
            data: {
                _token: token,
                gender: swatch.gender,
                neck: swatch.neck,
                color: swatch.color,
                size: swatch.size,
                slug: $(this).data("slug")
            },
            success: function(e) {
                toastr.success("product add in cart");
                window.location.href = site_url + "/buyer/t-shirt-checkout";
            },
            error: function(e) {
                toastr.error("Select all variation");
                toastr.error("Product not add in cart");
            }
        });
    });

    // T-Shirt Shipping Selection
    $(".shipping-info .form-check input").click(function() {
        $(".shipping-info .form-check").css({
            "background-color": "",
            border: "",
            "font-weight": ""
        });
        $(this).parents(".shipping-info .form-check").css({
            "background-color": "#f5f4f4",
            border: "1px solid #c9302c",
            "font-weight": "600"
        });
    });

    // T-Shirt Change Shipping Method
    $(document).on("click", ".shipping-info .form-check .ch-ship", function() {
        $.ajax({
            url: site_url + "/buyer/change-shipping",
            type: "post",
            data: {
                _token: token,
                sid: $(this).data("sid")
            },
            success: function(e) {
                toastr.success("Shipping Update");
                $(".ts-checkout .check-side").replaceWith(e);
            }
        });
    });

    // T-Shirt Remove from Cart
    $(document).on("click", ".ts-checkout .cart .item-row .btn.pro-rm", function() {
        let e = this;
        $.ajax({
            url: site_url + "/buyer/remove-cart-product",
            type: "post",
            data: {
                _token: token,
                sku: $(this).data("sku")
            },
            success: function(r) {
                $(e).parents(".ts-checkout .cart .item-row").remove();
                $(".ts-checkout .check-side").replaceWith(r);
                0 === $(".ts-checkout .cart .item-row").length && (window.location.href = site_url + "/buyer/t-shirt-checkout");
                toastr.success("product removed from cart");
            }
        });
    });

    // T-Shirt Save Shipping Address
    $(document).on("submit", "#saveShippingAddress", function(e) {
        e.preventDefault();
        $.ajax({
            url: site_url + "/buyer/save-shipping-address",
            type: "post",
            data: $(this).serialize(),
            success: function(e) {
                $("#shippingAddressModal").modal("hide");
                $(".ts-checkout .chshaddr").replaceWith(e);
                toastr.success("Shipping Address Updated");
            }
        });
    });

    // T-Shirt Save Billing Address
    $(document).on("submit", "#saveBillingAddress", function(e) {
        e.preventDefault();
        $.ajax({
            url: site_url + "/buyer/save-billing-address",
            type: "post",
            data: $(this).serialize(),
            success: function(e) {
                $("#billingAddressModal").modal("hide");
                $(".ts-checkout .chbladdr").replaceWith(e);
                toastr.success("Billing Address Updated");
            }
        });
    });

    // T-Shirt Payment Toggle
    $(document).on("click", ".ts-checkout .pay-w-paypal", function(e) {
        $(".ts-checkout .form-w-stripe").hide();
        $(".ts-checkout .form-w-paypal").show();
        $(".ts-checkout .pay-w-stripe").removeClass("active");
        $(".ts-checkout .pay-w-paypal").addClass("active");
    });
    $(document).on("click", ".ts-checkout .pay-w-stripe", function(e) {
        $(".ts-checkout .form-w-paypal").hide();
        $(".ts-checkout .form-w-stripe").show();
        $(".ts-checkout .pay-w-stripe").addClass("active");
        $(".ts-checkout .pay-w-paypal").removeClass("active");
    });
    
    // --- File Input Validation ---
    
    $(".close-error-pop-btn").click(function() {
        $(".error-pop").hide();
    });

    $("#banner").change(function() {
        $("#selected-file-name").text("");
        let e = $("#banner")[0].files[0],
            r = e.type,
            t = e.size;
        if (!($.inArray(r, ["image/gif", "image/jpeg", "image/png", "video/mp4", "video/.wav", "audio/mp3", "audio/ogg", "audio/mpeg"]) > 0))
            return toastr.error("Invalid file format. Please choose file with allowed format."), $("#banner").val(""), !1;
        if (t / 1024 > 10000) // 10MB
            return toastr.error("Future Starr accept maximum file sieze 10 MB."), $("#banner").val(""), !1;
        if ("video/mp4" == r || "video/wav" == r) {
            let o = e.type, s = new FileReader;
            s.onload = function(e) {
                let r = new Blob([e.target.result], { type: o }),
                    t = (URL || webkitURL).createObjectURL(r),
                    s = document.createElement("video");
                s.preload = "metadata";
                s.addEventListener("loadedmetadata", function() {
                    if (s.duration > 90) return toastr.error("Video can be max of 1min 30sec duration."), $("#banner").val(""), !1;
                    (URL || webkitURL).revokeObjectURL(t);
                });
                s.src = t;
            };
            s.readAsArrayBuffer(e);
        }
        $("#selected-file-name").text(e.name);
    });

    $("#commercial").change(function() {
        $("#selected-commercial-file").text("");
        let e = $("#commercial")[0].files[0],
            r = e.type,
            t = e.size;
        if (!($.inArray(r, ["image/gif", "image/jpeg", "image/png", "video/mp4", "video/.wav", "audio/mp3", "audio/ogg", "audio/mpeg"]) > 0))
            return toastr.error("Invalid file format. Please choose file with allowed format."), $("#commercial").val(""), !1;
        if (t / 1024 > 10000)
            return $(".error-pop.upload-limit-10").show(), $("#commercial").val(""), !1;
        if ("video/mp4" == r || "video/wav" == r) {
             let o = e.type, s = new FileReader;
             s.onload = function(e) {
                let r = new Blob([e.target.result], { type: o }),
                    t = (URL || webkitURL).createObjectURL(r),
                    s = document.createElement("video");
                s.preload = "metadata";
                s.addEventListener("loadedmetadata", function() {
                    if (s.duration > 90) return $(".error-pop.upload-limit-10").show(), $("#commercial").val(""), !1;
                    (URL || webkitURL).revokeObjectURL(t);
                });
                s.src = t;
            };
            s.readAsArrayBuffer(e);
        }
        $("#selected-commercial-file").text(e.name);
    });

    $("#video").change(function() {
        $("#selected-video-file").text("");
         let e = $("#video")[0].files[0],
            r = e.type,
            t = e.size;
        if (!($.inArray(r, ["image/gif", "image/jpeg", "image/png", "video/mp4", "video/.wav", "audio/mp3", "audio/ogg", "audio/mpeg"]) > 0))
            return toastr.error("Invalid file format. Please choose file with allowed format Error."), $("#video").val(""), !1;
        if (t / 1024 > 10000)
            return $(".error-pop.upload-limit-10").show(), $("#video").val(""), !1;
        if ("video/mp4" == r || "video/wav" == r) {
             let o = e.type, s = new FileReader;
             s.onload = function(e) {
                let r = new Blob([e.target.result], { type: o }),
                    t = (URL || webkitURL).createObjectURL(r),
                    s = document.createElement("video");
                s.preload = "metadata";
                s.addEventListener("loadedmetadata", function() {
                    if (s.duration > 90) return $(".error-pop.upload-limit-10").show(), $("#video").val(""), !1;
                    (URL || webkitURL).revokeObjectURL(t);
                });
                s.src = t;
            };
            s.readAsArrayBuffer(e);
        }
        $("#selected-video-file").text(e.name);
    });

    // --- Misc ---

    // Blog link submission form
    $(document).on("submit", "#web_link_model_form form", function(e) {
        e.preventDefault();
        let anchor = $("#web_link_model_form form #anchor").val();
        let website = $("#web_link_model_form form #website").val();
        let link = $("#web_link_model_form form #link").val();
        let term = $("#web_link_model_form form #term").val();
        let blog_id = $("#web_link_model_form form #blog_id_x").val();

        if (anchor.length == 0) return 0;
        if (!$("#term").is(":checked")) return 0;

        $("#web_link_model_form").modal("hide");
        $("#web_link_model_after_submit").modal("show");
        $.ajax({
            type: "post",
            url: site_url + "/blogs/save-other-liks",
            data: {
                _token: token,
                anchor: anchor,
                website: website,
                link: $("#term").is(":checked"), // This seems wrong, 'link' is a field, but it's being sent as a boolean?
                term: term,
                blog_id: blog_id
            },
            success: function(e) {
                if (e.success == 1) {
                    $("#web_link_model_after_submit img").attr("src", site_url + "/images/right-check.png");
                    $("#web_link_model_after_submit h4").text("Thank You. Please allow 24-48 hours for your link to be added.");
                }
            },
            error: function(e) {
                toastr.error("Bad Request.");
            }
        });
    });

    // Character counter for description textarea
    $("#description").keyup(function(e) {
        $("#charter-left").show();
        let r = $("#description"),
            t = $("#my-textarea-length-left"),
            o = r.val().length;
        if (o >= 160) {
            r.val(r.val().substring(0, 159));
            t.text(0);
            if (e.which != 8) return !1; // Allow backspace
        }
        t.text(160 - o);
    });

    // Ad form loader
    $("#add-ad-form").submit(function() {
        $("#loader-ad").css("display", "block");
        $("#upload-ad").hide();
        return true;
    });

    // Ad form product URL fetch
    $(document).on("change", "#select-prdouct", function() {
        let e = $(this).val();
        if (e) {
            $.ajax({
                url: site_url + "/talent-mall/product-url",
                type: "GET",
                data: { _token: token, id: e },
                success: function(e) {
                    return $("#product-url").val(e.url), !0;
                }
            });
        }
    });

    // Payment method toggle
    $(document).on("click", ".setPPMCard", function() {
        $(".cc-card-p").show();
    });
    $(document).on("click", ".setPPMPaypal", function() {
        $(".cc-card-p").hide();
    });

    // Remove file preview
    $(document).on("click", ".remove-preview", function() {
        $("#show_image").hide();
        $("#sound").hide();
        $("#video_here1").hide();
        $("#upload_label").addClass("label-upload");
        $(this).hide();
        // Clear the file inputs
        $("#banner").val("");
        $("#commercial").val("");
        $("#video").val("");
    });
    
}); // End of $(document).ready()

// --- Polling Functions (Chat) ---

// Poll for new inbox messages
$(document).on("click", ".inbox_chat a", function() {
    let e = $(this).parents(".message-sec.side-sec").find(".msg-count").text();
    let r = $(this).find(".unread-msg").text();
    e = parseInt(e);
    r = parseInt(r);
    e -= r;
    if (e >= 0) {
        $(this).parents(".message-sec.side-sec").find(".msg-count").text(e);
        $(".msg-count-out .msg-count").text(e);
        getMessage($(this).data("username"), $(this).data("sent-id"));
        get_unread_users();
        $(this).remove();
    }
});

// Poll for new messages in the active chat window
setInterval(function() {
    lmi = $("#lmi").text();
    let rec = $('#send-message-form input[name="received_by"]').val();
    if (0 != lmi && rec) { // Only poll if a chat is active
        $.ajax({
            type: "GET",
            url: site_url + "/buyer-seller/refresh-message/" + lmi + "/" + rec,
            success: function(e) {
                if (e.lmi > lmi) {
                    lmi = $("#lmi").text(e.lmi);
                    $(".direct-chat-messages").append(e.html);
                    $(".direct-chat-messages").scrollTop($(".direct-chat-messages")[0].scrollHeight);
                }
            }
        });
    }
}, 1500); // Poll every 1.5 seconds

// --- Page Loader ---
document.onreadystatechange = function() {
    if ("complete" == document.readyState) {
        setTimeout(function() {
            if (document.getElementById("load")) {
                document.getElementById("load").style.visibility = "hidden";
            }
        }, 1000);
    }
};
