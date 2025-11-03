<?php
/**
 * @Project Module Nukeviet 4.x
 * @Author  NguyenVuong 
 * @License GNU/GPL version 2 or any later version
 */

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// --- Kiểm tra quyền admin module ---
if (!defined('NV_IS_DATLICHKHAM_ADMIN')) {
    die('Stop!!!');
}

$page_title = $lang_module['appointments_manager'] ?? 'Appointments';

/* ======================== CONSTANTS ======================== */
$APPT_STATUS = [
    0 => $lang_module['appt_booked']    ?? 'Booked',
    1 => $lang_module['appt_done']      ?? 'Done',
    2 => $lang_module['appt_cancelled'] ?? 'Cancelled',
];

/* ======================== HELPERS ======================== */
$err = function($key, $fallback) use ($lang_module) {
    return $lang_module[$key] ?? $fallback;
};

function ss_exists_by_id(PDO $db, $table, $id) {
    if (!$id) return false;
    $q = $db->query("SELECT COUNT(*) FROM {$table} WHERE id=" . (int)$id);
    return (int)$q->fetchColumn() > 0;
}

function ss_doctor_in_clinic(PDO $db, $table_doctors, $doctor_id, $clinic_id) {
    if (!$doctor_id || !$clinic_id) return false;
    $q = $db->query(
        "SELECT COUNT(*) FROM {$table_doctors} WHERE id=" . (int)$doctor_id . " AND clinic_id=" . (int)$clinic_id
    );
    return (int)$q->fetchColumn() > 0;
}

function ss_service_in_clinic(PDO $db, $table_clinic_services, $clinic_id, $service_id) {
    if (!$clinic_id || !$service_id) return false;
    $q = $db->query(
        "SELECT COUNT(*) FROM {$table_clinic_services} WHERE clinic_id=" . (int)$clinic_id . " AND service_id=" . (int)$service_id
    );
    return (int)$q->fetchColumn() > 0;
}

function ss_overlap_exists(PDO $db, $table_appointments, $doctor_id, $date, $start_time, $end_time, $exclude_id = 0) {
    $sql = "SELECT COUNT(*) FROM {$table_appointments}
            WHERE doctor_id=:s AND date=:d
              AND (TIME_TO_SEC(time) < TIME_TO_SEC(:end)
                   AND TIME_TO_SEC(end_time) > TIME_TO_SEC(:start))";
    if ($exclude_id > 0) $sql .= " AND id<>:id";
    $stm = $db->prepare($sql);
    $stm->bindValue(':s',     (int)$doctor_id, PDO::PARAM_INT);
    $stm->bindValue(':d',     $date,            PDO::PARAM_STR);
    $stm->bindValue(':start', $start_time,      PDO::PARAM_STR);
    $stm->bindValue(':end',   $end_time,        PDO::PARAM_STR);
    if ($exclude_id > 0) $stm->bindValue(':id', (int)$exclude_id, PDO::PARAM_INT);
    $stm->execute();
    return (int)$stm->fetchColumn() > 0;
}

function ss_repack_table_weight(PDO $db, $table) {
    $stmt = $db->query("SELECT id FROM {$table} ORDER BY weight ASC, id ASC");
    $ids  = $stmt->fetchAll(PDO::FETCH_COLUMN);
    $up   = $db->prepare("UPDATE {$table} SET weight=:w WHERE id=:id");
    $w    = 0;
    foreach ($ids as $idv) {
        $w++;
        $up->bindValue(':w',  $w,        PDO::PARAM_INT);
        $up->bindValue(':id', (int)$idv, PDO::PARAM_INT);
        $up->execute();
    }
}

function ss_parse_ids_input($nv_Request) {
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
    return array_values(array_unique($ids_arr));
}

function ss_build_sort_url($base, $cur_by, $cur_dir, $col) {
    $next_dir = ($cur_by === $col && $cur_dir === 'asc') ? 'desc' : 'asc';
    return $base . '&sort_by=' . $col . '&sort_dir=' . $next_dir;
}

/* ======================== FILTERS ======================== */
$filter_keyword   = nv_substr($nv_Request->get_title('q', 'get', ''), 0, 120);
$filter_clinic  = $nv_Request->get_int('clinic_id', 'get', 0);
$filter_service   = $nv_Request->get_int('service_id', 'get', 0);
$filter_doctor   = $nv_Request->get_int('doctor_id', 'get', 0);
$filter_status    = $nv_Request->get_int('status', 'get', -1);
$filter_date_from = $nv_Request->get_title('date_from', 'get', '');
$filter_date_to   = $nv_Request->get_title('date_to', 'get', '');

