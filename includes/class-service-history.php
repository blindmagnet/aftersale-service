<?php
if (!defined('ABSPATH')) exit;

class ASS_ServiceHistory {

    /**
     * Add service record
     */
    public static function add($data) {
        global $wpdb;
        $table = ASS_Database::table('service_history');

        $result = $wpdb->insert($table, [
            'serial_id'       => absint($data['serial_id']),
            'service_type'    => sanitize_text_field($data['service_type']),
            'description'     => sanitize_textarea_field($data['description']),
            'technician_name' => sanitize_text_field($data['technician_name'] ?? ''),
            'service_date'    => sanitize_text_field($data['service_date']),
            'parts_replaced'  => sanitize_textarea_field($data['parts_replaced'] ?? ''),
            'cost'            => absint($data['cost'] ?? 0),
        ], ['%d', '%s', '%s', '%s', '%s', '%s', '%d']);

        return $result !== false ? $wpdb->insert_id : false;
    }

    /**
     * Get history by serial ID
     */
    public static function get_by_serial($serial_id) {
        global $wpdb;
        $table = ASS_Database::table('service_history');

        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table WHERE serial_id = %d ORDER BY service_date DESC", $serial_id
        ));
    }

    /**
     * Get history by serial number
     */
    public static function get_by_serial_number($serial_number) {
        $serial = ASS_Serial::find_by_number($serial_number);
        if (!$serial) return [];
        return self::get_by_serial($serial->id);
    }

    /**
     * Delete record
     */
    public static function delete($id) {
        global $wpdb;
        return $wpdb->delete(ASS_Database::table('service_history'), ['id' => $id], ['%d']);
    }

    /**
     * Get service type labels
     */
    public static function type_labels() {
        return [
            'install'          => 'نصب',
            'repair'           => 'تعمیر',
            'replace_part'     => 'تعویض قطعه',
            'periodic_service' => 'سرویس دوره‌ای',
            'other'            => 'سایر',
        ];
    }

    /**
     * Get label for a type
     */
    public static function type_label($type) {
        $labels = self::type_labels();
        return $labels[$type] ?? $type;
    }
}
