<?php

/**
 * @Project Module Nukeviet 4.x
 * @Author NguyenVuong
 * @copyright 2025 VINADES.,JSC. All rights reserved
 * @License GNU/GPL version 2 or any later version
 * @createdate Wed Oct 01 2025 05:29:00 GMT
 */
 
if (!defined('NV_IS_MOD_DATLICHKHAM'))
    die('Stop!!!');

/**
 * Render màn hình chính SmartScheduler
 *
 * @param array $module_info
 * @param array $lang_module
 * @param array $configMods
 * @param array $data  gồm: links, clinic_branch, service, doctor, has_*, notice, notice_type
 * @return string
 */
function nv_theme_datlichkham($data)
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
    if (!empty($data['has_clinic_branch']) && !empty($data['clinic_branch'])) {
        $xtpl->assign('clinic_branch', $data['clinic_branch']);
        $xtpl->parse('main.step1_has_clinic_branch');
    } else {
        $xtpl->parse('main.step1_no_clinic_branch');
    }

    // ====== STEP 2 ======
    if (!empty($data['has_clinic_branch']) && !empty($data['has_service']) && !empty($data['service'])) {
        $xtpl->assign('SERVICE', $data['service']);
        $xtpl->parse('main.step2_active');
    } elseif (!empty($data['has_clinic_branch'])) {
        $xtpl->parse('main.step2_ready');  
    } else {
        $xtpl->parse('main.step2_locked'); 
    }
    // ====== STEP 3 ======
    if (!empty($data['has_service']) && !empty($data['has_doctor']) && !empty($data['doctor'])) {
        $xtpl->assign('DOCTOR', $data['doctor']);
        $xtpl->parse('main.step3_active'); 
    } elseif (!empty($data['has_service'])) {
        $xtpl->parse('main.step3_ready'); 
    } else {
        $xtpl->parse('main.step3_locked'); 
    }

    if (!empty($data['has_clinic_branch']) && !empty($data['has_service']) && !empty($data['has_doctor'])) {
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