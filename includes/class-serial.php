<?php
if (!defined('ABSPATH')) exit;

class ASS_Serial {

    /**
     * Add a new serial
     */
    public static function add($data) {
        global $wpdb;
        $table = ASS_Database::table('serials');

        $result = $wpdb->insert($table, [
            'serial_number'  => sanitize_text_field($data['serial_number']),
            'product_model'  => sanitize_text_field($data['product_model']),
            'product_name'   => sanitize_text_field($data['product_name'] ?? ''),
            'status'         => 'available',
        ], ['%s', '%s', '%s', '%s']);

        if ($result === false) return false;
        return $wpdb->insert_id;
    }

    /**
     * Update a serial
     */
    public static function update($id, $data) {
        global $wpdb;
        $table = ASS_Database::table('serials');

        $update = [];
        $formats = [];

        if (isset($data['serial_number'])) {
            $update['serial_number'] = sanitize_text_field($data['serial_number']);
            $formats[] = '%s';
        }
        if (isset($data['product_model'])) {
            $update['product_model'] = sanitize_text_field($data['product_model']);
            $formats[] = '%s';
        }
        if (isset($data['product_name'])) {
            $update['product_name'] = sanitize_text_field($data['product_name']);
            $formats[] = '%s';
        }
        if (isset($data['status'])) {
            $update['status'] = sanitize_text_field($data['status']);
            $formats[] = '%s';
        }

        return $wpdb->update($table, $update, ['id' => $id], $formats, ['%d']);
    }

    /**
     * Delete a serial
     */
    public static function delete($id) {
        global $wpdb;
        return $wpdb->delete(ASS_Database::table('serials'), ['id' => $id], ['%d']);
    }

    /**
     * Get serial by ID
     */
    public static function get($id) {
        global $wpdb;
        $table = ASS_Database::table('serials');
        return $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id = %d", $id));
    }

    /**
     * Find serial by serial number
     */
    public static function find_by_number($serial_number) {
        global $wpdb;
        $table = ASS_Database::table('serials');
        return $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table WHERE serial_number = %s", $serial_number
        ));
    }

    /**
     * Validate serial: check if exists and is available
     */
    public static function validate($serial_number) {
        $serial = self::find_by_number($serial_number);

        if (!$serial) {
            return ['valid' => false, 'message' => 'سریال در سیستم یافت نشد. ممکن است محصول اصل نباشد.'];
        }

        if ($serial->status === 'blocked') {
            return ['valid' => false, 'message' => 'این سریال مسدود شده است. با پشتیبانی تماس بگیرید.'];
        }

        if ($serial->status === 'installed') {
            return ['valid' => false, 'message' => 'این سریال قبلاً برای نصب ثبت شده است.', 'serial' => $serial];
        }

        return ['valid' => true, 'message' => 'سریال معتبر است.', 'serial' => $serial];
    }

    /**
     * Get all serials with pagination
     */
    public static function get_all($args = []) {
        global $wpdb;
        $table = ASS_Database::table('serials');

        $defaults = [
            'per_page' => 20,
            'page'     => 1,
            'status'   => '',
            'search'   => '',
            'orderby'  => 'id',
            'order'    => 'DESC',
        ];
        $args = wp_parse_args($args, $defaults);
        $where = '1=1';
        $params = [];

        if (!empty($args['status'])) {
            $where .= ' AND status = %s';
            $params[] = $args['status'];
        }

        if (!empty($args['search'])) {
            $where .= ' AND (serial_number LIKE %s OR product_model LIKE %s OR product_name LIKE %s)';
            $search = '%' . $wpdb->esc_like($args['search']) . '%';
            $params[] = $search;
            $params[] = $search;
            $params[] = $search;
        }

        $allowed_orderby = ['id', 'serial_number', 'product_model', 'status', 'created_at'];
        $orderby = in_array($args['orderby'], $allowed_orderby) ? $args['orderby'] : 'id';
        $order = strtoupper($args['order']) === 'ASC' ? 'ASC' : 'DESC';

        $offset = ($args['page'] - 1) * $args['per_page'];

        // Count total
        $count_query = "SELECT COUNT(*) FROM $table WHERE $where";
        if (!empty($params)) {
            $total = $wpdb->get_var($wpdb->prepare($count_query, $params));
        } else {
            $total = $wpdb->get_var($count_query);
        }

        // Get items
        $query = "SELECT * FROM $table WHERE $where ORDER BY $orderby $order LIMIT %d OFFSET %d";
        $params[] = $args['per_page'];
        $params[] = $offset;

        $items = $wpdb->get_results($wpdb->prepare($query, $params));

        return [
            'items'      => $items,
            'total'      => (int) $total,
            'pages'      => ceil($total / $args['per_page']),
            'page'       => $args['page'],
            'per_page'   => $args['per_page'],
        ];
    }

    /**
     * Count serials by status
     */
    public static function count_by_status() {
        global $wpdb;
        $table = ASS_Database::table('serials');
        $results = $wpdb->get_results("SELECT status, COUNT(*) as count FROM $table GROUP BY status");
        
        $counts = ['available' => 0, 'installed' => 0, 'blocked' => 0, 'total' => 0];
        foreach ($results as $row) {
            $counts[$row->status] = (int) $row->count;
            $counts['total'] += (int) $row->count;
        }
        return $counts;
    }
}
