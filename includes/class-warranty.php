<?php
if (!defined('ABSPATH')) exit;

class ASS_Warranty {

    /**
     * Check warranty by serial number
     */
    public static function check($serial_number) {
        global $wpdb;
        $t_inst = ASS_Database::table('installations');
        $t_ser  = ASS_Database::table('serials');

        $serial = ASS_Serial::find_by_number($serial_number);
        if (!$serial) {
            return [
                'found'   => false,
                'message' => 'سریال در سیستم یافت نشد.',
            ];
        }

        $installation = $wpdb->get_row($wpdb->prepare(
            "SELECT i.*, s.serial_number, s.product_model, s.product_name 
             FROM $t_inst i LEFT JOIN $t_ser s ON i.serial_id = s.id 
             WHERE i.serial_id = %d AND i.status = 'installed' 
             ORDER BY i.id DESC LIMIT 1", $serial->id
        ));

        if (!$installation || !$installation->warranty_start) {
            return [
                'found'   => true,
                'status'  => 'not_installed',
                'message' => 'این دستگاه هنوز نصب نشده یا اطلاعات نصب ثبت نشده است.',
                'serial'  => $serial,
            ];
        }

        $today = current_time('Y-m-d');
        $is_active = $today <= $installation->warranty_end;

        $warranty_start_jalali  = self::to_jalali($installation->warranty_start);
        $warranty_end_jalali    = self::to_jalali($installation->warranty_end);
        $install_date_jalali    = self::to_jalali($installation->install_date);

        return [
            'found'             => true,
            'status'            => $is_active ? 'active' : 'expired',
            'message'           => $is_active ? 'گارانتی فعال است.' : 'گارانتی منقضی شده است.',
            'serial'            => $serial,
            'installation'      => $installation,
            'warranty_active'   => $is_active,
            'install_date'      => $install_date_jalali,
            'warranty_start'    => $warranty_start_jalali,
            'warranty_end'      => $warranty_end_jalali,
            'warranty_months'   => $installation->warranty_months,
            'days_remaining'    => $is_active ? self::days_between($today, $installation->warranty_end) : 0,
        ];
    }

    /**
     * Simple Gregorian to Jalali converter
     */
    public static function to_jalali($date) {
        if (empty($date)) return '';
        
        // Use built-in function if jdate exists (via plugin or theme)
        if (function_exists('jdate')) {
            return jdate('Y/m/d', strtotime($date));
        }

        // Basic conversion
        list($gy, $gm, $gd) = explode('-', $date);
        $gy = (int)$gy; $gm = (int)$gm; $gd = (int)$gd;

        $g_d_m = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
        $gy2 = ($gm > 2) ? ($gy + 1) : $gy;
        $days = 355666 + (365 * $gy) + ((int)(($gy2 + 3) / 4)) - ((int)(($gy2 + 99) / 100))
                + ((int)(($gy2 + 399) / 400)) + $gd + $g_d_m[$gm - 1];
        $jy = -1595 + (33 * ((int)($days / 12053)));
        $days %= 12053;
        $jy += 4 * ((int)($days / 1461));
        $days %= 1461;
        if ($days > 365) {
            $jy += (int)(($days - 1) / 365);
            $days = ($days - 1) % 365;
        }
        if ($days < 186) {
            $jm = 1 + (int)($days / 31);
            $jd = 1 + ($days % 31);
        } else {
            $jm = 7 + (int)(($days - 186) / 30);
            $jd = 1 + (($days - 186) % 30);
        }

        return sprintf('%04d/%02d/%02d', $jy, $jm, $jd);
    }

    /**
     * Days between two dates
     */
    private static function days_between($date1, $date2) {
        $d1 = new DateTime($date1);
        $d2 = new DateTime($date2);
        return (int) $d1->diff($d2)->days;
    }
}
