<?php

/**
 * @Project Module Nukeviet 4.x
 * @Author NguyenVuong
 * @copyright 2025 VINADES.,JSC
 * @License GNU/GPL version 2 or later
 * @createdate Wed Oct 01 2025 05:29:00 GMT
 */

if (!defined('NV_IS_MOD_DATLICHKHAM')) {
    die('Stop!!!');
}


$province_table = NV_PREFIXLANG . '_' . $module_data . '_province';
$clinic_table = NV_PREFIXLANG . '_' . $module_data . '_clinics';

$redirect_main = NV_BASE_SITEURL . 'index.php?'
    . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&'
    . NV_NAME_VARIABLE . '=' . $module_name;

/* ----------------------------------------------------------
   0) Nếu người dùng vừa chọn clinic_branch (POST) -> lưu session & về main
-----------------------------------------------------------*/
$clinic_branch_id_post = $nv_Request->get_int('clinic_branch_id', 'post', 0);
if ($clinic_branch_id_post > 0) {
    $nv_Request->set_Session('clinic_branch_id', $clinic_branch_id_post);
    nv_redirect_location($redirect_main); // quay về trang main ngay
}

$province_id = $nv_Request->get_int('province_id', 'get,post', 0);

/* ----------------------------------------------------------
   1) Lấy danh sách tỉnh có num_clinics > 0
-----------------------------------------------------------*/
$provinces = [];
$sql = 'SELECT id, title, alias, num_clinics
        FROM ' . $province_table . '
        WHERE status=1 AND num_clinics > 0
        ORDER BY weight ASC, title ASC';
$result = $db->query($sql);
while ($row = $result->fetch()) {
    $row['link'] = NV_BASE_SITEURL . 'index.php?'
        . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&'
        . NV_NAME_VARIABLE . '=' . $module_name . '&'
        . NV_OP_VARIABLE   . '=step1&province_id=' . (int)$row['id'];
    $provinces[] = $row;
}

/* ----------------------------------------------------------
   2) Nếu đã chọn tỉnh -> lấy danh sách chi nhánh thuộc tỉnh
-----------------------------------------------------------*/
$clinics = [];
if ($province_id > 0) {
    $sql = 'SELECT id, name, address, open_hour, close_hour, slot_minutes
            FROM ' . $clinic_table . '
            WHERE status=1 AND id_province = ' . (int)$province_id . '
            ORDER BY weight ASC, name ASC';
    $result = $db->query($sql);
    while ($row = $result->fetch()) {
        $clinics[] = $row;
    }
}

/* ----------------------------------------------------------
   3) Gán dữ liệu ra template
-----------------------------------------------------------*/
$xtpl = new XTemplate(
    'step1.tpl',
    NV_ROOTDIR . '/themes/' . $module_info['template'] . '/modules/' . $module_info['module_theme']
);

$xtpl->assign('LANG', $lang_module);
$xtpl->assign('NV_BASE_SITEURL', NV_BASE_SITEURL);
$xtpl->assign('MODULECONFIG', $configMods);
$xtpl->assign('TEMPLATE', $module_info['template']);
$xtpl->assign('MODULE_THEME', $module_info['module_theme']);
$xtpl->assign('LINK_MAIN', $redirect_main);

// Form action trỏ về chính step1 để nhận POST và redirect về main
$form_action = NV_BASE_SITEURL . 'index.php?'
    . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&'
    . NV_NAME_VARIABLE . '=' . $module_name . '&'
    . NV_OP_VARIABLE   . '=step1' . ($province_id ? '&province_id=' . (int)$province_id : '');
$xtpl->assign('FORM_CHOOSE', $form_action);

// Provinces
if (!empty($provinces)) {
    foreach ($provinces as $p) {
        $xtpl->assign('PROVINCE', $p);
        $xtpl->parse('main.province_loop');
    }
}

// clinics
if ($province_id > 0) {
    $xtpl->assign('PROVINCE_ID', $province_id);
    if (!empty($clinics)) {
        foreach ($clinics as $loc) {
            $xtpl->assign('LOC', $loc);
            $xtpl->parse('main.clinic_block.clinic_loop');
        }
    } else {
        $xtpl->parse('main.clinic_block.empty');
    }
    $xtpl->parse('main.clinic_block');
}

$xtpl->parse('main');
$contents = $xtpl->text('main');

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
