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

$page_title = $lang_module['province_manager'];

/* ========================== AJAX: lấy alias ========================== */
if ($nv_Request->get_title('changealias', 'post', '') === NV_CHECK_SESSION) {
    $title = $nv_Request->get_title('title', 'post', '');
    $id    = $nv_Request->get_absint('id', 'post', 0);

    $alias = strtolower(change_alias($title));

    $stmt = $db->prepare("SELECT COUNT(*) FROM " . NV_PREFIXLANG . "_" . $module_data . "_province WHERE id != :id AND alias = :alias");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':alias', $alias, PDO::PARAM_STR);
    $stmt->execute();

    if ($stmt->fetchColumn()) {
        $maxid = (int) $db->query("SELECT MAX(id) FROM " . NV_PREFIXLANG . "_" . $module_data . "_province")->fetchColumn();
        $alias .= '-' . ($maxid + 1);
    }

    include NV_ROOTDIR . '/includes/header.php';
    echo $alias;
    include NV_ROOTDIR . '/includes/footer.php';
    exit;
}

/* ======================== AJAX: đổi thứ tự (weight) ======================== */
if ($nv_Request->get_title('changeweight', 'post', '') === NV_CHECK_SESSION) {
    $id         = $nv_Request->get_absint('id', 'post', 0);
    $new_weight = $nv_Request->get_absint('new_weight', 'post', 0);

    $row = $db->query("SELECT * FROM " . NV_PREFIXLANG . "_" . $module_data . "_province WHERE id = " . $id)->fetch();
    if (empty($row) || empty($new_weight)) {
        nv_htmlOutput('NO_' . $id);
    }

    $result = $db->query("SELECT id FROM " . NV_PREFIXLANG . "_" . $module_data . "_province WHERE id != " . $id . " ORDER BY weight ASC");
    $weight = 0;
    while ($r = $result->fetch()) {
        ++$weight;
        if ($weight == $new_weight) {
            ++$weight;
        }
        $db->query("UPDATE " . NV_PREFIXLANG . "_" . $module_data . "_province SET weight=" . $weight . " WHERE id=" . (int) $r['id']);
    }
    $db->query("UPDATE " . NV_PREFIXLANG . "_" . $module_data . "_province SET weight=" . $new_weight . " WHERE id=" . $id);

    nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_CHANGE_WEIGHT_PROVINCE', json_encode($row, JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
    $nv_Cache->delMod($module_name);
    nv_htmlOutput('OK_' . $id);
}

/* ======================== AJAX: đổi trạng thái (status) ======================== */
if ($nv_Request->get_title('changestatus', 'post', '') === NV_CHECK_SESSION) {
    $id  = $nv_Request->get_absint('id', 'post', 0);
    $row = $db->query("SELECT * FROM " . NV_PREFIXLANG . "_" . $module_data . "_province WHERE id=" . $id)->fetch();
    if (empty($row)) {
        nv_htmlOutput('NO_' . $id);
    }

    $status = empty($row['status']) ? 1 : 0;
    $db->query("UPDATE " . NV_PREFIXLANG . "_" . $module_data . "_province SET status=" . $status . ", last_time=" . NV_CURRENTTIME . " WHERE id=" . $id);

    nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_CHANGE_STATUS_PROVINCE', json_encode($row, JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
    $nv_Cache->delMod($module_name);
    nv_htmlOutput('OK');
}

/* ============================= AJAX: xoá ============================= */
if ($nv_Request->get_title('delete', 'post', '') === NV_CHECK_SESSION) {
    $id  = $nv_Request->get_absint('id', 'post', 0);
    $row = $db->query("SELECT * FROM " . NV_PREFIXLANG . "_" . $module_data . "_province WHERE id=" . $id)->fetch();
    if (empty($row)) {
        nv_htmlOutput('NO_' . $id);
    }

    // Chặn xoá nếu còn chi nhánh thuộc tỉnh này
    $has_child = (int) $db->query("SELECT COUNT(*) FROM " . NV_PREFIXLANG . "_" . $module_data . "_locations WHERE id_province=" . $id)->fetchColumn();
    if ($has_child > 0) {
        nv_htmlOutput('HAS_CHILD_' . $id);
    }

    $db->query("DELETE FROM " . NV_PREFIXLANG . "_" . $module_data . "_province WHERE id=" . $id);

    nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_DELETE_PROVINCE', json_encode($row, JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
    $nv_Cache->delMod($module_name);
    nv_htmlOutput('OK');
}

/* ============================= Giao diện ============================= */
$array = $error = [];
$is_edit = $is_submit_form = false;

$id = $nv_Request->get_absint('id', 'get', 0);

if (!empty($id)) {
    $array = $db->query("SELECT * FROM " . NV_PREFIXLANG . "_" . $module_data . "_province WHERE id=" . $id)->fetch();
    if (empty($array)) {
        nv_info_die($lang_global['error_404_title'], $lang_global['error_404_title'], $lang_global['error_404_content']);
    }
    $is_edit     = true;
    $caption     = $lang_module['province_edit'];
    $form_action = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;'
        . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=' . $op . '&amp;id=' . $id;
} else {
    $array = [
        'id'     => 0,
        'title'  => '',
        'alias'  => '',
        'status' => 1
    ];
    $caption     = $lang_module['province_add'];
    $form_action = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;'
        . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=' . $op;
}

