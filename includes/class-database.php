<?php
if (!defined('ABSPATH')) exit;

class ASS_Database {

    public static function create_tables() {
        global $wpdb;
        $charset = $wpdb->get_charset_collate();
        $prefix  = $wpdb->prefix . 'ass_';

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        // 1. Serials table
        $sql = "CREATE TABLE {$prefix}serials (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            serial_number VARCHAR(100) NOT NULL,
            product_model VARCHAR(200) NOT NULL,
            product_name VARCHAR(200) DEFAULT '',
            status ENUM('available','installed','blocked') DEFAULT 'available',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY serial_number (serial_number),
            KEY product_model (product_model),
            KEY status (status)
        ) $charset;";
        dbDelta($sql);

        // 2. Installation requests table
        $sql = "CREATE TABLE {$prefix}installations (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            serial_id BIGINT UNSIGNED NOT NULL,
            customer_name VARCHAR(200) NOT NULL,
            customer_phone VARCHAR(20) NOT NULL,
            customer_address TEXT DEFAULT '',
            request_date DATETIME DEFAULT CURRENT_TIMESTAMP,
            install_date DATE DEFAULT NULL,
            technician_name VARCHAR(200) DEFAULT '',
            warranty_start DATE DEFAULT NULL,
            warranty_end DATE DEFAULT NULL,
            warranty_months INT DEFAULT 18,
            status ENUM('pending','approved','installed','rejected') DEFAULT 'pending',
            notes TEXT DEFAULT '',
            user_id BIGINT UNSIGNED DEFAULT 0,
            PRIMARY KEY (id),
            KEY serial_id (serial_id),
            KEY status (status),
            KEY customer_phone (customer_phone),
            KEY user_id (user_id)
        ) $charset;";
        dbDelta($sql);

        // 3. Repair requests table
        $sql = "CREATE TABLE {$prefix}repairs (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            serial_id BIGINT UNSIGNED NOT NULL,
            installation_id BIGINT UNSIGNED DEFAULT NULL,
            customer_name VARCHAR(200) NOT NULL,
            customer_phone VARCHAR(20) NOT NULL,
            problem_description TEXT NOT NULL,
            request_date DATETIME DEFAULT CURRENT_TIMESTAMP,
            status ENUM('pending','in_progress','completed','rejected') DEFAULT 'pending',
            technician_name VARCHAR(200) DEFAULT '',
            admin_notes TEXT DEFAULT '',
            completed_date DATETIME DEFAULT NULL,
            user_id BIGINT UNSIGNED DEFAULT 0,
            PRIMARY KEY (id),
            KEY serial_id (serial_id),
            KEY status (status),
            KEY customer_phone (customer_phone)
        ) $charset;";
        dbDelta($sql);

        // 4. Service history table
        $sql = "CREATE TABLE {$prefix}service_history (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            serial_id BIGINT UNSIGNED NOT NULL,
            service_type ENUM('install','repair','replace_part','periodic_service','other') NOT NULL,
            description TEXT NOT NULL,
            technician_name VARCHAR(200) DEFAULT '',
            service_date DATE NOT NULL,
            parts_replaced TEXT DEFAULT '',
            cost DECIMAL(12,0) DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY serial_id (serial_id),
            KEY service_type (service_type),
            KEY service_date (service_date)
        ) $charset;";
        dbDelta($sql);

        // 5. SMS log table
        $sql = "CREATE TABLE {$prefix}sms_log (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            phone VARCHAR(20) NOT NULL,
            message TEXT NOT NULL,
            sms_type VARCHAR(50) DEFAULT '',
            status ENUM('sent','failed','pending') DEFAULT 'pending',
            response TEXT DEFAULT '',
            sent_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY phone (phone),
            KEY sms_type (sms_type)
        ) $charset;";
        dbDelta($sql);

        update_option('ass_db_version', ASS_VERSION);
    }

    /**
     * Get table name with prefix
     */
    public static function table($name) {
        global $wpdb;
        return $wpdb->prefix . 'ass_' . $name;
    }
}
