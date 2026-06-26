<?php
if (!defined('ABSPATH')) exit;

class ASS_Ajax {

    public function __construct() {
        // Public (logged in + guest)
        add_action('wp_ajax_ass_validate_serial', [$this, 'validate_serial']);
        add_action('wp_ajax_nopriv_ass_validate_serial', [$this, 'validate_serial']);

        add_action('wp_ajax_ass_check_warranty', [$this, 'check_warranty']);
        add_action('wp_ajax_nopriv_ass_check_warranty', [$this, 'check_warranty']);

        add_action('wp_ajax_ass_submit_installation', [$this, 'submit_installation']);
        add_action('wp_ajax_nopriv_ass_submit_installation', [$this, 'submit_installation']);

        add_action('wp_ajax_ass_submit_repair', [$this, 'submit_repair']);
        add_action('wp_ajax_nopriv_ass_submit_repair', [$this, 'submit_repair']);

        add_action('wp_ajax_ass_get_service_history', [$this, 'get_service_history']);
        add_action('wp_ajax_nopriv_ass_get_service_history', [$this, 'get_service_history']);

        // Admin only
        add_action('wp_ajax_ass_admin_add_serial', [$this, 'admin_add_serial']);
        add_action('wp_ajax_ass_admin_update_status', [$this, 'admin_update_status']);
    }

    /**
     * Validate serial number (live check)
     */
    public function validate_serial() {
        check_ajax_referer('ass_public_nonce', 'nonce');

        $serial_number = sanitize_text_field($_POST['serial_number'] ?? '');
        if (empty($serial_number)) {
            wp_send_json_error(['message' => 'سریال را وارد کنید.']);
        }

        $result = ASS_Serial::validate($serial_number);
        
        if ($result['valid']) {
            wp_send_json_success([
                'message'       => $result['message'],
                'product_model' => $result['serial']->product_model,
                'product_name'  => $result['serial']->product_name,
            ]);
        } else {
            wp_send_json_error(['message' => $result['message']]);
        }
    }

    /**
     * Check warranty
     */
    public function check_warranty() {
        check_ajax_referer('ass_public_nonce', 'nonce');

        $serial_number = sanitize_text_field($_POST['serial_number'] ?? '');
        if (empty($serial_number)) {
            wp_send_json_error(['message' => 'سریال را وارد کنید.']);
        }

        $result = ASS_Warranty::check($serial_number);

        if (!$result['found']) {
            wp_send_json_error(['message' => $result['message']]);
        }

        wp_send_json_success([
            'status'          => $result['status'],
            'message'         => $result['message'],
            'warranty_active' => $result['warranty_active'] ?? false,
            'install_date'    => $result['install_date'] ?? '',
            'warranty_start'  => $result['warranty_start'] ?? '',
            'warranty_end'    => $result['warranty_end'] ?? '',
            'days_remaining'  => $result['days_remaining'] ?? 0,
            'product_model'   => $result['serial']->product_model ?? '',
            'product_name'    => $result['serial']->product_name ?? '',
        ]);
    }

    /**
     * Submit installation request
     */
    public function submit_installation() {
        check_ajax_referer('ass_public_nonce', 'nonce');

        $serial_number = sanitize_text_field($_POST['serial_number'] ?? '');
        $customer_name = sanitize_text_field($_POST['customer_name'] ?? '');
        $customer_phone = sanitize_text_field($_POST['customer_phone'] ?? '');
        $customer_address = sanitize_textarea_field($_POST['customer_address'] ?? '');

        // Validate
        if (empty($serial_number) || empty($customer_name) || empty($customer_phone)) {
            wp_send_json_error(['message' => 'لطفاً تمام فیلدهای ضروری را پر کنید.']);
        }

        // Validate phone
        if (!preg_match('/^09[0-9]{9}$/', $customer_phone)) {
            wp_send_json_error(['message' => 'شماره موبایل معتبر نیست.']);
        }

        // Validate serial
        $serial_check = ASS_Serial::validate($serial_number);
        if (!$serial_check['valid']) {
            wp_send_json_error(['message' => $serial_check['message']]);
        }

        $id = ASS_Installation::create([
            'serial_id'        => $serial_check['serial']->id,
            'customer_name'    => $customer_name,
            'customer_phone'   => $customer_phone,
            'customer_address' => $customer_address,
        ]);

        if ($id) {
            wp_send_json_success([
                'message'    => 'درخواست نصب شما با موفقیت ثبت شد.',
                'tracking'   => 'INS-' . $id,
            ]);
        } else {
            wp_send_json_error(['message' => 'خطا در ثبت درخواست. لطفاً دوباره تلاش کنید.']);
        }
    }

