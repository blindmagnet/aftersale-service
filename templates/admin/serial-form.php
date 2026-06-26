<?php if (!defined('ABSPATH')) exit; ?>
<div class="wrap ass-wrap">
    <h1><?php echo $serial ? 'ویرایش سریال' : 'افزودن سریال جدید'; ?></h1>

    <form method="post" class="ass-form">
        <?php wp_nonce_field('ass_serial_action', 'ass_serial_nonce'); ?>
        
        <table class="form-table">
            <tr>
                <th><label for="serial_number">شماره سریال *</label></th>
                <td><input type="text" id="serial_number" name="serial_number" class="regular-text" required
                           value="<?php echo esc_attr($serial->serial_number ?? ''); ?>"></td>
            </tr>
            <tr>
                <th><label for="product_model">مدل محصول *</label></th>
                <td><input type="text" id="product_model" name="product_model" class="regular-text" required
                           value="<?php echo esc_attr($serial->product_model ?? ''); ?>"
                           placeholder="مثلاً: یخچال ساید بای ساید RS-500"></td>
            </tr>
            <tr>
                <th><label for="product_name">نام محصول</label></th>
                <td><input type="text" id="product_name" name="product_name" class="regular-text"
                           value="<?php echo esc_attr($serial->product_name ?? ''); ?>"
                           placeholder="مثلاً: یخچال فریزر"></td>
            </tr>
            <?php if ($serial): ?>
            <tr>
                <th><label for="status">وضعیت</label></th>
                <td>
                    <select name="status" id="status">
                        <option value="available" <?php selected($serial->status, 'available'); ?>>موجود</option>
                        <option value="installed" <?php selected($serial->status, 'installed'); ?>>نصب شده</option>
                        <option value="blocked" <?php selected($serial->status, 'blocked'); ?>>مسدود</option>
                    </select>
                </td>
            </tr>
            <?php endif; ?>
        </table>

        <p class="submit">
            <button type="submit" class="button button-primary">
                <?php echo $serial ? 'بروزرسانی' : 'ثبت سریال'; ?>
            </button>
            <a href="<?php echo admin_url('admin.php?page=ass-serials'); ?>" class="button">بازگشت</a>
        </p>
    </form>
</div>
