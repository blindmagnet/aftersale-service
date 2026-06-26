<?php if (!defined('ABSPATH')) exit; ?>
<div class="wrap ass-wrap">
    <h1>داشبورد خدمات پس از فروش</h1>
    
    <div class="ass-dashboard-cards">
        <div class="ass-card ass-card-blue">
            <h3>کل سریال‌ها</h3>
            <span class="ass-card-number"><?php echo $serial_counts['total']; ?></span>
            <p>موجود: <?php echo $serial_counts['available']; ?> | نصب شده: <?php echo $serial_counts['installed']; ?></p>
        </div>
        <div class="ass-card ass-card-orange">
            <h3>درخواست نصب در انتظار</h3>
            <span class="ass-card-number"><?php echo $pending_installs; ?></span>
            <p>کل درخواست‌ها: <?php echo $total_installs; ?></p>
        </div>
        <div class="ass-card ass-card-red">
            <h3>درخواست تعمیر در انتظار</h3>
            <span class="ass-card-number"><?php echo $pending_repairs; ?></span>
            <p>کل درخواست‌ها: <?php echo $total_repairs; ?></p>
        </div>
    </div>

    <div class="ass-quick-links">
        <h2>دسترسی سریع</h2>
        <a href="<?php echo admin_url('admin.php?page=ass-serials&action=new'); ?>" class="button button-primary">افزودن سریال جدید</a>
        <a href="<?php echo admin_url('admin.php?page=ass-installations'); ?>" class="button">مشاهده درخواست‌های نصب</a>
        <a href="<?php echo admin_url('admin.php?page=ass-repairs'); ?>" class="button">مشاهده درخواست‌های تعمیر</a>
        <a href="<?php echo admin_url('admin.php?page=ass-sms-settings'); ?>" class="button">تنظیمات پیامک</a>
    </div>

    <div class="ass-shortcode-guide">
        <h2>شورت‌کدها</h2>
        <table class="widefat">
            <thead><tr><th>شورت‌کد</th><th>توضیح</th></tr></thead>
            <tbody>
                <tr><td><code>[ass_installation_form]</code></td><td>فرم درخواست نصب</td></tr>
                <tr><td><code>[ass_warranty_check]</code></td><td>استعلام گارانتی</td></tr>
                <tr><td><code>[ass_repair_form]</code></td><td>فرم درخواست تعمیر</td></tr>
                <tr><td><code>[ass_service_history]</code></td><td>مشاهده سابقه خدمات</td></tr>
                <tr><td><code>[ass_customer_dashboard]</code></td><td>داشبورد کامل مشتری (شامل همه فرم‌ها)</td></tr>
            </tbody>
        </table>
    </div>
</div>
