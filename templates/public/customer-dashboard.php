<div class="ass-dashboard-wrap" id="ass-customer-dashboard">
    <h2 class="ass-dashboard-title">پنل خدمات پس از فروش</h2>
    
    <div class="ass-tabs">
        <button class="ass-tab active" data-tab="tab-install">درخواست نصب</button>
        <button class="ass-tab" data-tab="tab-warranty">استعلام گارانتی</button>
        <button class="ass-tab" data-tab="tab-repair">درخواست تعمیر</button>
        <button class="ass-tab" data-tab="tab-history">سابقه خدمات</button>
    </div>

    <div class="ass-tab-content active" id="tab-install">
        <?php include ASS_PLUGIN_DIR . 'templates/public/installation-form.php'; ?>
    </div>

    <div class="ass-tab-content" id="tab-warranty">
        <?php include ASS_PLUGIN_DIR . 'templates/public/warranty-check.php'; ?>
    </div>

    <div class="ass-tab-content" id="tab-repair">
        <?php include ASS_PLUGIN_DIR . 'templates/public/repair-form.php'; ?>
    </div>

    <div class="ass-tab-content" id="tab-history">
        <?php include ASS_PLUGIN_DIR . 'templates/public/service-history.php'; ?>
    </div>
</div>