/* ======================== SORTING (no-join) ======================== */
/* Không sort theo tên từ bảng khác. Dùng id cho loc/svc/sty */
$sort_by  = $nv_Request->get_title('sort_by', 'get', 'date');
$sort_dir = strtolower($nv_Request->get_title('sort_dir', 'get', 'asc')) === 'desc' ? 'desc' : 'asc';
$sort_map = [
    'date'      => 'A.date',
    'time'      => 'A.time',
    'end_time'  => 'A.end_time',
    'clinic'  => 'A.clinic_id',
    'service'   => 'A.service_id',
    'doctor'   => 'A.doctor_id',
    'owner'  => 'A.owner_name',
    'status'    => 'A.status',
    'weight'    => 'A.weight',
    'id'        => 'A.id',
];
$sort_col = isset($sort_map[$sort_by]) ? $sort_map[$sort_by] : 'A.date';

/* ======================== URL BASE ======================== */
$filter_action = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA
               . '&' . NV_NAME_VARIABLE . '=' . $module_name
               . '&' . NV_OP_VARIABLE . '=' . $op;

$list_action = $filter_action
             . ($filter_keyword !== '' ? ('&q=' . urlencode($filter_keyword)) : '')
             . ($filter_clinic  ? ('&clinic_id=' . $filter_clinic) : '')
             . ($filter_service   ? ('&service_id='  . $filter_service)  : '')
             . ($filter_doctor   ? ('&doctor_id='  . $filter_doctor)  : '')
             . ($filter_status >= 0 ? ('&status='    . $filter_status)   : '')
             . ($filter_date_from ? ('&date_from='   . $filter_date_from): '')
             . ($filter_date_to   ? ('&date_to='     . $filter_date_to)  : '');

/* Icons sort */
$iconNeutral = '<i class="fa fa-sort-asc text-muted" aria-hidden="true"></i> <i class="fa fa-sort-desc text-muted" aria-hidden="true"></i>';
$iconAsc     = '<i class="fa fa-sort-asc text-primary" aria-hidden="true"></i> <i class="fa fa-sort-desc text-muted" aria-hidden="true"></i>';
$iconDesc    = '<i class="fa fa-sort-asc text-muted" aria-hidden="true"></i> <i class="fa fa-sort-desc text-primary" aria-hidden="true"></i>';
$activeIcon = function($col) use ($sort_by, $sort_dir, $iconAsc, $iconDesc, $iconNeutral) {
    if ($col !== $sort_by) return $iconNeutral;
    return ($sort_dir === 'asc') ? $iconAsc : $iconDesc;
};

/* ======================== AJAX: LOAD STYLISTS BY clinic ======================== */
if ($nv_Request->get_title('ajx', 'get', '') === 'doctors' && $nv_Request->get_title('token', 'get', '') === NV_CHECK_SESSION) {
    $loc = $nv_Request->get_int('clinic_id', 'get', 0);

    $sql = "SELECT id, name FROM " . NV_PREFIXLANG . "_" . $module_data . "_doctors WHERE is_active=1";
    if ($loc > 0) $sql .= " AND clinic_id=" . (int)$loc;
    $sql .= " ORDER BY weight ASC, id ASC";

    $items = $db->query($sql)->fetchAll();

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => true, 'items' => $items], JSON_UNESCAPED_UNICODE);
    exit;
}

/* ======================== AJAX: LOAD SERVICES BY clinic (NO-JOIN) ======================== */
if ($nv_Request->get_title('ajx', 'get', '') === 'services' && $nv_Request->get_title('token', 'get', '') === NV_CHECK_SESSION) {
    $loc = $nv_Request->get_int('clinic_id', 'get', 0);

    $svc_ids = [];
    if ($loc > 0) {
        $q = $db->query('SELECT service_id FROM ' . NV_PREFIXLANG . '_' . $module_data . '_clinic_services WHERE clinic_id=' . (int)$loc);
        while ($r = $q->fetch()) $svc_ids[] = (int)$r['service_id'];
        $svc_ids = array_values(array_unique(array_filter($svc_ids)));
    }

    $items = [];
    if (!empty($svc_ids)) {
        $in = implode(',', $svc_ids);
        $q = $db->query('SELECT id, name FROM ' . NV_PREFIXLANG . '_' . $module_data . '_services WHERE id IN (' . $in . ') ORDER BY weight ASC, id ASC');
        $items = $q->fetchAll();
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => true, 'items' => $items], JSON_UNESCAPED_UNICODE);
    exit;
}

