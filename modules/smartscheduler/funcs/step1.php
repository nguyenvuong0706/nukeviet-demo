<?php
if (!defined('NV_IS_MOD_SMARTSCHEDULER')) {
    die('Stop!!!');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🔹 Khi vào step1 → reset mọi dữ liệu tạm
unset($_SESSION['smartscheduler_temp']);

$page_title = "Đặt lịch - Bước 1";

// Xử lý AJAX lấy chi nhánh theo tỉnh
if ($nv_Request->isset_request('get_branch', 'post')) {
    $id_province = $nv_Request->get_int('id_province', 'post', 0);
    $data = [];

    if ($id_province > 0) {
        $sql = "SELECT id, name 
                FROM " . NV_PREFIXLANG . "_smartscheduler_locations
                WHERE id_province = " . $id_province . " AND status = 1
                ORDER BY weight ASC";
        $result = $db->query($sql);
        while ($row = $result->fetch()) {
            $data[] = $row;
        }
    }

    header('Content-Type: application/json');
    echo json_encode($data);
    exit();
}

// ✅ Lưu tên và ngày tháng năm khi submit
if ($nv_Request->isset_request('save_info', 'post')) {
    $full_name = trim($nv_Request->get_title('full_name', 'post', ''));
    $date      = trim($nv_Request->get_title('date', 'post', ''));

    if (!empty($full_name) && !empty($date)) {
        $_SESSION['smartscheduler_temp']['full_name'] = $full_name;
        $_SESSION['smartscheduler_temp']['date'] = $date;
    }
}

// Khi submit form chọn chi nhánh
if ($nv_Request->isset_request('submit_step1', 'post')) {
    $branch_id = $nv_Request->get_int('branch_id', 'post', 0);
    if ($branch_id > 0) {
        $_SESSION['smartscheduler_temp']['branch_id'] = $branch_id;
        header("Location: " . NV_BASE_SITEURL . "index.php?" . NV_NAME_VARIABLE . "=" . $module_name . "&op=step2");
        exit();
    }
}

// Lấy danh sách tỉnh/thành
$sql = "SELECT id, title 
        FROM " . NV_PREFIXLANG . "_smartscheduler_province 
        WHERE status = 1 
        ORDER BY weight ASC";
$result = $db->query($sql);

$province_list = [];
while ($row = $result->fetch()) {
    $province_list[] = $row;
}

// --- Gán dữ liệu ra giao diện ---
$xtpl = new XTemplate("step1.tpl", NV_ROOTDIR . "/themes/" . $module_info['template'] . "/modules/" . $module_file);
$xtpl->assign('LANG', $lang_module);
$xtpl->assign('NV_BASE_SITEURL', NV_BASE_SITEURL);
$xtpl->assign('MODULECONFIG', $configMods);
$xtpl->assign('TEMPLATE', $module_info['template']);
$xtpl->assign('MODULE_THEME', $module_info['module_theme']);
$xtpl->assign('MODULE_NAME', $module_name);
$xtpl->assign('OP', $op);

// ✅ Gán lại dữ liệu fullname và date ra form
if (isset($_SESSION['smartscheduler_temp']['full_name'])) {
    $xtpl->assign('FULL_NAME', $_SESSION['smartscheduler_temp']['full_name']);
}
if (isset($_SESSION['smartscheduler_temp']['date'])) {
    $xtpl->assign('DATE', $_SESSION['smartscheduler_temp']['date']);
}

foreach ($province_list as $p) {
    $xtpl->assign('PROVINCE', $p);
    $xtpl->parse('main.province');
}

$xtpl->parse('main');
$contents = $xtpl->text("main");

include NV_ROOTDIR . "/includes/header.php";
echo nv_site_theme($contents);
include NV_ROOTDIR . "/includes/footer.php";
