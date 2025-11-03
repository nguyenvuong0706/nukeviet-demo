<?php

/**
 * @Project Module Nukeviet 4.x
 * @Author DuongPhung (phungdt@vinades.vn)
 * @License GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_SMARTSCHEDULER_ADMIN')) {
    die('Stop!!!');
}

$page_title = $lang_module['services_manager'] ?? 'Services Manager';

/* ======================== FILTER ======================== */
$filter_keyword  = nv_substr($nv_Request->get_title('q', 'get', ''), 0, 120);

/* ======================== SORTING ======================== */
$sort_by  = $nv_Request->get_title('sort_by', 'get', 'weight');
$sort_dir = strtolower($nv_Request->get_title('sort_dir', 'get', 'asc')) === 'desc' ? 'desc' : 'asc';

$sort_map = [
    'weight'   => 'S.weight',
    'name'     => 'S.name',
    'price'    => 'S.price',
    'duration' => 'S.duration_min',
    'id'       => 'S.id'
];
$sort_col = isset($sort_map[$sort_by]) ? $sort_map[$sort_by] : 'S.weight';

$filter_action = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA
               . '&' . NV_NAME_VARIABLE . '=' . $module_name
               . '&' . NV_OP_VARIABLE . '=' . $op;

$list_action   = $filter_action
               . ($filter_keyword !== '' ? ('&q=' . urlencode($filter_keyword)) : '');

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

/* ======================== AJAX: CHANGE WEIGHT ======================== */
if ($nv_Request->get_title('changeweight', 'post', '') === NV_CHECK_SESSION) {
    $id         = $nv_Request->get_absint('id', 'post', 0);
    $new_weight = $nv_Request->get_absint('new_weight', 'post', 0);

    $row = $db->query("SELECT * FROM " . NV_PREFIXLANG . "_" . $module_data . "_services WHERE id=" . $id)->fetch();
    if (empty($row) || empty($new_weight)) {
        nv_htmlOutput('NO_' . $id);
    }

    try {
        $db->beginTransaction();

        $total = (int)$db->query("SELECT COUNT(*) FROM " . NV_PREFIXLANG . "_" . $module_data . "_services")->fetchColumn();
        if ($new_weight < 1) $new_weight = 1;
        if ($new_weight > $total) $new_weight = $total;

        // Lấy tất cả id theo weight, đưa $id vào vị trí $new_weight
        $stmt = $db->query("SELECT id FROM " . NV_PREFIXLANG . "_" . $module_data . "_services ORDER BY weight ASC, id ASC");
        $ids  = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $ids  = array_map('intval', $ids);
        $ids  = array_values(array_diff($ids, [$id]));
        array_splice($ids, $new_weight - 1, 0, [$id]);

        $up = $db->prepare("UPDATE " . NV_PREFIXLANG . "_" . $module_data . "_services SET weight=:w WHERE id=:id");
        $w  = 0;
        foreach ($ids as $idv) {
            $w++;
            $up->bindValue(':w',  $w,   PDO::PARAM_INT);
            $up->bindValue(':id', $idv, PDO::PARAM_INT);
            $up->execute();
        }

        $db->commit();
        nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_SVC_WEIGHT', json_encode(['id' => $id, 'weight' => $new_weight], JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
        $nv_Cache->delMod($module_name);
        nv_htmlOutput('OK_' . $id);
    } catch (Throwable $e) {
        if ($db->inTransaction()) $db->rollBack();
        nv_htmlOutput('NO_' . $id);
    }
}

