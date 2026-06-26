<?php
if (!defined('ABSPATH')) exit;

class ASS_Repair {

    /**
     * Create repair request
     */
    public static function create($data) {
        global $wpdb;
        $table = ASS_Database::table('repairs');

        // Find serial
        $serial = ASS_Serial::find_by_number($data['serial_number']);
        if (!$serial) return false;

        // Find related installation
        $t_inst = ASS_Database::table('installations');
        $installation = $wpdb->get_row($wpdb->prepare(
            "SELECT id FROM $t_inst WHERE serial_id = %d AND status = 'installed' ORDER BY id DESC LIMIT 1",
            $serial->id
        ));

        $result = $wpdb->insert($table, [
            'serial_id'           => $serial->id,
            'installation_id'     => $installation ? $installation->id : null,
            'customer_name'       => sanitize_text_field($data['customer_name']),
            'customer_phone'      => sanitize_text_field($data['customer_phone']),
            'problem_description' => sanitize_textarea_field($data['problem_description']),
            'user_id'             => get_current_user_id(),
            'status'              => 'pending',
        ], ['%d', '%d', '%s', '%s', '%s', '%d', '%s']);

        if ($result === false) return false;

        $repair_id = $wpdb->insert_id;
        ASS_SMS::send_repair_request($repair_id);

        return $repair_id;
    }

    /**
     * Update repair status
     */
    public static function update_status($id, $status, $extra = []) {
        global $wpdb;
        $table = ASS_Database::table('repairs');

        $allowed = ['pending', 'in_progress', 'completed', 'rejected'];
        if (!in_array($status, $allowed)) return false;

        $update = ['status' => $status];
        $formats = ['%s'];

        if (!empty($extra['technician_name'])) {
            $update['technician_name'] = sanitize_text_field($extra['technician_name']);
            $formats[] = '%s';
        }
        if (!empty($extra['admin_notes'])) {
            $update['admin_notes'] = sanitize_textarea_field($extra['admin_notes']);
            $formats[] = '%s';
        }
        if ($status === 'completed') {
            $update['completed_date'] = current_time('mysql');
            $formats[] = '%s';
        }

        $result = $wpdb->update($table, $update, ['id' => $id], $formats, ['%d']);

        if ($result !== false) {
            ASS_SMS::send_status_update($id, 'repair', $status);

            // Add to service history if completed
            if ($status === 'completed') {
                $repair = self::get($id);
                ASS_ServiceHistory::add([
                    'serial_id'       => $repair->serial_id,
                    'service_type'    => 'repair',
                    'description'     => 'تعمیر: ' . $repair->problem_description,
                    'technician_name' => $update['technician_name'] ?? $repair->technician_name,
                    'service_date'    => current_time('Y-m-d'),
                ]);
            }
        }

        return $result;
    }

    /**
     * Get by ID
     */
    public static function get($id) {
        global $wpdb;
        $t_rep = ASS_Database::table('repairs');
        $t_ser = ASS_Database::table('serials');

        return $wpdb->get_row($wpdb->prepare(
            "SELECT r.*, s.serial_number, s.product_model, s.product_name 
             FROM $t_rep r LEFT JOIN $t_ser s ON r.serial_id = s.id 
             WHERE r.id = %d", $id
        ));
    }

    /**
     * Get all with pagination
     */
    public static function get_all($args = []) {
        global $wpdb;
        $t_rep = ASS_Database::table('repairs');
        $t_ser = ASS_Database::table('serials');

        $defaults = ['per_page' => 20, 'page' => 1, 'status' => '', 'search' => ''];
        $args = wp_parse_args($args, $defaults);

        $where = '1=1';
        $params = [];

        if (!empty($args['status'])) {
            $where .= ' AND r.status = %s';
            $params[] = $args['status'];
        }
        if (!empty($args['search'])) {
            $where .= ' AND (s.serial_number LIKE %s OR r.customer_name LIKE %s OR r.customer_phone LIKE %s)';
            $s = '%' . $wpdb->esc_like($args['search']) . '%';
            $params[] = $s; $params[] = $s; $params[] = $s;
        }

        $offset = ($args['page'] - 1) * $args['per_page'];

        $count_q = "SELECT COUNT(*) FROM $t_rep r LEFT JOIN $t_ser s ON r.serial_id = s.id WHERE $where";
        $total = !empty($params) ? $wpdb->get_var($wpdb->prepare($count_q, $params)) : $wpdb->get_var($count_q);

        $query = "SELECT r.*, s.serial_number, s.product_model, s.product_name 
                  FROM $t_rep r LEFT JOIN $t_ser s ON r.serial_id = s.id 
                  WHERE $where ORDER BY r.id DESC LIMIT %d OFFSET %d";
        $params[] = $args['per_page'];
        $params[] = $offset;

        return [
            'items' => $wpdb->get_results($wpdb->prepare($query, $params)),
            'total' => (int) $total,
            'pages' => ceil($total / $args['per_page']),
            'page'  => $args['page'],
        ];
    }
}
