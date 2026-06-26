jQuery(document).ready(function($) {
    'use strict';

    // ============ HELPERS ============

    function showMsg(selector, text, type) {
        $(selector).removeClass('success error').addClass('show ' + type).text(text);
    }
    function hideMsg(selector) {
        $(selector).removeClass('show success error').text('');
    }
    function setLoading($btn, loading) {
        if (loading) {
            $btn.data('original-text', $btn.text());
            $btn.prop('disabled', true).html('<span class="ass-spinner"></span> لطفاً صبر کنید...');
        } else {
            $btn.prop('disabled', false).text($btn.data('original-text'));
        }
    }

    // ============ TABS ============

    $('.ass-tab').on('click', function() {
        var target = $(this).data('tab');
        $('.ass-tab').removeClass('active');
        $(this).addClass('active');
        $('.ass-tab-content').removeClass('active');
        $('#' + target).addClass('active');
    });

    // ============ SERIAL VALIDATION (live) ============

    var serialTimer = null;
    function validateSerial(input, resultDiv) {
        clearTimeout(serialTimer);
        var val = $(input).val().trim();
        if (val.length < 3) {
            $(resultDiv).text('').removeClass('valid invalid');
            return;
        }
        serialTimer = setTimeout(function() {
            $.post(ass_ajax.url, {
                action: 'ass_validate_serial',
                nonce: ass_ajax.nonce,
                serial_number: val
            }, function(res) {
                if (res.success) {
                    $(resultDiv).text('✅ ' + res.data.message + ' - ' + res.data.product_model)
                        .removeClass('invalid').addClass('valid');
                    $(input).removeClass('ass-input-error').addClass('ass-input-success');
                } else {
                    $(resultDiv).text('❌ ' + res.data.message)
                        .removeClass('valid').addClass('invalid');
                    $(input).removeClass('ass-input-success').addClass('ass-input-error');
                }
            });
        }, 500);
    }

    $('#ass-inst-serial').on('input', function() {
        validateSerial(this, '#ass-inst-serial-result');
    });
    $('#ass-repair-serial').on('input', function() {
        validateSerial(this, '#ass-repair-serial-result');
    });

    // ============ INSTALLATION REQUEST ============

    $('#ass-inst-submit').on('click', function() {
        var $btn = $(this);
        var serial = $('#ass-inst-serial').val().trim();
        var name   = $('#ass-inst-name').val().trim();
        var phone  = $('#ass-inst-phone').val().trim();
        var addr   = $('#ass-inst-address').val().trim();

        hideMsg('#ass-inst-message');

        if (!serial || !name || !phone) {
            showMsg('#ass-inst-message', 'لطفاً سریال، نام و شماره موبایل را وارد کنید.', 'error');
            return;
        }
        if (!/^09[0-9]{9}$/.test(phone)) {
            showMsg('#ass-inst-message', 'شماره موبایل معتبر نیست. فرمت صحیح: 09123456789', 'error');
            return;
        }

        setLoading($btn, true);

        $.post(ass_ajax.url, {
            action: 'ass_submit_installation',
            nonce: ass_ajax.nonce,
            serial_number: serial,
            customer_name: name,
            customer_phone: phone,
            customer_address: addr
        }, function(res) {
            setLoading($btn, false);
            if (res.success) {
                showMsg('#ass-inst-message', res.data.message + ' کد پیگیری: ' + res.data.tracking, 'success');
                $('#ass-inst-serial, #ass-inst-name, #ass-inst-phone, #ass-inst-address').val('');
                $('#ass-inst-serial-result').text('').removeClass('valid invalid');
            } else {
                showMsg('#ass-inst-message', res.data.message, 'error');
            }
        }).fail(function() {
            setLoading($btn, false);
            showMsg('#ass-inst-message', 'خطا در ارتباط با سرور.', 'error');
        });
    });

    // ============ WARRANTY CHECK ============

    $('#ass-warranty-submit').on('click', function() {
        var $btn = $(this);
        var serial = $('#ass-warranty-serial').val().trim();

        hideMsg('#ass-warranty-message');
        $('#ass-warranty-result').hide();

        if (!serial) {
            showMsg('#ass-warranty-message', 'شماره سریال را وارد کنید.', 'error');
            return;
        }

        setLoading($btn, true);

        $.post(ass_ajax.url, {
            action: 'ass_check_warranty',
            nonce: ass_ajax.nonce,
            serial_number: serial
        }, function(res) {
            setLoading($btn, false);
            if (res.success) {
                var d = res.data;
                if (d.status === 'not_installed') {
                    showMsg('#ass-warranty-message', d.message, 'error');
                    return;
                }

                var $status = $('#ass-warranty-status');
                if (d.warranty_active) {
                    $status.text('✅ گارانتی فعال است').removeClass('expired').addClass('active');
                } else {
                    $status.text('❌ گارانتی منقضی شده').removeClass('active').addClass('expired');
                }

                $('#ass-w-product').text(d.product_model + (d.product_name ? ' - ' + d.product_name : ''));
                $('#ass-w-install-date').text(d.install_date);
                $('#ass-w-start').text(d.warranty_start);
                $('#ass-w-end').text(d.warranty_end);
                $('#ass-w-remaining').text(d.warranty_active ? d.days_remaining + ' روز' : 'منقضی شده');

                $('#ass-warranty-result').slideDown();
            } else {
                showMsg('#ass-warranty-message', res.data.message, 'error');
            }
        }).fail(function() {
            setLoading($btn, false);
            showMsg('#ass-warranty-message', 'خطا در ارتباط با سرور.', 'error');
        });
    });

    // ============ REPAIR REQUEST ============

    $('#ass-repair-submit').on('click', function() {
        var $btn = $(this);
        var serial  = $('#ass-repair-serial').val().trim();
        var name    = $('#ass-repair-name').val().trim();
        var phone   = $('#ass-repair-phone').val().trim();
        var problem = $('#ass-repair-problem').val().trim();

        hideMsg('#ass-repair-message');

        if (!serial || !name || !phone || !problem) {
            showMsg('#ass-repair-message', 'لطفاً تمام فیلدها را پر کنید.', 'error');
            return;
        }
        if (!/^09[0-9]{9}$/.test(phone)) {
            showMsg('#ass-repair-message', 'شماره موبایل معتبر نیست.', 'error');
            return;
        }

        setLoading($btn, true);

        $.post(ass_ajax.url, {
            action: 'ass_submit_repair',
            nonce: ass_ajax.nonce,
            serial_number: serial,
            customer_name: name,
            customer_phone: phone,
            problem_description: problem
        }, function(res) {
            setLoading($btn, false);
            if (res.success) {
                showMsg('#ass-repair-message', res.data.message + ' کد پیگیری: ' + res.data.tracking, 'success');
                $('#ass-repair-serial, #ass-repair-name, #ass-repair-phone, #ass-repair-problem').val('');
                $('#ass-repair-serial-result').text('').removeClass('valid invalid');
            } else {
                showMsg('#ass-repair-message', res.data.message, 'error');
            }
        }).fail(function() {
            setLoading($btn, false);
            showMsg('#ass-repair-message', 'خطا در ارتباط با سرور.', 'error');
        });
    });

    // ============ SERVICE HISTORY ============

    $('#ass-history-submit').on('click', function() {
        var $btn = $(this);
        var serial = $('#ass-history-serial').val().trim();

        hideMsg('#ass-history-message');
        $('#ass-history-result').hide();

        if (!serial) {
            showMsg('#ass-history-message', 'شماره سریال را وارد کنید.', 'error');
            return;
        }

        setLoading($btn, true);

        $.post(ass_ajax.url, {
            action: 'ass_get_service_history',
            nonce: ass_ajax.nonce,
            serial_number: serial
        }, function(res) {
            setLoading($btn, false);
            if (res.success) {
                var items = res.data.history;
                if (!items.length) {
                    showMsg('#ass-history-message', 'سابقه‌ای برای این سریال ثبت نشده.', 'error');
                    return;
                }

                var html = '';
                for (var i = 0; i < items.length; i++) {
                    html += '<tr>';
                    html += '<td>' + items[i].type + '</td>';
                    html += '<td>' + items[i].description + '</td>';
                    html += '<td>' + (items[i].technician || '-') + '</td>';
                    html += '<td>' + items[i].date + '</td>';
                    html += '</tr>';
                }
                $('#ass-history-tbody').html(html);
                $('#ass-history-result').slideDown();
            } else {
                showMsg('#ass-history-message', res.data.message, 'error');
            }
        }).fail(function() {
            setLoading($btn, false);
            showMsg('#ass-history-message', 'خطا در ارتباط با سرور.', 'error');
        });
    });
});
