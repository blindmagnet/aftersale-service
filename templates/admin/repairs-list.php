<?php if (!defined('ABSPATH')) exit; ?>
<div class="wrap ass-wrap">
    <h1>درخواست‌های تعمیر</h1>

    <form method="get" class="ass-search-form">
        <input type="hidden" name="page" value="ass-repairs">
        <input type="search" name="s" value="<?php echo esc_attr($args['search']); ?>" placeholder="جستجو سریال، نام یا تلفن...">
        <select name="filter_status">
            <option value="">همه</option>
            <option value="pending" <?php selected($args['status'], 'pending'); ?>>در انتظار</option>
            <option value="in_progress" <?php selected($args['status'], 'in_progress'); ?>>در حال انجام</option>
            <option value="completed" <?php selected($args['status'], 'completed'); ?>>انجام شده</option>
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
                <th>شرح مشکل</th>
                <th>تاریخ</th>
                <th>وضعیت</th>
                <th>عملیات</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($data['items'])): ?>
            <tr><td colspan="9" class="ass-empty">درخواستی یافت نشد.</td></tr>
        <?php else: ?>
            <?php foreach ($data['items'] as $item): ?>
            <tr>
                <td><strong>REP-<?php echo $item->id; ?></strong></td>
                <td><?php echo esc_html($item->serial_number); ?></td>
                <td><?php echo esc_html($item->product_model); ?></td>
                <td><?php echo esc_html($item->customer_name); ?></td>
                <td dir="ltr"><?php echo esc_html($item->customer_phone); ?></td>
                <td><?php echo mb_substr(esc_html($item->problem_description), 0, 40) . '...'; ?></td>
                <td><?php echo ASS_Warranty::to_jalali(substr($item->request_date, 0, 10)); ?></td>
                <td>
                    <?php
                    $labels = ['pending'=>'در انتظار','in_progress'=>'در حال انجام','completed'=>'انجام شده','rejected'=>'رد شده'];
                    $colors = ['pending'=>'orange','in_progress'=>'blue','completed'=>'green','rejected'=>'red'];
                    ?>
                    <span class="ass-badge ass-badge-<?php echo $colors[$item->status] ?? 'gray'; ?>">
                        <?php echo $labels[$item->status] ?? $item->status; ?>
                    </span>
                </td>
                <td>
                    <a href="<?php echo admin_url("admin.php?page=ass-repairs&action=view&id={$item->id}"); ?>">مشاهده</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

    <?php if ($data['pages'] > 1): ?>
    <div class="ass-pagination">
        <?php for ($i = 1; $i <= $data['pages']; $i++): ?>
            <a href="<?php echo admin_url("admin.php?page=ass-repairs&paged=$i&s=" . urlencode($args['search']) . "&filter_status=" . urlencode($args['status'])); ?>" 
               class="button <?php echo $data['page'] == $i ? 'button-primary' : ''; ?>"><?php echo $i; ?></a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>
