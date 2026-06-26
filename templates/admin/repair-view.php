<?php if (!defined('ABSPATH')) exit; if (!$item) { echo '<p>درخواست یافت نشد.</p>'; return; } ?>
<div class="wrap ass-wrap">
    <h1>جزئیات درخواست تعمیر - REP-<?php echo $item->id; ?></h1>

    <div class="ass-detail-grid">
        <div class="ass-detail-box">
            <h3>اطلاعات مشتری</h3>
            <p><strong>نام:</strong> <?php echo esc_html($item->customer_name); ?></p>
            <p><strong>تلفن:</strong> <span dir="ltr"><?php echo esc_html($item->customer_phone); ?></span></p>
        </div>
        <div class="ass-detail-box">
            <h3>اطلاعات محصول</h3>
            <p><strong>سریال:</strong> <?php echo esc_html($item->serial_number); ?></p>
            <p><strong>مدل:</strong> <?php echo esc_html($item->product_model); ?></p>
            <p><strong>نام:</strong> <?php echo esc_html($item->product_name); ?></p>
        </div>
    </div>

    <div class="ass-detail-box">
        <h3>شرح مشکل</h3>
        <p><?php echo nl2br(esc_html($item->problem_description)); ?></p>
    </div>

    <?php if ($item->admin_notes): ?>
    <div class="ass-detail-box">
        <h3>یادداشت ادمین</h3>
        <p><?php echo nl2br(esc_html($item->admin_notes)); ?></p>
    </div>
    <?php endif; ?>

    <!-- Warranty check -->
    <?php
    $warranty = ASS_Warranty::check($item->serial_number);
    if ($warranty['found'] && isset($warranty['warranty_active'])):
    ?>
    <div class="ass-detail-box ass-warranty-box <?php echo $warranty['warranty_active'] ? 'ass-warranty-active' : 'ass-warranty-expired'; ?>">
        <h3>وضعیت گارانتی</h3>
        <p><strong><?php echo $warranty['warranty_active'] ? '✅ گارانتی فعال' : '❌ گارانتی منقضی شده'; ?></strong></p>
        <?php if ($warranty['warranty_active']): ?>
            <p>پایان گارانتی: <?php echo $warranty['warranty_end']; ?> (<?php echo $warranty['days_remaining']; ?> روز مانده)</p>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Update status form -->
    <?php if ($item->status !== 'completed'): ?>
    <div class="ass-detail-box">
        <h3>بروزرسانی وضعیت</h3>
        <form method="post">
            <?php wp_nonce_field('ass_repair_action', 'ass_repair_nonce'); ?>
            <table class="form-table">
                <tr>
                    <th><label>وضعیت جدید</label></th>
                    <td>
                        <select name="status">
                            <option value="pending" <?php selected($item->status, 'pending'); ?>>در انتظار</option>
                            <option value="in_progress" <?php selected($item->status, 'in_progress'); ?>>در حال انجام</option>
                            <option value="completed">انجام شده</option>
                            <option value="rejected" <?php selected($item->status, 'rejected'); ?>>رد شده</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th><label>نام تکنسین</label></th>
                    <td><input type="text" name="technician_name" class="regular-text" value="<?php echo esc_attr($item->technician_name); ?>"></td>
                </tr>
                <tr>
                    <th><label>یادداشت</label></th>
                    <td><textarea name="admin_notes" rows="3" class="large-text"><?php echo esc_textarea($item->admin_notes); ?></textarea></td>
                </tr>
            </table>
            <button type="submit" class="button button-primary">بروزرسانی</button>
        </form>
    </div>
    <?php endif; ?>

    <p><a href="<?php echo admin_url('admin.php?page=ass-repairs'); ?>" class="button">بازگشت به لیست</a></p>
</div>
