<!-- BEGIN: main -->
<div class="booking-container">
    <h3>Bước 2: Chọn Dịch Vụ</h3>

    <form method="post" id="form-step-2">
        <div class="form-group">
            <ul class="service-list">
                <!-- BEGIN: service -->
                <li class="service-item">
                    <label class="service-option">
                        <input type="radio" name="service_id" value="{SERVICE.ID}" required>
                        <div class="service-info">
                            <span class="service-name">{SERVICE.NAME}</span>
                            <span class="service-meta">
                                <span class="service-duration">{SERVICE.DURATION} phút</span> • 
                                <span class="service-price">{SERVICE.PRICE}</span>
                            </span>
                        </div>
                    </label>
                </li>
                <!-- END: service -->

                <!-- BEGIN: no_service -->
                <li><em>Không có dịch vụ nào để hiển thị.</em></li>
                <!-- END: no_service -->
            </ul>
        </div>

        <div class="btn-area">
            <button type="submit" name="submit_step2" class="btn-submit">TIẾP THEO</button>
        </div>
    </form>
</div>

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
    color: #222;
}

.form-group {
    margin-bottom: 20px;
}

.service-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.service-item {
    margin-bottom: 10px;
}

.service-option {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 10px 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background: #f9fafb;
    cursor: pointer;
    transition: 0.2s;
}

.service-option:hover {
    background: #eef6ff;
    border-color: #007bff;
}

.service-info {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.service-name {
    font-weight: 500;
    color: #222;
    margin-bottom: 4px;
}

.service-meta {
    font-size: 13px;
    color: #555;
}

.service-price {
    color: #007bff;
    font-weight: 600;
}

.btn-area {
    text-align: center;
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