/* ============================= Lưu form ============================= */
if ($nv_Request->get_title('save', 'post', '') === NV_CHECK_SESSION) {
    $is_submit_form  = true;

    $array['title']  = nv_substr($nv_Request->get_title('title', 'post', ''), 0, 190);
    $array['alias']  = nv_substr($nv_Request->get_title('alias', 'post', ''), 0, 190);
    $array['status'] = $nv_Request->get_int('status', 'post', 1);

    $array['alias'] = empty($array['alias']) ? change_alias($array['title']) : change_alias($array['alias']);

    if (empty($array['title'])) {
        $error[] = $lang_module['province_error_title'];
    } else {
        $sql = "SELECT id FROM " . NV_PREFIXLANG . "_" . $module_data . "_province WHERE alias = :alias" . ($id ? " AND id != {$id}" : "");
        $sth = $db->prepare($sql);
        $sth->bindParam(':alias', $array['alias'], PDO::PARAM_STR);
        $sth->execute();
        if ($sth->fetchColumn()) {
            $error[] = $lang_module['province_error_exists'];
        }
    }

    if (empty($error)) {
        if (!$id) {
            $weight = (int) $db->query("SELECT MAX(weight) FROM " . NV_PREFIXLANG . "_" . $module_data . "_province")->fetchColumn() + 1;

            $sql = "INSERT INTO " . NV_PREFIXLANG . "_" . $module_data . "_province (title, alias, weight, status, last_time)
                    VALUES (:title, :alias, :weight, :status, " . NV_CURRENTTIME . ")";
            $data_insert = [
                'title'  => $array['title'],
                'alias'  => $array['alias'],
                'weight' => $weight,
                'status' => (int) $array['status']
            ];
            $new_id = $db->insert_id($sql, 'id', $data_insert);

            if ($new_id) {
                $nv_Cache->delMod($module_name);
                nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_ADD_PROVINCE', json_encode($array, JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
                nv_redirect_location(NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA
                    . '&' . NV_NAME_VARIABLE . '=' . $module_name . '&' . NV_OP_VARIABLE . '=' . $op);
            } else {
                $error[] = $lang_module['errorsave'];
            }
        } else {
            $sql = "UPDATE " . NV_PREFIXLANG . "_" . $module_data . "_province SET
                        title = :title,
                        alias = :alias,
                        status = :status,
                        last_time = " . NV_CURRENTTIME . "
                    WHERE id = " . $id;
            $stmt = $db->prepare($sql);
            $stmt->bindParam(':title', $array['title'], PDO::PARAM_STR);
            $stmt->bindParam(':alias', $array['alias'], PDO::PARAM_STR);
            $stmt->bindParam(':status', $array['status'], PDO::PARAM_INT);
            $stmt->execute();

            $nv_Cache->delMod($module_name);
            nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_EDIT_PROVINCE', json_encode($array, JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
            nv_redirect_location(NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA
                . '&' . NV_NAME_VARIABLE . '=' . $module_name . '&' . NV_OP_VARIABLE . '=' . $op);
        }
    }
}

/* =========================== Danh sách hiển thị =========================== */
$sql = "SELECT * FROM " . NV_PREFIXLANG . "_" . $module_data . "_province ORDER BY weight ASC";
$rows = $db->query($sql)->fetchAll();
$num  = sizeof($rows);

$xtpl = new XTemplate('provinces.tpl', NV_ROOTDIR . '/themes/' . $global_config['module_theme'] . '/modules/' . $module_file);
$xtpl->assign('LANG', $lang_module);
$xtpl->assign('GLANG', $lang_global);
$xtpl->assign('CAPTION', $caption);
$xtpl->assign('FORM_ACTION', $form_action);
$xtpl->assign('DATA', $array);

foreach ($rows as $row) {
    $row['url_edit'] = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA
        . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=provinces&amp;id=' . $row['id'];

    $row['url_locations'] = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA
        . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=locations&amp;id_province=' . $row['id'];

    $row['status_render'] = empty($row['status']) ? '' : ' checked="checked"';

    for ($i = 1; $i <= $num; ++$i) {
        $xtpl->assign('WEIGHT', [
            'w' => $i,
            'selected' => ($i == $row['weight']) ? ' selected="selected"' : ''
        ]);
        $xtpl->parse('main.loop.weight');
    }

    $xtpl->assign('ROW', $row);
    $xtpl->parse('main.loop');
}

if (empty($array['alias'])) {
    $xtpl->parse('main.getalias');
}

if (!empty($error)) {
    $xtpl->assign('ERROR', implode('<br />', $error));
    $xtpl->parse('main.error');
}

if (!$is_edit) {
    $xtpl->parse('main.add_btn');
}

if ($is_submit_form or $is_edit) {
    $xtpl->parse('main.scroll');
}

$xtpl->parse('main');
$contents = $xtpl->text('main');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
