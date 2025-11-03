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

/* ----------------------------------------------------------
   0) Chuẩn bị URL, chỉ nhận POST confirm=1
-----------------------------------------------------------*/
$base_url = NV_BASE_SITEURL . 'index.php?'
    . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&'
    . NV_NAME_VARIABLE . '=' . $module_name;

// $confirm = $nv_Request->get_int('confirm', 'post', 0);
// if ($confirm !== 1) {
//     nv_redirect_loc($base_url);
// }

/* ----------------------------------------------------------
   1) Lấy session bắt buộc
-----------------------------------------------------------*/
$clinic_branch_id   = $nv_Request->get_int('clinic_branch_id',   'session', 0);
$service_id = $nv_Request->get_int('service_id', 'session', 0);
$doctor_id = $nv_Request->get_int('doctor_id', 'session', 0);

if ($clinic_branch_id <= 0)   nv_redirect_location($base_url . '&op=step1');
if ($service_id <= 0) nv_redirect_location($base_url . '&op=step2');
if ($doctor_id <= 0) nv_redirect_location($base_url . '&op=step3');

/* ----------------------------------------------------------
   2) Validate ràng buộc:
      - service thuộc clinic_branch
      - doctor thuộc clinic_branch và active
      - lấy duration_min để tính end_time
-----------------------------------------------------------*/
$tbl_services  = NV_PREFIXLANG . '_' . $module_data . '_services';
$tbl_locsvc    = NV_PREFIXLANG . '_' . $module_data . '_clinic_services';
$tbl_doctors  = NV_PREFIXLANG . '_' . $module_data . '_doctors';
$tbl_appts     = NV_PREFIXLANG . '_' . $module_data . '_appointments';

/* Service thuộc clinic_branch? */
$sql = 'SELECT s.duration_min, s.name
        FROM ' . $tbl_services . ' s
        INNER JOIN ' . $tbl_locsvc . ' ls ON ls.service_id = s.id
        WHERE ls.clinic_id = :loc AND s.id = :sid AND s.status = 1
        LIMIT 1';
$stmt = $db->prepare($sql);
$stmt->bindValue(':loc', (int)$clinic_branch_id, PDO::PARAM_INT);
$stmt->bindValue(':sid', (int)$service_id, PDO::PARAM_INT);
$stmt->execute();
$svc = $stmt->fetch();

if (!$svc) {
    nv_redirect_location($base_url . '&op=step2&error=service_invalid');
}

$duration_min = (int)$svc['duration_min'];
if ($duration_min <= 0) $duration_min = 30;

/* Stylist thuộc clinic_branch và active? */
$sql = 'SELECT 1 FROM ' . $tbl_doctors . ' 
        WHERE id = :sty AND clinic_id = :loc AND is_active = 1
        LIMIT 1';
$stmt = $db->prepare($sql);
$stmt->bindValue(':sty', (int)$doctor_id, PDO::PARAM_INT);
$stmt->bindValue(':loc', (int)$clinic_branch_id, PDO::PARAM_INT);
$stmt->execute();
if (!$stmt->fetchColumn()) {
    nv_redirect_location($base_url . '&op=step3&error=doctor_invalid');
}

/* ----------------------------------------------------------
   3) Chuẩn bị dữ liệu đặt hẹn
   Demo: lấy NOW làm thời điểm bắt đầu; bạn có thể thay bằng
   session hoặc POST date/time thực tế.
-----------------------------------------------------------*/
$now_ts      = NV_CURRENTTIME;      // timestamp hiện tại (server)
$date_str    = date('Y-m-d', $now_ts);
$time_str    = date('H:i:s', $now_ts);
$end_ts      = strtotime('+' . $duration_min . ' minutes', $now_ts);
$end_str     = date('H:i:s', $end_ts);
$owner_id   = (int)$user_info['userid'];
$owner_name = !empty($user_info['full_name']) ? $user_info['full_name'] : $user_info['username'];
$note        = 'Đặt trực tiếp từ trang chính';
$status      = 0; // 0=Booked

/* ----------------------------------------------------------
   4) Ghi DB (transaction) + bắt lỗi trùng slot (uniq_doctor_start)
-----------------------------------------------------------*/
$new_id = 0;

try {
    $db->beginTransaction();

    $sql = 'INSERT INTO ' . $tbl_appts . ' 
        (owner_name, weight, clinic_id, service_id, doctor_id, owner_id,
         date, time, end_time, date_time, status, note)
        VALUES
        (:owner_name, :weight, :clinic_id, :service_id, :doctor_id, :owner_id,
         :date, :time, :end_time, :date_time, :status, :note)';

    $stmt = $db->prepare($sql);
    $stmt->bindValue(':owner_name', $owner_name, PDO::PARAM_STR);
    $stmt->bindValue(':weight', 0, PDO::PARAM_INT);
    $stmt->bindValue(':clinic_id', (int)$clinic_branch_id, PDO::PARAM_INT);
    $stmt->bindValue(':service_id',  (int)$service_id, PDO::PARAM_INT);
    $stmt->bindValue(':doctor_id',  (int)$doctor_id, PDO::PARAM_INT);
    $stmt->bindValue(':owner_id', (int)$owner_id, PDO::PARAM_INT);
    $stmt->bindValue(':date', $date_str, PDO::PARAM_STR);
    $stmt->bindValue(':time', $time_str, PDO::PARAM_STR);
    $stmt->bindValue(':end_time', $end_str, PDO::PARAM_STR);
    $stmt->bindValue(':date_time', $now_ts, PDO::PARAM_INT);
    $stmt->bindValue(':status', (int)$status, PDO::PARAM_INT);
    $stmt->bindValue(':note', $note, PDO::PARAM_STR);
    $stmt->execute();

    $new_id = (int)$db->lastInsertId();

    $db->commit();

} catch (\PDOException $e) {
    if ($db->inTransaction()) $db->rollBack();

    // Duplicate entry (trùng doctor_id + date + time)
    if ($e->getCode() == '23000') {
        nv_redirect_location($base_url . '&error=duplicate_slot');
    }
    // Lỗi khác
    nv_redirect_location($base_url . '&error=db');
} catch (\Throwable $e) {
    if ($db->inTransaction()) $db->rollBack();
    nv_redirect_location($base_url . '&error=unknown');
}

/* ----------------------------------------------------------
   5) Xóa session & quay về main với thông báo thành công
-----------------------------------------------------------*/
if (method_exists($nv_Request, 'unset_request')) {
    $nv_Request->unset_request('clinic_branch_id', 'session');
    $nv_Request->unset_request('service_id', 'session');
    $nv_Request->unset_request('doctor_id', 'session');
} else {
    $nv_Request->set_Session('clinic_branch_id', null);
    $nv_Request->set_Session('service_id', null);
    $nv_Request->set_Session('doctor_id', null);
}

nv_redirect_location($base_url . '&booked=1&id=' . $new_id);
