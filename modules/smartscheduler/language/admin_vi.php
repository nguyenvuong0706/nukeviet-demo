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
 
$lang_translator['author'] = 'DuongPhung (phungdt@vinades.vn)';
$lang_translator['createdate'] = '01/10/2025, 05:29';
$lang_translator['copyright'] = '@Copyright (C) 2025 VINADES.,JSC. All rights reserved';
$lang_translator['info'] = '';
$lang_translator['langtype'] = 'lang_module';

/* Mục lục chính (đã có một phần trong file của bạn) */
$lang_module['main'] = 'Quản lý lịch hẹn';
$lang_module['services'] = 'Quản lý dịch vụ';
$lang_module['stylists'] = 'Quản lý nhân viên';
$lang_module['locations'] = 'Quản lý chi nhánh';
$lang_module['provinces'] = 'Quản lý tỉnh/thành phố';
/* Provinces */
$lang_module['province_manager'] = 'Quản lý tỉnh/thành phố';
$lang_module['province_add'] = 'Thêm tỉnh/thành phố';
$lang_module['province_edit'] = 'Sửa tỉnh/thành phố';
$lang_module['province_error_title'] = 'Vui lòng nhập tên tỉnh/thành phố';
$lang_module['province_error_exists'] = 'Liên kết tĩnh (alias) đã tồn tại';
$lang_module['province_select'] = '— Chọn tỉnh/thành phố —';

/* Locations */
$lang_module['location_manager'] = 'Quản lý chi nhánh';
$lang_module['location_add'] = 'Thêm chi nhánh';
$lang_module['location_edit'] = 'Sửa chi nhánh';
$lang_module['location_error_name'] = 'Vui lòng nhập tên chi nhánh';
$lang_module['location_error_open'] = 'Giờ mở cửa không hợp lệ (0–23)';
$lang_module['location_error_close'] = 'Giờ đóng cửa không hợp lệ (0–23)';
$lang_module['location_error_time_range'] = 'Giờ mở cửa phải nhỏ hơn giờ đóng cửa';

/* Nhãn chung tái sử dụng (nếu chưa có trong GLANG) */
$lang_module['order'] = 'Thứ tự';
$lang_module['title'] = 'Tiêu đề';
$lang_module['alias'] = 'Liên kết tĩnh';
$lang_module['status'] = 'Hoạt động';
$lang_module['function'] = 'Chức năng';
$lang_module['is_required'] = 'Là thông tin bắt buộc';
$lang_module['location_name'] = 'Tên chi nhánh';
$lang_module['address'] = 'Địa chỉ';
$lang_module['province'] = 'Tỉnh/Thành phố';
$lang_module['open_hour'] = 'Giờ mở cửa';
$lang_module['close_hour'] = 'Giờ đóng cửa';
$lang_module['slot_minutes'] = 'Bước thời gian (phút)';
$lang_module['open_close'] = 'Khung giờ';
$lang_module['status_active'] = 'Đang hoạt động';
$lang_module['status_inactive'] = 'Tạm dừng';

// (gợi ý thêm – nếu muốn đa ngữ cho các nút bulk)
$lang_module['select_all'] = 'Chọn tất cả';
$lang_module['unselect_all'] = 'Bỏ chọn';
$lang_module['bulk_delete_selected'] = 'Xóa đã chọn';
$lang_module['confirm_delete_one'] = 'Xóa stylist này?';
$lang_module['confirm_delete_bulk'] = 'Bạn chắc chắn muốn xóa %d stylist đã chọn?';
$lang_module['no_selection'] = 'Chưa chọn stylist nào!';
$lang_module['stylist_has_appointments'] = 'Stylist đang có lịch hẹn, không thể xóa';
$lang_module['stylist_not_found'] = 'Không tìm thấy stylist';
$lang_module['status_active'] = 'Đang hoạt động';
$lang_module['status_inactive'] = 'Tạm dừng';
$lang_module['stylist_not_found'] = 'Không tìm thấy stylist';
$lang_module['stylist_has_appointments'] = 'Stylist đang có lịch hẹn, không thể xóa';
$lang_module['no_ids_selected'] = 'Không có ID nào được chọn';
$lang_module['form_need_branch_and_name'] = 'Vui lòng nhập đủ Chi nhánh và Tên';
$lang_module['stylist_name_exists'] = 'Tên stylist đã tồn tại trong chi nhánh này';
$lang_module['status_active'] = 'Đang hoạt động';
$lang_module['status_inactive'] = 'Tạm dừng';

