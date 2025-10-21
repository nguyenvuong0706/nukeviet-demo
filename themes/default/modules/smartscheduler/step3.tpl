<!-- BEGIN: main -->
<div class="step3-container">
    <h2>Bước 3: Chọn stylist và khung giờ</h2>

    <form method="post" id="booking-form">
        <h3>Chọn Stylist</h3>
        <ul>
            <!-- BEGIN: stylist -->
            <li>
                <label>
                    <input type="radio" name="stylist_id" value="{STYLIST.id}" required>
                    {STYLIST.name} ({STYLIST.ACTIVE_TEXT})
                </label>
            </li>
            <!-- END: stylist -->

            <!-- BEGIN: no_stylist -->
            <li><em>Không có stylist nào cho chi nhánh này.</em></li>
            <!-- END: no_stylist -->
        </ul>

        <h3>Chọn khung giờ</h3>
        <div id="hour-selector" style="display:flex; gap:8px; flex-wrap:wrap; margin-top:10px;">
            <!-- BEGIN: hour -->
            <button type="button" class="hour-btn" data-hour="{HOUR.hour}">{HOUR.label}</button>
            <!-- END: hour -->
        </div>

        <div id="timeslot-container" style="margin-top:20px; display:none;">
            <h4>Khung giờ chi tiết:</h4>
            <div id="timeslot-list" style="display:flex; flex-wrap:wrap; gap:10px;"></div>
        </div>

        <input type="hidden" name="selected_time" id="selected_time">

        <div style="margin-top:30px;">
            <button type="submit" name="submit_step3" class="btn btn-success">Hoàn thành</button>
        </div>
    </form>
</div>

<script>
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
.step3-container { max-width: 700px; margin: 0 auto; }
.hour-btn, .timeslot-btn {
    padding: 8px 12px;
    border: 1px solid #ccc;
    background: #f8f9fa;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s;
}
.hour-btn:hover, .timeslot-btn:hover { background: #dbeafe; }
.timeslot-btn.selected { background: #4f46e5; color: white; }
</style>
<!-- END: main -->
