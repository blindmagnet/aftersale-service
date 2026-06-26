<?php
/**
 * Plugin Name: مدیریت خدمات پس از فروش
 * Plugin URI: https://yoursite.com
 * Description: سیستم جامع مدیریت گارانتی، نصب و خدمات پس از فروش محصولات
 * Version: 1.0.0
 * Author: Your Name
 * Text Domain: aftersale-service
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 */

if (!defined('ABSPATH')) exit;

define('ASS_VERSION', '1.0.0');
define('ASS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('ASS_PLUGIN_URL', plugin_dir_url(__FILE__));
define('ASS_PLUGIN_BASENAME', plugin_basename(__FILE__));

// Autoload classes
require_once ASS_PLUGIN_DIR . 'includes/class-database.php';
require_once ASS_PLUGIN_DIR . 'includes/class-serial.php';
require_once ASS_PLUGIN_DIR . 'includes/class-installation.php';
require_once ASS_PLUGIN_DIR . 'includes/class-warranty.php';
require_once ASS_PLUGIN_DIR . 'includes/class-repair.php';
require_once ASS_PLUGIN_DIR . 'includes/class-service-history.php';
require_once ASS_PLUGIN_DIR . 'includes/class-sms.php';
require_once ASS_PLUGIN_DIR . 'includes/class-admin.php';
require_once ASS_PLUGIN_DIR . 'includes/class-public.php';
require_once ASS_PLUGIN_DIR . 'includes/class-ajax.php';
require_once ASS_PLUGIN_DIR . 'includes/class-shortcodes.php';

class AfterSaleService {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        register_activation_hook(__FILE__, [$this, 'activate']);
        register_deactivation_hook(__FILE__, [$this, 'deactivate']);

        add_action('plugins_loaded', [$this, 'init']);
    }

    public function activate() {
        ASS_Database::create_tables();
        flush_rewrite_rules();
    }

    public function deactivate() {
        flush_rewrite_rules();
    }

    public function init() {
        // Load text domain
        load_plugin_textdomain('aftersale-service', false, dirname(ASS_PLUGIN_BASENAME) . '/languages');

        // Initialize components
        new ASS_Admin();
        new ASS_Public();
        new ASS_Ajax();
        new ASS_Shortcodes();
    }
}

AfterSaleService::get_instance();
