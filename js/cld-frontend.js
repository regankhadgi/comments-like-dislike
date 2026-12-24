function cld_setCookie(cname, cvalue, exdays) {
    var d = new Date();
    d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
    var expires = "expires=" + d.toUTCString();
    document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
}

function cld_getCookie(cname) {
    var name = cname + "=";
    var ca = document.cookie.split(';');
    for (var i = 0; i < ca.length; i++) {
        var c = ca[i];
        while (c.charAt(0) == ' ') {
            c = c.substring(1);
        }
        if (c.indexOf(name) == 0) {
            return c.substring(name.length, c.length);
        }
    }
    return "";
}

jQuery(document).ready(function ($) {
    var requestPending = false;

    $('.cld-like-dislike-wrap br,.cld-like-dislike-wrap p').remove();

    $('body').on('keydown', '.cld-like-dislike-trigger[role="button"]', function (event) {
        if (event.key === ' ') {
            event.preventDefault();
            if (!event.originalEvent || !event.originalEvent.repeat) {
                $(this).trigger('click');
            }
        }
    });

    $('body').on('click', '.cld-like-dislike-trigger, .cld-undo-trigger', function (event) {
        var trigger = $(this);
        if (trigger.attr('role') !== 'button' && trigger.attr('href') !== 'javascript:void(0)') {
            return;
        }
        event.preventDefault();
        var undo = trigger.hasClass('cld-undo-trigger');
        var alreadyVoted = Number(trigger.data('already-liked'));
        if (requestPending || alreadyVoted !== (undo ? 1 : 0)) {
            return;
        }

        var controls = trigger.closest('.cld-like-dislike-wrap');
        var status = controls.find('.cld-vote-status');
        var errorMessage = cld_js_object.vote_error;

        // Serialize requests so concurrent first votes cannot replace the browser's voting cookie.
        requestPending = true;
        controls.attr('aria-busy', 'true');
        status.empty();

        function submitVote() {
            return $.ajax({
                type: 'POST',
                url: cld_js_object.admin_ajax_url,
                dataType: 'json',
                timeout: 15000,
                data: {
                    comment_id: trigger.data('comment-id'),
                    action: undo ? 'cld_comment_undo_ajax_action' : 'cld_comment_ajax_action',
                    type: trigger.data('trigger-type'),
                    _wpnonce: cld_js_object.admin_ajax_nonce
                }
            });
        }

        // Retry only the server's explicit no-write cookie challenge, once.
        submitVote().then(function (response) {
            if (!undo && response && response.code === 'confirm_cookie') {
                return submitVote();
            }
            return response;
        }).always(function () {
            requestPending = false;
            controls.removeAttr('aria-busy');
        }).done(function (response) {
            if (!response || response.success !== true || typeof response.latest_count !== 'number') {
                var message = errorMessage;
                if (response && response.code === 'confirm_cookie') {
                    message = cld_js_object.cookie_error;
                } else if (response && response.code === 'vote_cooldown') {
                    message = cld_js_object.cooldown_error;
                }
                status.text(message || errorMessage);
                return;
            }

            var matching = $('.cld-like-dislike-trigger[data-comment-id="' + trigger.data('comment-id') + '"]');
            var voted = matching.filter('[data-trigger-type="' + trigger.data('trigger-type') + '"]');
            voted.closest('.cld-common-wrap').find('.cld-count-wrap').text(response.latest_count);
            if (trigger.data('restriction') !== 'no') {
                matching
                    .data('already-liked', undo ? 0 : 1)
                    .toggleClass('cld-prevent', !undo);
                matching.attr('aria-disabled', String(!undo));
                voted.attr('aria-pressed', String(!undo)).attr('aria-disabled', 'false')
                    .toggleClass('cld-undo-trigger', !undo);
            }
        }).fail(function () {
            status.text(errorMessage);
        });
    });
});