$lang_module['ui_select_all'] = 'Chọn tất cả';
$lang_module['ui_unselect_all'] = 'Bỏ chọn';
$lang_module['ui_delete_selected'] = 'Xóa đã chọn';
$lang_module['ui_confirm_delete_one'] = 'Xóa stylist này?';
$lang_module['ui_confirm_delete_bulk'] = 'Bạn chắc chắn muốn xóa %d stylist đã chọn?';
$lang_module['ui_none_selected'] = 'Chưa chọn stylist nào!';
$lang_module['stylist_not_found'] = 'Không tìm thấy stylist';
$lang_module['stylist_has_appointments'] = 'Stylist đang có lịch hẹn, không thể xóa';
$lang_module['no_ids_selected'] = 'Không có ID nào được chọn';
$lang_module['form_need_branch_and_name'] = 'Vui lòng nhập đủ Chi nhánh và Tên';
$lang_module['stylist_name_exists'] = 'Tên stylist đã tồn tại trong chi nhánh này';
$lang_module['status_active'] = 'Đang hoạt động';
$lang_module['status_inactive'] = 'Tạm dừng';

$lang_module['branch'] = 'Chi nhánh';
$lang_module['branch_lower'] = 'chi nhánh';
$lang_module['add_stylist'] = 'Thêm stylist';
$lang_module['edit_stylist'] = 'Sửa stylist';

$lang_module['ui_select_all'] = 'Chọn tất cả';
$lang_module['ui_unselect_all'] = 'Bỏ chọn';
$lang_module['ui_delete_selected'] = 'Xóa đã chọn';
$lang_module['ui_confirm_delete_one'] = 'Xóa stylist này?';
$lang_module['ui_confirm_delete_bulk'] = 'Bạn chắc chắn muốn xóa %d stylist đã chọn?';
$lang_module['ui_none_selected'] = 'Chưa chọn stylist nào!';
// Nhãn cột & filter chung
$lang_module['keywords'] = 'Từ khóa';
$lang_module['name']     = 'Tên';
$lang_module['status']   = 'Trạng thái';
$lang_module['function'] = 'Tác vụ';
$lang_module['all']      = 'Tất cả';
$lang_module['notfound'] = 'Không tìm thấy';
$lang_module['done']     = 'Hoàn tất';
$lang_module['search']   = 'Tìm kiếm';
$lang_module['save']     = 'Lưu thay đổi';

$lang_module['branch'] = 'Chi nhánh';
$lang_module['branch_lower'] = 'chi nhánh';

$lang_module['status_active']   = 'Đang hoạt động';
$lang_module['status_inactive'] = 'Tạm dừng';

$lang_module['ui_select_all'] = 'Chọn tất cả';
$lang_module['ui_unselect_all'] = 'Bỏ chọn';
$lang_module['ui_delete_selected'] = 'Xóa đã chọn';
$lang_module['ui_confirm_delete_one'] = 'Xóa stylist này?';
$lang_module['ui_confirm_delete_bulk'] = 'Bạn chắc chắn muốn xóa %d stylist đã chọn?';
$lang_module['ui_none_selected'] = 'Chưa chọn stylist nào!';

$lang_module['form_need_branch_and_name'] = 'Vui lòng nhập đủ Chi nhánh và Tên';
$lang_module['stylist_name_exists'] = 'Tên stylist đã tồn tại trong chi nhánh này';
$lang_module['stylist_has_appointments'] = 'Stylist đang có lịch hẹn, không thể xóa';
$lang_module['stylist_not_found'] = 'Không tìm thấy stylist';

