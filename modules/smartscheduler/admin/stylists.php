<?php
/**
 * @Project Module Nukeviet 4.x
 * @Author  DuongPhung (phungdt@vinades.vn)
 * @License GNU/GPL version 2 or any later version
 * @createdate Wed Oct 01 2025 05:29:00 GMT
 */

if (!defined('NV_IS_SMARTSCHEDULER_ADMIN')) {
    die('Stop!!!');
}

$op       = $nv_Request->get_title('op', 'get,post', 'stylists');
$action   = $nv_Request->get_title('action', 'get,post', 'list');
$page     = max(1, $nv_Request->get_int('page', 'get', 1));
$per_page = 20;

$tbl_sty  = NV_PREFIXLANG . '_' . $module_data . '_stylists';
$tbl_loc  = NV_PREFIXLANG . '_' . $module_data . '_locations';
$tbl_appt = NV_PREFIXLANG . '_' . $module_data . '_appointments';

/* ===================== AJAX: toggle active (kiểu locations) ===================== */
if ($nv_Request->get_title('toggle', 'post', '') === NV_CHECK_SESSION) {
    $id = $nv_Request->get_int('id', 'post', 0);
    if ($id < 1) {
        nv_htmlOutput($lang_global['security_error']);
    }
    $row = $db->query('SELECT is_active FROM ' . $tbl_sty . ' WHERE id=' . $id)->fetch();
    if (!$row) {
        nv_htmlOutput($lang_module['stylist_not_found']);
    }

    $val  = (int)!$row['is_active'];
    $stmt = $db->prepare('UPDATE ' . $tbl_sty . ' SET is_active=:v WHERE id=:id');
    $stmt->bindParam(':v', $val, PDO::PARAM_INT);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    $html = $val ? ('🟢 ' . $lang_module['status_active']) : ('⚪ ' . $lang_module['status_inactive']);
    nv_htmlOutput(($val ? 'OK_ACTIVE|' : 'OK_INACTIVE|') . $html);
}

/* ===================== AJAX: delete 1 (kiểu locations) ===================== */
if ($nv_Request->get_title('delete', 'post', '') === NV_CHECK_SESSION) {
    $id = $nv_Request->get_int('id', 'post', 0);
    if ($id < 1) {
        nv_htmlOutput($lang_global['security_error']);
    }
    $cnt = (int)$db->query('SELECT COUNT(*) FROM ' . $tbl_appt . ' WHERE stylist_id=' . $id)->fetchColumn();
    if ($cnt > 0) {
        nv_htmlOutput('HAS_APPOINTMENT_' . $id);
    }

    $db->query('DELETE FROM ' . $tbl_sty . ' WHERE id=' . $id);
    nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_DELETE_STYLIST', (string)$id, $admin_info['admin_id']);
    $nv_Cache->delMod($module_name);
    nv_htmlOutput('OK');
}

/* ===================== AJAX: delete hàng loạt (giữ nguyên) ===================== */
if ($nv_Request->isset_request('bulk', 'post')) {
    $checkss = $nv_Request->get_title('checkss', 'post', '');
    if ($checkss !== md5('bulk' . NV_CHECK_SESSION)) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'msg' => $lang_global['security_error']], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $ids_input = $nv_Request->get_title('ids', 'post', '');
    $ids = [];
    if ($ids_input !== '') {
        foreach (explode(',', $ids_input) as $v) {
            $v = (int) trim($v);
            if ($v > 0) $ids[] = $v;
        }
    } else {
        $ids = array_map('intval', (array)$nv_Request->get_array('ids', 'post', []));
        $ids = array_values(array_filter($ids, function ($v) { return $v > 0; }));
    }
    $ids = array_values(array_unique($ids));

    $result = ['ok' => true, 'deleted' => [], 'blocked' => [], 'notfound' => []];

    if (empty($ids)) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'msg' => $lang_module['no_ids_selected']], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $in = implode(',', $ids);
    $stmt = $db->query('SELECT id FROM ' . $tbl_sty . ' WHERE id IN (' . $in . ')');
    $exists = [];
    while ($r = $stmt->fetch()) $exists[] = (int)$r['id'];
    $result['notfound'] = array_values(array_diff($ids, $exists));

    $blocked = [];
    if (!empty($exists)) {
        try {
            $q = $db->query('SELECT stylist_id, COUNT(*) c FROM ' . $tbl_appt . ' WHERE stylist_id IN (' . implode(',', $exists) . ') GROUP BY stylist_id');
            while ($a = $q->fetch()) if ((int)$a['c'] > 0) $blocked[] = (int)$a['stylist_id'];
        } catch (Throwable $e) { /* table missing -> ignore */ }
    }
    $result['blocked'] = $blocked;

    $to_delete = array_values(array_diff($exists, $blocked));
    if (!empty($to_delete)) {
        $db->query('DELETE FROM ' . $tbl_sty . ' WHERE id IN (' . implode(',', $to_delete) . ')');
        $result['deleted'] = $to_delete;
        nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_BULK_DELETE_STYLIST', json_encode($to_delete, JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
        $nv_Cache->delMod($module_name);
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
    exit;
}

