// <!-- BEGIN: main -->
// <ul>
//     <li><a href="{NV_BASE_SITEURL}index.php?language=vi&nv=smartscheduler&op=step1">Bước 1</a></li>
//     <li><a href="{NV_BASE_SITEURL}index.php?language=vi&nv=smartscheduler&op=step2">Bước 2</a></li>
//     <li><a href="{NV_BASE_SITEURL}index.php?language=vi&nv=smartscheduler&op=step3">Bước 3</a></li>
// </ul>

// <div class="content">

//     <!-- BƯỚC 1: Chọn Tỉnh -->
//     <div id="step-1">
//         <form action="{NV_BASE_SITEURL}index.php?language=vi&nv=smartscheduler&op=step2" method="post">
//             <label for="province">Chọn tỉnh/thành phố:</label>
//             <select name="province" id="province" required>
//                 <option value="">-- Chọn --</option>
//                 <!-- BEGIN: province -->
//                 <option value="{PROVINCE.id}">{PROVINCE.title}</option>
//                 <!-- END: province -->
//             </select>

//             <button type="submit" class="btn btn-primary mt-3">Tiếp theo</button>
//         </form>
//     </div>

//     <!-- BƯỚC 2: Chọn Chi Nhánh -->
//     <div id="step-2">
//         <form action="{NV_BASE_SITEURL}index.php?language=vi&nv=smartscheduler&op=step3" method="post">
//             <label for="branch">Chọn chi nhánh:</label>
//             <select name="branch" id="branch" required>
//                 <option value="">-- Chọn chi nhánh --</option>
//                 <!-- BEGIN: branch -->
//                 <option value="{BRANCH.id}">{BRANCH.name} - {BRANCH.address}</option>
//                 <!-- END: branch -->
//             </select>

//             <div class="time-info">
//                 <!-- BEGIN: branch -->
//                 <p>Giờ mở cửa: {BRANCH.open_hour}h - {BRANCH.close_hour}h</p>
//                 <!-- END: branch -->
//             </div>

//             <button type="submit" class="btn btn-primary mt-3">Tiếp theo</button>
//         </form>
//     </div>

//     <!-- BƯỚC 3: Nội dung -->
//     <div id="step-3">
//         <h3>Thông tin đặt lịch</h3>
//         <p>Vui lòng chọn chi nhánh trước để tiếp tục.</p>
//     </div>
// </div>
// <!-- END: main -->

<!-- BEGIN:main -->
<form method="post" action="{NV_BASE_SITEURL}index.php?language=vi&nv=smartscheduler&op=step0">
    <label>Họ và tên:</label>
    <input type="text" name="full_name" value="{FULL_NAME}" required>
    <br>
    <label>Ngày đặt:</label>
    <input type="date" name="date" value="{DATE}" required>
    <br>
    <button type="submit">Tiếp tục</button>
</form>

<!-- END:main -->

