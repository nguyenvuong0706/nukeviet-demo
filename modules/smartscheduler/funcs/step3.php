<?php

/**
 * @Project Module Nukeviet 4.x
 * @Author DuongPhung (phungdt@vinades.vn)
 * @copyright 2025 VINADES.,JSC
 * @License GNU/GPL version 2 or later
 * @createdate Wed Oct 01 2025 05:29:00 GMT
 */

if (!defined('NV_IS_MOD_SMARTSCHEDULER')) {
    die('Stop!!!');
}

/* ----------------------------------------------------------
   0) Base URL & nhận POST stylist_id -> lưu session & quay về main
-----------------------------------------------------------*/
$base_url = NV_BASE_SITEURL . 'index.php?'
    . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&'
    . NV_NAME_VARIABLE . '=' . $module_name;

$stylist_id_post = $nv_Request->get_int('stylist_id', 'post', 0);
if ($stylist_id_post > 0) {
    $nv_Request->set_Session('stylist_id', $stylist_id_post);
    // Quay về main sau khi chọn stylist
    nv_redirect_location($base_url);
}

/* ----------------------------------------------------------
   1) Đọc session bắt buộc: salon + service
-----------------------------------------------------------*/
$salon_id   = $nv_Request->get_int('salon_id', 'session', 0);
$service_id = $nv_Request->get_int('service_id', 'session', 0);

if ($salon_id <= 0) {
    nv_redirect_location($base_url . '&op=step1');
}
if ($service_id <= 0) {
    nv_redirect_location($base_url . '&op=step2');
}

/* ----------------------------------------------------------
   2) Lấy thông tin salon & service (để hiển thị header)
-----------------------------------------------------------*/
$tbl_locations = NV_PREFIXLANG . '_' . $module_data . '_locations';
$tbl_services  = NV_PREFIXLANG . '_' . $module_data . '_services';

$salon = ['id'=>0,'name'=>'','address'=>''];
$service = ['id'=>0,'name'=>'','duration_min'=>0,'price'=>0];

try {
    // salon
    $stmt = $db->prepare('SELECT id, name, address FROM ' . $tbl_locations . ' WHERE id=:id AND status=1');
    $stmt->bindValue(':id', (int)$salon_id, PDO::PARAM_INT);
    $stmt->execute();
    if ($row = $stmt->fetch()) {
        $salon = $row;
    } else {
        // salon không hợp lệ
        if (method_exists($nv_Request, 'unset_request')) {
            $nv_Request->unset_request('salon_id', 'session');
        } else {
            $nv_Request->set_Session('salon_id', null);
        }
        nv_redirect_location($base_url . '&op=step1');
    }

    // service
    $stmt = $db->prepare('SELECT id, name, duration_min, price FROM ' . $tbl_services . ' WHERE id=:id AND status=1');
    $stmt->bindValue(':id', (int)$service_id, PDO::PARAM_INT);
    $stmt->execute();
    if ($row = $stmt->fetch()) {
        $row['price_f'] = number_format((int)$row['price'], 0, ',', '.');
        $service = $row;
    } else {
        if (method_exists($nv_Request, 'unset_request')) {
            $nv_Request->unset_request('service_id', 'session');
        } else {
            $nv_Request->set_Session('service_id', null);
        }
        nv_redirect_location($base_url . '&op=step2');
    }
} catch (\Throwable $e) {
    nv_redirect_location($base_url . '&op=step1');
}

/* ----------------------------------------------------------
   3) Lấy danh sách stylist thuộc salon
-----------------------------------------------------------*/
$tbl_stylists = NV_PREFIXLANG . '_' . $module_data . '_stylists';
$stylists = [];

$sql = 'SELECT id, name, skill_level, is_active
        FROM ' . $tbl_stylists . '
        WHERE location_id = :loc AND is_active = 1
        ORDER BY weight ASC, name ASC';
$stmt = $db->prepare($sql);
$stmt->bindValue(':loc', (int)$salon_id, PDO::PARAM_INT);
$stmt->execute();

while ($row = $stmt->fetch()) {
    // map skill label
    switch ($row['skill_level']) {
        case 'master': $row['skill_label'] = 'Master'; break;
        case 'senior': $row['skill_label'] = 'Senior'; break;
        default:       $row['skill_label'] = 'Junior';
    }
    $stylists[] = $row;
}

/* ----------------------------------------------------------
   4) Render TPL
-----------------------------------------------------------*/
$xtpl = new XTemplate(
    'step3.tpl',
    NV_ROOTDIR . '/themes/' . $module_info['template'] . '/modules/' . $module_info['module_theme']
);

$xtpl->assign('LANG', $lang_module);
$xtpl->assign('NV_BASE_SITEURL', NV_BASE_SITEURL);
$xtpl->assign('MODULECONFIG', $configMods);
$xtpl->assign('TEMPLATE', $module_info['template']);
$xtpl->assign('MODULE_THEME', $module_info['module_theme']);

$xtpl->assign('SALON', [
    'ID'      => (int)$salon['id'],
    'NAME'    => $salon['name'],
    'ADDRESS' => $salon['address']
]);

$xtpl->assign('SERVICE', [
    'ID'          => (int)$service['id'],
    'NAME'        => $service['name'],
    'DURATION'    => (int)$service['duration_min'],
    'PRICE_F'     => isset($service['price_f']) ? $service['price_f'] : ''
]);

// Link phụ
$xtpl->assign('LINK_STEP1', $base_url . '&op=step1');
$xtpl->assign('LINK_STEP2', $base_url . '&op=step2');
$xtpl->assign('FORM_SELF',  $base_url . '&op=step3'); // auto-submit về chính step3

if (!empty($stylists)) {
    foreach ($stylists as $st) {
        $xtpl->assign('STYLIST', $st);
        $xtpl->parse('main.stylist_loop');
    }
} else {
    $xtpl->parse('main.empty');
}

$xtpl->parse('main');
$contents = $xtpl->text('main');

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
