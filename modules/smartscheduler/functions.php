<?php

/**
 * @Project Module Nukeviet 4.x
 * @Author DuongPhung (phungdt@vinades.vn)
 * @copyright 2025 VINADES.,JSC. All rights reserved
 * @License GNU/GPL version 2 or any later version
 * @createdate Wed Oct 01 2025 05:29:00 GMT
 */
 
if (!defined('NV_SYSTEM'))
    die('Stop!!!');
 
define('NV_IS_MOD_SMARTSCHEDULER', true);

$sql = "SELECT id, title FROM " . NV_PREFIXLANG . "_smartscheduler_province ORDER BY title ASC";
$province_list = $nv_Cache->db($sql, 'id', 'province_smartscheduler');