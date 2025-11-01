<!-- BEGIN: main -->
<div class="booking-container">
    <h3>Bước 3: Chọn Stylist, Ngày & Giờ</h3>

    <form method="post" id="form_step3">
        <!-- Stylist -->
        <div class="form-group">
            <label>Chọn stylist:</label>
            <ul class="stylist-list">
                <!-- BEGIN: stylist -->
                <li>
                    <label class="stylist-option">
                        <input type="radio" name="stylist_id" value="{STYLIST.id}" required>
                        <span>{STYLIST.name}</span>
                        <small>({STYLIST.ACTIVE_TEXT})</small>
                    </label>
                </li>
                <!-- END: stylist -->

                <!-- BEGIN: no_stylist -->
                <li><em>Không có stylist nào cho chi nhánh này.</em></li>
                <!-- END: no_stylist -->
            </ul>
        </div>

        <!-- Ngày -->
        <div class="form-group">
            <label>Chọn ngày:</label>
            <input type="date" name="selected_date" id="selected_date" required>
        </div>

        <!-- Giờ chính -->
        <div class="form-group">
            <label>Chọn giờ:</label>
            <div id="hour-selector" class="hour-list">
                <!-- BEGIN: hour -->
                <button type="button" class="hour-btn" data-hour="{HOUR.hour}">{HOUR.label}</button>
                <!-- END: hour -->
            </div>
        </div>

        <!-- Khung giờ chi tiết -->
        <div id="timeslot-container" class="form-group" style="display:none;">
            <label>Khung giờ chi tiết:</label>
            <div id="timeslot-list" class="timeslot-list"></div>
        </div>

        <input type="hidden" name="selected_time" id="selected_time">

        <div class="btn-area">
            <button type="submit" name="save_step3" class="btn-submit">💾 Lưu & Quay lại</button>
        </div>
    </form>
</div>

<script>
// Giới hạn ngày chọn trong 7 ngày tới
const today = new Date();
const nextWeek = new Date();
nextWeek.setDate(today.getDate() + 7);

const formatDate = d => d.toISOString().split('T')[0];
document.getElementById('selected_date').setAttribute('min', formatDate(today));
document.getElementById('selected_date').setAttribute('max', formatDate(nextWeek));

// Hiển thị khung giờ chi tiết
const slotMinutes = {SLOT_MINUTES};
const timeslotContainer = document.getElementById('timeslot-container');
const timeslotList = document.getElementById('timeslot-list');
const selectedTimeInput = document.getElementById('selected_time');

document.querySelectorAll('.hour-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const hour = parseInt(btn.dataset.hour);
        timeslotContainer.style.display = 'block';
        timeslotList.innerHTML = '';

        for (let m = 0; m < 60; m += slotMinutes) {
            const timeLabel = `${String(hour).padStart(2, '0')}:${String(m).padStart(2, '0')}`;
            const el = document.createElement('button');
            el.type = 'button';
            el.textContent = timeLabel;
            el.className = 'timeslot-btn';
            el.addEventListener('click', () => {
                document.querySelectorAll('.timeslot-btn').forEach(b => b.classList.remove('selected'));
                el.classList.add('selected');
                selectedTimeInput.value = timeLabel;
            });
            timeslotList.appendChild(el);
        }
    });
});
</script>

<style>
.booking-container {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    width: 380px;
    margin: 25px auto;
    padding: 25px 30px;
    font-family: "Segoe UI", sans-serif;
}
.booking-container h3 {
    text-align: center;
    margin-bottom: 20px;
    font-weight: 600;
}
.form-group {
    margin-bottom: 20px;
    display: flex;
    flex-direction: column;
}
label {
    font-weight: 500;
    margin-bottom: 6px;
    color: #333;
}
.stylist-list {
    list-style: none;
    padding: 0;
    margin: 0;
}
.stylist-list li { margin-bottom: 8px; }
.stylist-option {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 6px 8px;
    border: 1px solid #ddd;
    border-radius: 6px;
    background: #fafafa;
    transition: 0.2s;
}
.stylist-option:hover {
    background: #eef6ff;
    border-color: #007bff;
}
.hour-list,
.timeslot-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.hour-btn,
.timeslot-btn {
    padding: 8px 12px;
    border: 1px solid #ccc;
    background: #f8f9fa;
    border-radius: 6px;
    cursor: pointer;
    font-size: 13px;
    transition: all 0.2s;
}
.hour-btn:hover,
.timeslot-btn:hover {
    background: #e7f1ff;
    border-color: #007bff;
}
.timeslot-btn.selected {
    background: #007bff;
    color: #fff;
    border-color: #0056b3;
}
.btn-area {
    text-align: center;
    margin-top: 25px;
}
.btn-submit {
    width: 100%;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 8px;
    padding: 10px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.2s;
}
.btn-submit:hover {
    background: #0056b3;
}
</style>
<!-- END: main -->
