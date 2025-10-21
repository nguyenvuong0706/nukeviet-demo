<?php

/**
 * NukeViet Content Management System
 * @version 4.x
 * @author VINADES.,JSC <contact@vinades.vn>
 * @copyright (C) 2009-2021 VINADES.,JSC. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/nukeviet The NukeViet CMS GitHub project
 */

if (!defined('NV_IS_MOD_DEMO')) {
    exit('Stop!!!');
}
function nv_demo_list($array_data )
{
    global $module_name, $lang_module, $lang_global, $module_info, $meta_property, $client_info, $page_config, $global_config;

    $xtpl = new XTemplate('main.tpl', NV_ROOTDIR . '/themes/' . $module_info['template'] . '/modules/' . $module_info['module_theme']);
    $xtpl->assign('LANG', $lang_module);
    $xtpl->assign('GLANG', $lang_global);
    if (!empty($array_data)) {
    foreach ($array_data as $value) {
        $value['birthday'] = nv_date('d/m/Y', $value['birthday']);
        $value['url_edit'] = nv_url_rewrite(NV_BASE_SITEURL . 'index.php?' . NV_NAME_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name . '&' . NV_OP_VARIABLE . '=add/' . change_alias($value['name']));
        $xtpl->assign('DATA', $value);
        $xtpl->parse('main.loop');
    }
}

    $xtpl->parse('main');
    return $xtpl->text('main');
}