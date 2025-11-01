<?php
if (!defined('NV_IS_MOD_SMARTSCHEDULER')) {
    die('Stop!!!');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

global $db, $module_name, $module_info, $module_file, $lang_module, $nv_Request;

// Kiểm tra đã chọn salon chưa
if (empty($_SESSION['appointment']['branch_id'])) {
    header("Location: " . NV_BASE_SITEURL . "index.php?" . NV_NAME_VARIABLE . "=" . $module_name . "&op=step1");
    exit();
}

// ========================
// 🔹 Lấy danh sách dịch vụ
// ========================
$sql = "SELECT id, name, price, duration_min FROM " . NV_PREFIXLANG . "_smartscheduler_services 
        WHERE status=1 ORDER BY weight ASC";
$services = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// ========================
// 🔹 Xử lý khi submit
// ========================
if ($nv_Request->isset_request('submit_step2', 'post')) {
    $service_id = $nv_Request->get_int('service_id', 'post', 0);

    if ($service_id > 0) {
        // Lưu tạm service_id
        $_SESSION['smartscheduler_temp'] = [
            'service_id' => $service_id
        ];

        // Quay lại trang main
        header("Location: " . NV_BASE_SITEURL . "index.php?" . NV_NAME_VARIABLE . "=" . $module_name . "&op=main");
        exit();
    }
}

// ========================
// 🔹 Khởi tạo template
// ========================
$xtpl = new XTemplate('step2.tpl', NV_ROOTDIR . '/themes/' . $module_info['template'] . '/modules/' . $module_file);
$xtpl->assign('LANG', $lang_module);
$xtpl->assign('NV_BASE_SITEURL', NV_BASE_SITEURL);
$xtpl->assign('MODULE_NAME', $module_name);
$xtpl->assign('MODULE_FILE', $module_file);
$xtpl->assign('NV_NAME_VARIABLE', NV_NAME_VARIABLE);

// ========================
// 🔹 Đổ danh sách dịch vụ
// ========================
if (!empty($services)) {
    foreach ($services as $svc) {
        $xtpl->assign('SERVICE', [
            'ID' => $svc['id'],
            'NAME' => $svc['name'],
            'PRICE' => number_format($svc['price'], 0, ',', '.') . ' ₫',
            'DURATION' => $svc['duration_min']
        ]);
        $xtpl->parse('main.service');
    }
} else {
    $xtpl->parse('main.no_service');
}

$xtpl->parse('main');
$contents = $xtpl->text('main');

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
