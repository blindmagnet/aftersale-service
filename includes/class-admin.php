<?php
if (!defined('ABSPATH')) exit;

class ASS_Admin {

    public function __construct() {
        if (!is_admin()) return;

        add_action('admin_menu', [$this, 'add_menus']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('admin_init', [$this, 'register_settings']);
    }

    /**
     * Register admin menus
     */
    public function add_menus() {
        // Main menu
        add_menu_page(
            'خدمات پس از فروش',
            'خدمات پس از فروش',
            'manage_options',
            'ass-dashboard',
            [$this, 'page_dashboard'],
            'dashicons-admin-tools',
            56
        );

        // Submenus
        add_submenu_page('ass-dashboard', 'داشبورد', 'داشبورد', 'manage_options', 'ass-dashboard', [$this, 'page_dashboard']);
        add_submenu_page('ass-dashboard', 'مدیریت سریال‌ها', 'سریال‌ها', 'manage_options', 'ass-serials', [$this, 'page_serials']);
        add_submenu_page('ass-dashboard', 'درخواست‌های نصب', 'درخواست نصب', 'manage_options', 'ass-installations', [$this, 'page_installations']);
        add_submenu_page('ass-dashboard', 'درخواست‌های تعمیر', 'درخواست تعمیر', 'manage_options', 'ass-repairs', [$this, 'page_repairs']);
        add_submenu_page('ass-dashboard', 'سابقه خدمات', 'سابقه خدمات', 'manage_options', 'ass-history', [$this, 'page_history']);
        add_submenu_page('ass-dashboard', 'تنظیمات پیامک', 'تنظیمات پیامک', 'manage_options', 'ass-sms-settings', [$this, 'page_sms_settings']);
    }

    /**
     * Enqueue admin CSS/JS
     */
    public function enqueue_assets($hook) {
        if (strpos($hook, 'ass-') === false) return;

        wp_enqueue_style('ass-admin', ASS_PLUGIN_URL . 'admin/css/admin.css', [], ASS_VERSION);
        wp_enqueue_script('ass-admin', ASS_PLUGIN_URL . 'admin/js/admin.js', ['jquery'], ASS_VERSION, true);
        wp_localize_script('ass-admin', 'ass_ajax', [
            'url'   => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('ass_admin_nonce'),
        ]);
    }

    /**
     * Register SMS settings
     */
    public function register_settings() {
        register_setting('ass_sms_options', 'ass_sms_settings', [
            'sanitize_callback' => [$this, 'sanitize_sms_settings'],
        ]);
    }

    public function sanitize_sms_settings($input) {
        return [
            'provider' => sanitize_text_field($input['provider'] ?? 'farapayamak'),
            'api_key'  => sanitize_text_field($input['api_key'] ?? ''),
            'sender'   => sanitize_text_field($input['sender'] ?? '10002133442330'),
            'username' => sanitize_text_field($input['username'] ?? ''),
            'password' => sanitize_text_field($input['password'] ?? ''),
            'enabled'  => !empty($input['enabled']),
        ];
    }

    // =============== PAGES ===============

    /**
     * Dashboard page
     */
    public function page_dashboard() {
        $serial_counts = ASS_Serial::count_by_status();

        global $wpdb;
        $t_inst = ASS_Database::table('installations');
        $t_rep  = ASS_Database::table('repairs');

        $pending_installs = $wpdb->get_var("SELECT COUNT(*) FROM $t_inst WHERE status = 'pending'");
        $pending_repairs  = $wpdb->get_var("SELECT COUNT(*) FROM $t_rep WHERE status = 'pending'");
        $total_installs   = $wpdb->get_var("SELECT COUNT(*) FROM $t_inst");
        $total_repairs    = $wpdb->get_var("SELECT COUNT(*) FROM $t_rep");

        include ASS_PLUGIN_DIR . 'templates/admin/dashboard.php';
    }

    /**
     * Serials management page
     */
    public function page_serials() {
        $action = isset($_GET['action']) ? sanitize_text_field($_GET['action']) : 'list';

        // Handle form submissions
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ass_serial_nonce'])) {
            if (!wp_verify_nonce($_POST['ass_serial_nonce'], 'ass_serial_action')) {
                wp_die('خطای امنیتی');
            }

            if ($action === 'add' || $action === 'new') {
                $id = ASS_Serial::add($_POST);
                if ($id) {
                    echo '<div class="notice notice-success"><p>سریال با موفقیت اضافه شد.</p></div>';
                } else {
                    echo '<div class="notice notice-error"><p>خطا در ثبت سریال. ممکن است تکراری باشد.</p></div>';
                }
            } elseif ($action === 'edit' && isset($_GET['id'])) {
                ASS_Serial::update(absint($_GET['id']), $_POST);
                echo '<div class="notice notice-success"><p>سریال با موفقیت ویرایش شد.</p></div>';
            }
        }

        // Handle delete
        if ($action === 'delete' && isset($_GET['id']) && isset($_GET['_wpnonce'])) {
            if (wp_verify_nonce($_GET['_wpnonce'], 'ass_delete_serial_' . $_GET['id'])) {
                ASS_Serial::delete(absint($_GET['id']));
                echo '<div class="notice notice-success"><p>سریال حذف شد.</p></div>';
                $action = 'list';
            }
        }

        if ($action === 'new' || $action === 'add') {
            $serial = null;
            include ASS_PLUGIN_DIR . 'templates/admin/serial-form.php';
        } elseif ($action === 'edit' && isset($_GET['id'])) {
            $serial = ASS_Serial::get(absint($_GET['id']));
            include ASS_PLUGIN_DIR . 'templates/admin/serial-form.php';
        } else {
            $args = [
                'page'    => isset($_GET['paged']) ? absint($_GET['paged']) : 1,
                'search'  => isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '',
                'status'  => isset($_GET['status']) ? sanitize_text_field($_GET['status']) : '',
            ];
            $data = ASS_Serial::get_all($args);
            include ASS_PLUGIN_DIR . 'templates/admin/serials-list.php';
        }
    }