/* ===================== DATA: LIST ===================== */
$q      = $nv_Request->get_title('q', 'get', '');
$loc    = $nv_Request->get_int('loc', 'get', 0);
$active = $nv_Request->get_title('active', 'get', '');

$where = []; $params = [];
if ($q !== '') { $where[] = 'st.name LIKE :q'; $params[':q'] = '%' . $q . '%'; }
if ($loc > 0)  { $where[] = 'st.location_id=:l'; $params[':l'] = $loc; }
if ($active !== '' && in_array($active, ['0', '1'])) { $where[] = 'st.is_active=:a'; $params[':a'] = (int)$active; }

$sql_from  = ' FROM ' . $tbl_sty . ' st LEFT JOIN ' . $tbl_loc . ' lo ON lo.id=st.location_id';
$sql_where = $where ? (' WHERE ' . implode(' AND ', $where)) : '';

$stmt = $db->prepare('SELECT COUNT(*)' . $sql_from . $sql_where);
foreach ($params as $k => $v) $stmt->bindValue($k, $v);
$stmt->execute();
$total = (int)$stmt->fetchColumn();

$offset = ($page - 1) * $per_page;
$stmt   = $db->prepare('SELECT st.*, lo.name AS location_name' . $sql_from . $sql_where . ' ORDER BY st.id DESC LIMIT ' . $offset . ',' . $per_page);
foreach ($params as $k => $v) $stmt->bindValue($k, $v);
$stmt->execute();
$rows = $stmt->fetchAll();

$locations = $db->query('SELECT id, name FROM ' . $tbl_loc . ' ORDER BY name')->fetchAll();

/* ===================== DATA: ADD/EDIT FORM (luôn hiển thị) ===================== */
$show_form  = true;
$form_row   = ['id'=>0, 'location_id'=>0, 'name'=>'', 'skill_level'=>'junior', 'is_active'=>1];
$form_error = '';

if ($action == 'edit') {
    $edit_id = $nv_Request->get_int('id', 'get,post', 0);
    if ($edit_id) {
        $dbrow = $db->query('SELECT * FROM ' . $tbl_sty . ' WHERE id=' . $edit_id)->fetch();
        if ($dbrow) $form_row = array_merge($form_row, $dbrow);
        $form_row['id'] = $edit_id;
    }
}

