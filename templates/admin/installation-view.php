<?php if (!defined('ABSPATH')) exit; if (!$item) { echo '<p>درخواست یافت نشد.</p>'; return; } ?>
<div class="wrap ass-wrap">
    <h1>جزئیات درخواست نصب - INS-<?php echo $item->id; ?></h1>

    <div class="ass-detail-grid">
        <div class="ass-detail-box">
            <h3>اطلاعات مشتری</h3>
            <p><strong>نام:</strong> <?php echo esc_html($item->customer_name); ?></p>
            <p><strong>تلفن:</strong> <span dir="ltr"><?php echo esc_html($item->customer_phone); ?></span></p>
            <p><strong>آدرس:</strong> <?php echo esc_html($item->customer_address); ?></p>
        </div>
        <div class="ass-detail-box">
            <h3>اطلاعات محصول</h3>
            <p><strong>سریال:</strong> <?php echo esc_html($item->serial_number); ?></p>
            <p><strong>مدل:</strong> <?php echo esc_html($item->product_model); ?></p>
            <p><strong>وضعیت:</strong> 
                <?php
                $labels = ['pending'=>'در انتظار','approved'=>'تأیید شده','installed'=>'نصب شده','rejected'=>'رد شده'];
                echo $labels[$item->status] ?? $item->status;
                ?>
            </p>
        </div>
    </div>

    <?php if ($item->status === 'installed' && $item->warranty_start): ?>
    <div class="ass-detail-box">
        <h3>اطلاعات گارانتی</h3>
        <p><strong>تاریخ نصب:</strong> <?php echo ASS_Warranty::to_jalali($item->install_date); ?></p>
        <p><strong>شروع گارانتی:</strong> <?php echo ASS_Warranty::to_jalali($item->warranty_start); ?></p>
        <p><strong>پایان گارانتی:</strong> <?php echo ASS_Warranty::to_jalali($item->warranty_end); ?></p>
        <p><strong>تکنسین:</strong> <?php echo esc_html($item->technician_name); ?></p>
    </div>
    <?php endif; ?>

    <!-- Status change buttons -->
    <?php if ($item->status !== 'installed'): ?>
    <div class="ass-actions">
        <h3>تغییر وضعیت</h3>
        <?php
        $available_statuses = ['pending'=>'در انتظار','approved'=>'تأیید شده','rejected'=>'رد شده'];
        foreach ($available_statuses as $key => $label):
            if ($key === $item->status) continue;
            $url = wp_nonce_url(
                admin_url("admin.php?page=ass-installations&action=change_status&id={$item->id}&status=$key"),
                'ass_change_status_' . $item->id
            );
        ?>
            <a href="<?php echo $url; ?>" class="button"><?php echo $label; ?></a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Complete installation form -->
    <?php if ($item->status === 'approved' || $item->status === 'pending'): ?>
    <div class="ass-detail-box">
        <h3>ثبت اطلاعات نصب</h3>
        <form method="post">
            <?php wp_nonce_field('ass_install_action', 'ass_install_nonce'); ?>
            <table class="form-table">
                <tr>
                    <th><label>تاریخ نصب</label></th>
                    <td><input type="date" name="install_date" required value="<?php echo date('Y-m-d'); ?>"></td>
                </tr>
                <tr>
                    <th><label>نام تکنسین</label></th>
                    <td><input type="text" name="technician_name" class="regular-text"></td>
                </tr>
                <tr>
                    <th><label>مدت گارانتی (ماه)</label></th>
                    <td><input type="number" name="warranty_months" value="18" min="1" max="120"></td>
                </tr>
                <tr>
                    <th><label>یادداشت</label></th>
                    <td><textarea name="notes" rows="3" class="large-text"></textarea></td>
                </tr>
            </table>
            <button type="submit" class="button button-primary">ثبت نصب و شروع گارانتی</button>
        </form>
    </div>
    <?php endif; ?>

    <!-- Service history -->
    <?php if (!empty($history)): ?>
    <div class="ass-detail-box">
        <h3>سابقه خدمات این دستگاه</h3>
        <table class="widefat striped">
            <thead><tr><th>نوع</th><th>شرح</th><th>تکنسین</th><th>تاریخ</th></tr></thead>
            <tbody>
            <?php foreach ($history as $h): ?>
                <tr>
                    <td><?php echo ASS_ServiceHistory::type_label($h->service_type); ?></td>
                    <td><?php echo esc_html($h->description); ?></td>
                    <td><?php echo esc_html($h->technician_name); ?></td>
                    <td><?php echo ASS_Warranty::to_jalali($h->service_date); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <p><a href="<?php echo admin_url('admin.php?page=ass-installations'); ?>" class="button">بازگشت به لیست</a></p>
</div>
