<?php
if (!defined('NV_IS_MOD_SMARTSCHEDULER')) die('Stop!!!');
if (session_status() === PHP_SESSION_NONE) session_start();

global $db, $module_name, $module_info, $module_file, $nv_Request;

try {
    // --- Kiểm tra session: phải có chi nhánh & dịch vụ ---
    if (
        empty($_SESSION['appointment']['branch_id']) &&
        empty($_SESSION['smartscheduler_temp']['branch_id'])
    ) {
        header("Location: " . NV_BASE_SITEURL . "index.php?" . NV_NAME_VARIABLE . "=" . $module_name . "&op=step1");
        exit();
    }

    if (
        empty($_SESSION['appointment']['service_id']) &&
        empty($_SESSION['smartscheduler_temp']['service_id'])
    ) {
        header("Location: " . NV_BASE_SITEURL . "index.php?" . NV_NAME_VARIABLE . "=" . $module_name . "&op=step2");
        exit();
    }

    // --- Lấy branch_id ---
    $branch_id = !empty($_SESSION['smartscheduler_temp']['branch_id'])
        ? (int) $_SESSION['smartscheduler_temp']['branch_id']
        : (int) $_SESSION['appointment']['branch_id'];

    $modData = isset($module_info['module_data']) ? $module_info['module_data'] : $module_data;

    // --- Lấy danh sách stylist ---
    $sql = "SELECT id, name, is_active
            FROM " . NV_PREFIXLANG . "_" . $modData . "_stylists
            WHERE location_id = :branch_id AND is_active = 1
            ORDER BY weight ASC";
    $stmt = $db->prepare($sql);
    $stmt->bindValue(':branch_id', $branch_id, PDO::PARAM_INT);
    $stmt->execute();
    $stylists = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // --- Danh sách giờ ---
    $slot_minutes = 15;
    $start_hour = 9;
    $end_hour = 18;
    $hours = range($start_hour, $end_hour);

    // --- Khi bấm "Lưu & Quay lại" ---
    if ($nv_Request->isset_request('save_step3', 'post')) {
        $stylist_id = $nv_Request->get_int('stylist_id', 'post', 0);
        $selected_time = $nv_Request->get_title('selected_time', 'post', '');
        $selected_date = $nv_Request->get_title('selected_date', 'post', '');

        if ($stylist_id > 0 && !empty($selected_time) && !empty($selected_date)) {
            $stylist_name = $db->query("SELECT name FROM " . NV_PREFIXLANG . "_smartscheduler_stylists WHERE id=" . $stylist_id)->fetchColumn();

            $_SESSION['smartscheduler_temp']['stylist_id'] = $stylist_id;
            $_SESSION['smartscheduler_temp']['stylist_name'] = $stylist_name;
            $_SESSION['smartscheduler_temp']['selected_time'] = $selected_time;
            $_SESSION['smartscheduler_temp']['selected_date'] = $selected_date;
        }

        // Quay lại main
        header("Location: " . NV_BASE_SITEURL . "index.php?" . NV_NAME_VARIABLE . "=" . $module_name . "&op=main");
        exit();
    }

    // --- Load giao diện ---
    $xtpl = new XTemplate("step3.tpl", NV_ROOTDIR . "/themes/" . $module_info['template'] . "/modules/" . $module_file);
    $xtpl->assign('SLOT_MINUTES', $slot_minutes);

    if (!empty($stylists)) {
        foreach ($stylists as $sty) {
            $sty['ACTIVE_TEXT'] = $sty['is_active'] ? 'Đang hoạt động' : 'Tạm nghỉ';
            $xtpl->assign('STYLIST', $sty);
            $xtpl->parse('main.stylist');
        }
    } else {
        $xtpl->parse('main.no_stylist');
    }

    foreach ($hours as $hour) {
        $xtpl->assign('HOUR', [
            'label' => sprintf('%02d:00', $hour),
            'hour' => $hour
        ]);
        $xtpl->parse('main.hour');
    }

    $xtpl->parse('main');
    $contents = $xtpl->text('main');

    include NV_ROOTDIR . "/includes/header.php";
    echo nv_site_theme($contents);
    include NV_ROOTDIR . "/includes/footer.php";

} catch (Exception $e) {
    echo '<pre style="color:red;">Lỗi step3.php: ' . $e->getMessage() . '</pre>';
}
?>
