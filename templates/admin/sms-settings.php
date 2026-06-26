<?php if (!defined('ABSPATH')) exit; ?>
<div class="wrap ass-wrap">
    <h1>تنظیمات پیامک</h1>

    <?php
    // Handle test SMS
    if (isset($_POST['ass_test_sms']) && isset($_POST['ass_test_phone'])) {
        if (wp_verify_nonce($_POST['_wpnonce_test'], 'ass_test_sms_action')) {
            $test_phone = sanitize_text_field($_POST['ass_test_phone']);
            $test_result = ASS_SMS::send_test($test_phone);
            if ($test_result) {
                echo '<div class="notice notice-success"><p>✅ پیامک تست با موفقیت ارسال شد به ' . esc_html($test_phone) . '</p></div>';
            } else {
                echo '<div class="notice notice-error"><p>❌ خطا در ارسال پیامک تست. لاگ پیامک را بررسی کنید.</p></div>';
            }
        }
    }

    // Show credit balance
    $credit = ASS_SMS::get_credit();
    ?>

    <?php if ($credit !== false): ?>
    <div class="ass-card ass-card-blue" style="max-width:300px; margin-bottom:20px;">
        <h3>اعتبار پنل پیامک</h3>
        <span class="ass-card-number"><?php echo number_format((float)$credit); ?></span>
        <p>ریال</p>
    </div>
    <?php endif; ?>

    <form method="post" action="options.php">
        <?php settings_fields('ass_sms_options'); ?>
        
        <table class="form-table">
            <tr>
                <th><label>فعال‌سازی پیامک</label></th>
                <td>
                    <label>
                        <input type="checkbox" name="ass_sms_settings[enabled]" value="1" <?php checked(!empty($settings['enabled'])); ?>>
                        ارسال پیامک فعال باشد
                    </label>
                </td>
            </tr>
            <tr>
                <th><label>سرویس‌دهنده</label></th>
                <td>
                    <select name="ass_sms_settings[provider]" id="ass-sms-provider">
                        <option value="farapayamak" <?php selected($settings['provider'] ?? 'farapayamak', 'farapayamak'); ?>>فراپیامک (FaraPayamak)</option>
                        <option value="kavenegar" <?php selected($settings['provider'] ?? '', 'kavenegar'); ?>>کاوه‌نگار</option>
                    </select>
                </td>
            </tr>

            <!-- FaraPayamak fields -->
            <tr class="ass-sms-farapayamak">
                <th><label>نام کاربری فراپیامک</label></th>
                <td>
                    <input type="text" name="ass_sms_settings[username]" class="regular-text" 
                           value="<?php echo esc_attr($settings['username'] ?? ''); ?>">
                </td>
            </tr>
            <tr class="ass-sms-farapayamak">
                <th><label>رمز عبور فراپیامک</label></th>
                <td>
                    <input type="password" name="ass_sms_settings[password]" class="regular-text" 
                           value="<?php echo esc_attr($settings['password'] ?? ''); ?>">
                </td>
            </tr>

            <!-- Kavenegar fields -->
            <tr class="ass-sms-kavenegar">
                <th><label>کلید API کاوه‌نگار</label></th>
                <td>
                    <input type="text" name="ass_sms_settings[api_key]" class="regular-text" 
                           value="<?php echo esc_attr($settings['api_key'] ?? ''); ?>">
                </td>
            </tr>

            <!-- Shared -->
            <tr>
                <th><label>شماره ارسال کننده</label></th>
                <td>
                    <input type="text" name="ass_sms_settings[sender]" class="regular-text" dir="ltr"
                           value="<?php echo esc_attr($settings['sender'] ?? '10002133442330'); ?>">
                </td>
            </tr>
        </table>

        <div class="ass-sms-events">
            <h3>پیامک در چه مواقعی ارسال می‌شود؟</h3>
            <ul>
                <li>✅ ثبت درخواست نصب توسط مشتری</li>
                <li>✅ تکمیل نصب و شروع گارانتی</li>
                <li>✅ ثبت درخواست تعمیر</li>
                <li>✅ تغییر وضعیت درخواست نصب یا تعمیر</li>
            </ul>
        </div>

        <?php submit_button('ذخیره تنظیمات'); ?>
    </form>

    <!-- Test SMS -->
    <div class="ass-detail-box" style="max-width:500px;">
        <h3>ارسال پیامک تستی</h3>
        <form method="post">
            <?php wp_nonce_field('ass_test_sms_action', '_wpnonce_test'); ?>
            <p>
                <input type="text" name="ass_test_phone" class="regular-text" dir="ltr" placeholder="09123456789" required>
            </p>
            <button type="submit" name="ass_test_sms" value="1" class="button button-secondary">ارسال پیامک تست</button>
        </form>
    </div>

    <!-- SMS Log -->
    <div class="ass-detail-box" style="margin-top:30px;">
        <h3>آخرین لاگ پیامک‌ها</h3>
        <?php
        global $wpdb;
        $log_table = ASS_Database::table('sms_log');
        $table_exists = $wpdb->get_var("SHOW TABLES LIKE '$log_table'") === $log_table;
        
        if ($table_exists) {
            $logs = $wpdb->get_results("SELECT * FROM $log_table ORDER BY id DESC LIMIT 15");
            if ($logs): ?>
                <table class="widefat striped" style="direction:rtl;">
                    <thead>
                        <tr>
                            <th>شناسه</th>
                            <th>تلفن</th>
                            <th>نوع</th>
                            <th>وضعیت</th>
                            <th>پاسخ سرور</th>
                            <th>زمان</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><?php echo $log->id; ?></td>
                            <td dir="ltr"><?php echo esc_html($log->phone); ?></td>
                            <td><?php echo esc_html($log->sms_type); ?></td>
                            <td>
                                <span class="ass-badge ass-badge-<?php echo $log->status === 'sent' ? 'green' : 'red'; ?>">
                                    <?php echo $log->status === 'sent' ? 'ارسال شده' : 'خطا'; ?>
                                </span>
                            </td>
                            <td style="max-width:300px;overflow:auto;font-size:11px;direction:ltr;">
                                <code><?php echo esc_html(mb_substr($log->response, 0, 200)); ?></code>
                            </td>
                            <td><?php echo esc_html($log->sent_at); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>هنوز پیامکی ارسال نشده.</p>
            <?php endif;
        } else {
            echo '<p style="color:red;">جدول لاگ پیامک وجود ندارد. افزونه را غیرفعال و مجدد فعال کنید.</p>';
        }
        ?>
    </div>
</div>