/* ======================== AJAX: DELETE ONE ======================== */
if ($nv_Request->get_title('delete', 'post', '') === NV_CHECK_SESSION) {
    $id  = $nv_Request->get_absint('id', 'post', 0);
    $row = $db->query("SELECT * FROM " . NV_PREFIXLANG . "_" . $module_data . "_services WHERE id=" . $id)->fetch();
    if (empty($row)) {
        nv_htmlOutput('NO_' . $id);
    }

    // Chặn xoá nếu còn appointment
    $has_appt = 0;
    try {
        $has_appt = (int)$db->query("SELECT COUNT(*) FROM " . NV_PREFIXLANG . "_" . $module_data . "_appointments WHERE service_id=" . $id)->fetchColumn();
    } catch (Throwable $e) {
        $has_appt = 0;
    }
    if ($has_appt > 0) {
        nv_htmlOutput('HAS_APPOINTMENT_' . $id);
    }

    try {
        $db->beginTransaction();

        // Xoá
        $del = $db->prepare("DELETE FROM " . NV_PREFIXLANG . "_" . $module_data . "_services WHERE id=:id");
        $del->bindValue(':id', $id, PDO::PARAM_INT);
        $del->execute();

        // Re-pack weight
        $stmt = $db->query("SELECT id FROM " . NV_PREFIXLANG . "_" . $module_data . "_services ORDER BY weight ASC, id ASC");
        $ids  = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $up   = $db->prepare("UPDATE " . NV_PREFIXLANG . "_" . $module_data . "_services SET weight=:w WHERE id=:id");
        $w    = 0;
        foreach ($ids as $idv) {
            $w++;
            $up->bindValue(':w',  $w,   PDO::PARAM_INT);
            $up->bindValue(':id', (int)$idv, PDO::PARAM_INT);
            $up->execute();
        }

        $db->commit();

        nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_SVC_DELETE', json_encode($row, JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
        $nv_Cache->delMod($module_name);
        nv_htmlOutput('OK');
    } catch (Throwable $e) {
        if ($db->inTransaction()) $db->rollBack();
        nv_htmlOutput('NO_' . $id);
    }
}

