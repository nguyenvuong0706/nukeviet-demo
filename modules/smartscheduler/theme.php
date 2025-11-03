<?php

/**
 * @Project Module Nukeviet 4.x
 * @Author DuongPhung (phungdt@vinades.vn)
 * @copyright 2025 VINADES.,JSC. All rights reserved
 * @License GNU/GPL version 2 or any later version
 * @createdate Wed Oct 01 2025 05:29:00 GMT
 */
 
if (!defined('NV_IS_MOD_SMARTSCHEDULER'))
    die('Stop!!!');

/**
 * Render màn hình chính SmartScheduler
 *
 * @param array $module_info
 * @param array $lang_module
 * @param array $configMods
 * @param array $data  gồm: links, salon, service, stylist, has_*, notice, notice_type
 * @return string
 */
function nv_theme_smartscheduler($data)
{
    global $module_info, $lang_module, $configMods;
    $tpl_path = NV_ROOTDIR . '/themes/' . $module_info['template'] . '/modules/' . $module_info['module_theme'];
    $xtpl = new XTemplate('main.tpl', $tpl_path);

    // Assign dùng chung
    $xtpl->assign('LANG', $lang_module);
    $xtpl->assign('NV_BASE_SITEURL', NV_BASE_SITEURL);
    $xtpl->assign('MODULECONFIG', $configMods);
    $xtpl->assign('TEMPLATE', $module_info['template']);
    $xtpl->assign('MODULE_THEME', $module_info['module_theme']);

    // Link điều hướng
    if (!empty($data['links'])) {
        $xtpl->assign('LINK', $data['links']);
    }

    // ====== STEP 1 ======
    if (!empty($data['has_salon']) && !empty($data['salon'])) {
        $xtpl->assign('SALON', $data['salon']);
        $xtpl->parse('main.step1_has_salon');
    } else {
        $xtpl->parse('main.step1_no_salon');
    }

    // ====== STEP 2 ======
    if (!empty($data['has_salon']) && !empty($data['has_service']) && !empty($data['service'])) {
        $xtpl->assign('SERVICE', $data['service']);
        $xtpl->parse('main.step2_active');
    } elseif (!empty($data['has_salon'])) {
        $xtpl->parse('main.step2_ready');  
    } else {
        $xtpl->parse('main.step2_locked'); 
    }
    // ====== STEP 3 ======
    if (!empty($data['has_service']) && !empty($data['has_stylist']) && !empty($data['stylist'])) {
        $xtpl->assign('STYLIST', $data['stylist']);
        $xtpl->parse('main.step3_active'); 
    } elseif (!empty($data['has_service'])) {
        $xtpl->parse('main.step3_ready'); 
    } else {
        $xtpl->parse('main.step3_locked'); 
    }

    if (!empty($data['has_salon']) && !empty($data['has_service']) && !empty($data['has_stylist'])) {
        $xtpl->parse('main.cta_enabled');
    } else {
        $xtpl->parse('main.cta_disabled'); 
    }

    if (!empty($data['notice_type']) && !empty($data['notice'])) {
        $xtpl->assign('NOTICE', $data['notice']);
        if ($data['notice_type'] === 'success') {
            $xtpl->parse('main.notice_success');
        } elseif ($data['notice_type'] === 'error') {
            $xtpl->parse('main.notice_error');
        }
    }
    $xtpl->parse('main');
    return $xtpl->text('main');
}