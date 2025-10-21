<?php
 
/**
 * @Project Module Nukeviet 4.x
 * @Author DuongPhung (phungdt@vinades.vn)
 * @copyright 2025 VINADES.,JSC. All rights reserved
 * @License GNU/GPL version 2 or any later version
 * @createdate Wed Oct 01 2025 05:29:00 GMT
 */
 
 
if (!defined('NV_ADMIN'))
    die('Stop!!!');

$submenu['provinces'] = $lang_module['provinces'];
$submenu['timeslots'] = $lang_module['timeslot_manager'];
$submenu['locations'] = $lang_module['locations'];
$submenu['stylists'] = $lang_module['stylists'];
$submenu['services'] = $lang_module['services'];
$submenu['main'] = $lang_module['main'];

$allow_func[] = 'locations';
$allow_func[] = 'provinces';
$allow_func[] = 'stylists';
$allow_func[] = 'services';
$allow_func[] = 'main';
$allow_func[] = 'timeslots';