/* ======================== AJAX: BULK DELETE ======================== */
if ($nv_Request->get_title('bulkdelete', 'post', '') === NV_CHECK_SESSION) {
    $ids_input = $nv_Request->get_title('ids', 'post', '');
    $ids_arr   = [];
    if ($ids_input !== '') {
        foreach (explode(',', $ids_input) as $v) {
            $v = (int) trim($v);
            if ($v > 0) $ids_arr[] = $v;
        }
    } else {
        $ids_arr = array_map('intval', (array) $nv_Request->get_array('ids', 'post', []));
        $ids_arr = array_values(array_filter($ids_arr, function($v){ return $v > 0; }));
    }
    $ids_arr = array_values(array_unique($ids_arr));

    $result = ['ok' => true, 'deleted' => [], 'blocked' => [], 'notfound' => []];

    if (empty($ids_arr)) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'msg' => 'NO_IDS'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ids tồn tại
    $in = implode(',', $ids_arr);
    $stmt = $db->query("SELECT id FROM " . NV_PREFIXLANG . "_" . $module_data . "_services WHERE id IN ($in)");
    $exists = [];
    while ($r = $stmt->fetch()) {
        $exists[] = (int)$r['id'];
    }
    $result['notfound'] = array_values(array_diff($ids_arr, $exists));

    // chặn nếu còn appointment
    $blocked = [];
    if (!empty($exists)) {
        try {
            $appt = $db->query("SELECT service_id, COUNT(*) AS c FROM " . NV_PREFIXLANG . "_" . $module_data . "_appointments WHERE service_id IN (" . implode(',', $exists) . ") GROUP BY service_id");
            while ($a = $appt->fetch()) {
                if ((int)$a['c'] > 0) $blocked[] = (int)$a['service_id'];
            }
        } catch (Throwable $e) {
            $blocked = [];
        }
    }
    $result['blocked'] = $blocked;

    $to_delete = array_values(array_diff($exists, $blocked));
    if (!empty($to_delete)) {
        $db->query("DELETE FROM " . NV_PREFIXLANG . "_" . $module_data . "_services WHERE id IN (" . implode(',', $to_delete) . ")");

        // Re-pack weight nhanh
        $stmt = $db->query("SELECT id FROM " . NV_PREFIXLANG . "_" . $module_data . "_services ORDER BY weight ASC, id ASC");
        $ids  = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $up   = $db->prepare("UPDATE " . NV_PREFIXLANG . "_" . $module_data . "_services SET weight=:w WHERE id=:id");
        $w    = 0;
        foreach ($ids as $idv) {
            $w++;
            $up->bindValue(':w',  $w,   PDO::PARAM_INT);
            $up->bindValue(':id', (int)$idv, PDO::PARAM_INT);
            $up->execute();
        }

        $result['deleted'] = $to_delete;
        nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_SVC_BULK_DELETE', json_encode($to_delete, JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
        $nv_Cache->delMod($module_name);
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
    exit;
}

/* ======================== FORM STATE ======================== */
$error = [];
$is_edit = $is_submit_form = false;
$id = $nv_Request->get_absint('id', 'get', 0);

$caption = (!empty($id) ? ($lang_module['service_edit'] ?? 'Edit Service') : ($lang_module['service_add'] ?? 'Add Service'));
if ($filter_keyword !== '') {
    $caption .= ' — “' . $filter_keyword . '”';
}

$base_action = $filter_action
             . ($filter_keyword !== '' ? ('&q=' . urlencode($filter_keyword)) : '');
$form_action = $base_action . ($id ? '&amp;id=' . $id : '');
$form_action .= '&amp;sort_by=' . $sort_by . '&amp;sort_dir=' . $sort_dir;

/* ======================== LOAD DATA (EDIT/INSERT) ======================== */
if (!empty($id)) {
    $array = $db->query("SELECT * FROM " . NV_PREFIXLANG . "_" . $module_data . "_services WHERE id=" . $id)->fetch();
    if (empty($array)) {
        nv_info_die($lang_global['error_404_title'], $lang_global['error_404_title'], $lang_global['error_404_content']);
    }
    $is_edit = true;
} else {
    $array = [
        'id'           => 0,
        'name'         => '',
        'price'        => 0,
        'duration_min' => 30
    ];
}

/* ======================== SAVE FORM ======================== */
if ($nv_Request->get_title('save', 'post', '') === NV_CHECK_SESSION) {
    $is_submit_form = true;

    $array['name']         = nv_substr($nv_Request->get_title('name', 'post', ''), 0, 120);
    $array['price']        = $nv_Request->get_absint('price', 'post', 0);
    $array['duration_min'] = $nv_Request->get_absint('duration_min', 'post', 30);

    // Validate
    if (empty($array['name'])) {
        $error[] = $lang_module['service_error_name'] ?? 'Name is required.';
    }
    if ($array['price'] < 0) {
        $error[] = $lang_module['service_error_price'] ?? 'Price must be >= 0.';
    }
    if ($array['duration_min'] < 5 || $array['duration_min'] > 480) {
        $error[] = $lang_module['service_error_duration_range'] ?? 'Duration must be between 5 and 480 minutes.';
    } elseif ($array['duration_min'] % 5 !== 0) {
        $error[] = $lang_module['service_error_duration_step'] ?? 'Duration must be a multiple of 5.';
    }

    if (empty($error)) {
        if (!$id) {
            $weight = (int)$db->query("SELECT IFNULL(MAX(weight),0)+1 FROM " . NV_PREFIXLANG . "_" . $module_data . "_services")->fetchColumn();

            $sql = "INSERT INTO " . NV_PREFIXLANG . "_" . $module_data . "_services
                       (name, price, duration_min, weight)
                    VALUES
                       (:name, :price, :duration_min, :weight)";
            $data_insert = [
                'name'         => $array['name'],
                'price'        => $array['price'],
                'duration_min' => $array['duration_min'],
                'weight'       => $weight
            ];
            $new_id = $db->insert_id($sql, 'id', $data_insert);

            if ($new_id) {
                $nv_Cache->delMod($module_name);
                nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_SVC_ADD', json_encode($array, JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
                nv_redirect_location($base_action . '&sort_by=' . $sort_by . '&sort_dir=' . $sort_dir);
            } else {
                $error[] = $lang_module['errorsave'];
            }
        } else {
            $sql = "UPDATE " . NV_PREFIXLANG . "_" . $module_data . "_services SET
                        name=:name,
                        price=:price,
                        duration_min=:duration_min
                    WHERE id = " . (int)$id;
            $stmt = $db->prepare($sql);
            $stmt->bindParam(':name', $array['name'], PDO::PARAM_STR);
            $stmt->bindParam(':price', $array['price'], PDO::PARAM_INT);
            $stmt->bindParam(':duration_min', $array['duration_min'], PDO::PARAM_INT);
            $stmt->execute();

            $nv_Cache->delMod($module_name);
            nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_SVC_EDIT', json_encode($array, JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
            nv_redirect_location($base_action . '&sort_by=' . $sort_by . '&sort_dir=' . $sort_dir);
        }
    }
}

/* ======================== PAGINATION & LIST ======================== */
$per_page = 10;
$page     = $nv_Request->get_absint('page', 'get', 1);

$base_url = $filter_action
          . ($filter_keyword !== '' ? ('&q=' . urlencode($filter_keyword)) : '')
          . '&sort_by=' . $sort_by . '&sort_dir=' . $sort_dir;

$where  = [];
$params = [];
if ($filter_keyword !== '') {
    $where[] = "S.name LIKE :kw";
    $params[':kw'] = '%' . $filter_keyword . '%';
}

$sql_count = "SELECT COUNT(*) FROM " . NV_PREFIXLANG . "_" . $module_data . "_services S"
           . ($where ? (" WHERE " . implode(' AND ', $where)) : "");
$stm_count = $db->prepare($sql_count);
$stm_count->execute($params);
$total = (int)$stm_count->fetchColumn();

if ($total > 0 && ($page - 1) * $per_page >= $total) {
    $page = max(1, (int)ceil($total / $per_page));
}
$offset = ($page - 1) * $per_page;

$sql_list = "SELECT S.* FROM " . NV_PREFIXLANG . "_" . $module_data . "_services S"
          . ($where ? (" WHERE " . implode(' AND ', $where)) : "")
          . " ORDER BY " . $sort_col . " " . strtoupper($sort_dir) . ", S.weight ASC, S.id ASC
              LIMIT :limit OFFSET :offset";
$stmt = $db->prepare($sql_list);
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v, is_int($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$stmt->bindValue(':limit',  $per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset,   PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

/* ======================== RENDER ======================== */
$xtpl = new XTemplate('services.tpl', NV_ROOTDIR . '/themes/' . $global_config['module_theme'] . '/modules/' . $module_file);

$xtpl->assign('LANG', $lang_module);
$xtpl->assign('GLANG', $lang_global);
$xtpl->assign('CAPTION', $caption);
$xtpl->assign('FILTER_ACTION', $filter_action);
$xtpl->assign('FILTER_KEYWORD', $filter_keyword);
$xtpl->assign('NV_LANG_VARIABLE', NV_LANG_VARIABLE);
$xtpl->assign('NV_LANG_DATA', NV_LANG_DATA);
$xtpl->assign('NV_NAME_VARIABLE', NV_NAME_VARIABLE);
$xtpl->assign('MODULE_NAME', $module_name);
$xtpl->assign('NV_OP_VARIABLE', NV_OP_VARIABLE);
$xtpl->assign('OP_NAME', $op);
$xtpl->assign('NV_CHECK_SESSION', NV_CHECK_SESSION);

$xtpl->assign('FORM_ACTION', $form_action);
$xtpl->assign('DATA', $array);

/* Sort URLs + Icons */
$xtpl->assign('SORT', [
    'WEIGHT_URL'  => $buildSortUrl('weight'),
    'NAME_URL'    => $buildSortUrl('name'),
    'PRICE_URL'   => $buildSortUrl('price'),
    'DURA_URL'    => $buildSortUrl('duration'),
    'ID_URL'      => $buildSortUrl('id'),

    'WEIGHT_ICON' => $activeIcon('weight', $sort_by, $sort_dir, $iconAsc, $iconDesc, $iconNeutral),
    'NAME_ICON'   => $activeIcon('name', $sort_by, $sort_dir, $iconAsc, $iconDesc, $iconNeutral),
    'PRICE_ICON'  => $activeIcon('price', $sort_by, $sort_dir, $iconAsc, $iconDesc, $iconNeutral),
    'DURA_ICON'   => $activeIcon('duration', $sort_by, $sort_dir, $iconAsc, $iconDesc, $iconNeutral),
    'ID_ICON'     => $activeIcon('id', $sort_by, $sort_dir, $iconAsc, $iconDesc, $iconNeutral),
]);

foreach ($rows as $row) {
    $row['url_edit'] = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA
        . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=services&amp;id=' . $row['id']
        . ($filter_keyword !== '' ? ('&amp;q=' . urlencode($filter_keyword)) : '')
        . '&amp;sort_by=' . $sort_by . '&amp;sort_dir=' . $sort_dir;

    for ($i = 1; $i <= max(1, $total); ++$i) {
        $xtpl->assign('WEIGHT', [
            'w' => $i,
            'selected' => ($i == $row['weight']) ? ' selected="selected"' : ''
        ]);
        $xtpl->parse('main.loop.weight');
    }

    $row['price_f'] = number_format((int)$row['price'], 0, ',', '.'); // VND

    $xtpl->assign('ROW', $row);
    $xtpl->parse('main.loop');
}

/* Pagination */
$generate_page = nv_generate_page($base_url, $total, $per_page, $page);
if (!empty($generate_page)) {
    $xtpl->assign('GENERATE_PAGE', $generate_page);
    $xtpl->parse('main.generate_page');
}

if (!empty($error)) {
    $xtpl->assign('ERROR', implode('<br />', $error));
    $xtpl->parse('main.error');
}

if (!$is_edit) {
    $xtpl->parse('main.add_btn');
}

$xtpl->parse('main.filter');

if ($is_submit_form or $is_edit) {
    $xtpl->parse('main.scroll');
}

$xtpl->parse('main');
$contents = $xtpl->text('main');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
