<div class="ass-form-wrap" id="ass-service-history">
    <h3 class="ass-form-title">سابقه خدمات</h3>
    
    <div class="ass-form-group">
        <label>شماره سریال محصول <span class="ass-required">*</span></label>
        <input type="text" id="ass-history-serial" class="ass-input" placeholder="شماره سریال را وارد کنید">
    </div>

    <button type="button" id="ass-history-submit" class="ass-btn ass-btn-primary">مشاهده سابقه</button>

    <div class="ass-message" id="ass-history-message"></div>

    <div class="ass-history-result" id="ass-history-result" style="display:none;">
        <table class="ass-info-table ass-history-table">
            <thead>
                <tr>
                    <th>نوع خدمات</th>
                    <th>شرح</th>
                    <th>تکنسین</th>
                    <th>تاریخ</th>
                </tr>
            </thead>
            <tbody id="ass-history-tbody"></tbody>
        </table>
    </div>
</div>
