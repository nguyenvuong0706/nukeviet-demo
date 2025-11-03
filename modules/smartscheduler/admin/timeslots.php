<?php

/**
 * @Project Module Nukeviet 4.x
 * @Author DuongPhung (phungdt@vinades.vn)
 * @copyright 2025 VINADES.,JSC. All rights reserved
 * @License GNU/GPL version 2 or any later version
 * @createdate Wed Oct 01 2025 05:29:00 GMT
 */

if (!defined('NV_IS_SMARTSCHEDULER_ADMIN')) {
    die('Stop!!!');
}

$page_title = $lang_module['timeslot_manager'];

$error = '';
$id    = $nv_Request->get_int('id', 'get', 0);

/* ===== Sorting (GET): sort_by, sort_dir ===== */
$sort_by  = $nv_Request->get_title('sort_by', 'get', 'weight');
$sort_dir = strtolower($nv_Request->get_title('sort_dir', 'get', 'asc')) === 'desc' ? 'desc' : 'asc';

$sort_map = [
    'weight'       => 'weight',
    'slot_minutes' => 'slot_minutes',
    'status'       => 'status',
    'id'           => 'id'
];
$sort_col = isset($sort_map[$sort_by]) ? $sort_map[$sort_by] : 'weight';
$list_action = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name. '&' . NV_OP_VARIABLE . '=timeslots';
$buildSortUrl = function($col) use ($list_action, $sort_by, $sort_dir) {
    $next_dir = ($sort_by === $col && $sort_dir === 'asc') ? 'desc' : 'asc';
    return $list_action . '&sort_by=' . $col . '&sort_dir=' . $next_dir;
};

$iconNeutral = '<i class="fa fa-sort-asc text-muted" aria-hidden="true"></i> <i class="fa fa-sort-desc text-muted" aria-hidden="true"></i>';
$iconAsc     = '<i class="fa fa-sort-asc text-primary" aria-hidden="true"></i> <i class="fa fa-sort-desc text-muted" aria-hidden="true"></i>';
$iconDesc    = '<i class="fa fa-sort-asc text-muted" aria-hidden="true"></i> <i class="fa fa-sort-desc text-primary" aria-hidden="true"></i>';

$activeIcon = function($col, $sort_by, $sort_dir, $iconAsc, $iconDesc, $iconNeutral) {
    if ($col !== $sort_by) return $iconNeutral;
    return ($sort_dir === 'asc') ? $iconAsc : $iconDesc;
};

/* ===== AJAX: Delete single ===== */
if ($nv_Request->get_title('delete', 'post', '') === NV_CHECK_SESSION) {
    $del_id = $nv_Request->get_int('id', 'post', 0);
    if ($del_id > 0) {
        $db->query("DELETE FROM " . NV_PREFIXLANG . "_" . $module_data . "_timeslots WHERE id=" . $del_id);
        nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_TS_DELETE', (string)$del_id, $admin_info['admin_id']);
        $nv_Cache->delMod($module_name);
        nv_htmlOutput('OK');
    }
    nv_htmlOutput('NO_' . $del_id);
}

/* ===== AJAX: Change weight ===== */
if ($nv_Request->get_title('changeweight', 'post', '') === NV_CHECK_SESSION) {
    $chg_id  = $nv_Request->get_int('id', 'post', 0);
    $new_w   = $nv_Request->get_int('new_weight', 'post', 0);

    if ($chg_id > 0 && $new_w > 0) {
        // Re-pack weights and place target at desired position
        $rows = $db->query("SELECT id FROM " . NV_PREFIXLANG . "_" . $module_data . "_timeslots WHERE id!=" . $chg_id . " ORDER BY weight ASC")->fetchAll();
        $w = 0;
        foreach ($rows as $r) {
            ++$w;
            if ($w == $new_w) ++$w;
            $db->query("UPDATE " . NV_PREFIXLANG . "_" . $module_data . "_timeslots SET weight=" . $w . " WHERE id=" . (int)$r['id']);
        }
        $db->query("UPDATE " . NV_PREFIXLANG . "_" . $module_data . "_timeslots SET weight=" . $new_w . " WHERE id=" . $chg_id);

        nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_TS_WEIGHT', json_encode(['id' => $chg_id, 'weight' => $new_w]), $admin_info['admin_id']);
        $nv_Cache->delMod($module_name);
        nv_htmlOutput('OK_' . $chg_id);
    }
    nv_htmlOutput('NO_' . $chg_id);
}