/* ======================== AJAX: CHANGE WEIGHT ======================== */
if ($nv_Request->get_title('changeweight', 'post', '') === NV_CHECK_SESSION) {
    $id         = $nv_Request->get_int('id', 'post', 0);
    $new_weight = $nv_Request->get_int('new_weight', 'post', 0);

    $tbl_appt = NV_PREFIXLANG . '_' . $module_data . '_appointments';

    $row = $db->query("SELECT id FROM {$tbl_appt} WHERE id=" . (int)$id)->fetch();
    if (empty($row) || empty($new_weight)) {
        nv_htmlOutput('NO_' . $id);
    }

    try {
        $db->beginTransaction();

        $total = (int)$db->query("SELECT COUNT(*) FROM {$tbl_appt}")->fetchColumn();
        if ($new_weight < 1) $new_weight = 1;
        if ($new_weight > $total) $new_weight = $total;

        $stmt = $db->query("SELECT id FROM {$tbl_appt} ORDER BY weight ASC, id ASC");
        $ids  = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $ids  = array_map('intval', $ids);
        $ids  = array_values(array_diff($ids, [$id]));
        array_splice($ids, $new_weight - 1, 0, [$id]);

        $up = $db->prepare("UPDATE {$tbl_appt} SET weight=:w WHERE id=:id");
        $w  = 0;
        foreach ($ids as $idv) {
            $w++;
            $up->bindValue(':w',  $w,   PDO::PARAM_INT);
            $up->bindValue(':id', $idv, PDO::PARAM_INT);
            $up->execute();
        }

        $db->commit();

        nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_APPT_WEIGHT', json_encode(['id' => $id, 'weight' => $new_weight], JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
        $nv_Cache->delMod($module_name);
        nv_htmlOutput('OK_' . $id);
    } catch (Throwable $e) {
        if ($db->inTransaction()) $db->rollBack();
        nv_htmlOutput('NO_' . $id);
    }
}

/* ======================== AJAX: CHANGE STATUS ======================== */
if ($nv_Request->get_title('changestatus', 'post', '') === NV_CHECK_SESSION) {
    $id      = $nv_Request->get_int('id', 'post', 0);
    $status  = $nv_Request->get_int('status', 'post', 0);

    if (!array_key_exists($status, $APPT_STATUS)) {
        nv_htmlOutput('NO');
    }

    $tbl_appt = NV_PREFIXLANG . '_' . $module_data . '_appointments';

    $exists = (int)$db->query("SELECT COUNT(*) FROM {$tbl_appt} WHERE id=" . (int)$id)->fetchColumn();
    if (!$exists) {
        nv_htmlOutput('NO');
    }

    $stmt = $db->prepare("UPDATE {$tbl_appt} SET status=:s WHERE id=:id");
    $stmt->bindValue(':s',  $status, PDO::PARAM_INT);
    $stmt->bindValue(':id', $id,     PDO::PARAM_INT);
    $stmt->execute();

    nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_APPT_STATUS', json_encode(['id' => $id, 'status' => $status], JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
    $nv_Cache->delMod($module_name);
    nv_htmlOutput('OK');
}

/* ======================== AJAX: DELETE ONE ======================== */
if ($nv_Request->get_title('delete', 'post', '') === NV_CHECK_SESSION) {
    $id       = $nv_Request->get_int('id', 'post', 0);
    $tbl_appt = NV_PREFIXLANG . '_' . $module_data . '_appointments';

    $row = $db->query("SELECT * FROM {$tbl_appt} WHERE id=" . (int)$id)->fetch();
    if (empty($row)) {
        nv_htmlOutput('NO_' . $id);
    }

    try {
        $db->beginTransaction();

        $del = $db->prepare("DELETE FROM {$tbl_appt} WHERE id=:id");
        $del->bindValue(':id', $id, PDO::PARAM_INT);
        $del->execute();

        ss_repack_table_weight($db, $tbl_appt);

        $db->commit();

        nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_APPT_DELETE', json_encode($row, JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
        $nv_Cache->delMod($module_name);
        nv_htmlOutput('OK');
    } catch (Throwable $e) {
        if ($db->inTransaction()) $db->rollBack();
        nv_htmlOutput('NO_' . $id);
    }
}