$lang_module['timeslot_manager'] = 'Bước thời gian (phút)';
$lang_module['slot_minutes'] = 'Bước thời gian (phút)';
$lang_module['order'] = 'Thứ tự';
$lang_module['status'] = 'Trạng thái';
$lang_module['function'] = 'Chức năng';
$lang_module['confirm_delete'] = 'Bạn có chắc muốn xóa bản ghi này không?';
$lang_module['add'] = 'Thêm mới';

$lang_module['timeslot_error_minutes_range'] = 'Số phút phải nằm trong khoảng 5 đến 480.';
$lang_module['timeslot_error_minutes_step']  = 'Số phút phải là bội số của 5.';
$lang_module['timeslot_error_duplicate']     = 'Giá trị bước thời gian này đã tồn tại.';

/* Services (mới thêm) */
$lang_module['services_manager']        = 'Quản lý dịch vụ';
$lang_module['service_name']            = 'Tên dịch vụ';
$lang_module['price']                   = 'Giá';
$lang_module['duration_min']            = 'Thời lượng (phút)';
$lang_module['duration_help']           = 'Nhập thời lượng 5–480 phút, bội số của 5.';
$lang_module['service_add']             = 'Thêm dịch vụ';
$lang_module['service_edit']            = 'Sửa dịch vụ';

$lang_module['service_error_name']             = 'Vui lòng nhập tên dịch vụ.';
$lang_module['service_error_price']            = 'Giá phải lớn hơn hoặc bằng 0.';
$lang_module['service_error_duration_range']   = 'Thời lượng phải trong khoảng 5–480 phút.';
$lang_module['service_error_duration_step']    = 'Thời lượng phải là bội số của 5.';

/* Bulk actions (dùng chung locations/services) */
$lang_module['select_all']              = 'Chọn tất cả';
$lang_module['unselect_all']            = 'Bỏ chọn';
$lang_module['no_selected']             = 'Chưa chọn bản ghi nào!';
$lang_module['confirm_delete_selected'] = 'Bạn chắc chắn muốn xóa %d bản ghi đã chọn?';
$lang_module['deleted_n']               = 'Đã xóa: %d mục.';
$lang_module['blocked_ids']             = 'Bị chặn do còn lịch hẹn: %s';
$lang_module['notfound_ids']            = 'Không tìm thấy: %s';
$lang_module['appointments_manager'] = 'Quản lý lịch hẹn';
$lang_module['customer_name'] = 'Tên khách hàng';
$lang_module['customer_id'] = 'ID khách hàng';
$lang_module['customer_id_help'] = 'Có thể để 0 nếu chưa liên kết bảng khách hàng.';
$lang_module['date'] = 'Ngày';
$lang_module['time'] = 'Giờ bắt đầu';
$lang_module['end_time'] = 'Giờ kết thúc';
$lang_module['status'] = 'Trạng thái';
$lang_module['note'] = 'Ghi chú';
$lang_module['location'] = 'Chi nhánh';
$lang_module['service'] = 'Dịch vụ';
$lang_module['stylist'] = 'Stylist';
$lang_module['all'] = 'Tất cả';
$lang_module['select'] = 'Chọn';
$lang_module['from'] = 'Từ';
$lang_module['to'] = 'Đến';

$lang_module['appt_add'] = 'Thêm lịch hẹn';
$lang_module['appt_edit'] = 'Sửa lịch hẹn';
$lang_module['appt_error_customer_name'] = 'Vui lòng nhập tên khách hàng.';
$lang_module['appt_error_time_range'] = 'Giờ kết thúc phải lớn hơn giờ bắt đầu.';

$lang_module['appt_booked'] = 'Đã đặt';
$lang_module['appt_done'] = 'Hoàn tất';
$lang_module['appt_cancelled'] = 'Đã hủy';
