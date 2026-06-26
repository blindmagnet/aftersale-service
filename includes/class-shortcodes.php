<?php
if (!defined('ABSPATH')) exit;

class ASS_Shortcodes {

    public function __construct() {
        add_shortcode('ass_installation_form', [$this, 'installation_form']);
        add_shortcode('ass_warranty_check', [$this, 'warranty_check']);
        add_shortcode('ass_repair_form', [$this, 'repair_form']);
        add_shortcode('ass_service_history', [$this, 'service_history']);
        add_shortcode('ass_customer_dashboard', [$this, 'customer_dashboard']);
    }

    /**
     * [ass_installation_form] - Installation request form
     */
    public function installation_form() {
        ob_start();
        include ASS_PLUGIN_DIR . 'templates/public/installation-form.php';
        return ob_get_clean();
    }

    /**
     * [ass_warranty_check] - Warranty lookup form
     */
    public function warranty_check() {
        ob_start();
        include ASS_PLUGIN_DIR . 'templates/public/warranty-check.php';
        return ob_get_clean();
    }

    /**
     * [ass_repair_form] - Repair request form
     */
    public function repair_form() {
        ob_start();
        include ASS_PLUGIN_DIR . 'templates/public/repair-form.php';
        return ob_get_clean();
    }

    /**
     * [ass_service_history] - Service history lookup
     */
    public function service_history() {
        ob_start();
        include ASS_PLUGIN_DIR . 'templates/public/service-history.php';
        return ob_get_clean();
    }

    /**
     * [ass_customer_dashboard] - Full customer dashboard
     */
    public function customer_dashboard() {
        ob_start();
        include ASS_PLUGIN_DIR . 'templates/public/customer-dashboard.php';
        return ob_get_clean();
    }
}
