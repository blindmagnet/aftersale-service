jQuery(document).ready(function($) {
    'use strict';

    // SMS provider toggle
    var $provider = $('#ass-sms-provider');
    function toggleProvider() {
        var val = $provider.val();
        $('.ass-sms-farapayamak').toggle(val === 'farapayamak');
        $('.ass-sms-kavenegar').toggle(val === 'kavenegar');
    }
    if ($provider.length) {
        toggleProvider();
        $provider.on('change', toggleProvider);
    }

    // Confirm delete actions
    $('.ass-delete').on('click', function() {
        return confirm('آیا از حذف این مورد مطمئنید؟');
    });

    // Quick status update via AJAX
    $(document).on('click', '.ass-ajax-status', function(e) {
        e.preventDefault();
        var $btn = $(this);
        var data = {
            action: 'ass_admin_update_status',
            nonce: ass_ajax.nonce,
            id: $btn.data('id'),
            type: $btn.data('type'),
            status: $btn.data('status')
        };

        $btn.prop('disabled', true).text('در حال بروزرسانی...');

        $.post(ass_ajax.url, data, function(response) {
            if (response.success) {
                location.reload();
            } else {
                alert(response.data.message || 'خطا');
                $btn.prop('disabled', false);
            }
        });
    });
});
