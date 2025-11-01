<!-- BEGIN: main -->
<div class="booking-container">
    <h3>Đặt lịch giữ chỗ</h3>

    <!-- BƯỚC 1: CHỌN SALON -->
    <div class="booking-step {STEP_1_CLASS}" data-step="1">
        <div class="step-header">
            <span class="step-number">1.</span>
            <span class="step-title">Chọn salon</span>
        </div>
        <div class="step-content">
            <!-- BEGIN: branch_info -->
            <div class="selected-branch-box">
                <div class="branch-icon">🏠</div>
                <div class="branch-info">
                    <div class="branch-name">{BRANCH_NAME}</div>
                    <div class="branch-address">{PROVINCE_NAME}</div>
                </div>
                <button class="btn-remove-branch">✕ Bỏ chọn</button>
            </div>
            <!-- END: branch_info -->

            <!-- BEGIN: branch_empty -->
            <a href="{NV_BASE_SITEURL}index.php?{NV_NAME_VARIABLE}={MODULE_NAME}&op=step1" class="btn-option">
                Xem tất cả salon
            </a>
            <!-- END: branch_empty -->
        </div>
    </div>

    <!-- BƯỚC 2: CHỌN DỊCH VỤ -->
    <div class="booking-step {STEP_2_CLASS}" data-step="2">
        <div class="step-header">
            <span class="step-number">2.</span>
            <span class="step-title">Chọn dịch vụ</span>
        </div>
        <div class="step-content">
            <!-- BEGIN: service_info -->
            <div class="selected-service-box">
                <div class="service-icon">💇‍♀️</div>
                <div class="service-info">
                    <div class="service-name">{SERVICE_NAME}</div>
                    <div class="service-detail">{SERVICE_PRICE} - {SERVICE_DURATION} phút</div>
                </div>
                <button class="btn-remove-service">✕ Bỏ chọn</button>
            </div>
            <!-- END: service_info -->

            <!-- BEGIN: service_empty -->
            <button class="btn-option btn-step2">Xem tất cả dịch vụ khả dụng</button>
            <!-- END: service_empty -->
        </div>
    </div>

    <!-- BƯỚC 3: CHỌN LỊCH -->
    <div class="booking-step {STEP_3_CLASS}" data-step="3">
        <div class="step-header">
            <span class="step-number">3.</span>
            <span class="step-title">Chọn ngày, giờ & stylist</span>
        </div>
        <div class="step-content">
            <!-- BEGIN: schedule_info -->
            <div class="selected-service-box">
                <div class="service-icon">📅</div>
                <div class="service-info">
                    <div class="service-name">{APPOINTMENT_DATE}</div>
                    <div class="service-detail">{STYLIST_NAME} - {TIME_SLOT}</div>
                </div>
                <button class="btn-remove-schedule">✕ Bỏ chọn</button>
            </div>
            <!-- END: schedule_info -->

            <!-- BEGIN: schedule_empty -->
            <button class="btn-option btn-step3">Chọn ngày & stylist</button>
            <!-- END: schedule_empty -->
        </div>
    </div>

    <!-- NÚT CHỐT LỊCH -->
    <!-- BEGIN: submit_button -->
    <button class="btn-submit">💾 Chốt lịch cắt</button>
    <!-- END: submit_button -->
</div>

<script>
document.addEventListener('click', function(e) {
    // Xóa salon
    if (e.target.classList.contains('btn-remove-branch')) {
        fetch('{NV_BASE_SITEURL}index.php?{NV_NAME_VARIABLE}={MODULE_NAME}&op=main', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'remove_branch=1'
        })
        .then(res => res.json()).then(() => location.reload());
    }

    // Xóa dịch vụ
    if (e.target.classList.contains('btn-remove-service')) {
        fetch('{NV_BASE_SITEURL}index.php?{NV_NAME_VARIABLE}={MODULE_NAME}&op=main', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'remove_service=1'
        })
        .then(res => res.json()).then(() => location.reload());
    }

    // Xóa lịch
    if (e.target.classList.contains('btn-remove-schedule')) {
        fetch('{NV_BASE_SITEURL}index.php?{NV_NAME_VARIABLE}={MODULE_NAME}&op=main', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'remove_schedule=1'
        })
        .then(res => res.json()).then(() => location.reload());
    }

    // Chuyển sang step 2
    if (e.target.classList.contains('btn-step2')) {
        window.location.href = '{NV_BASE_SITEURL}index.php?{NV_NAME_VARIABLE}={MODULE_NAME}&op=step2';
    }

    // Chuyển sang step 3
    if (e.target.classList.contains('btn-step3')) {
        window.location.href = '{NV_BASE_SITEURL}index.php?{NV_NAME_VARIABLE}={MODULE_NAME}&op=step3';
    }

    // Nút chốt lịch
    if (e.target.classList.contains('btn-submit')) {
        if (confirm('Xác nhận chốt lịch cắt?')) {
            window.location.href = '{NV_BASE_SITEURL}index.php?{NV_NAME_VARIABLE}={MODULE_NAME}&op=confirm';
        }
    }
});

document.addEventListener("DOMContentLoaded", function() {
    const steps = document.querySelectorAll(".booking-step");
    const currentStep = parseInt("{CURRENT_STEP}");

    steps.forEach(step => {
        const stepNum = parseInt(step.dataset.step);
        step.classList.toggle("active", stepNum === currentStep);
    });
});
</script>

<style>
.booking-container {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    width: 360px;
    margin: 20px auto;
    padding: 20px 25px;
    font-family: "Segoe UI", sans-serif;
}

.booking-container h3 {
    text-align: center;
    margin-bottom: 20px;
    font-weight: 600;
}

.booking-step {
    margin-bottom: 15px;
    border-left: 3px solid #ccc;
    padding-left: 10px;
    transition: 0.3s;
}

.booking-step.active {
    border-color: #007bff;
    background-color: #f0f7ff;
    border-radius: 6px;
    padding: 10px;
}

.step-header {
    font-weight: 600;
    margin-bottom: 5px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.step-number {
    color: #007bff;
}

.step-content {
    margin-left: 15px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.btn-option {
    background-color: #f4f6f9;
    border: none;
    border-radius: 8px;
    padding: 8px 10px;
    text-align: left;
    cursor: pointer;
    transition: 0.2s;
}

.btn-option:hover {
    background-color: #e0e6ef;
}

.selected-branch-box, .selected-service-box {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #f8faff;
    border: 1px solid #dce3f0;
    border-radius: 10px;
    padding: 10px 12px;
    gap: 10px;
}

.branch-icon, .service-icon { font-size: 18px; }
.branch-info, .service-info { flex: 1; display: flex; flex-direction: column; }
.branch-name, .service-name { font-weight: 600; font-size: 14px; color: #222; }
.branch-address, .service-detail { font-size: 13px; color: #666; }

.btn-remove-branch, .btn-remove-service, .btn-remove-schedule {
    background: #f1f3f6;
    border: none;
    border-radius: 8px;
    padding: 6px 10px;
    font-size: 13px;
    color: #333;
    cursor: pointer;
    transition: 0.2s;
}

.btn-remove-branch:hover, .btn-remove-service:hover, .btn-remove-schedule:hover {
    background: #e2e7ef;
}

.btn-submit {
    width: 100%;
    background: #007bff;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 10px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 10px;
    transition: 0.2s;
}

.btn-submit:hover {
    background: #0069d9;
}
</style>
<!-- END: main -->
