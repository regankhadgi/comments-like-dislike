jQuery(document).ready(function ($) {
    var info_timer;
    /**
     * Tab Show and hide
     */
    $('.cld-wrap .nav-tab').click(function () {
        var settings_ref = $(this).data('settings-ref');
        $('.cld-wrap .nav-tab').removeClass('nav-tab-active');
        $(this).addClass('nav-tab-active');
        $('.cld-settings-section').hide();
        $('.cld-settings-section[data-settings-ref="' + settings_ref + '"]').show();
        if (settings_ref == 'help' || settings_ref == 'about') {
            $('.cld-settings-action').hide();
        } else {
            $('.cld-settings-action').show();
        }

    });

    /**
     * Template Preview Toggle
     */
    $('.cld-template-dropdown').change(function () {
        var template = $(this).val();
        if (template != 'custom') {
            $('.cld-custom-ref').hide();
            $('.cld-template-ref').show();
            $('.cld-each-template-preview').hide();
            $('.cld-each-template-preview[data-template-ref="' + template + '"]').show();
        } else {
            $('.cld-each-template-preview').hide();
            $('.cld-template-ref').hide();
            $('.cld-custom-ref').show();
        }

    });

    /**
     * Colorpicker Initialize
     */
    $('.cld-colorpicker').wpColorPicker();

    /**
     * Open Media Uploader
     */
    $('.cld-file-uploader').click(function () {
        var selector = $(this);

        var image = wp.media({
            title: 'Upload Image',
            // mutiple: true if you want to upload multiple files at once
            multiple: false
        }).open()
                .on('select', function (e) {
                    // This will return the selected image from the Media Uploader, the result is an object
                    var uploaded_image = image.state().get('selection').first();
                    var image_url = uploaded_image.toJSON().url;
                    selector.parent().find('input[type="text"]').val(image_url);
                    selector.parent().find('.cld-preview-holder').empty().append($('<img>', {src: image_url, alt: ''}));
                });
    });

    /**
     * Save Settings
     */
    $('.cld-settings-save-trigger').click(function () {
        var fields = $('.cld-form-field[name]').map(function () {
            var field = $(this);
            return {
                name: field.attr('name'),
                value: field.is(':checkbox') && !this.checked ? '0' : field.val()
            };
        }).get();
        $.ajax({
            type: 'post',
            url: cld_admin_js_object.admin_ajax_url,
            data: {
                action: 'cld_settings_save_action',
                settings_data: $.param(fields),
                _wpnonce: cld_admin_js_object.admin_ajax_nonce
            },
            beforeSend: function (xhr) {
                clearTimeout(info_timer);
                $('.cld-info-wrap').slideDown(500);
                $('.cld-info').text(cld_admin_js_object.messages.wait)
                $('.cld-loader').show();
            },
            success: function (res) {
                $('.cld-loader').hide();
                $('.cld-info').html(res);
                info_timer = setTimeout(function () {
                    $('.cld-info-wrap').slideUp(500);
                }, 5000);

            }
        });
    });

    /**
     * Close Info 
     * 
     */
    $('.cld-close-info').click(function () {
        $(this).parent().slideUp(500);
    });

    /**
     * Default settings restore
     */
    $('.cld-settings-restore-trigger').click(function () {
        if (confirm(cld_admin_js_object.messages.restore_confirm)) {
            $.ajax({
                type: 'post',
                url: cld_admin_js_object.admin_ajax_url,
                data: {
                    action: 'cld_settings_restore_action',
                    _wpnonce: cld_admin_js_object.admin_ajax_nonce
                },
                beforeSend: function (xhr) {
                    clearTimeout(info_timer);
                    $('.cld-info-wrap').slideDown(500);
                    $('.cld-info').text(cld_admin_js_object.messages.wait)
                    $('.cld-loader').show();
                },
                success: function (res) {
                    $('.cld-loader').hide();
                    $('.cld-info').html(res);
                    location.reload();


                }
            });
        }
    });

    /**
     * Class show hide on select dropdown toggle
     */
    $('body').on('change', '.cld-toggle-trigger', function () {
        var toggle_class = $(this).data('toggle-class');
        var toggle_value = $(this).val();
        $('.' + toggle_class).hide();
        $('.' + toggle_class + '[data-toggle-value="' + toggle_value + '"]').show();
    });
});
