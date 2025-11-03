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
   0) Chuẩn bị biến & URL
-----------------------------------------------------------*/
$base_url = NV_BASE_SITEURL . 'index.php?'
    . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&'
    . NV_NAME_VARIABLE . '=' . $module_name;

$link_step1 = $base_url . '&op=step1';
$link_main  = $base_url; // quay về trang main sau khi chọn dịch vụ

$tbl_locations = NV_PREFIXLANG . '_' . $module_data . '_locations';
$tbl_services  = NV_PREFIXLANG . '_' . $module_data . '_services';
$tbl_locsvc    = NV_PREFIXLANG . '_' . $module_data . '_location_services';

/* ----------------------------------------------------------
   1) Phải có salon trước
-----------------------------------------------------------*/
$salon_id = $nv_Request->get_int('salon_id', 'session', 0);
if ($salon_id <= 0) {
    nv_redirect_location($link_step1);
}

/* ----------------------------------------------------------
   2) Nếu POST service_id -> validate + lưu session -> quay về main
-----------------------------------------------------------*/
$service_id_post = $nv_Request->get_int('service_id', 'post', 0);
if ($service_id_post > 0) {
    // Kiểm tra service thuộc salon đã chọn
    $sql = 'SELECT 1
            FROM ' . $tbl_locsvc . ' ls
            INNER JOIN ' . $tbl_services . ' s ON s.id = ls.service_id AND s.status = 1
            WHERE ls.location_id = :loc AND ls.service_id = :sid
            LIMIT 1';
    $stm = $db->prepare($sql);
    $stm->bindValue(':loc', (int)$salon_id, PDO::PARAM_INT);
    $stm->bindValue(':sid', (int)$service_id_post, PDO::PARAM_INT);
    $stm->execute();

    if ($stm->fetchColumn()) {
        // Hợp lệ: set session service_id, đồng thời xoá stylist_id (tránh lệch sau khi đổi dịch vụ)
        $nv_Request->set_Session('service_id', (int)$service_id_post);
        if (method_exists($nv_Request, 'unset_request')) {
            $nv_Request->unset_request('stylist_id', 'session');
        } else {
            $nv_Request->set_Session('stylist_id', null);
        }
        nv_redirect_location($link_main);
    } else {
        // Không hợp lệ, quay về chính step2
        nv_redirect_location($base_url . '&op=step2');
    }
}

/* ----------------------------------------------------------
   3) Lấy thông tin salon (hiển thị)
-----------------------------------------------------------*/
$salon = [];
$stm = $db->prepare('SELECT id, name, address FROM ' . $tbl_locations . ' WHERE id = :id AND status = 1');
$stm->bindValue(':id', (int)$salon_id, PDO::PARAM_INT);
$stm->execute();
$salon = $stm->fetch();
if (!$salon) {
    // dọn session và về step1
    if (method_exists($nv_Request, 'unset_request')) {
        $nv_Request->unset_request('salon_id', 'session');
        $nv_Request->unset_request('service_id', 'session');
        $nv_Request->unset_request('stylist_id', 'session');
    } else {
        $nv_Request->set_Session('salon_id', null);
        $nv_Request->set_Session('service_id', null);
        $nv_Request->set_Session('stylist_id', null);
    }
    nv_redirect_location($link_step1);
}

/* ----------------------------------------------------------
   4) Lấy danh sách dịch vụ thuộc salon
-----------------------------------------------------------*/
$services = [];
$sql = 'SELECT s.id, s.name, s.price, s.duration_min
        FROM ' . $tbl_services . ' s
        INNER JOIN ' . $tbl_locsvc . ' ls ON ls.service_id = s.id
        WHERE ls.location_id = :loc AND s.status = 1
        ORDER BY s.weight ASC, s.name ASC';
$stm = $db->prepare($sql);
$stm->bindValue(':loc', (int)$salon_id, PDO::PARAM_INT);
$stm->execute();
while ($row = $stm->fetch()) {
    $row['price_f'] = number_format((int)$row['price'], 0, ',', '.');
    $services[] = $row;
}

/* ----------------------------------------------------------
   5) Đổ ra TPL
-----------------------------------------------------------*/
$xtpl = new XTemplate(
    'step2.tpl',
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

$xtpl->assign('LINK_STEP1', $link_step1);
/* Form submit về chính step2 để xử lý POST, sau đó redirect main */
$xtpl->assign('FORM_ACTION', $base_url . '&op=step2');

if (!empty($services)) {
    foreach ($services as $sv) {
        $xtpl->assign('SERVICE', $sv);
        $xtpl->parse('main.service_loop');
    }
} else {
    $xtpl->parse('main.empty');
}

$xtpl->parse('main');
$contents = $xtpl->text('main');

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
