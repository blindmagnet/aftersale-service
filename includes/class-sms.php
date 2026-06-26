<?php
if (!defined('ABSPATH')) exit;

class ASS_SMS {

    // ============ کد الگوها (BodyId) ============
    const PATTERN_INSTALLATION_REQUEST = 455360; // {0}=نام, {1}=مدل, {2}=سریال, {3}=کد پیگیری
    const PATTERN_INSTALLATION_COMPLETE = 455361; // {0}=مدل, {1}=تاریخ پایان گارانتی
    const PATTERN_REPAIR_REQUEST       = 455362; // {0}=نام, {1}=مدل, {2}=کد پیگیری
    const PATTERN_STATUS_UPDATE        = 455363; // {0}=کد پیگیری, {1}=وضعیت جدید

    /**
     * Send pattern-based SMS via FaraPayamak BaseServiceNumber
     * 
     * @param string $phone   Phone number
     * @param int    $bodyId  Pattern ID (BodyId)
     * @param array  $params  Variables array [{0}, {1}, {2}, ...]
     * @param string $type    SMS type for logging
     */
    public static function send_pattern($phone, $bodyId, $params, $type = '') {
        $settings = self::get_settings();
        if (empty($settings['enabled'])) return false;

        $phone = self::normalize_phone($phone);
        if (empty($phone)) {
            self::log($phone ?: 'invalid', "BodyId: $bodyId", $type, 'failed', 'Invalid phone');
            return false;
        }

        // Join params with semicolon (FaraPayamak format)
        $text = implode(';', $params);
        $response_text = '';

        $result = self::call_base_service($phone, $bodyId, $text, $response_text);

        self::log($phone, "BodyId:$bodyId | Params: $text", $type, $result ? 'sent' : 'failed', $response_text);
        return $result;
    }

    /**
     * Call FaraPayamak BaseServiceNumber via cURL
     * REST endpoint: https://rest.payamak-panel.com/api/SendSMS/BaseServiceNumber
     */
    private static function call_base_service($phone, $bodyId, $text, &$response_text) {
        $settings = self::get_settings();
        $url = 'https://rest.payamak-panel.com/api/SendSMS/BaseServiceNumber';

        $username = !empty($settings['username']) ? $settings['username'] : '';
        $password = !empty($settings['password']) ? $settings['password'] : '';

        $post_data = http_build_query([
            'username' => $username,
            'password' => $password,
            'text'     => $text,
            'to'       => $phone,
            'bodyId'   => $bodyId,
        ]);

        if (!function_exists('curl_init')) {
            $response_text = 'cURL not available';
            return false;
        }

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $body = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_error = curl_error($ch);
        curl_close($ch);

        if ($body === false || !empty($curl_error)) {
            $response_text = 'cURL Error: ' . $curl_error;
            return false;
        }

        $response_text = "HTTP {$http_code}: {$body}";
        $data = json_decode($body, true);

        if (!$data) {
            $response_text .= ' | JSON decode failed';
            return false;
        }

        // Success: RetStatus = 1 or Value is a large positive number (message ID)
        if (isset($data['RetStatus']) && $data['RetStatus'] == 1) {
            return true;
        }
        if (isset($data['Value']) && is_numeric($data['Value']) && $data['Value'] > 1000) {
            return true;
        }

        $response_text .= ' | RetStatus=' . ($data['RetStatus'] ?? 'null') 
                        . ' Value=' . ($data['Value'] ?? 'null')
                        . ' StrRetStatus=' . ($data['StrRetStatus'] ?? 'null');
        return false;
    }

    /**
     * Get SMS settings
     */
    private static function get_settings() {
        return get_option('ass_sms_settings', [
            'provider' => 'farapayamak',
            'username' => '',
            'password' => '',
            'sender'   => '',
            'enabled'  => false,
        ]);
    }

    /**
     * Normalize Iranian phone number
     */
    private static function normalize_phone($phone) {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (substr($phone, 0, 4) === '0098') {
            $phone = '0' . substr($phone, 4);
        } elseif (substr($phone, 0, 2) === '98' && strlen($phone) === 12) {
            $phone = '0' . substr($phone, 2);
        }
        if (strlen($phone) === 10 && substr($phone, 0, 1) === '9') {
            $phone = '0' . $phone;
        }
        if (!preg_match('/^09[0-9]{9}$/', $phone)) {
            return '';
        }
        return $phone;
    }

