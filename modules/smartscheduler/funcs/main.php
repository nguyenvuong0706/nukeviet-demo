<?php
if (!defined('NV_IS_MOD_SMARTSCHEDULER')) {
    die('Stop!!!');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

global $db, $module_name, $module_info, $module_file, $lang_module, $nv_Request;

// =======================
// 🔒 Kiểm tra đăng nhập trước khi đặt lịch
// =======================
if (!defined('NV_IS_USER')) {
    // Lưu lại URL hiện tại để quay lại sau đăng nhập
    $redirect_url = nv_base64_encode(NV_BASE_SITEURL . 'index.php?' . NV_NAME_VARIABLE . '=' . $module_name . '&op=main');

    // Chuyển hướng đến trang login (module users)
    nv_redirect_location(
        NV_BASE_SITEURL . 'index.php?'
        . NV_LANG_VARIABLE . '=' . NV_LANG_DATA
        . '&' . NV_NAME_VARIABLE . '=users'
        . '&op=login'
        . '&nv_redirect=' . $redirect_url
    );
}

// =======================
// 🔹 Xử lý xóa dữ liệu tạm
// =======================
if ($nv_Request->isset_request('remove_branch', 'post')) {
    unset($_SESSION['appointment']['province_id'], $_SESSION['appointment']['branch_id']);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success']);
    exit();
}

if ($nv_Request->isset_request('remove_service', 'post')) {
    unset($_SESSION['appointment']['service_id']);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success']);
    exit();
}

if ($nv_Request->isset_request('remove_schedule', 'post')) {
    unset($_SESSION['appointment']['stylist_id'], $_SESSION['appointment']['selected_time']);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success']);
    exit();
}

// =======================
// 🔹 Xử lý khi ấn nút "Chốt lịch cắt"
// =======================
if ($nv_Request->isset_request('confirm_booking', 'post')) {
    unset($_SESSION['appointment'], $_SESSION['smartscheduler_temp']);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success']);
    exit();
}

// =======================
// 🔹 Đồng bộ session tạm (từ step1,2,3)
// =======================
if (isset($_SESSION['smartscheduler_temp']) && is_array($_SESSION['smartscheduler_temp'])) {
    if (!isset($_SESSION['appointment']) || !is_array($_SESSION['appointment'])) {
        $_SESSION['appointment'] = [];
    }

    foreach ($_SESSION['smartscheduler_temp'] as $key => $val) {
        $_SESSION['appointment'][$key] = $val;
    }

    unset($_SESSION['smartscheduler_temp']);
}

// =======================
// 🔹 Chuẩn bị template
// =======================
$xtpl = new XTemplate('main.tpl', NV_ROOTDIR . '/themes/' . $module_info['template'] . '/modules/' . $module_file);
$xtpl->assign('LANG', $lang_module);
$xtpl->assign('NV_BASE_SITEURL', NV_BASE_SITEURL);
$xtpl->assign('MODULE_NAME', $module_name);
$xtpl->assign('NV_NAME_VARIABLE', $NV_NAME_VARIABLE);

$appointment = $_SESSION['appointment'] ?? [];

// =======================
// 🔹 Xác định bước hiện tại (để active màu)
// =======================
$current_step = 1;
if (!empty($appointment['branch_id'])) $current_step = 2;
if (!empty($appointment['service_id'])) $current_step = 3;
if (!empty($appointment['stylist_id']) && !empty($appointment['selected_time'])) $current_step = 4;

$xtpl->assign('CURRENT_STEP', $current_step);

// =======================
// 🔹 STEP 1: Salon
// =======================
$branch_name = '';
$province_name = '';

if (!empty($appointment['branch_id'])) {
    $branch_id = (int)$appointment['branch_id'];
    $branch_name = $db->query("SELECT name FROM " . NV_PREFIXLANG . "_smartscheduler_locations WHERE id=" . $branch_id)->fetchColumn();
}

if (!empty($appointment['province_id'])) {
    $province_id = (int)$appointment['province_id'];
    $province_name = $db->query("SELECT title FROM " . NV_PREFIXLANG . "_smartscheduler_province WHERE id=" . $province_id)->fetchColumn();
}

if (!empty($branch_name) && !empty($province_name)) {
    $xtpl->assign('BRANCH_NAME', $branch_name);
    $xtpl->assign('PROVINCE_NAME', $province_name);
    $xtpl->parse('main.branch_info');
} else {
    $xtpl->parse('main.branch_empty');
}

// =======================
// 🔹 STEP 2: Dịch vụ
// =======================
if (!empty($appointment['service_id'])) {
    $service_id = (int)$appointment['service_id'];
    $service = $db->query("SELECT name, price, duration_min FROM " . NV_PREFIXLANG . "_smartscheduler_services WHERE id=" . $service_id)->fetch(PDO::FETCH_ASSOC);
    if ($service) {
        $xtpl->assign('SERVICE_NAME', $service['name']);
        $xtpl->assign('SERVICE_PRICE', number_format($service['price'], 0, ',', '.') . ' ₫');
        $xtpl->assign('SERVICE_DURATION', $service['duration_min']);
        $xtpl->parse('main.service_info');
    }
} else {
    $xtpl->parse('main.service_empty');
}

// =======================
// 🔹 STEP 3: Stylist & Thời gian
// =======================
if (!empty($appointment['stylist_id']) && !empty($appointment['selected_time'])) {
    $stylist_id = (int)$appointment['stylist_id'];
    $stylist_name = $db->query("SELECT name FROM " . NV_PREFIXLANG . "_smartscheduler_stylists WHERE id=" . $stylist_id)->fetchColumn();

    $xtpl->assign('STYLIST_NAME', $stylist_name ?: '(Không rõ stylist)');
    $xtpl->assign('TIME_SLOT', $appointment['selected_time']);
    $xtpl->assign('APPOINTMENT_DATE', date('d/m/Y'));
    $xtpl->parse('main.schedule_info');
} else {
    $xtpl->parse('main.schedule_empty');
}

// =======================
// 🔹 Hiển thị nút "Chốt lịch cắt"
// =======================
if (
    !empty($appointment['branch_id']) &&
    !empty($appointment['service_id']) &&
    !empty($appointment['stylist_id']) &&
    !empty($appointment['selected_time'])
) {
    $xtpl->parse('main.submit_button');
}

// =======================
// 🔹 Hiển thị ra giao diện
// =======================
$xtpl->parse('main');
$contents = $xtpl->text('main');

include NV_ROOTDIR . "/includes/header.php";
echo nv_site_theme($contents);
include NV_ROOTDIR . "/includes/footer.php";
