<?php
if (!defined('NV_IS_MOD_SMARTSCHEDULER')) {
    die('Stop!!!');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['smartscheduler_temp']['branch_id'])) {
    header("Location: " . NV_BASE_SITEURL . "index.php?" . NV_NAME_VARIABLE . "=" . $module_name . "&op=step1");
    exit();
}

// Lấy danh sách dịch vụ
$sql = "SELECT id, name, price, duration_min FROM " . NV_PREFIXLANG . "_" . $module_data . "_services WHERE status=1 ORDER BY weight ASC";
$services = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

if ($nv_Request->isset_request('submit_step2', 'post')) {
    $service_id = $nv_Request->get_int('service_id', 'post', 0);
    if ($service_id > 0) {
        $_SESSION['smartscheduler_temp']['service_id'] = $service_id;
        header("Location: " . NV_BASE_SITEURL . "index.php?" . NV_NAME_VARIABLE . "=" . $module_name . "&op=step3");
        exit();
    }
}

$xtpl = new XTemplate('step2.tpl', NV_ROOTDIR . '/themes/' . $module_info['template'] . '/modules/' . $module_file);
$xtpl->assign('LANG', $lang_module);
$xtpl->assign('NV_BASE_SITEURL', NV_BASE_SITEURL);
$xtpl->assign('MODULE_NAME', $module_name);
$xtpl->assign('MODULE_THEME', $module_info['module_theme']);
$xtpl->assign('MODULE_FILE', $module_file);

// ✅ Gán lại dữ liệu fullname và date ra form (nếu có)
if (isset($_SESSION['smartscheduler_temp']['full_name'])) {
    $xtpl->assign('FULL_NAME', $_SESSION['smartscheduler_temp']['full_name']);
}
if (isset($_SESSION['smartscheduler_temp']['date'])) {
    $xtpl->assign('DATE', $_SESSION['smartscheduler_temp']['date']);
}

if (!empty($services)) {
    foreach ($services as $svc) {
        $svc['PRICE_FORMAT'] = number_format($svc['price'], 0, ',', '.') . ' ₫';
        $xtpl->assign('SERVICE', [
            'ID' => $svc['id'],
            'NAME' => $svc['name'],
            'PRICE' => $svc['PRICE_FORMAT'],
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
