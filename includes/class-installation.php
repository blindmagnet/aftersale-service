<?php
if (!defined('ABSPATH')) exit;

class ASS_Installation {

    /**
     * Create installation request
     */
    public static function create($data) {
        global $wpdb;
        $table = ASS_Database::table('installations');

        $result = $wpdb->insert($table, [
            'serial_id'        => absint($data['serial_id']),
            'customer_name'    => sanitize_text_field($data['customer_name']),
            'customer_phone'   => sanitize_text_field($data['customer_phone']),
            'customer_address' => sanitize_textarea_field($data['customer_address'] ?? ''),
            'user_id'          => get_current_user_id(),
            'status'           => 'pending',
        ], ['%d', '%s', '%s', '%s', '%d', '%s']);

        if ($result === false) return false;

        $install_id = $wpdb->insert_id;

        // Mark serial as installed
        ASS_Serial::update($data['serial_id'], ['status' => 'installed']);

        // Send SMS
        ASS_SMS::send_installation_request($install_id);

        return $install_id;
    }

    /**
     * Complete installation (admin)
     */
    public static function complete($id, $data) {
        global $wpdb;
        $table = ASS_Database::table('installations');

        $install_date   = sanitize_text_field($data['install_date']);
        $warranty_months = absint($data['warranty_months'] ?? 18);
        $warranty_start  = $install_date;
        $warranty_end    = date('Y-m-d', strtotime($install_date . " + $warranty_months months"));

        $result = $wpdb->update($table, [
            'install_date'    => $install_date,
            'technician_name' => sanitize_text_field($data['technician_name'] ?? ''),
            'warranty_start'  => $warranty_start,
            'warranty_end'    => $warranty_end,
            'warranty_months' => $warranty_months,
            'status'          => 'installed',
            'notes'           => sanitize_textarea_field($data['notes'] ?? ''),
        ], ['id' => $id], ['%s','%s','%s','%s','%d','%s','%s'], ['%d']);

        if ($result !== false) {
            // Add to service history
            $install = self::get($id);
            ASS_ServiceHistory::add([
                'serial_id'       => $install->serial_id,
                'service_type'    => 'install',
                'description'     => 'نصب دستگاه انجام شد',
                'technician_name' => $data['technician_name'] ?? '',
                'service_date'    => $install_date,
            ]);

            // Send SMS
            ASS_SMS::send_installation_complete($id);
        }

        return $result;
    }

    /**
     * Update status
     */
    public static function update_status($id, $status) {
        global $wpdb;
        $table = ASS_Database::table('installations');
        $allowed = ['pending', 'approved', 'installed', 'rejected'];
        if (!in_array($status, $allowed)) return false;

        $result = $wpdb->update($table, ['status' => $status], ['id' => $id], ['%s'], ['%d']);

        if ($result !== false) {
            ASS_SMS::send_status_update($id, 'installation', $status);
        }

        return $result;
    }

    /**
     * Get by ID
     */
    public static function get($id) {
        global $wpdb;
        $t_inst = ASS_Database::table('installations');
        $t_ser  = ASS_Database::table('serials');

        return $wpdb->get_row($wpdb->prepare(
            "SELECT i.*, s.serial_number, s.product_model, s.product_name 
             FROM $t_inst i 
             LEFT JOIN $t_ser s ON i.serial_id = s.id 
             WHERE i.id = %d", $id
        ));
    }

    /**
     * Get all with pagination
     */
    public static function get_all($args = []) {
        global $wpdb;
        $t_inst = ASS_Database::table('installations');
        $t_ser  = ASS_Database::table('serials');

        $defaults = [
            'per_page' => 20,
            'page'     => 1,
            'status'   => '',
            'search'   => '',
        ];
        $args = wp_parse_args($args, $defaults);
        $where = '1=1';
        $params = [];

        if (!empty($args['status'])) {
            $where .= ' AND i.status = %s';
            $params[] = $args['status'];
        }
        if (!empty($args['search'])) {
            $where .= ' AND (s.serial_number LIKE %s OR i.customer_name LIKE %s OR i.customer_phone LIKE %s)';
            $s = '%' . $wpdb->esc_like($args['search']) . '%';
            $params[] = $s; $params[] = $s; $params[] = $s;
        }

        $offset = ($args['page'] - 1) * $args['per_page'];

        $count_q = "SELECT COUNT(*) FROM $t_inst i LEFT JOIN $t_ser s ON i.serial_id = s.id WHERE $where";
        $total = !empty($params)
            ? $wpdb->get_var($wpdb->prepare($count_q, $params))
            : $wpdb->get_var($count_q);

        $query = "SELECT i.*, s.serial_number, s.product_model, s.product_name 
                  FROM $t_inst i LEFT JOIN $t_ser s ON i.serial_id = s.id 
                  WHERE $where ORDER BY i.id DESC LIMIT %d OFFSET %d";
        $params[] = $args['per_page'];
        $params[] = $offset;

        $items = $wpdb->get_results($wpdb->prepare($query, $params));

        return [
            'items' => $items,
            'total' => (int) $total,
            'pages' => ceil($total / $args['per_page']),
            'page'  => $args['page'],
        ];
    }

    /**
     * Get installations by phone number (for guest access)
     */
    public static function get_by_phone($phone) {
        global $wpdb;
        $t_inst = ASS_Database::table('installations');
        $t_ser  = ASS_Database::table('serials');

        return $wpdb->get_results($wpdb->prepare(
            "SELECT i.*, s.serial_number, s.product_model, s.product_name 
             FROM $t_inst i LEFT JOIN $t_ser s ON i.serial_id = s.id 
             WHERE i.customer_phone = %s ORDER BY i.id DESC", $phone
        ));
    }
}
