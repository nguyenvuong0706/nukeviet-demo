<!-- BEGIN: main -->
<div class="step2-container">
    <h2>Bước 2: Chọn dịch vụ</h2>

    <form method="post" id="form-step-2">
        <ul>
            <!-- BEGIN: service -->
            <li>
                <label>
                    <input type="radio" name="service_id" value="{SERVICE.ID}" required>
                    {SERVICE.NAME} - {SERVICE.PRICE} ({SERVICE.DURATION} phút)
                </label>
            </li>
            <!-- END: service -->

            <!-- BEGIN: no_service -->
            <p>Không có dịch vụ nào để hiển thị.</p>
            <!-- END: no_service -->
        </ul>

        <div style="margin-top:15px;"></div>
        <button type="submit" name="submit_step2" class="btn btn-primary">Tiếp tục</button>
    </form>
</div>
<!-- END: main -->