/* ===== AJAX: Toggle status (checkbox) ===== */
if ($nv_Request->get_title('changestatus', 'post', '') === NV_CHECK_SESSION) {
    $sid = $nv_Request->get_int('id', 'post', 0);
    if ($sid > 0) {
        $cur = $db->query("SELECT status FROM " . NV_PREFIXLANG . "_" . $module_data . "_timeslots WHERE id=" . $sid)->fetchColumn();
        if ($cur !== false) {
            $new_status = ((int)$cur) ? 0 : 1;
            $db->query("UPDATE " . NV_PREFIXLANG . "_" . $module_data . "_timeslots SET status=" . $new_status . " WHERE id=" . $sid);
            nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_TS_STATUS', 'ID ' . $sid . ' -> ' . $new_status, $admin_info['admin_id']);
            $nv_Cache->delMod($module_name);
            nv_htmlOutput('OK');
        }
    }
    nv_htmlOutput('NO');
}

/* ===== Load record (edit) or defaults (add) ===== */
$data = [
    'id'           => 0,
    'slot_minutes' => '',
    'status'       => 1
];

if ($id > 0) {
    $data_row = $db->query("SELECT * FROM " . NV_PREFIXLANG . "_" . $module_data . "_timeslots WHERE id=" . $id)->fetch();
    if (empty($data_row)) {
        nv_info_die($lang_global['error_404_title'], $lang_global['error_404_title'], $lang_global['error_404_content']);
    }
    $data = $data_row;
}

/* ===== Save ===== */
if ($nv_Request->get_title('save', 'post', '') === NV_CHECK_SESSION) {
    $data['slot_minutes'] = $nv_Request->get_int('slot_minutes', 'post', 0);
    $data['status']       = $nv_Request->get_int('status', 'post', 0) ? 1 : 0;

    // Validate 5..480 and multiple of 5
    if ($data['slot_minutes'] < 5 || $data['slot_minutes'] > 480) {
        $error = $lang_module['timeslot_error_minutes_range'] ?? 'Minutes must be between 5 and 480.';
    } elseif ($data['slot_minutes'] % 5 !== 0) {
        $error = $lang_module['timeslot_error_minutes_step'] ?? 'Minutes must be a multiple of 5.';
    } else {
        $dup = $db->query(
            "SELECT COUNT(*) FROM " . NV_PREFIXLANG . "_" . $module_data . "_timeslots
             WHERE slot_minutes=" . $data['slot_minutes'] . ($id ? " AND id!=" . $id : "")
        )->fetchColumn();

        if ($dup) {
            $error = $lang_module['timeslot_error_duplicate'] ?? 'This slot step already exists.';
        } else {
            if ($id > 0) {
                $sql = "UPDATE " . NV_PREFIXLANG . "_" . $module_data . "_timeslots
                        SET slot_minutes=:slot_minutes, status=:status WHERE id=" . $id;
                $stmt = $db->prepare($sql);
                $stmt->bindParam(':slot_minutes', $data['slot_minutes'], PDO::PARAM_INT);
                $stmt->bindParam(':status', $data['status'], PDO::PARAM_INT);
                $stmt->execute();

                nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_TS_EDIT', json_encode($data), $admin_info['admin_id']);
            } else {
                $weight = (int)$db->query("SELECT IFNULL(MAX(weight),0)+1 FROM " . NV_PREFIXLANG . "_" . $module_data . "_timeslots")->fetchColumn();
                $sql = "INSERT INTO " . NV_PREFIXLANG . "_" . $module_data . "_timeslots (weight, slot_minutes, status)
                        VALUES (:weight, :slot_minutes, :status)";
                $stmt = $db->prepare($sql);
                $stmt->bindParam(':weight', $weight, PDO::PARAM_INT);
                $stmt->bindParam(':slot_minutes', $data['slot_minutes'], PDO::PARAM_INT);
                $stmt->bindParam(':status', $data['status'], PDO::PARAM_INT);
                $stmt->execute();

                nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_TS_ADD', json_encode($data), $admin_info['admin_id']);
            }

            $nv_Cache->delMod($module_name);
            $back = $list_action . '&sort_by=' . $sort_by . '&sort_dir=' . $sort_dir; // giữ sort sau khi lưu
            nv_redirect_location($back);
        }
    }
}

