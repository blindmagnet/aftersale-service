<?php if (!defined('ABSPATH')) exit; ?>
<div class="wrap ass-wrap">
    <h1>سابقه خدمات</h1>

    <!-- Search by serial -->
    <div class="ass-detail-box">
        <h3>جستجو بر اساس سریال</h3>
        <form method="get" class="ass-search-form">
            <input type="hidden" name="page" value="ass-history">
            <input type="text" name="serial" value="<?php echo esc_attr($serial_number); ?>" placeholder="شماره سریال را وارد کنید..." class="regular-text">
            <button type="submit" class="button button-primary">جستجو</button>
        </form>
    </div>

    <!-- Results -->
    <?php if (!empty($serial_number)): ?>
        <?php if (empty($history)): ?>
            <div class="notice notice-warning"><p>سابقه‌ای برای این سریال یافت نشد.</p></div>
        <?php else: ?>
            <table class="widefat striped ass-table">
                <thead>
                    <tr>
                        <th>نوع خدمات</th>
                        <th>شرح</th>
                        <th>تکنسین</th>
                        <th>قطعات تعویضی</th>
                        <th>هزینه (تومان)</th>
                        <th>تاریخ</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($history as $h): ?>
                    <tr>
                        <td><?php echo ASS_ServiceHistory::type_label($h->service_type); ?></td>
                        <td><?php echo esc_html($h->description); ?></td>
                        <td><?php echo esc_html($h->technician_name); ?></td>
                        <td><?php echo esc_html($h->parts_replaced); ?></td>
                        <td><?php echo $h->cost > 0 ? number_format($h->cost) : '-'; ?></td>
                        <td><?php echo ASS_Warranty::to_jalali($h->service_date); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Add service record manually -->
    <div class="ass-detail-box" style="margin-top:30px;">
        <h3>ثبت سابقه خدمات جدید</h3>
        <form method="post">
            <?php wp_nonce_field('ass_history_action', 'ass_history_nonce'); ?>
            <table class="form-table">
                <tr>
                    <th><label>شماره سریال *</label></th>
                    <td><input type="text" name="serial_number" class="regular-text" required value="<?php echo esc_attr($serial_number); ?>"></td>
                </tr>
                <tr>
                    <th><label>نوع خدمات *</label></th>
                    <td>
                        <select name="service_type" required>
                            <?php foreach (ASS_ServiceHistory::type_labels() as $key => $label): ?>
                                <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th><label>شرح *</label></th>
                    <td><textarea name="description" rows="3" class="large-text" required></textarea></td>
                </tr>
                <tr>
                    <th><label>تکنسین</label></th>
                    <td><input type="text" name="technician_name" class="regular-text"></td>
                </tr>
                <tr>
                    <th><label>تاریخ خدمات *</label></th>
                    <td><input type="date" name="service_date" required value="<?php echo date('Y-m-d'); ?>"></td>
                </tr>
                <tr>
                    <th><label>قطعات تعویضی</label></th>
                    <td><input type="text" name="parts_replaced" class="regular-text" placeholder="مثلاً: کمپرسور، فیلتر"></td>
                </tr>
                <tr>
                    <th><label>هزینه (تومان)</label></th>
                    <td><input type="number" name="cost" value="0" min="0"></td>
                </tr>
            </table>
            <button type="submit" class="button button-primary">ثبت سابقه</button>
        </form>
    </div>
</div>