    /**
     * Installations page
     */
    public function page_installations() {
        $action = isset($_GET['action']) ? sanitize_text_field($_GET['action']) : 'list';

        // Handle complete installation form
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ass_install_nonce'])) {
            if (wp_verify_nonce($_POST['ass_install_nonce'], 'ass_install_action') && isset($_GET['id'])) {
                ASS_Installation::complete(absint($_GET['id']), $_POST);
                echo '<div class="notice notice-success"><p>اطلاعات نصب ثبت شد.</p></div>';
            }
        }

        // Handle status change
        if ($action === 'change_status' && isset($_GET['id'], $_GET['status'], $_GET['_wpnonce'])) {
            if (wp_verify_nonce($_GET['_wpnonce'], 'ass_change_status_' . $_GET['id'])) {
                ASS_Installation::update_status(absint($_GET['id']), sanitize_text_field($_GET['status']));
                echo '<div class="notice notice-success"><p>وضعیت تغییر کرد.</p></div>';
                $action = 'list';
            }
        }

        if ($action === 'view' && isset($_GET['id'])) {
            $item = ASS_Installation::get(absint($_GET['id']));
            $serial = $item ? ASS_Serial::get($item->serial_id) : null;
            $history = $item ? ASS_ServiceHistory::get_by_serial($item->serial_id) : [];
            include ASS_PLUGIN_DIR . 'templates/admin/installation-view.php';
        } else {
            $args = [
                'page'   => isset($_GET['paged']) ? absint($_GET['paged']) : 1,
                'search' => isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '',
                'status' => isset($_GET['filter_status']) ? sanitize_text_field($_GET['filter_status']) : '',
            ];
            $data = ASS_Installation::get_all($args);
            include ASS_PLUGIN_DIR . 'templates/admin/installations-list.php';
        }
    }

    /**
     * Repairs page
     */
    public function page_repairs() {
        $action = isset($_GET['action']) ? sanitize_text_field($_GET['action']) : 'list';

        // Handle status change
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ass_repair_nonce'])) {
            if (wp_verify_nonce($_POST['ass_repair_nonce'], 'ass_repair_action') && isset($_GET['id'])) {
                ASS_Repair::update_status(absint($_GET['id']), $_POST['status'], $_POST);
                echo '<div class="notice notice-success"><p>وضعیت تعمیر بروز شد.</p></div>';
            }
        }

        if ($action === 'view' && isset($_GET['id'])) {
            $item = ASS_Repair::get(absint($_GET['id']));
            include ASS_PLUGIN_DIR . 'templates/admin/repair-view.php';
        } else {
            $args = [
                'page'   => isset($_GET['paged']) ? absint($_GET['paged']) : 1,
                'search' => isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '',
                'status' => isset($_GET['filter_status']) ? sanitize_text_field($_GET['filter_status']) : '',
            ];
            $data = ASS_Repair::get_all($args);
            include ASS_PLUGIN_DIR . 'templates/admin/repairs-list.php';
        }
    }

    /**
     * Service history page
     */
    public function page_history() {
        $serial_number = isset($_GET['serial']) ? sanitize_text_field($_GET['serial']) : '';
        $history = [];

        if (!empty($serial_number)) {
            $history = ASS_ServiceHistory::get_by_serial_number($serial_number);
        }

        // Handle add service record
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ass_history_nonce'])) {
            if (wp_verify_nonce($_POST['ass_history_nonce'], 'ass_history_action')) {
                $serial = ASS_Serial::find_by_number($_POST['serial_number']);
                if ($serial) {
                    $_POST['serial_id'] = $serial->id;
                    ASS_ServiceHistory::add($_POST);
                    echo '<div class="notice notice-success"><p>سابقه خدمات ثبت شد.</p></div>';
                    $history = ASS_ServiceHistory::get_by_serial($serial->id);
                    $serial_number = $_POST['serial_number'];
                }
            }
        }

        include ASS_PLUGIN_DIR . 'templates/admin/service-history.php';
    }

    /**
     * SMS settings page
     */
    public function page_sms_settings() {
        $settings = get_option('ass_sms_settings', [
            'provider' => 'farapayamak',
            'api_key'  => '',
            'sender'   => '10002133442330',
            'username' => '',
            'password' => '',
            'enabled'  => true,
        ]);
        include ASS_PLUGIN_DIR . 'templates/admin/sms-settings.php';
    }
}
