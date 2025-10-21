<?php
 
/**
 * @Project Module Nukeviet 4.x
 * @Author DuongPhung (phungdt@vinades.vn)
 * @copyright 2025 VINADES.,JSC. All rights reserved
 * @License GNU/GPL version 2 or any later version
 * @createdate Wed Oct 01 2025 05:29:00 GMT
 */
 
if (!defined('NV_ADMIN') or !defined('NV_MAINFILE'))
    die('Stop!!!');
 
$module_version = array(
    'name' => 'Đặt lịch hẹn', // Tieu de module
    'modfuncs' => 'main,step1,step2,step3', // Cac function co block
    'change_alias' => 'main,step1,step2,step3',
    'submenu' => 'main,step1,step2,step3',
    'is_sysmod' => 0, // 1:0 => Co phai la module he thong hay khong
    'virtual' => 1, // 1:0 => Co cho phep ao hao module hay khong
    'version' => '4.5.00', // Phien ban cua modle
    'date' => 'Wed Oct 01 2025 05:29:00 GMT', // Ngay phat hanh phien ban
    'author' => 'DuongPhung (phungdt@vinades.vn)', // Tac gia
    'note' => '', // Ghi chu
    'uploads_dir' => array(
        $module_name,
        $module_name . '/icons',
        $module_name . '/images',
        $module_name . '/smartscheduler'
    ),
    'files_dir' => array($module_name . '/smartscheduler')
);

$allow_func = array(
    'main',
    'step1',
    'step2',
    'step3'
);