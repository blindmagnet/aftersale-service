<div class="ass-form-wrap" id="ass-warranty-check">
    <h3 class="ass-form-title">استعلام گارانتی</h3>
    
    <div class="ass-form-group">
        <label>شماره سریال محصول <span class="ass-required">*</span></label>
        <input type="text" id="ass-warranty-serial" class="ass-input" placeholder="شماره سریال را وارد کنید">
    </div>

    <button type="button" id="ass-warranty-submit" class="ass-btn ass-btn-primary">بررسی گارانتی</button>

    <div class="ass-message" id="ass-warranty-message"></div>

    <div class="ass-warranty-result" id="ass-warranty-result" style="display:none;">
        <div class="ass-warranty-card">
            <div class="ass-warranty-status" id="ass-warranty-status"></div>
            <table class="ass-info-table">
                <tr><td>محصول:</td><td id="ass-w-product"></td></tr>
                <tr><td>تاریخ نصب:</td><td id="ass-w-install-date"></td></tr>
                <tr><td>شروع گارانتی:</td><td id="ass-w-start"></td></tr>
                <tr><td>پایان گارانتی:</td><td id="ass-w-end"></td></tr>
                <tr><td>روزهای باقیمانده:</td><td id="ass-w-remaining"></td></tr>
            </table>
        </div>
    </div>
</div>
