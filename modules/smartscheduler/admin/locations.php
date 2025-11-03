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

$page_title = $lang_module['location_manager'];

$filter_province = $nv_Request->get_absint('id_province', 'get', 0);
$filter_keyword  = nv_substr($nv_Request->get_title('q', 'get', ''), 0, 120);
/* ===== Sorting (GET): sort_by, sort_dir ===== */
$sort_by  = $nv_Request->get_title('sort_by', 'get', 'weight');
$sort_dir = strtolower($nv_Request->get_title('sort_dir', 'get', 'asc')) === 'desc' ? 'desc' : 'asc';

/* Map cột có thể sắp xếp -> tên cột SQL */
$sort_map = [
    'weight'   => 'L.weight',
    'name'     => 'L.name',
    'province' => 'P.title',
    'id'       => 'L.id'
];
$sort_col = isset($sort_map[$sort_by]) ? $sort_map[$sort_by] : 'L.weight';

/* Build list_action giữ nguyên filter hiện tại */
$list_action = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA
    . '&' . NV_NAME_VARIABLE . '=' . $module_name
    . '&' . NV_OP_VARIABLE . '=' . $op
    . ($filter_province ? ('&id_province=' . $filter_province) : '')
    . ($filter_keyword !== '' ? ('&q=' . urlencode($filter_keyword)) : '');

/* Hàm tạo URL sort cho từng cột */
$buildSortUrl = function($col) use ($list_action, $sort_by, $sort_dir) {
    $next_dir = ($sort_by === $col && $sort_dir === 'asc') ? 'desc' : 'asc';
    return $list_action . '&sort_by=' . $col . '&sort_dir=' . $next_dir;
};

/* Icon */
$iconNeutral = '<i class="fa fa-sort-asc text-muted" aria-hidden="true"></i> <i class="fa fa-sort-desc text-muted" aria-hidden="true"></i>';
$iconAsc     = '<i class="fa fa-sort-asc text-primary" aria-hidden="true"></i> <i class="fa fa-sort-desc text-muted" aria-hidden="true"></i>';
$iconDesc    = '<i class="fa fa-sort-asc text-muted" aria-hidden="true"></i> <i class="fa fa-sort-desc text-primary" aria-hidden="true"></i>';

$activeIcon = function($col, $sort_by, $sort_dir, $iconAsc, $iconDesc, $iconNeutral) {
    if ($col !== $sort_by) return $iconNeutral;
    return ($sort_dir === 'asc') ? $iconAsc : $iconDesc;
};

