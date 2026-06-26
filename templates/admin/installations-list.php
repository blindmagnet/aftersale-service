<?php if (!defined('ABSPATH')) exit; ?>
<div class="wrap ass-wrap">
    <h1>درخواست‌های نصب</h1>

    <form method="get" class="ass-search-form">
        <input type="hidden" name="page" value="ass-installations">
        <input type="search" name="s" value="<?php echo esc_attr($args['search']); ?>" placeholder="جستجو...">
        <select name="filter_status">
            <option value="">همه</option>
            <option value="pending" <?php selected($args['status'], 'pending'); ?>>در انتظار</option>
            <option value="approved" <?php selected($args['status'], 'approved'); ?>>تأیید شده</option>
            <option value="installed" <?php selected($args['status'], 'installed'); ?>>نصب شده</option>
            <option value="rejected" <?php selected($args['status'], 'rejected'); ?>>رد شده</option>
        </select>
        <button type="submit" class="button">فیلتر</button>
    </form>

    <table class="widefat striped ass-table">
        <thead>
            <tr>
                <th>کد پیگیری</th>
                <th>سریال</th>
                <th>مدل</th>
                <th>مشتری</th>
                <th>تلفن</th>
                <th>تاریخ درخواست</th>
                <th>وضعیت</th>
                <th>عملیات</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($data['items'])): ?>
            <tr><td colspan="8" class="ass-empty">درخواستی یافت نشد.</td></tr>
        <?php else: ?>
            <?php foreach ($data['items'] as $item): ?>
            <tr>
                <td><strong>INS-<?php echo $item->id; ?></strong></td>
                <td><?php echo esc_html($item->serial_number); ?></td>
                <td><?php echo esc_html($item->product_model); ?></td>
                <td><?php echo esc_html($item->customer_name); ?></td>
                <td dir="ltr"><?php echo esc_html($item->customer_phone); ?></td>
                <td><?php echo ASS_Warranty::to_jalali(substr($item->request_date, 0, 10)); ?></td>
                <td>
                    <?php
                    $labels = ['pending'=>'در انتظار','approved'=>'تأیید شده','installed'=>'نصب شده','rejected'=>'رد شده'];
                    $colors = ['pending'=>'orange','approved'=>'blue','installed'=>'green','rejected'=>'red'];
                    ?>
                    <span class="ass-badge ass-badge-<?php echo $colors[$item->status] ?? 'gray'; ?>">
                        <?php echo $labels[$item->status] ?? $item->status; ?>
                    </span>
                </td>
                <td>
                    <a href="<?php echo admin_url("admin.php?page=ass-installations&action=view&id={$item->id}"); ?>">مشاهده</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