/* ======================== AJAX: BULK DELETE ======================== */
if ($nv_Request->get_title('bulkdelete', 'post', '') === NV_CHECK_SESSION) {
    $ids_arr = ss_parse_ids_input($nv_Request);
    $tbl_appt = NV_PREFIXLANG . '_' . $module_data . '_appointments';

    $result = ['ok' => true, 'deleted' => [], 'notfound' => []];

    if (empty($ids_arr)) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'msg' => 'NO_IDS'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $in = implode(',', array_map('intval', $ids_arr));
    $stmt = $db->query("SELECT id FROM {$tbl_appt} WHERE id IN ($in)");
    $exists = [];
    while ($r = $stmt->fetch()) $exists[] = (int)$r['id'];

    $result['notfound'] = array_values(array_diff($ids_arr, $exists));

    if (!empty($exists)) {
        $db->query("DELETE FROM {$tbl_appt} WHERE id IN (" . implode(',', $exists) . ")");
        ss_repack_table_weight($db, $tbl_appt);

        $result['deleted'] = $exists;
        nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_APPT_BULK_DELETE', json_encode($exists, JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
        $nv_Cache->delMod($module_name);
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
    exit;
}

/* ======================== LOAD FORM (ADD/EDIT) ======================== */
$error = [];
$is_edit = $is_submit_form = false;
$id = $nv_Request->get_int('id', 'get', 0);

$caption = (!empty($id) ? ($lang_module['appt_edit'] ?? 'Edit Appointment') : ($lang_module['appt_add'] ?? 'Add Appointment'));

$base_action = $filter_action
             . ($filter_keyword !== '' ? ('&q=' . urlencode($filter_keyword)) : '')
             . ($filter_clinic  ? ('&clinic_id=' . $filter_clinic) : '')
             . ($filter_service   ? ('&service_id='  . $filter_service)  : '')
             . ($filter_doctor   ? ('&doctor_id='  . $filter_doctor)  : '')
             . ($filter_status >= 0 ? ('&status='    . $filter_status)   : '')
             . ($filter_date_from ? ('&date_from='   . $filter_date_from): '')
             . ($filter_date_to   ? ('&date_to='     . $filter_date_to)  : '');

$form_action = $base_action . ($id ? '&amp;id=' . $id : '');
$form_action .= '&amp;sort_by=' . $sort_by . '&amp;sort_dir=' . $sort_dir;

if (!empty($id)) {
    $array = $db->query('SELECT * FROM ' . NV_PREFIXLANG . '_' . $module_data . '_appointments WHERE id=' . (int)$id)->fetch();
    if (empty($array)) {
        nv_info_die($lang_global['error_404_title'], $lang_global['error_404_title'], $lang_global['error_404_content']);
    }
    $is_edit = true;
} else {
    $array = [
        'id'            => 0,
        'owner_name' => '',
        'clinic_id'   => $filter_clinic,
        'service_id'    => $filter_service,
        'doctor_id'    => $filter_doctor,
        'owner_id'   => 0,
        'date'          => date('Y-m-d'),
        'time'          => '10:00:00',
        'end_time'      => '11:00:00',
        'status'        => 0,
        'note'          => ''
    ];
}

/* ======================== SAVE FORM ======================== */
if ($nv_Request->get_title('save', 'post', '') === NV_CHECK_SESSION) {
    $is_submit_form = true;

    $array['owner_name'] = nv_substr($nv_Request->get_title('owner_name', 'post', ''), 0, 255);
    $array['clinic_id']   = $nv_Request->get_int('clinic_id', 'post', 0);
    $array['service_id']    = $nv_Request->get_int('service_id',  'post', 0);
    $array['doctor_id']    = $nv_Request->get_int('doctor_id',  'post', 0);
    $array['owner_id']   = $nv_Request->get_int('owner_id', 'post', 0);
    $array['date']          = $nv_Request->get_title('date', 'post', date('Y-m-d'));
    $array['time']          = $nv_Request->get_title('time', 'post', '10:00:00');
    $array['end_time']      = $nv_Request->get_title('end_time', 'post', '11:00:00');
    $array['status']        = $nv_Request->get_int('status', 'post', 0);
    $array['note']          = nv_substr($nv_Request->get_title('note', 'post', ''), 0, 255);

    if (!array_key_exists($array['status'], $APPT_STATUS)) {
        $array['status'] = 0;
    }

    // Required
    $requiredMap = [
        'owner_name' => $err('appt_error_owner_name', 'Please enter owner name.'),
        'clinic_id'   => $err('appt_required_clinic_id', 'Please select a clinic.'),
        'service_id'    => $err('appt_required_service_id', 'Please select a service.'),
        'doctor_id'    => $err('appt_required_doctor_id', 'Please select a doctor.'),
        'owner_id'   => $err('appt_required_owner_id','Please select a owner.')
    ];
    foreach ($requiredMap as $k => $msg) {
        if (empty($array[$k])) $error[] = $msg;
    }

    // FK existence
    if ($array['clinic_id'] && !ss_exists_by_id($db, NV_PREFIXLANG . '_' . $module_data . '_clinics',  $array['clinic_id'])) $error[] = $err('appt_error_clinic', 'Invalid clinic.');
    if ($array['service_id']  && !ss_exists_by_id($db, NV_PREFIXLANG . '_' . $module_data . '_services',   $array['service_id']))  $error[] = $err('appt_error_service',  'Invalid service.');
    if ($array['doctor_id']  && !ss_exists_by_id($db, NV_PREFIXLANG . '_' . $module_data . '_doctors',   $array['doctor_id']))  $error[] = $err('appt_error_doctor',  'Invalid doctor.');
    if ($array['owner_id'] && !ss_exists_by_id($db, NV_PREFIXLANG . '_' . $module_data . '_owners',  $array['owner_id'])) $error[] = $err('appt_error_owner',  'Invalid owner.');

    // Doctor thuộc đúng clinic
    if ($array['doctor_id'] && $array['clinic_id'] &&
        !ss_doctor_in_clinic($db, NV_PREFIXLANG . '_' . $module_data . '_doctors', $array['doctor_id'], $array['clinic_id'])) {
        $error[] = $err('appt_error_sty_clinic', 'Selected doctor does not belong to this clinic.');
    }

    // Service thuộc clinic
    if ($array['service_id'] && $array['clinic_id'] &&
        !ss_service_in_clinic($db, NV_PREFIXLANG . '_' . $module_data . '_clinic_services', $array['clinic_id'], $array['service_id'])) {
        $error[] = $err('appt_error_service_clinic', 'Selected service does not belong to this clinic.');
    }

    // Time range
    $start_ts = strtotime($array['date'] . ' ' . $array['time']);
    $end_ts   = strtotime($array['date'] . ' ' . $array['end_time']);
    if ($end_ts <= $start_ts) {
        $error[] = $err('appt_error_time_range', 'End time must be later than start time.');
    }

    // Overlap check (Booked)
    $checkOverlap = ((int)$array['status'] === 0);
    if (empty($error) && $checkOverlap &&
        ss_overlap_exists(
            $db,
            NV_PREFIXLANG . '_' . $module_data . '_appointments',
            (int)$array['doctor_id'],
            $array['date'],
            $array['time'],
            $array['end_time'],
            $id ?: 0
        )
    ) {
        $error[] = $err('appt_error_overlap', 'Doctor is busy in this time range.');
    }

    if (empty($error)) {
        try {
            $tbl_appt = NV_PREFIXLANG . '_' . $module_data . '_appointments';

            if (!$id) {
                $weight = (int)$db->query("SELECT IFNULL(MAX(weight),0)+1 FROM {$tbl_appt}")->fetchColumn();

                $sql = "INSERT INTO {$tbl_appt}
                        (owner_name, clinic_id, service_id, doctor_id, owner_id, date, time, end_time, status, note, weight, date_time)
                        VALUES (:owner_name, :clinic_id, :service_id, :doctor_id, :owner_id, :date, :time, :end_time, :status, :note, :weight, :date_time)";

                $data_insert = [
                    'owner_name' => $array['owner_name'],
                    'clinic_id'   => $array['clinic_id'],
                    'service_id'    => $array['service_id'],
                    'doctor_id'    => $array['doctor_id'],
                    'owner_id'   => $array['owner_id'],
                    'date'          => $array['date'],
                    'time'          => $array['time'],
                    'end_time'      => $array['end_time'],
                    'status'        => $array['status'],
                    'note'          => $array['note'],
                    'weight'        => $weight,
                    'date_time'     => $start_ts
                ];
                $new_id = $db->insert_id($sql, 'id', $data_insert);

                if ($new_id) {
                    $nv_Cache->delMod($module_name);
                    nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_APPT_ADD', json_encode($array, JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
                    nv_redirect_clinic($base_action . '&sort_by=' . $sort_by . '&sort_dir=' . $sort_dir);
                } else {
                    $error[] = $lang_module['errorsave'] ?? 'Cannot save data.';
                }
            } else {
                $sql = "UPDATE {$tbl_appt} SET
                            owner_name=:owner_name,
                            clinic_id=:clinic_id,
                            service_id=:service_id,
                            doctor_id=:doctor_id,
                            owner_id=:owner_id,
                            date=:date,
                            time=:time,
                            end_time=:end_time,
                            status=:status,
                            note=:note,
                            date_time=:date_time
                        WHERE id=" . (int)$id;

                $stmt = $db->prepare($sql);
                $stmt->bindValue(':owner_name', $array['owner_name'], PDO::PARAM_STR);
                $stmt->bindValue(':clinic_id',   $array['clinic_id'],   PDO::PARAM_INT);
                $stmt->bindValue(':service_id',    $array['service_id'],    PDO::PARAM_INT);
                $stmt->bindValue(':doctor_id',    $array['doctor_id'],    PDO::PARAM_INT);
                $stmt->bindValue(':owner_id',   $array['owner_id'],   PDO::PARAM_INT);
                $stmt->bindValue(':date',          $array['date'],          PDO::PARAM_STR);
                $stmt->bindValue(':time',          $array['time'],          PDO::PARAM_STR);
                $stmt->bindValue(':end_time',      $array['end_time'],      PDO::PARAM_STR);
                $stmt->bindValue(':status',        $array['status'],        PDO::PARAM_INT);
                $stmt->bindValue(':note',          $array['note'],          PDO::PARAM_STR);
                $stmt->bindValue(':date_time',     $start_ts,               PDO::PARAM_INT);
                $stmt->execute();

                $nv_Cache->delMod($module_name);
                nv_insert_logs(NV_LANG_DATA, $module_name, 'LOG_APPT_EDIT', json_encode($array, JSON_UNESCAPED_UNICODE), $admin_info['admin_id']);
                nv_redirect_clinic($base_action . '&sort_by=' . $sort_by . '&sort_dir=' . $sort_dir);
            }
        } catch (PDOException $e) {
            if (defined('NV_DEBUG') && NV_DEBUG) {
                $error[] = 'DB Error ['.$e->getCode().'] '.$e->getMessage();
            } else {
                $error[] = $lang_module['errorsave'] ?? 'Cannot save data.';
            }
        } catch (Throwable $e) {
            if (defined('NV_DEBUG') && NV_DEBUG) {
                $error[] = 'Error: '.$e->getMessage();
            } else {
                $error[] = $lang_module['errorsave'] ?? 'Cannot save data.';
            }
        }
    }
}

/* ======================== LOOKUPS (no-join) ======================== */
/* clinics (active) */
$clinics = $db->query(
    "SELECT id, name FROM " . NV_PREFIXLANG . "_" . $module_data . "_clinics WHERE status=1 ORDER BY weight ASC, id ASC"
)->fetchAll();

/* Doctors FILTER (by filter_clinic) */
$sqlStyFilter = "SELECT id, name FROM " . NV_PREFIXLANG . "_" . $module_data . "_doctors WHERE is_active=1";
if ($filter_clinic > 0) $sqlStyFilter .= " AND clinic_id=" . (int)$filter_clinic;
$sqlStyFilter .= " ORDER BY weight ASC, id ASC";
$doctors_filter = $db->query($sqlStyFilter)->fetchAll();

/* Doctors FORM (by form clinic) */
$sqlStyForm = "SELECT id, name FROM " . NV_PREFIXLANG . "_" . $module_data . "_doctors WHERE is_active=1";
if (!empty($array['clinic_id'])) $sqlStyForm .= " AND clinic_id=" . (int)$array['clinic_id'];
$sqlStyForm .= " ORDER BY weight ASC, id ASC";
$doctors_form = $db->query($sqlStyForm)->fetchAll();

/* Services FILTER (by filter_clinic, no-join) */
if ($filter_clinic > 0) {
    $ids = [];
    $q = $db->query('SELECT service_id FROM ' . NV_PREFIXLANG . '_' . $module_data . '_clinic_services WHERE clinic_id=' . (int)$filter_clinic);
    while ($r = $q->fetch()) $ids[] = (int)$r['service_id'];
    $ids = array_values(array_unique(array_filter($ids)));
    $services_filter = $ids
        ? $db->query('SELECT id, name FROM ' . NV_PREFIXLANG . '_' . $module_data . '_services WHERE id IN ('.implode(',', $ids).') ORDER BY weight ASC, id ASC')->fetchAll()
        : [];
} else {
    $services_filter = $db->query('SELECT id, name FROM ' . NV_PREFIXLANG . '_' . $module_data . '_services ORDER BY weight ASC, id ASC')->fetchAll();
}

/* Services FORM (by form clinic, no-join) */
if (!empty($array['clinic_id'])) {
    $ids = [];
    $q = $db->query('SELECT service_id FROM ' . NV_PREFIXLANG . '_' . $module_data . '_clinic_services WHERE clinic_id=' . (int)$array['clinic_id']);
    while ($r = $q->fetch()) $ids[] = (int)$r['service_id'];
    $ids = array_values(array_unique(array_filter($ids)));
    $services_form = $ids
        ? $db->query('SELECT id, name FROM ' . NV_PREFIXLANG . '_' . $module_data . '_services WHERE id IN ('.implode(',', $ids).') ORDER BY weight ASC, id ASC')->fetchAll()
        : [];
} else {
    $services_form = []; // ép chọn chi nhánh trước
}

/* ======================== PAGINATION & LIST (no-join) ======================== */
$per_page = 10;
$page     = $nv_Request->get_int('page', 'get', 1);

$base_url = $filter_action
          . ($filter_keyword !== '' ? ('&q=' . urlencode($filter_keyword)) : '')
          . ($filter_clinic  ? ('&clinic_id=' . $filter_clinic) : '')
          . ($filter_service   ? ('&service_id='  . $filter_service)  : '')
          . ($filter_doctor   ? ('&doctor_id='  . $filter_doctor)  : '')
          . ($filter_status >= 0 ? ('&status='    . $filter_status)   : '')
          . ($filter_date_from ? ('&date_from='   . $filter_date_from): '')
          . ($filter_date_to   ? ('&date_to='     . $filter_date_to)  : '')
          . '&sort_by=' . $sort_by . '&sort_dir=' . $sort_dir;

/* WHERE */
$where  = [];
$params = [];
if ($filter_keyword !== '') {
    $where[] = "(A.owner_name LIKE :kw OR A.note LIKE :kw)";
    $params[':kw'] = '%' . $filter_keyword . '%';
}
if ($filter_clinic > 0) { $where[] = "A.clinic_id = :loc"; $params[':loc'] = $filter_clinic; }
if ($filter_service  > 0) { $where[] = "A.service_id  = :svc"; $params[':svc'] = $filter_service;  }
if ($filter_doctor  > 0) { $where[] = "A.doctor_id  = :sty"; $params[':sty'] = $filter_doctor;  }
if ($filter_status  >= 0) { $where[] = "A.status      = :st";  $params[':st']  = $filter_status;   }
if ($filter_date_from !== '') { $where[] = "A.date >= :df"; $params[':df'] = $filter_date_from; }
if ($filter_date_to   !== '') { $where[] = "A.date <= :dt"; $params[':dt'] = $filter_date_to;   }

/* COUNT */
$sql_count = "SELECT COUNT(*) FROM " . NV_PREFIXLANG . "_" . $module_data . "_appointments A" . ($where ? (" WHERE " . implode(' AND ', $where)) : "");
$stm_count = $db->prepare($sql_count);
foreach ($params as $k => $v) {
    $stm_count->bindValue($k, $v, is_int($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$stm_count->execute();
$total = (int)$stm_count->fetchColumn();

if ($total > 0 && ($page - 1) * $per_page >= $total) {
    $page = max(1, (int)ceil($total / $per_page));
}
$offset = ($page - 1) * $per_page;

/* LIST (only appointments) */
$sql_list = "SELECT A.* FROM " . NV_PREFIXLANG . "_" . $module_data . "_appointments A"
          . ($where ? (" WHERE " . implode(' AND ', $where)) : "")
          . " ORDER BY " . $sort_col . " " . strtoupper($sort_dir) . ", A.date ASC, A.time ASC, A.id ASC
              LIMIT :limit OFFSET :offset";
$stmt = $db->prepare($sql_list);
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v, is_int($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
}
$stmt->bindValue(':limit',  $per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset,   PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

/* HYDRATE: map id->name for clinic/service/doctor (no-join) */
$loc_ids = $svc_ids = $sty_ids = [];
foreach ($rows as $r) {
    if (!empty($r['clinic_id'])) $loc_ids[] = (int)$r['clinic_id'];
    if (!empty($r['service_id']))  $svc_ids[] = (int)$r['service_id'];
    if (!empty($r['doctor_id']))  $sty_ids[] = (int)$r['doctor_id'];
}
$loc_ids = array_values(array_unique($loc_ids));
$svc_ids = array_values(array_unique($svc_ids));
$sty_ids = array_values(array_unique($sty_ids));

$loc_map = $svc_map = $sty_map = [];
if (!empty($loc_ids)) {
    $q = $db->query('SELECT id,name FROM ' . NV_PREFIXLANG . '_' . $module_data . '_clinics WHERE id IN ('.implode(',', $loc_ids).')');
    while ($r = $q->fetch()) $loc_map[(int)$r['id']] = $r['name'];
}
if (!empty($svc_ids)) {
    $q = $db->query('SELECT id,name FROM ' . NV_PREFIXLANG . '_' . $module_data . '_services WHERE id IN ('.implode(',', $svc_ids).')');
    while ($r = $q->fetch()) $svc_map[(int)$r['id']] = $r['name'];
}
if (!empty($sty_ids)) {
    $q = $db->query('SELECT id,name FROM ' . NV_PREFIXLANG . '_' . $module_data . '_doctors WHERE id IN ('.implode(',', $sty_ids).')');
    while ($r = $q->fetch()) $sty_map[(int)$r['id']] = $r['name'];
}

/* ======================== RENDER ======================== */
$xtpl = new XTemplate('main.tpl', NV_ROOTDIR . '/themes/' . $global_config['module_theme'] . '/modules/' . $module_file);

$xtpl->assign('LANG', $lang_module);
$xtpl->assign('GLANG', $lang_global);
$xtpl->assign('CAPTION', $caption);

$xtpl->assign('FILTER_ACTION', $filter_action);
$xtpl->assign('FILTER_KEYWORD', $filter_keyword);
$xtpl->assign('FILTER_clinic', $filter_clinic);
$xtpl->assign('FILTER_SERVICE',  $filter_service);
$xtpl->assign('FILTER_STYLIST',  $filter_doctor);
$xtpl->assign('FILTER_STATUS',   $filter_status);
$xtpl->assign('FILTER_FROM',     $filter_date_from);
$xtpl->assign('FILTER_TO',       $filter_date_to);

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
    'DATE_URL'     => ss_build_sort_url($list_action, $sort_by, $sort_dir, 'date'),
    'TIME_URL'     => ss_build_sort_url($list_action, $sort_by, $sort_dir, 'time'),
    'END_URL'      => ss_build_sort_url($list_action, $sort_by, $sort_dir, 'end_time'),
    'LOC_URL'      => ss_build_sort_url($list_action, $sort_by, $sort_dir, 'clinic'),
    'SVC_URL'      => ss_build_sort_url($list_action, $sort_by, $sort_dir, 'service'),
    'STY_URL'      => ss_build_sort_url($list_action, $sort_by, $sort_dir, 'doctor'),
    'CUS_URL'      => ss_build_sort_url($list_action, $sort_by, $sort_dir, 'owner'),
    'STATUS_URL'   => ss_build_sort_url($list_action, $sort_by, $sort_dir, 'status'),
    'WEIGHT_URL'   => ss_build_sort_url($list_action, $sort_by, $sort_dir, 'weight'),

    'DATE_ICON'    => $activeIcon('date'),
    'TIME_ICON'    => $activeIcon('time'),
    'END_ICON'     => $activeIcon('end_time'),
    'LOC_ICON'     => $activeIcon('clinic'),
    'SVC_ICON'     => $activeIcon('service'),
    'STY_ICON'     => $activeIcon('doctor'),
    'CUS_ICON'     => $activeIcon('owner'),
    'STATUS_ICON'  => $activeIcon('status'),
    'WEIGHT_ICON'  => $activeIcon('weight'),
]);

/* Filter options */
foreach ($clinics as $p) {
    $xtpl->assign('LOC', [
        'id' => $p['id'],
        'name' => $p['name'],
        'sel1' => ($p['id'] == (int)$array['clinic_id']) ? ' selected="selected"' : '',
        'sel2' => ($p['id'] == (int)$filter_clinic) ? ' selected="selected"' : ''
    ]);
    $xtpl->parse('main.clinic_opt');
    $xtpl->parse('main.filter_clinic_opt');
}

foreach ($services_form as $p) {
    $xtpl->assign('SVC', [
        'id' => $p['id'],
        'name' => $p['name'],
        'sel1' => ($p['id'] == (int)$array['service_id']) ? ' selected="selected"' : ''
    ]);
    $xtpl->parse('main.service_opt');
}
foreach ($services_filter as $p) {
    $xtpl->assign('SVC', [
        'id' => $p['id'],
        'name' => $p['name'],
        'sel2' => ($p['id'] == (int)$filter_service) ? ' selected="selected"' : ''
    ]);
    $xtpl->parse('main.filter_service_opt');
}

foreach ($doctors_form as $p) {
    $xtpl->assign('STY', [
        'id' => $p['id'],
        'name' => $p['name'],
        'sel1' => ($p['id'] == (int)$array['doctor_id']) ? ' selected="selected"' : ''
    ]);
    $xtpl->parse('main.doctor_opt');
}
foreach ($doctors_filter as $p) {
    $xtpl->assign('STY', [
        'id' => $p['id'],
        'name' => $p['name'],
        'sel2' => ($p['id'] == (int)$filter_doctor) ? ' selected="selected"' : ''
    ]);
    $xtpl->parse('main.filter_doctor_opt');
}

/* Status options */
foreach ($APPT_STATUS as $k => $t) {
    $xtpl->assign('STAT', [
        'key'  => $k,
        'title'=> $t,
        'sel1' => ($k == (int)$array['status']) ? ' selected="selected"' : ''
    ]);
    $xtpl->parse('main.form_status_opt');

    $xtpl->assign('STAT', [
        'key'  => $k,
        'title'=> $t,
        'sel2' => ($k == (int)$filter_status) ? ' selected="selected"' : ''
    ]);
    $xtpl->parse('main.filter_status_opt');
}

/* Rows */
foreach ($rows as $row) {
    $row['status_title']  = $APPT_STATUS[(int)$row['status']] ?? '-';
    $row['date_f']        = nv_date('d/m/Y', strtotime($row['date']));
    $row['time_f']        = substr($row['time'], 0, 5);
    $row['end_f']         = substr($row['end_time'], 0, 5);
    $row['clinic_name'] = isset($loc_map[(int)$row['clinic_id']]) ? $loc_map[(int)$row['clinic_id']] : '';
    $row['service_name']  = isset($svc_map[(int)$row['service_id']])  ? $svc_map[(int)$row['service_id']]  : '';
    $row['doctor_name']  = isset($sty_map[(int)$row['doctor_id']])  ? $sty_map[(int)$row['doctor_id']]  : '';

    $row['url_edit'] = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA
        . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=appointments&amp;id=' . $row['id']
        . ($filter_keyword !== '' ? ('&amp;q=' . urlencode($filter_keyword)) : '')
        . ($filter_clinic  ? ('&amp;clinic_id=' . $filter_clinic) : '')
        . ($filter_service   ? ('&amp;service_id='  . $filter_service)  : '')
        . ($filter_doctor   ? ('&amp;doctor_id='  . $filter_doctor)  : '')
        . ($filter_status >= 0 ? ('&amp;status='    . $filter_status)   : '')
        . ($filter_date_from ? ('&amp;date_from='   . $filter_date_from): '')
        . ($filter_date_to   ? ('&amp;date_to='     . $filter_date_to)  : '')
        . '&amp;sort_by=' . $sort_by . '&amp;sort_dir=' . $sort_dir;

    // Weight options
    for ($i = 1; $i <= max(1, $total); ++$i) {
        $xtpl->assign('WEIGHT', [
            'w' => $i,
            'selected' => ($i == $row['weight']) ? ' selected="selected"' : ''
        ]);
        $xtpl->parse('main.loop.weight');
    }

    // Status options cho mỗi dòng LIST
    foreach ($APPT_STATUS as $k => $t) {
        $xtpl->assign('STATROW', [
            'key' => $k,
            'title' => $t,
            'sel' => ($k == (int)$row['status']) ? ' selected="selected"' : ''
        ]);
        $xtpl->parse('main.loop.status_opt');
    }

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
    $xtpl->assign('ERROR', implode('<br />', array_unique($error)));
    $xtpl->parse('main.error');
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