/* ------------------- AJAX: Xóa hình ------------------- */
if ($nv_Request->get_title('delimg', 'post', '') === NV_CHECK_SESSION) {
    $imgid = $nv_Request->get_absint('imgid', 'post', 0);
    $img = $db->query("SELECT * FROM " . NV_PREFIXLANG . "_" . $module_data . "_images WHERE id=" . $imgid)->fetch();

    if ($img) {
        $db->query("DELETE FROM " . NV_PREFIXLANG . "_" . $module_data . "_images WHERE id=" . $imgid);
        $filepath = NV_ROOTDIR . str_replace(NV_BASE_SITEURL, '/', $img['image']);
        if (is_file($filepath)) @unlink($filepath);
        nv_insert_logs(NV_LANG_DATA, $module_name, 'DELETE_LOCATION_IMAGE', json_encode($img, JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
        nv_htmlOutput('OK');
    } else {
        nv_htmlOutput('NO');
    }
}

/* ======================== AJAX: đổi thứ tự (weight) ======================== */
if ($nv_Request->get_title('changeweight', 'post', '') === NV_CHECK_SESSION) {
    $id         = $nv_Request->get_absint('id', 'post', 0);
    $new_weight = $nv_Request->get_absint('new_weight', 'post', 0);

    $row = $db->query("SELECT * FROM " . NV_PREFIXLANG . "_" . $module_data . "_locations WHERE id=" . $id)->fetch();
    if (empty($row) || empty($new_weight)) {
        nv_htmlOutput('NO_' . $id);
    }

    $result = $db->query("SELECT id FROM " . NV_PREFIXLANG . "_" . $module_data . "_locations WHERE id!=" . $id . " ORDER BY weight ASC");
    $weight = 0;
    while ($r = $result->fetch()) {
        ++$weight;
        if ($weight == $new_weight) {
            ++$weight;
        }
        $db->query("UPDATE " . NV_PREFIXLANG . "_" . $module_data . "_locations SET weight=" . $weight . " WHERE id=" . (int)$r['id']);
    }
    $db->query("UPDATE " . NV_PREFIXLANG . "_" . $module_data . "_locations SET weight=" . $new_weight . " WHERE id=" . $id);

    nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_CHANGE_WEIGHT_LOCATION', json_encode($row, JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
    $nv_Cache->delMod($module_name);
    nv_htmlOutput('OK_' . $id);
}

/* ============================= AJAX: xoá 1 ============================= */
if ($nv_Request->get_title('delete', 'post', '') === NV_CHECK_SESSION) {
    $id  = $nv_Request->get_absint('id', 'post', 0);
    $row = $db->query("SELECT * FROM " . NV_PREFIXLANG . "_" . $module_data . "_locations WHERE id=" . $id)->fetch();
    if (empty($row)) {
        nv_htmlOutput('NO_' . $id);
    }

    // Nếu có bảng appointments thì chặn xoá khi còn lịch
    $has_appt = 0;
    try {
        $has_appt = (int)$db->query("SELECT COUNT(*) FROM " . NV_PREFIXLANG . "_" . $module_data . "_appointments WHERE location_id=" . $id)->fetchColumn();
    } catch (Throwable $e) {
        $has_appt = 0;
    }
    if ($has_appt > 0) {
        nv_htmlOutput('HAS_APPOINTMENT_' . $id);
    }

    // Xoá location
    $db->query("DELETE FROM " . NV_PREFIXLANG . "_" . $module_data . "_locations WHERE id=" . (int)$id);

    // Xóa toàn bộ hình ảnh liên quan
    $imgs = $db->query("SELECT image FROM " . NV_PREFIXLANG . "_" . $module_data . "_images
                        WHERE type='location' AND item_id=" . (int)$id)->fetchAll();
    foreach ($imgs as $img) {
        $old_path = NV_ROOTDIR . str_replace(NV_BASE_SITEURL, '/', $img['image']);
        if (is_file($old_path)) {
            @unlink($old_path);
        }
    }
    $db->query("DELETE FROM " . NV_PREFIXLANG . "_" . $module_data . "_images
                WHERE type='location' AND item_id=" . (int)$id);

    // Giảm đếm cho tỉnh tương ứng
    if (!empty($row['id_province'])) {
        $db->query("UPDATE " . NV_PREFIXLANG . "_" . $module_data . "_province
                    SET num_locations = GREATEST(num_locations - 1, 0)
                    WHERE id = " . (int)$row['id_province']);
    }

    nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_DELETE_LOCATION', json_encode($row, JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
    $nv_Cache->delMod($module_name);
    nv_htmlOutput('OK');
}

/* ============================= AJAX: xoá hàng loạt ============================= */
if ($nv_Request->get_title('bulkdelete', 'post', '') === NV_CHECK_SESSION) {
    // Nhận ids dạng "1,2,3" hoặc mảng ids[]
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

    $result = [
        'ok'        => true,
        'deleted'   => [],
        'blocked'   => [], // còn appointment
        'notfound'  => []
    ];

    if (empty($ids_arr)) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'msg' => 'NO_IDS'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Lọc id tồn tại
    $in = implode(',', $ids_arr);
    $stmt = $db->query("SELECT id FROM " . NV_PREFIXLANG . "_" . $module_data . "_locations WHERE id IN ($in)");
    $exists = [];
    while ($r = $stmt->fetch()) {
        $exists[] = (int)$r['id'];
    }
    $notfound = array_values(array_diff($ids_arr, $exists));
    $result['notfound'] = $notfound;

    // Kiểm tra appointment chặn xoá
    $blocked = [];
    if (!empty($exists)) {
        try {
            $appt = $db->query("SELECT location_id, COUNT(*) AS c FROM " . NV_PREFIXLANG . "_" . $module_data . "_appointments WHERE location_id IN (" . implode(',', $exists) . ") GROUP BY location_id");
            while ($a = $appt->fetch()) {
                if ((int)$a['c'] > 0) $blocked[] = (int)$a['location_id'];
            }
        } catch (Throwable $e) {
            $blocked = []; // nếu bảng không tồn tại thì coi như không chặn
        }
    }
    $result['blocked'] = $blocked;

    // Những id có thể xoá
    $to_delete = array_values(array_diff($exists, $blocked));
    if (!empty($to_delete)) {
        // Map province_id -> số lượng bị xoá
        $map_counts = [];
        $stmtMap = $db->query("SELECT id_province, COUNT(*) AS c
                               FROM " . NV_PREFIXLANG . "_" . $module_data . "_locations
                               WHERE id IN (" . implode(',', $to_delete) . ")
                               GROUP BY id_province");
        while ($m = $stmtMap->fetch()) {
            $pid = (int)$m['id_province'];
            $cnt = (int)$m['c'];
            if ($pid > 0 && $cnt > 0) {
                $map_counts[$pid] = ($map_counts[$pid] ?? 0) + $cnt;
            }
        }

        // Xoá
        $db->query("DELETE FROM " . NV_PREFIXLANG . "_" . $module_data . "_locations WHERE id IN (" . implode(',', $to_delete) . ")");
        // Xóa toàn bộ hình ảnh liên quan đến các chi nhánh bị xóa
        $in_del = implode(',', $to_delete);
        $imgs = $db->query("SELECT image FROM " . NV_PREFIXLANG . "_" . $module_data . "_images
                            WHERE type='location' AND item_id IN (" . $in_del . ")")->fetchAll();
        foreach ($imgs as $img) {
            $old_path = NV_ROOTDIR . str_replace(NV_BASE_SITEURL, '/', $img['image']);
            if (is_file($old_path)) {
                @unlink($old_path);
            }
        }
        $db->query("DELETE FROM " . NV_PREFIXLANG . "_" . $module_data . "_images
                    WHERE type='location' AND item_id IN (" . $in_del . ")");

        // Cập nhật num_locations cho các tỉnh
        foreach ($map_counts as $pid => $cnt) {
            $db->query("UPDATE " . NV_PREFIXLANG . "_" . $module_data . "_province
                        SET num_locations = GREATEST(num_locations - " . $cnt . ", 0)
                        WHERE id = " . (int)$pid);
        }

        $result['deleted'] = $to_delete;

        nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_BULK_DELETE_LOCATION', json_encode($to_delete, JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
        $nv_Cache->delMod($module_name);
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
    exit;
}

/* ============================= Giao diện ============================= */
$array = $error = [];
$is_edit = $is_submit_form = false;
$id = $nv_Request->get_absint('id', 'get', 0);

$caption = (!empty($id)) ? $lang_module['location_edit'] : $lang_module['location_add'];
if ($filter_province > 0) {
    $pname = $db->query("SELECT title FROM " . NV_PREFIXLANG . "_" . $module_data . "_province WHERE id=" . $filter_province)->fetchColumn();
    if (!empty($pname)) {
        $caption .= ' — ' . $pname;
    }
}
if ($filter_keyword !== '') {
    $caption .= ' — “' . $filter_keyword . '”';
}

$filter_action = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name . '&' . NV_OP_VARIABLE . '=' . $op;
$base_action   = $filter_action
               . ($filter_province ? ('&id_province=' . $filter_province) : '')
               . ($filter_keyword !== '' ? ('&q=' . urlencode($filter_keyword)) : '');

/* --------- Phân trang --------- */
$per_page = 10; // tuỳ chỉnh
$page = $nv_Request->get_absint('page', 'get', 1);
$base_url = $filter_action
          . ($filter_province ? ('&id_province=' . $filter_province) : '')
          . ($filter_keyword !== '' ? ('&q=' . urlencode($filter_keyword)) : '')
          . '&sort_by=' . $sort_by . '&sort_dir=' . $sort_dir;

/* --------- Lấy dữ liệu cho form (edit/insert) --------- */
if (!empty($id)) {
    $array = $db->query("SELECT * FROM " . NV_PREFIXLANG . "_" . $module_data . "_locations WHERE id=" . $id)->fetch();
    if (empty($array)) {
        nv_info_die($lang_global['error_404_title'], $lang_global['error_404_title'], $lang_global['error_404_content']);
    }
    $is_edit     = true;
    $form_action = $base_action . '&amp;id=' . $id;
} else {
    $array = [
        'id'           => 0,
        'name'         => '',
        'address'      => '',
        'open_hour'    => 8,
        'close_hour'   => 21,
        'slot_minutes' => 30,
        'id_province'  => ($filter_province > 0 ? $filter_province : 0)
    ];
    $form_action = $base_action;
}
$form_action = $base_action . ($id ? '&amp;id=' . $id : '');
$form_action .= '&amp;sort_by=' . $sort_by . '&amp;sort_dir=' . $sort_dir;

/* ============================= Lưu form ============================= */
$id = $nv_Request->get_int('id', 'post,get', 0);
$is_edit = $id > 0;
if ($nv_Request->get_title('save', 'post', '') === NV_CHECK_SESSION) {
    $is_submit_form = true;

    $array['name']         = nv_substr($nv_Request->get_title('name', 'post', ''), 0, 120);
    $array['address']      = nv_substr($nv_Request->get_title('address', 'post', ''), 0, 255);
    $array['open_hour']    = $nv_Request->get_absint('open_hour', 'post', 8);
    $array['close_hour']   = $nv_Request->get_absint('close_hour', 'post', 21);
    $array['slot_minutes'] = $nv_Request->get_absint('slot_minutes', 'post', 30);
    $array['id_province']  = $nv_Request->get_absint('id_province', 'post', 0);

    // Nhận danh sách dịch vụ (nhiều)
    $service_ids = array_map('intval', (array)$nv_Request->get_array('service_ids', 'post', []));
    $service_ids = array_values(array_unique(array_filter($service_ids)));

    // Validate
    if (empty($array['name'])) {
        $error[] = $lang_module['location_error_name'];
    }
    if ($array['open_hour'] < 0 || $array['open_hour'] > 23) {
        $error[] = $lang_module['location_error_open'];
    }
    if ($array['close_hour'] < 0 || $array['close_hour'] > 23) {
        $error[] = $lang_module['location_error_close'];
    }
    if ($array['open_hour'] >= $array['close_hour']) {
        $error[] = $lang_module['location_error_time_range'];
    }

    // Province tồn tại?
    if ($array['id_province'] > 0) {
        $exists_prov = (int)$db->query("SELECT COUNT(*) FROM " . NV_PREFIXLANG . "_" . $module_data . "_province WHERE id=" . (int)$array['id_province'])->fetchColumn();
        if (!$exists_prov) {
            $array['id_province'] = 0;
        }
    } else {
        // Nếu chưa chọn trong form mà đang lọc theo tỉnh -> gán theo filter (chỉ khi thêm mới)
        if (!$id && $filter_province > 0) {
            $array['id_province'] = $filter_province;
        }
    }

    // (Tuỳ chọn) lọc lại các service_ids hợp lệ theo bảng services
    if (!empty($service_ids)) {
        $in_check = implode(',', $service_ids);
        $valid_ids = $db->query("
            SELECT id FROM " . NV_PREFIXLANG . "_" . $module_data . "_services
            WHERE status = 1 AND id IN ($in_check)
        ")->fetchAll(PDO::FETCH_COLUMN);
        $service_ids = array_map('intval', (array)$valid_ids);
    }

    if (empty($error)) {
        if (!$id) {
            $weight = (int)$db->query("SELECT MAX(weight) FROM " . NV_PREFIXLANG . "_" . $module_data . "_locations")->fetchColumn() + 1;

            $sql = "INSERT INTO " . NV_PREFIXLANG . "_" . $module_data . "_locations
                       (name, address, open_hour, close_hour, slot_minutes, id_province, weight)
                    VALUES
                       (:name, :address, :open_hour, :close_hour, :slot_minutes, :id_province, :weight)";
            $data_insert = [
                'name'         => $array['name'],
                'address'      => $array['address'],
                'open_hour'    => $array['open_hour'],
                'close_hour'   => $array['close_hour'],
                'slot_minutes' => $array['slot_minutes'],
                'id_province'  => $array['id_province'],
                'weight'       => $weight
            ];
            $new_id = $db->insert_id($sql, 'id', $data_insert);

            // Xử lý ảnh (xóa đánh dấu - nếu có) — thực tế khối này thường dùng cho edit, giữ nguyên logic cho an toàn
            $delete_images = $nv_Request->get_array('delete_images', 'post', []);
            if (!empty($delete_images)) {
                foreach ($delete_images as $img_id) {
                    $db->query("DELETE FROM " . NV_PREFIXLANG . "_" . $module_data . "_images
                                WHERE id=" . (int)$img_id . " AND type='location' AND item_id=" . $id);
                }
            }

            // Upload ảnh mới (nếu có)
            if (!empty($_FILES['images']['name'][0])) {
                $upload_dir = NV_UPLOADS_REAL_DIR . '/' . $module_upload . '/';
                if (!is_writable($upload_dir)) {
                    die('Không thể ghi vào thư mục: ' . $upload_dir);
                }
                foreach ($_FILES['images']['tmp_name'] as $i => $tmp) {
                    if (is_uploaded_file($tmp)) {
                        $orig     = nv_string_to_filename($_FILES['images']['name'][$i]);
                        $ext      = strtolower(nv_getextension($orig));
                        $newname  = uniqid('loc_', true) . '.' . $ext;
                        $fullpath = $upload_dir . $newname;

                        if (move_uploaded_file($tmp, $fullpath)) {
                            $image_url = NV_BASE_SITEURL . NV_UPLOADS_DIR . '/' . $module_upload . '/' . $newname;
                            $db->query("INSERT INTO " . NV_PREFIXLANG . "_" . $module_data . "_images
                                (type, item_id, image, added_time)
                                VALUES ('location', $new_id, " . $db->quote($image_url) . ", " . NV_CURRENTTIME . ")");
                        }
                    }
                }
            }

            if ($new_id) {
                // Ghi liên kết dịch vụ (nhiều)
                if (!empty($service_ids)) {
                    $values = [];
                    foreach ($service_ids as $sid) {
                        $values[] = '(' . (int)$new_id . ',' . (int)$sid . ')';
                    }
                    $db->query("INSERT INTO " . NV_PREFIXLANG . "_" . $module_data . "_location_services (location_id, service_id)
                                VALUES " . implode(',', $values));
                }

                // Tăng đếm num_locations cho tỉnh
                if ($array['id_province'] > 0) {
                    $db->query("UPDATE " . NV_PREFIXLANG . "_" . $module_data . "_province
                                SET num_locations = num_locations + 1
                                WHERE id = " . (int)$array['id_province']);
                }

                $nv_Cache->delMod($module_name);
                nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_ADD_LOCATION', json_encode($array, JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
                nv_redirect_location($base_action); // quay về list, giữ filter
            } else {
                $error[] = $lang_module['errorsave'];
            }

        } else {
            // Lấy id_province cũ trước khi update
            $old_prov = (int)$db->query("SELECT id_province FROM " . NV_PREFIXLANG . "_" . $module_data . "_locations WHERE id=" . (int)$id)->fetchColumn();
            $sql = "UPDATE " . NV_PREFIXLANG . "_" . $module_data . "_locations SET
                        name=:name,
                        address=:address,
                        open_hour=:open_hour,
                        close_hour=:close_hour,
                        slot_minutes=:slot_minutes,
                        id_province=:id_province
                    WHERE id = " . (int)$id;
            $stmt = $db->prepare($sql);
            $stmt->bindParam(':name', $array['name'], PDO::PARAM_STR);
            $stmt->bindParam(':address', $array['address'], PDO::PARAM_STR);
            $stmt->bindParam(':open_hour', $array['open_hour'], PDO::PARAM_INT);
            $stmt->bindParam(':close_hour', $array['close_hour'], PDO::PARAM_INT);
            $stmt->bindParam(':slot_minutes', $array['slot_minutes'], PDO::PARAM_INT);
            $stmt->bindParam(':id_province', $array['id_province'], PDO::PARAM_INT);
            $stmt->execute();

            // Xoá ảnh đánh dấu
            $delete_images = $nv_Request->get_array('delete_images', 'post', []);
            if (!empty($delete_images)) {
                foreach ($delete_images as $img_id) {
                    $db->query("DELETE FROM " . NV_PREFIXLANG . "_" . $module_data . "_images
                                WHERE id=" . (int)$img_id . " AND type='location' AND item_id=" . $id);
                }
            }

            // Upload ảnh mới
            if (!empty($_FILES['images']['name'][0])) {
                $upload_dir = NV_UPLOADS_REAL_DIR . '/' . $module_upload . '/';
                if (!is_writable($upload_dir)) {
                    die('Không thể ghi vào thư mục: ' . $upload_dir);
                }

                foreach ($_FILES['images']['tmp_name'] as $i => $tmp) {
                    if (is_uploaded_file($tmp)) {
                        $orig     = nv_string_to_filename($_FILES['images']['name'][$i]);
                        $ext      = nv_getextension($orig);
                        $newname  = uniqid('loc_', true) . '.' . $ext;
                        $fullpath = $upload_dir . $newname;

                        if (move_uploaded_file($tmp, $fullpath)) {
                            $image_url = NV_BASE_SITEURL . NV_UPLOADS_DIR . '/' . $module_upload . '/' . $newname;
                            $db->query("INSERT INTO " . NV_PREFIXLANG . "_" . $module_data . "_images
                                (type, item_id, image, added_time)
                                VALUES ('location', $id, " . $db->quote($image_url) . ", " . NV_CURRENTTIME . ")");
                        }
                    }
                }
            }

            // Cập nhật liên kết dịch vụ (xoá cũ, thêm mới)
            $db->beginTransaction();
            $db->query("DELETE FROM " . NV_PREFIXLANG . "_" . $module_data . "_location_services WHERE location_id = " . (int)$id);
            if (!empty($service_ids)) {
                $values = [];
                foreach ($service_ids as $sid) {
                    $values[] = '(' . (int)$id . ',' . (int)$sid . ')';
                }
                $db->query("INSERT INTO " . NV_PREFIXLANG . "_" . $module_data . "_location_services (location_id, service_id)
                            VALUES " . implode(',', $values));
            }
            $db->commit();

            // Cập nhật num_locations nếu đổi tỉnh
            $new_prov = (int)$array['id_province'];
            if ($old_prov !== $new_prov) {
                if ($old_prov > 0) {
                    $db->query("UPDATE " . NV_PREFIXLANG . "_" . $module_data . "_province
                                SET num_locations = GREATEST(num_locations - 1, 0)
                                WHERE id = " . $old_prov);
                }
                if ($new_prov > 0) {
                    $db->query("UPDATE " . NV_PREFIXLANG . "_" . $module_data . "_province
                                SET num_locations = num_locations + 1
                                WHERE id = " . $new_prov);
                }
            }

            $nv_Cache->delMod($module_name);
            nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_EDIT_LOCATION', json_encode($array, JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
            nv_redirect_location($base_action); // quay về list, giữ filter
        }
    }
}

/* ========================== Dữ liệu hiển thị ========================== */
$prov_list = $db->query("SELECT id, title FROM " . NV_PREFIXLANG . "_" . $module_data . "_province WHERE status=1 ORDER BY weight ASC")->fetchAll();
$provinces = [0 => $lang_module['province_select']];
foreach ($prov_list as $p) {
    $provinces[$p['id']] = $p['title'];
}

$sql_list = "SELECT L.*, P.title AS province_title FROM " . NV_PREFIXLANG . "_" . $module_data . "_locations L LEFT JOIN " . NV_PREFIXLANG . "_" . $module_data . "_province P ON P.id=L.id_province";
$where  = [];
$params = [];

if ($filter_province > 0) {
    $where[] = "L.id_province = :prov";
    $params[':prov'] = $filter_province;
}
if ($filter_keyword !== '') {
    $where[] = "L.name LIKE :kw";
    $params[':kw'] = '%' . $filter_keyword . '%';
}

/* --------- Đếm tổng & tính offset --------- */
$sql_count = "SELECT COUNT(*)
              FROM " . NV_PREFIXLANG . "_" . $module_data . "_locations L
              LEFT JOIN " . NV_PREFIXLANG . "_" . $module_data . "_province P ON P.id = L.id_province"
           . ($where ? (" WHERE " . implode(' AND ', $where)) : "");

$stm_count = $db->prepare($sql_count);
$stm_count->execute($params);
$total = (int)$stm_count->fetchColumn();

if ($total > 0 && ($page - 1) * $per_page >= $total) {
    $page = max(1, (int)ceil($total / $per_page));
}
$offset = ($page - 1) * $per_page;

/* --------- Truy vấn dữ liệu phân trang --------- */
$sql_list .= $where ? (" WHERE " . implode(' AND ', $where)) : "";
$sql_list .= " ORDER BY " . $sort_col . " " . strtoupper($sort_dir) . ", L.weight ASC, L.id ASC
              LIMIT :limit OFFSET :offset";

$stmt = $db->prepare($sql_list);
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v, is_int($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

/* --------- Lấy map dịch vụ theo từng chi nhánh của trang hiện tại --------- */
$map_services_text = [];
if (!empty($rows)) {
    $ids_page = array_map(function($r){ return (int)$r['id']; }, $rows);
    $in_ids = implode(',', $ids_page);

    $sqlSrv = "SELECT ls.location_id, GROUP_CONCAT(s.name ORDER BY s.weight ASC, s.name ASC SEPARATOR ', ') AS srvnames
               FROM " . NV_PREFIXLANG . "_" . $module_data . "_location_services ls
               INNER JOIN " . NV_PREFIXLANG . "_" . $module_data . "_services s ON s.id = ls.service_id AND s.status = 1
               WHERE ls.location_id IN ($in_ids)
               GROUP BY ls.location_id";
    $stmtSrv = $db->query($sqlSrv);
    while ($r = $stmtSrv->fetch()) {
        $map_services_text[(int)$r['location_id']] = (string)$r['srvnames'];
    }
}

/* ------------------- AJAX: Thay ảnh (replace) ------------------- */
if ($nv_Request->get_title('replaceimage', 'post', '') === NV_CHECK_SESSION) {
    header('Content-Type: application/json; charset=utf-8');

    $imgid = $nv_Request->get_absint('imgid', 'post', 0);
    if (!$imgid || empty($_FILES['file']['tmp_name'])) {
        echo json_encode(['ok' => false, 'msg' => 'Dữ liệu không hợp lệ']); exit;
    }

    // Lấy record ảnh
    $img = $db->query("SELECT id, type, item_id, image FROM " . NV_PREFIXLANG . "_" . $module_data . "_images WHERE id=" . $imgid)->fetch();
    if (empty($img) || $img['type'] !== 'location') {
        echo json_encode(['ok' => false, 'msg' => 'Ảnh không tồn tại']); exit;
    }

    // Kiểm tra file upload
    $tmp = $_FILES['file']['tmp_name'];
    if (!is_uploaded_file($tmp)) {
        echo json_encode(['ok' => false, 'msg' => 'Upload thất bại']); exit;
    }

    // (Tối thiểu) check phần mở rộng
    $orig    = nv_string_to_filename($_FILES['file']['name']);
    $ext     = strtolower(nv_getextension($orig));
    $allowed = ['jpg','jpeg','png','gif','webp'];
    if (!in_array($ext, $allowed, true)) {
        echo json_encode(['ok' => false, 'msg' => 'Định dạng không hỗ trợ']); exit;
    }

    // Thư mục lưu (đã tồn tại)
    $upload_dir  = NV_UPLOADS_REAL_DIR . '/' . $module_upload . '/';
    if (!is_dir($upload_dir) || !is_writable($upload_dir)) {
        echo json_encode(['ok' => false, 'msg' => 'Không ghi được thư mục upload']); exit;
    }

    // Tạo tên mới
    $newname  = uniqid('loc_', true) . '.' . $ext;
    $fullpath = $upload_dir . $newname;

    // Di chuyển file
    if (!move_uploaded_file($tmp, $fullpath)) {
        echo json_encode(['ok' => false, 'msg' => 'Lưu file thất bại']); exit;
    }

    // URL mới
    $new_url = NV_BASE_SITEURL . NV_UPLOADS_DIR . '/' . $module_upload . '/' . $newname;

    // Xóa file cũ nếu là file nội bộ trong uploads/
    $old_url = (string) $img['image'];
    if (strpos($old_url, NV_BASE_SITEURL . NV_UPLOADS_DIR . '/' . $module_upload . '/') === 0) {
        $old_path = NV_ROOTDIR . str_replace(NV_BASE_SITEURL, '/', $old_url);
        if (is_file($old_path)) @unlink($old_path);
    }

    // Cập nhật DB
    $stmt = $db->prepare("UPDATE " . NV_PREFIXLANG . "_" . $module_data . "_images 
                          SET image = :img, added_time = :t 
                          WHERE id = :id");
    $stmt->bindValue(':img', $new_url, PDO::PARAM_STR);
    $stmt->bindValue(':t', NV_CURRENTTIME, PDO::PARAM_INT);
    $stmt->bindValue(':id', $imgid, PDO::PARAM_INT);
    $stmt->execute();

    nv_insert_logs(NV_LANG_DATA, $module_name, 'REPLACE_LOCATION_IMAGE', json_encode(['id' => $imgid, 'item' => $img['item_id']], JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
    $nv_Cache->delMod($module_name);

    echo json_encode(['ok' => true, 'url' => $new_url]); 
    exit;
}

/* ============================ Nạp dữ liệu cho Form: Timeslot + Province + Services ============================ */
$xtpl = new XTemplate('locations.tpl', NV_ROOTDIR . '/themes/' . $global_config['module_theme'] . '/modules/' . $module_file);
$xtpl->assign('LANG', $lang_module);
$xtpl->assign('GLANG', $lang_global);
$xtpl->assign('CAPTION', $caption);
$xtpl->assign('FORM_ACTION', $form_action);
$xtpl->assign('DATA', $array);

// Biến phục vụ form lọc (GET)
$xtpl->assign('FILTER_ACTION', $filter_action);
$xtpl->assign('FILTER_ID_PROVINCE', $filter_province);
$xtpl->assign('FILTER_KEYWORD', $filter_keyword);
$xtpl->assign('NV_LANG_VARIABLE', NV_LANG_VARIABLE);
$xtpl->assign('NV_LANG_DATA', NV_LANG_DATA);
$xtpl->assign('NV_NAME_VARIABLE', NV_NAME_VARIABLE);
$xtpl->assign('MODULE_NAME', $module_name);
$xtpl->assign('NV_OP_VARIABLE', NV_OP_VARIABLE);
$xtpl->assign('OP_NAME', $op);
$xtpl->assign('NV_CHECK_SESSION', NV_CHECK_SESSION);

if ($is_edit) {
    $images = $db->query("SELECT id, image FROM " . NV_PREFIXLANG . "_" . $module_data . "_images
        WHERE type='location' AND item_id=" . $id . " ORDER BY weight ASC, id ASC")->fetchAll();

    foreach ($images as $img) {
        $xtpl->assign('IMG', [
            'id'    => $img['id'],
            'image' => $img['image']
        ]);
        $xtpl->parse('main.old_images');
    }
}

/* Timeslots */
$slot_list = $db->query("
    SELECT slot_minutes 
    FROM " . NV_PREFIXLANG . "_" . $module_data . "_timeslots 
    WHERE status = 1 
    ORDER BY slot_minutes ASC
")->fetchAll();

foreach ($slot_list as $s) {
    $xtpl->assign('SLOT', [
        'value'    => $s['slot_minutes'],
        'selected' => ($array['slot_minutes'] == $s['slot_minutes']) ? 'selected="selected"' : ''
    ]);
    $xtpl->parse('main.slot_minutes');
}

/* Provinces */
foreach ($provinces as $k => $t) {
    $xtpl->assign('PROV', [
        'key' => $k,
        'title' => $t,
        'selected' => ($k == (int) $array['id_province']) ? ' selected="selected"' : ''
    ]);
    $xtpl->parse('main.province');

    $xtpl->assign('PROV', [
        'key' => $k,
        'title' => $t,
        'selected' => ($k == (int) $filter_province) ? ' selected="selected"' : ''
    ]);
    $xtpl->parse('main.filter_province');
}

/* ==================== Services (nạp tất cả + mark checked khi edit) ==================== */
$services_all = $db->query("
    SELECT id, name
    FROM " . NV_PREFIXLANG . "_" . $module_data . "_services
    WHERE status = 1
    ORDER BY weight ASC, name ASC
")->fetchAll(PDO::FETCH_ASSOC);

$selected_service_ids = [];
if ($is_edit) {
    $selected_service_ids = $db->query("
        SELECT service_id
        FROM " . NV_PREFIXLANG . "_" . $module_data . "_location_services
        WHERE location_id = " . (int)$id
    )->fetchAll(PDO::FETCH_COLUMN);
}

foreach ($services_all as $srv) {
    $xtpl->assign('SERVICE', [
        'id'      => (int)$srv['id'],
        'name'    => $srv['name'],
        'checked' => in_array((int)$srv['id'], $selected_service_ids, true) ? 'checked="checked"' : ''
    ]);
    $xtpl->parse('main.services');
}

/* ==================== List render ==================== */
foreach ($rows as $row) {
    $row['url_edit'] = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA
    . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=locations&amp;id=' . $row['id']
    . ($filter_province ? ('&amp;id_province=' . $filter_province) : '')
    . ($filter_keyword !== '' ? ('&amp;q=' . urlencode($filter_keyword)) : '')
    . '&amp;sort_by=' . $sort_by . '&amp;sort_dir=' . $sort_dir;

    for ($i = 1; $i <= max(1, $total); ++$i) {
        $xtpl->assign('WEIGHT', [
            'w' => $i,
            'selected' => ($i == $row['weight']) ? ' selected="selected"' : ''
        ]);
        $xtpl->parse('main.loop.weight');
    }

    $row['services_text'] = isset($map_services_text[(int)$row['id']]) ? $map_services_text[(int)$row['id']] : '';

    $xtpl->assign('ROW', $row);
    $xtpl->parse('main.loop');
}

$xtpl->assign('SORT', [
    'WEIGHT_URL'  => $buildSortUrl('weight'),
    'NAME_URL'    => $buildSortUrl('name'),
    'PROV_URL'    => $buildSortUrl('province'),
    'ID_URL'      => $buildSortUrl('id'),

    'WEIGHT_ICON' => $activeIcon('weight', $sort_by, $sort_dir, $iconAsc, $iconDesc, $iconNeutral),
    'NAME_ICON'   => $activeIcon('name', $sort_by, $sort_dir, $iconAsc, $iconDesc, $iconNeutral),
    'PROV_ICON'   => $activeIcon('province', $sort_by, $sort_dir, $iconAsc, $iconDesc, $iconNeutral),
    'ID_ICON'     => $activeIcon('id', $sort_by, $sort_dir, $iconAsc, $iconDesc, $iconNeutral),
]);

/* --------- Sinh phân trang --------- */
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

// parse block filter (hiển thị thanh lọc)
$xtpl->parse('main.filter');

if ($is_submit_form or $is_edit) {
    $xtpl->parse('main.scroll');
}

$xtpl->parse('main');
$contents = $xtpl->text('main');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
