<!-- BEGIN: main -->
<div class="booking-container">
    <h3>Bước 1: Chọn Tỉnh/Chi nhánh</h3>

    <form action="" method="post" id="form-step1">
        <!-- Chọn tỉnh -->
        <div class="form-group">
            <label for="province">Tỉnh / Thành phố</label>
            <select name="province" id="province" required>
                <option value="">-- Chọn tỉnh / thành phố --</option>
                <!-- BEGIN: province -->
                <option value="{PROVINCE.id}">{PROVINCE.title}</option>
                <!-- END: province -->
            </select>
        </div>

        <!-- Chọn chi nhánh -->
        <div class="form-group">
            <label for="branch">Chi nhánh salon</label>
            <select name="branch_id" id="branch" required>
                <option value="">-- Chọn chi nhánh --</option>
            </select>
        </div>

        <!-- Nút tiếp tục -->
        <div style="text-align:center; margin-top:25px;">
            <button type="submit" name="submit_step1" class="btn-submit">➡ Tiếp tục</button>
        </div>
    </form>
</div>

<script>
document.getElementById('province').addEventListener('change', function() {
    const provinceId = this.value;
    const branchSelect = document.getElementById('branch');
    branchSelect.innerHTML = '<option value="">-- Đang tải chi nhánh... --</option>';

    if (provinceId) {
        fetch(window.location.href, {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'get_branch=1&id_province=' + encodeURIComponent(provinceId)
        })
        .then(res => res.json())
        .then(data => {
            branchSelect.innerHTML = '<option value="">-- Chọn chi nhánh --</option>';
            if (data.length > 0) {
                data.forEach(branch => {
                    const opt = document.createElement('option');
                    opt.value = branch.id;
                    opt.textContent = branch.name;
                    branchSelect.appendChild(opt);
                });
            } else {
                branchSelect.innerHTML = '<option value="">(Không có chi nhánh nào)</option>';
            }
        })
        .catch(() => {
            branchSelect.innerHTML = '<option value="">-- Lỗi tải chi nhánh --</option>';
        });
    } else {
        branchSelect.innerHTML = '<option value="">-- Chọn chi nhánh --</option>';
    }
});
</script>

<style>
.booking-container {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    width: 350px;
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
    margin-bottom: 15px;
    display: flex;
    flex-direction: column;
}

label {
    font-weight: 500;
    margin-bottom: 6px;
    color: #333;
}

select {
    padding: 8px 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
    background: #fafafa;
    transition: border-color 0.2s;
}

select:focus {
    border-color: #007bff;
    outline: none;
    background: #fff;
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