if ($nv_Request->isset_request('submit', 'post')) {
    $form_row['id']          = $nv_Request->get_int('id', 'post', 0);
    $form_row['location_id'] = $nv_Request->get_int('location_id', 'post', 0);
    $form_row['name']        = $nv_Request->get_title('name', 'post', '');
    $form_row['skill_level'] = $nv_Request->get_title('skill_level', 'post', 'junior');
    $form_row['is_active']   = $nv_Request->get_int('is_active', 'post', 0) ? 1 : 0;

    if (!$form_row['location_id'] || $form_row['name'] == '') $form_error = $lang_module['form_need_branch_and_name'];
    if (!in_array($form_row['skill_level'], ['junior','senior','master'])) $form_row['skill_level'] = 'junior';

    if ($form_error === '') {
        $sql = 'SELECT COUNT(*) FROM ' . $tbl_sty . ' WHERE location_id=:l AND name=:n' . ($form_row['id'] ? ' AND id<>:id' : '');
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':l', $form_row['location_id'], PDO::PARAM_INT);
        $stmt->bindParam(':n', $form_row['name']);
        if ($form_row['id']) $stmt->bindParam(':id', $form_row['id'], PDO::PARAM_INT);
        $stmt->execute();
        if ($stmt->fetchColumn() > 0) $form_error = $lang_module['stylist_name_exists'];
    }

    if ($form_error === '') {
        if ($form_row['id']) {
            $sql = 'UPDATE ' . $tbl_sty . ' SET location_id=:l, name=:n, skill_level=:sl, is_active=:a WHERE id=:id';
        } else {
            $sql = 'INSERT INTO ' . $tbl_sty . ' (location_id, name, skill_level, is_active) VALUES (:l,:n,:sl,:a)';
        }
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':l', $form_row['location_id'], PDO::PARAM_INT);
        $stmt->bindParam(':n', $form_row['name']);
        $stmt->bindParam(':sl', $form_row['skill_level']);
        $stmt->bindParam(':a', $form_row['is_active'], PDO::PARAM_INT);
        if ($form_row['id']) $stmt->bindParam(':id', $form_row['id'], PDO::PARAM_INT);
        $stmt->execute();

        $redirect = NV_BASE_ADMINURL . 'index.php?' . NV_NAME_VARIABLE . '=' . $module_name . '&' . NV_OP_VARIABLE . '=stylists';
        nv_redirect_location($redirect);
    }
}

/* ===================== RENDER ===================== */
$xtpl = new XTemplate('stylists.tpl', NV_ROOTDIR . '/themes/' . $global_config['module_theme'] . '/modules/' . $module_file);
$xtpl->assign('LANG', $lang_module);
$xtpl->assign('GLANG', $lang_global);

$base = NV_BASE_ADMINURL . 'index.php?' . NV_NAME_VARIABLE . '=' . $module_name . '&' . NV_OP_VARIABLE . '=stylists';
$xtpl->assign('MODULE_URL', $base);
$xtpl->assign('NV_CHECK_SESSION', NV_CHECK_SESSION); // dùng cho toggle/delete kiểu locations
$xtpl->assign('Q', htmlspecialchars($q));
$xtpl->assign('LOC', $loc);
$xtpl->assign('ACTIVE', $active);
$xtpl->assign('BULK_CHECKSS', md5('bulk' . NV_CHECK_SESSION));

// filter locations
foreach ($locations as $r) {
    $r['selected'] = ($r['id'] == $loc) ? ' selected="selected"' : '';
    $xtpl->assign('FLOC', $r);
    $xtpl->parse('main.floc');
}

// list rows
foreach ($rows as $r) {
    $r['active_text'] = $r['is_active'] ? $lang_module['status_active'] : $lang_module['status_inactive'];
    $r['icon']        = $r['is_active'] ? '🟢' : '⚪';
    $xtpl->assign('DATA', $r);
    $xtpl->parse('main.loop');
}

// pagination
$generate_page = nv_generate_page($base, $total, $per_page, $page);
$xtpl->assign('NV_GENERATE_PAGE', $generate_page);

// inline form
if ($show_form) {
    $form_row['is_active'] = (int)$form_row['is_active'];
    $xtpl->assign('FORM_ACTION', $base . '&action=' . ($form_row['id'] ? ('edit&id=' . $form_row['id']) : 'add'));
    $xtpl->assign('POST', $form_row);
    $xtpl->assign('POST_IS_ACTIVE', $form_row['is_active'] ? 'checked="checked"' : '');

    if (!empty($form_error)) {
        $xtpl->assign('ERROR_INFO', $form_error);
        $xtpl->parse('add.error');
    }

    foreach ($locations as $r) {
        $r['selected'] = ($r['id'] == $form_row['location_id']) ? ' selected="selected"' : '';
        $xtpl->assign('LOC', $r);
        $xtpl->parse('add.loc');
    }

    foreach (['junior'=>'Junior','senior'=>'Senior','master'=>'Master'] as $k=>$v){
        $xtpl->assign('LV', ['key'=>$k,'text'=>$v,'selected'=>($k==$form_row['skill_level']?' selected="selected"':'')]);
        $xtpl->parse('add.level');
    }

    $xtpl->assign('INFO_TITLE', $form_row['id'] ? ($lang_module['edit_stylist'] . ' #' . $form_row['id']) : $lang_module['add_stylist']);
    $xtpl->parse('add');
}

// output
$xtpl->parse('main');
$contents = $xtpl->text('main') . $xtpl->text('add');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