/* ===== Fetch list with ORDER BY from sorting ===== */
$sql_order = $sort_col . ' ' . strtoupper($sort_dir) . ', weight ASC, id ASC';
$rows  = $db->query("SELECT * FROM " . NV_PREFIXLANG . "_" . $module_data . "_timeslots ORDER BY " . $sql_order)->fetchAll();
$total = sizeof($rows);

/* ===== Render ===== */
$xtpl = new XTemplate('timeslots.tpl', NV_ROOTDIR . '/themes/' . $global_config['module_theme'] . '/modules/' . $module_file);

$xtpl->assign('LANG', $lang_module);
$xtpl->assign('GLANG', $lang_global);

/* Sort URLs + Icons */
$xtpl->assign('SORT', [
    'WEIGHT_URL'  => $buildSortUrl('weight'),
    'MIN_URL'     => $buildSortUrl('slot_minutes'),
    'STATUS_URL'  => $buildSortUrl('status'),
    'ID_URL'      => $buildSortUrl('id'),

    'WEIGHT_ICON' => $activeIcon('weight', $sort_by, $sort_dir, $iconAsc, $iconDesc, $iconNeutral),
    'MIN_ICON'    => $activeIcon('slot_minutes', $sort_by, $sort_dir, $iconAsc, $iconDesc, $iconNeutral),
    'STATUS_ICON' => $activeIcon('status', $sort_by, $sort_dir, $iconAsc, $iconDesc, $iconNeutral),
    'ID_ICON'     => $activeIcon('id', $sort_by, $sort_dir, $iconAsc, $iconDesc, $iconNeutral),
]);

$form_action = $list_action . ($id ? '&amp;id=' . $id : '');
$xtpl->assign('FORM_ACTION', $form_action);
$xtpl->assign('NV_CHECK_SESSION', NV_CHECK_SESSION);
$xtpl->assign('DATA', $data);
$xtpl->assign('CHECKED_STATUS', $data['status'] ? 'checked="checked"' : '');

/* Build list rows */
foreach ($rows as $row) {
    $row['status_checked'] = ((int)$row['status'] === 1) ? 'checked="checked"' : '';

    // Weight dropdown 1..N
    for ($i = 1; $i <= $total; $i++) {
        $xtpl->assign('WEIGHT', [
            'w'        => $i,
            'selected' => ($i == (int)$row['weight']) ? ' selected="selected"' : ''
        ]);
        $xtpl->parse('main.loop.weight');
    }

    $row['url_edit'] = $list_action . '&amp;id=' . $row['id'] . '&amp;sort_by=' . $sort_by . '&amp;sort_dir=' . $sort_dir;

    $xtpl->assign('ROW', $row);
    $xtpl->parse('main.loop');
}

/* Error block */
if (!empty($error)) {
    $xtpl->assign('ERROR', $error);
    $xtpl->parse('main.error');
}

$xtpl->parse('main');
$contents = $xtpl->text('main');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