    /**
     * Submit repair request
     */
    public function submit_repair() {
        check_ajax_referer('ass_public_nonce', 'nonce');

        $serial_number       = sanitize_text_field($_POST['serial_number'] ?? '');
        $customer_name       = sanitize_text_field($_POST['customer_name'] ?? '');
        $customer_phone      = sanitize_text_field($_POST['customer_phone'] ?? '');
        $problem_description = sanitize_textarea_field($_POST['problem_description'] ?? '');

        if (empty($serial_number) || empty($customer_name) || empty($customer_phone) || empty($problem_description)) {
            wp_send_json_error(['message' => 'لطفاً تمام فیلدها را پر کنید.']);
        }

        if (!preg_match('/^09[0-9]{9}$/', $customer_phone)) {
            wp_send_json_error(['message' => 'شماره موبایل معتبر نیست.']);
        }

        // Check serial exists
        $serial = ASS_Serial::find_by_number($serial_number);
        if (!$serial) {
            wp_send_json_error(['message' => 'سریال در سیستم یافت نشد.']);
        }

        $id = ASS_Repair::create([
            'serial_number'       => $serial_number,
            'customer_name'       => $customer_name,
            'customer_phone'      => $customer_phone,
            'problem_description' => $problem_description,
        ]);

        if ($id) {
            wp_send_json_success([
                'message'  => 'درخواست تعمیر شما ثبت شد.',
                'tracking' => 'REP-' . $id,
            ]);
        } else {
            wp_send_json_error(['message' => 'خطا در ثبت درخواست.']);
        }
    }

    /**
     * Get service history by serial
     */
    public function get_service_history() {
        check_ajax_referer('ass_public_nonce', 'nonce');

        $serial_number = sanitize_text_field($_POST['serial_number'] ?? '');
        if (empty($serial_number)) {
            wp_send_json_error(['message' => 'سریال را وارد کنید.']);
        }

        $history = ASS_ServiceHistory::get_by_serial_number($serial_number);
        $items = [];

        foreach ($history as $h) {
            $items[] = [
                'type'        => ASS_ServiceHistory::type_label($h->service_type),
                'description' => $h->description,
                'technician'  => $h->technician_name,
                'date'        => ASS_Warranty::to_jalali($h->service_date),
            ];
        }

        wp_send_json_success(['history' => $items]);
    }

    /**
     * Admin: quick add serial via AJAX
     */
    public function admin_add_serial() {
        check_ajax_referer('ass_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'دسترسی ندارید.']);
        }

        $id = ASS_Serial::add($_POST);
        if ($id) {
            wp_send_json_success(['message' => 'سریال اضافه شد.', 'id' => $id]);
        } else {
            wp_send_json_error(['message' => 'خطا در ثبت سریال.']);
        }
    }

    /**
     * Admin: update request status
     */
    public function admin_update_status() {
        check_ajax_referer('ass_admin_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => 'دسترسی ندارید.']);
        }

        $id     = absint($_POST['id'] ?? 0);
        $type   = sanitize_text_field($_POST['type'] ?? '');
        $status = sanitize_text_field($_POST['status'] ?? '');

        if ($type === 'installation') {
            ASS_Installation::update_status($id, $status);
        } elseif ($type === 'repair') {
            ASS_Repair::update_status($id, $status, $_POST);
        }

        wp_send_json_success(['message' => 'وضعیت بروز شد.']);
    }
}
