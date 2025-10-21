<!-- BEGIN: main -->
<div class="content">
    <h2>Bước 1: Chọn Tỉnh/Chi Nhánh</h2>
    <form action="" method="post" id="form-step-1">
        <label for="province">Chọn tỉnh/thành phố:</label>
        <select name="province" id="province" required>
            <option value="">-- Chọn --</option>
            <!-- BEGIN: province -->
            <option value="{PROVINCE.id}">{PROVINCE.title}</option>
            <!-- END: province -->
        </select>

        <div style="margin-top:10px;"></div>

        <label for="branch">Chọn chi nhánh:</label>
        <select name="branch_id" id="branch" required>
            <option value="">-- Chọn chi nhánh --</option>
        </select>

        <div style="margin-top:15px;"></div>
        <button type="submit" name="submit_step1" class="btn btn-primary">Tiếp theo</button>
    </form>
</div>

<script>
document.getElementById('province').addEventListener('change', function() {
    var provinceId = this.value;
    var branchSelect = document.getElementById('branch');
    branchSelect.innerHTML = '<option value="">-- Đang tải... --</option>';

    if (provinceId) {
        fetch(window.location.href, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'get_branch=1&id_province=' + provinceId
        })
        .then(res => res.json())
        .then(data => {
            branchSelect.innerHTML = '<option value="">-- Chọn chi nhánh --</option>';
            data.forEach(function(branch) {
                var opt = document.createElement('option');
                opt.value = branch.id;
                opt.textContent = branch.name;
                branchSelect.appendChild(opt);
            });
        })
        .catch(() => {
            branchSelect.innerHTML = '<option value="">-- Lỗi tải chi nhánh --</option>';
        });
    } else {
        branchSelect.innerHTML = '<option value="">-- Chọn chi nhánh --</option>';
    }
});
</script>
<!-- END: main -->