    /**
     * Log SMS
     */
    private static function log($phone, $message, $type, $status, $response = '') {
        global $wpdb;
        $table = ASS_Database::table('sms_log');
        $wpdb->insert($table, [
            'phone'    => $phone,
            'message'  => $message,
            'sms_type' => $type,
            'status'   => $status,
            'response' => $response,
        ], ['%s', '%s', '%s', '%s', '%s']);
    }

    /**
     * Send test SMS (uses status update pattern for simplicity)
     */
    public static function send_test($phone) {
        return self::send_pattern($phone, self::PATTERN_STATUS_UPDATE, ['TEST-001', 'پیامک تستی موفق'], 'test');
    }

    /**
     * Get credit balance
     */
    public static function get_credit() {
        $settings = self::get_settings();
        $url = 'https://rest.payamak-panel.com/api/SendSMS/GetCredit';
        $username = !empty($settings['username']) ? $settings['username'] : '';
        $password = !empty($settings['password']) ? $settings['password'] : '';

        if ( empty($username) || empty($password) ) return false;

        if (!function_exists('curl_init')) return false;

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'username' => $username,
            'password' => $password,
        ]));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $body = curl_exec($ch);
        curl_close($ch);

        if ($body === false) return false;
        $data = json_decode($body, true);
        return $data['Value'] ?? false;
    }

    // ============ پیام‌های خودکار ============

    /**
     * Installation request submitted
     * Pattern 455360: {0}=نام, {1}=مدل, {2}=سریال, {3}=کد پیگیری
     */
    public static function send_installation_request($install_id) {
        $install = ASS_Installation::get($install_id);
        if (!$install) return;

        self::send_pattern($install->customer_phone, self::PATTERN_INSTALLATION_REQUEST, [
            $install->customer_name,     // {0} نام
            $install->product_model,     // {1} مدل
            $install->serial_number,     // {2} سریال
            'INS-' . $install_id,        // {3} کد پیگیری
        ], 'installation_request');
    }

    /**
     * Installation completed
     * Pattern 455361: {0}=مدل, {1}=تاریخ پایان گارانتی
     */
    public static function send_installation_complete($install_id) {
        $install = ASS_Installation::get($install_id);
        if (!$install) return;

        $warranty_end = ASS_Warranty::to_jalali($install->warranty_end);

        self::send_pattern($install->customer_phone, self::PATTERN_INSTALLATION_COMPLETE, [
            $install->product_model,     // {0} مدل
            $warranty_end,               // {1} تاریخ پایان
        ], 'installation_complete');
    }

    /**
     * Repair request submitted
     * Pattern 455362: {0}=نام, {1}=مدل, {2}=کد پیگیری
     */
    public static function send_repair_request($repair_id) {
        $repair = ASS_Repair::get($repair_id);
        if (!$repair) return;

        self::send_pattern($repair->customer_phone, self::PATTERN_REPAIR_REQUEST, [
            $repair->customer_name,      // {0} نام
            $repair->product_model,      // {1} مدل
            'REP-' . $repair_id,         // {2} کد پیگیری
        ], 'repair_request');
    }

    /**
     * Status update
     * Pattern 455363: {0}=کد پیگیری, {1}=وضعیت جدید
     */
    public static function send_status_update($id, $type, $status) {
        $status_labels = [
            'pending'     => 'در انتظار بررسی',
            'approved'    => 'تایید شده',
            'in_progress' => 'در حال انجام',
            'installed'   => 'نصب انجام شد',
            'completed'   => 'انجام شد',
            'rejected'    => 'رد شده',
        ];
        $label = $status_labels[$status] ?? $status;

        if ($type === 'installation') {
            $item = ASS_Installation::get($id);
            $prefix = 'INS';
        } else {
            $item = ASS_Repair::get($id);
            $prefix = 'REP';
        }
        if (!$item) return;

        self::send_pattern($item->customer_phone, self::PATTERN_STATUS_UPDATE, [
            $prefix . '-' . $id,         // {0} کد پیگیری
            $label,                      // {1} وضعیت
        ], 'status_update');
    }
}
