<?php
/**
 * @Project Module Nukeviet 4.x
 * @Author  NguyenVuong
 * @copyright 2025 VINADES.,JSC
 * @License GNU/GPL version 2 or later
 * @createdate Wed Oct 01 2025 05:29:00 GMT
 */

if (!defined('NV_IS_MOD_DATLICHKHAM')) {
    die('Stop!!!');
}

if (!(defined('NV_IS_USER'))) {
    $link_login = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=users&' . NV_OP_VARIABLE . '=login&nv_redirect=' . nv_redirect_encrypt($client_info['selfurl']);
    nv_redirect_location($link_login);
} 

$base_url = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name;

$link_step1 = $base_url . '&op=step1';
$link_step2 = $base_url . '&op=step2';
$link_step3 = $base_url . '&op=step3';
$link_clear = $base_url . '&unset_clinic_branch=1';
$link_book  = $base_url . '&op=confirm';

$unset = $nv_Request->get_int('unset_clinic_branch', 'get', 0);
if ($unset) {
    if (method_exists($nv_Request, 'unset_request')) {
        $nv_Request->unset_request('clinic_branch_id', 'session');
        $nv_Request->unset_request('service_id', 'session');
        $nv_Request->unset_request('doctor_id', 'session');
    } else {
        $nv_Request->set_Session('clinic_branch_id', null);
        $nv_Request->set_Session('service_id', null);
        $nv_Request->set_Session('doctor_id', null);
    }
    nv_redirect_location($base_url);
}
$clinic_branch_id   = $nv_Request->get_int('clinic_branch_id',   'session', 0);
$service_id = $nv_Request->get_int('service_id', 'session', 0);
$doctor_id = $nv_Request->get_int('doctor_id', 'session', 0);

$clinic_branch_id_get = $nv_Request->get_int('clinic_branch_id', 'get,post', 0);

$clinic_table = NV_PREFIXLANG . '_' . $module_data . '_clinics';
$service_table  = NV_PREFIXLANG . '_' . $module_data . '_services';
$doctor_table  = NV_PREFIXLANG . '_' . $module_data . '_doctors';

$clinic_branch_selected   = [];
$service_selected = [];
$doctor_selected = [];

/* clinic_branch */
if ($clinic_branch_id > 0) {
    $stmt = $db->prepare('SELECT id, name, address
                          FROM ' . $clinic_table . '
                          WHERE id = :id AND status = 1');
    $stmt->bindValue(':id', (int)$clinic_branch_id, PDO::PARAM_INT);
    $stmt->execute();

    if ($row = $stmt->fetch()) {
        $clinic_branch_selected = [
            'id'      => (int)$row['id'],
            'name'    => $row['name'],
            'address' => $row['address']
        ];
    } else {
        if (method_exists($nv_Request, 'unset_request')) {
            $nv_Request->unset_request('clinic_branch_id', 'session');
        } else {
            $nv_Request->set_Session('clinic_branch_id', null);
        }
        $clinic_branch_id = 0;
    }
}


/* Service */
if ($service_id > 0) {
    $stmt = $db->prepare('SELECT id, name, price, duration_min
                          FROM ' . $service_table . '
                          WHERE id = :id AND status = 1');
    $stmt->bindValue(':id', (int)$service_id, PDO::PARAM_INT);
    $stmt->execute();
    if ($row = $stmt->fetch()) {
        $service_selected = [
            'id'       => (int)$row['id'],
            'name'     => $row['name'],
            'price_f'  => number_format((int)$row['price'], 0, ',', '.'),
            'duration' => (int)$row['duration_min']
        ];
    } else {
        if (method_exists($nv_Request, 'unset_request')) {
            $nv_Request->unset_request('service_id', 'session');
            $nv_Request->unset_request('doctor_id', 'session');
        } else {
            $nv_Request->set_Session('service_id', null);
            $nv_Request->set_Session('doctor_id', null);
        }
        $service_id = 0;
        $doctor_id = 0;
    }
}

/* Doctor */
if ($doctor_id > 0) {
    $stmt = $db->prepare('SELECT id, name, skill_level
                          FROM ' . $doctor_table . '
                          WHERE id = :id AND is_active = 1');
    $stmt->bindValue(':id', (int)$doctor_id, PDO::PARAM_INT);
    $stmt->execute();
    if ($row = $stmt->fetch()) {
        $doctor_selected = [
            'id'    => (int)$row['id'],
            'name'  => $row['name'],
            'skill' => $row['skill_level']
        ];
    } else {
        if (method_exists($nv_Request, 'unset_request')) {
            $nv_Request->unset_request('doctor_id', 'session');
        } else {
            $nv_Request->set_Session('doctor_id', null);
        }
        $doctor_id = 0;
    }
}

$has_clinic_branch   = ($clinic_branch_id   > 0);
$has_service = ($service_id > 0);
$has_doctor = ($doctor_id > 0);

/* Thông báo sau khi confirm */
$booked = $nv_Request->get_int('booked', 'get', 0);
$error  = $nv_Request->get_title('error', 'get', '');

$notice = '';
$notice_type = ''; 
if ($booked) {
    $notice = 'Đặt lịch thành công!';
    $notice_type = 'success';
} elseif (!empty($error)) {
    $notice = 'Lỗi khi đặt lịch, vui lòng thử lại.';
    $notice_type = 'error';
}

/* Gom dữ liệu chuyển cho theme */
$links = [
    'STEP1' => $link_step1,
    'STEP2' => $link_step2,
    'STEP3' => $link_step3,
    'CLEAR' => $link_clear,
    'BOOK'  => $link_book
];

$view_data = [
    'links'        => $links,
    'clinic_branch'        => $clinic_branch_selected,
    'service'      => $service_selected,
    'doctor'      => $doctor_selected,
    'has_clinic_branch'    => $has_clinic_branch,
    'has_service'  => $has_service,
    'has_doctor'  => $has_doctor,
    'notice'       => $notice,
    'notice_type'  => $notice_type
];
$op = $nv_Request->get_title('op', 'get,post', 'main');

/* Render qua theme.php */
$contents = nv_theme_datlichkham($view_data);

/* Output */
include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
