<?php

if (!defined('NV_IS_MOD_SMARTSCHEDULER')) {
    die('Stop!!!');
}

// Hiển thị lỗi tạm thời (chỉ bật khi debug)
error_reporting(E_ALL);
@ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

global $db, $module_name, $module_info, $module_file, $lang_module;

// Đảm bảo có biến theme/module
if (!isset($module_info['template']) || !isset($module_file)) {
    echo '<pre style="color:red">Thiếu biến $module_info[template] hoặc $module_file. Kiểm tra bootstrap module.</pre>';
    exit;
}

// Khởi tạo template
$xtpl_path = NV_ROOTDIR . "/themes/" . $module_info['template'] . "/modules/" . $module_file;
$xtpl = new XTemplate("main.tpl", $xtpl_path);

// Gán biến cho template
$xtpl->assign('LANG', $lang_module);
$xtpl->assign('NV_BASE_SITEURL', NV_BASE_SITEURL);
$xtpl->assign('MODULECONFIG', isset($configMods) ? $configMods : []);
$xtpl->assign('TEMPLATE', $module_info['template']);
$xtpl->assign('MODULE_THEME', isset($module_info['module_theme']) ? $module_info['module_theme'] : 'default');

$op = isset($_GET['op']) ? $_GET['op'] : 'step0';

// Đảm bảo session mảng tồn tại
if (!isset($_SESSION['appointment']) || !is_array($_SESSION['appointment'])) {
    $_SESSION['appointment'] = array();
}

// Xử lý POST theo từng step
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    switch ($op) {

        case 'step0':
            $full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
            $date = isset($_POST['date']) ? trim($_POST['date']) : '';

            if ($full_name != '') {
                $_SESSION['appointment']['full_name'] = $full_name;
            }
            if ($date != '') {
                $_SESSION['appointment']['date'] = $date;
            }

            header("Location: " . NV_BASE_SITEURL . "index.php?" . NV_NAME_VARIABLE . "=" . $module_name . "&op=step1");
            exit;
        break;

        case 'step1':
            $province_id = isset($_POST['province']) ? $_POST['province'] : '';
            if ($province_id != '') {
                $_SESSION['appointment']['province_id'] = (int)$province_id;
            }
            header("Location: " . NV_BASE_SITEURL . "index.php?" . NV_NAME_VARIABLE . "=" . $module_name . "&op=step2");
            exit;
        break;

        case 'step2':
            $branch_id = isset($_POST['branch']) ? $_POST['branch'] : '';
            if ($branch_id != '') {
                $_SESSION['appointment']['branch_id'] = (int)$branch_id;
            }
            header("Location: " . NV_BASE_SITEURL . "index.php?" . NV_NAME_VARIABLE . "=" . $module_name . "&op=step3");
            exit;
        break;

        case 'step3':
            $data = isset($_SESSION['appointment']) ? $_SESSION['appointment'] : array();

            $time = isset($_POST['time']) ? trim($_POST['time']) : '';
            $service_id = isset($_POST['service_id']) ? intval($_POST['service_id']) : 0;

            if (!empty($data['full_name']) && !empty($data['date']) && $time != '') {
                $location_id = isset($data['branch_id']) ? intval($data['branch_id']) : 0;

                $modData = isset($module_info['module_data']) ? $module_info['module_data'] : (isset($module_data) ? $module_data : '');
                $tbl = NV_PREFIXLANG . '_' . $modData . '_appointments';

                $sql = "INSERT INTO {$tbl}
                        (customer_name, date, time, location_id, service_id, created_at)
                        VALUES (:name, :date, :time, :location_id, :service_id, NOW())";

                $stmt = $db->prepare($sql);
                $stmt->bindValue(':name', $data['full_name'], PDO::PARAM_STR);
                $stmt->bindValue(':date', $data['date'], PDO::PARAM_STR);
                $stmt->bindValue(':time', $time, PDO::PARAM_STR);
                $stmt->bindValue(':location_id', $location_id, PDO::PARAM_INT);
                $stmt->bindValue(':service_id', $service_id, PDO::PARAM_INT);
                $stmt->execute();

                unset($_SESSION['appointment']);
            }

            header("Location: " . NV_BASE_SITEURL . "index.php?" . NV_NAME_VARIABLE . "=" . $module_name . "&op=step3_done");
            exit;
        break;
    }
}

// Gán lại giá trị session cho form
$xtpl->assign('FULL_NAME', isset($_SESSION['appointment']['full_name']) ? htmlspecialchars($_SESSION['appointment']['full_name'], ENT_QUOTES) : '');
$xtpl->assign('DATE', isset($_SESSION['appointment']['date']) ? htmlspecialchars($_SESSION['appointment']['date'], ENT_QUOTES) : '');

// Lấy danh sách tỉnh
if (!isset($province_list) || !is_array($province_list)) {
    $province_list = array();
    try {
        $sql = "SELECT id, title FROM " . NV_PREFIXLANG . "_smartscheduler_province WHERE status=1 ORDER BY weight ASC";
        $result = $db->query($sql);
        while ($row = $result->fetch()) {
            $province_list[] = $row;
        }
    } catch (Exception $e) {
        // bỏ qua nếu lỗi
    }
}

foreach ($province_list as $t) {
    $xtpl->assign('PROVINCE', array(
        'id' => $t['id'],
        'title' => $t['title']
    ));
    $xtpl->parse('main.province');
}

$xtpl->parse('main');
$contents = $xtpl->text("main");

include NV_ROOTDIR . "/includes/header.php";
echo nv_site_theme($contents);
include NV_ROOTDIR . "/includes/footer.php";
