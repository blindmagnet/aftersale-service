<?php if (!defined('ABSPATH')) exit; ?>
<div class="wrap ass-wrap">
    <h1>مدیریت سریال‌ها 
        <a href="<?php echo admin_url('admin.php?page=ass-serials&action=new'); ?>" class="page-title-action">افزودن سریال</a>
    </h1>

    <form method="get" class="ass-search-form">
        <input type="hidden" name="page" value="ass-serials">
        <input type="search" name="s" value="<?php echo esc_attr($args['search']); ?>" placeholder="جستجو در سریال، مدل یا نام...">
        <select name="status">
            <option value="">همه وضعیت‌ها</option>
            <option value="available" <?php selected($args['status'], 'available'); ?>>موجود</option>
            <option value="installed" <?php selected($args['status'], 'installed'); ?>>نصب شده</option>
            <option value="blocked" <?php selected($args['status'], 'blocked'); ?>>مسدود</option>
        </select>
        <button type="submit" class="button">جستجو</button>
    </form>

    <table class="widefat striped ass-table">
        <thead>
            <tr>
                <th>شناسه</th>
                <th>شماره سریال</th>
                <th>مدل محصول</th>
                <th>نام محصول</th>
                <th>وضعیت</th>
                <th>تاریخ ثبت</th>
                <th>عملیات</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($data['items'])): ?>
            <tr><td colspan="7" class="ass-empty">سریالی یافت نشد.</td></tr>
        <?php else: ?>
            <?php foreach ($data['items'] as $item): ?>
            <tr>
                <td><?php echo $item->id; ?></td>
                <td><strong><?php echo esc_html($item->serial_number); ?></strong></td>
                <td><?php echo esc_html($item->product_model); ?></td>
                <td><?php echo esc_html($item->product_name); ?></td>
                <td>
                    <?php
                    $statuses = ['available' => 'موجود', 'installed' => 'نصب شده', 'blocked' => 'مسدود'];
                    $colors = ['available' => 'green', 'installed' => 'blue', 'blocked' => 'red'];
                    $s = $item->status;
                    ?>
                    <span class="ass-badge ass-badge-<?php echo $colors[$s] ?? 'gray'; ?>">
                        <?php echo $statuses[$s] ?? $s; ?>
                    </span>
                </td>
                <td><?php echo ASS_Warranty::to_jalali(substr($item->created_at, 0, 10)); ?></td>
                <td>
                    <a href="<?php echo admin_url("admin.php?page=ass-serials&action=edit&id={$item->id}"); ?>">ویرایش</a> |
                    <a href="<?php echo wp_nonce_url(admin_url("admin.php?page=ass-serials&action=delete&id={$item->id}"), 'ass_delete_serial_' . $item->id); ?>" 
                       onclick="return confirm('آیا مطمئنید؟')" class="ass-delete">حذف</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

    <?php if ($data['pages'] > 1): ?>
    <div class="ass-pagination">
        <?php for ($i = 1; $i <= $data['pages']; $i++): ?>
            <a href="<?php echo admin_url("admin.php?page=ass-serials&paged=$i&s=" . urlencode($args['search']) . "&status=" . urlencode($args['status'])); ?>" 
               class="button <?php echo $data['page'] == $i ? 'button-primary' : ''; ?>"><?php echo $i; ?></a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>
