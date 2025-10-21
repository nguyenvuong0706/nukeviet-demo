<?php
if (!defined('NV_IS_MOD_SMARTSCHEDULER'))
    die('Stop!!!');
if (!session_id())
    session_start();

global $db, $module_name, $module_info, $module_file, $nv_Request, $lang_module;

try {
    // --- Đồng bộ dữ liệu từ session 'appointment' sang 'smartscheduler_temp'
    if (isset($_SESSION['appointment']['full_name']) && isset($_SESSION['appointment']['date'])) {
        $_SESSION['smartscheduler_temp']['full_name'] = $_SESSION['appointment']['full_name'];
        $_SESSION['smartscheduler_temp']['date'] = $_SESSION['appointment']['date'];
    }

    // --- Kiểm tra dữ liệu cần thiết ---
    if (
        empty($_SESSION['smartscheduler_temp']['branch_id']) ||
        empty($_SESSION['smartscheduler_temp']['service_id']) ||
        empty($_SESSION['smartscheduler_temp']['full_name']) ||
        empty($_SESSION['smartscheduler_temp']['date'])
    ) {
        throw new Exception('Thiếu thông tin tên hoặc ngày đặt. Vui lòng quay lại bước đầu.');
    }

    $branch_id = (int) $_SESSION['smartscheduler_temp']['branch_id'];
    $service_id = (int) $_SESSION['smartscheduler_temp']['service_id'];
    $customer_id = 1; // gán mặc định tạm thời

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

    // --- Tạo danh sách giờ ---
    $start_hour = 9;
    $end_hour = 18;
    $slot_minutes = 15;
    $hours = [];
    for ($h = $start_hour; $h <= $end_hour; $h++) {
        $hours[] = $h;
    }

    // --- Khi user bấm gửi ---
    if ($nv_Request->isset_request('submit_step3', 'post')) {
        $stylist_id = $nv_Request->get_int('stylist_id', 'post', 0);
        $selected_time = $nv_Request->get_title('selected_time', 'post', '');

        if ($stylist_id <= 0) {
            throw new Exception('Vui lòng chọn stylist.');
        }
        if (empty($selected_time)) {
            throw new Exception('Vui lòng chọn khung giờ.');
        }

        // ✅ Lấy dữ liệu từ session
        $customer_name = trim($_SESSION['smartscheduler_temp']['full_name']);
        $appointment_date = trim($_SESSION['smartscheduler_temp']['date']);

        // --- Lấy thời lượng dịch vụ (ví dụ cột duration trong bảng services) ---
        $sql = "SELECT duration_min FROM " . NV_PREFIXLANG . "_" . $modData . "_services WHERE id = :service_id";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':service_id', $service_id, PDO::PARAM_INT);
        $stmt->execute();
        $service = $stmt->fetch(PDO::FETCH_ASSOC);

        // Nếu không có duration, mặc định là 30 phút
        $duration = !empty($service['duration_min']) ? intval($service['duration_min']) : 30;

        // --- Tính end_time ---
        $start_time = DateTime::createFromFormat('H:i', $selected_time);
        $start_time->modify("+{$duration} minutes");
        $end_time = $start_time->format('H:i:s');


        // ✅ Ghi vào bảng appointments
        $sql = "INSERT INTO " . NV_PREFIXLANG . "_" . $modData . "_appointments
        (customer_name, customer_id, location_id, service_id, stylist_id, date, time, end_time, created_at)
        VALUES (:customer_name, :customer_id, :location_id, :service_id, :stylist_id, :date, :time, :end_time, NOW())";

        $stmt = $db->prepare($sql);
        $stmt->bindValue(':customer_name', $customer_name, PDO::PARAM_STR);
        $stmt->bindValue(':customer_id', $customer_id, PDO::PARAM_INT);
        $stmt->bindValue(':location_id', $branch_id, PDO::PARAM_INT);
        $stmt->bindValue(':service_id', $service_id, PDO::PARAM_INT);
        $stmt->bindValue(':stylist_id', $stylist_id, PDO::PARAM_INT);
        $stmt->bindValue(':date', $appointment_date, PDO::PARAM_STR);
        $stmt->bindValue(':time', $selected_time, PDO::PARAM_STR);
        $stmt->bindValue(':end_time', $end_time, PDO::PARAM_STR);
        $stmt->execute();


        // ✅ Xóa session sau khi lưu
        unset($_SESSION['smartscheduler_temp']);

        header("Location: " . NV_BASE_SITEURL . "index.php?" . NV_NAME_VARIABLE . "=" . $module_name . "&op=done");
        exit();
    }

    // --- Load giao diện ---
    $xtpl = new XTemplate('step3.tpl', NV_ROOTDIR . '/themes/' . $module_info['template'] . '/modules/' . $module_file);
    $xtpl->assign('SLOT_MINUTES', $slot_minutes);

    // ✅ Gán FULL_NAME và DATE ra giao diện (nếu có)
    $xtpl->assign('FULL_NAME', $_SESSION['smartscheduler_temp']['full_name']);
    $xtpl->assign('DATE', $_SESSION['smartscheduler_temp']['date']);

    // --- Stylist ---
    if (!empty($stylists)) {
        foreach ($stylists as $sty) {
            $sty['ACTIVE_TEXT'] = ($sty['is_active'] ? 'Đang hoạt động' : 'Tạm nghỉ');
            $xtpl->assign('STYLIST', $sty);
            $xtpl->parse('main.stylist');
        }
    } else {
        $xtpl->parse('main.no_stylist');
    }

    // --- Khung giờ ---
    foreach ($hours as $hour) {
        $xtpl->assign('HOUR', [
            'label' => sprintf('%02d:00', $hour),
            'hour' => $hour
        ]);
        $xtpl->parse('main.hour');
    }

    $xtpl->parse('main');
    $contents = $xtpl->text('main');

    include NV_ROOTDIR . '/includes/header.php';
    echo nv_site_theme($contents);
    include NV_ROOTDIR . '/includes/footer.php';

} catch (Exception $e) {
    http_response_code(500);
    echo '<pre style="color:darkred;font-family:monospace;">';
    echo "ERROR in step3.php:\n";
    echo $e->getMessage() . "\n\n";
    echo "Trace:\n" . $e->getTraceAsString();
    echo '</pre>';
    exit();
}
