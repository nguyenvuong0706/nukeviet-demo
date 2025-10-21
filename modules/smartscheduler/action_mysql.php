<?php
if (!defined('NV_IS_FILE_MODULES')) exit('Stop!!!');

$sql_drop_module = [];

/* Xoá theo thứ tự an toàn */
$sql_drop_module[] = "DROP TABLE IF EXISTS " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_appointments";
$sql_drop_module[] = "DROP TABLE IF EXISTS " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_stylists";
$sql_drop_module[] = "DROP TABLE IF EXISTS " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_services";
$sql_drop_module[] = "DROP TABLE IF EXISTS " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_customers";
$sql_drop_module[] = "DROP TABLE IF EXISTS " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_locations";
$sql_drop_module[] = "DROP TABLE IF EXISTS " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_province";
$sql_drop_module[] = "DROP TABLE IF EXISTS " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_timeslots";

$sql_create_module = $sql_drop_module;

/* PROVINCE */
$sql_create_module[] = "CREATE TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_province (
  id MEDIUMINT(8) UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(200) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT 'Tên tỉnh/TP',
  alias VARCHAR(200) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  weight SMALLINT(5) UNSIGNED NOT NULL DEFAULT 0,
  status TINYINT(1) UNSIGNED NOT NULL DEFAULT 1,
  num_locations INT(11) UNSIGNED NOT NULL DEFAULT 0,
  last_time INT(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY alias (alias),
  KEY last_time (last_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

/* TIMESLOTS */
$sql_create_module[] = "CREATE TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_timeslots (
  id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  weight SMALLINT(5) UNSIGNED NOT NULL DEFAULT 0,
  slot_minutes SMALLINT(6) UNSIGNED NOT NULL,
  status TINYINT(1) UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  UNIQUE KEY slot_minutes (slot_minutes),
  KEY status (status),
  KEY weight (weight)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='List of slot minute steps'";

/* LOCATIONS */
$sql_create_module[] = "CREATE TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_locations (
  id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  address VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  open_hour TINYINT(4) UNSIGNED NOT NULL DEFAULT 8,
  close_hour TINYINT(4) UNSIGNED NOT NULL DEFAULT 21,
  slot_minutes SMALLINT(6) UNSIGNED NOT NULL DEFAULT 30,
  id_province MEDIUMINT(8) UNSIGNED NOT NULL DEFAULT 0,
  weight SMALLINT(5) UNSIGNED NOT NULL DEFAULT 0,
  status TINYINT(1) UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  KEY name (name),
  KEY id_province (id_province)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Danh sách chi nhánh'";

/* SERVICES (thêm status cho tiện lọc nếu cần) */
$sql_create_module[] = "CREATE TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_services (
  id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  weight SMALLINT(5) UNSIGNED NOT NULL DEFAULT 0,
  name VARCHAR(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  price INT(11) UNSIGNED NOT NULL DEFAULT 0,
  duration_min SMALLINT(6) UNSIGNED NOT NULL DEFAULT 30,
  status TINYINT(1) UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  KEY name (name),
  KEY price (price),
  KEY status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Danh mục dịch vụ'";

/* STYLISTS */
$sql_create_module[] = "CREATE TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_stylists (
  id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  weight SMALLINT(5) UNSIGNED NOT NULL DEFAULT 0,
  location_id INT(11) UNSIGNED NOT NULL,
  name VARCHAR(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  skill_level ENUM('junior','senior','master') NOT NULL DEFAULT 'junior',
  is_active TINYINT(1) UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  KEY location_id (location_id),
  KEY name (name),
  KEY is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Danh sách nhân viên'";

/* CUSTOMERS (unique tuỳ chọn) */
$sql_create_module[] = "CREATE TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_customers (
  id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  weight SMALLINT(5) UNSIGNED NOT NULL DEFAULT 0,
  full_name VARCHAR(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  phone VARCHAR(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  email VARCHAR(120) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  PRIMARY KEY (id),
  KEY phone (phone),
  KEY email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Khách hàng'";

/* APPOINTMENTS (status TINYINT 0/1/2, FK đầy đủ) */
$sql_create_module[] = "CREATE TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_appointments (
  id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  customer_name VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  weight SMALLINT(5) UNSIGNED NOT NULL DEFAULT 0,
  location_id INT(11) UNSIGNED NOT NULL,
  service_id INT(11) UNSIGNED NOT NULL,
  stylist_id INT(11) UNSIGNED NOT NULL,
  customer_id INT(11) UNSIGNED NOT NULL,
  date DATE NOT NULL,
  time TIME NOT NULL,
  end_time TIME NOT NULL,
  date_time INT(11) UNSIGNED NOT NULL DEFAULT 0,
  status TINYINT(1) UNSIGNED NOT NULL DEFAULT 0 COMMENT '0=Booked,1=Done,2=Cancelled',
  note VARCHAR(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY location_id (location_id),
  KEY service_id (service_id),
  KEY stylist_id (stylist_id),
  KEY customer_id (customer_id),
  KEY date (date),
  KEY status (status),
  UNIQUE KEY uniq_stylist_start (stylist_id, date, time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Lịch hẹn'";

/* ====== Seed data ====== */

/* Province (ví dụ rút gọn, có thể giữ danh sách dài của bạn) */
$sql_create_module[] = "INSERT INTO " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_province
  (id, title, alias, weight, status, num_locations, last_time) VALUES
  (1,  'Thành phố Hồ Chí Minh', 'ho-chi-minh', 1, 1, 3, UNIX_TIMESTAMP()),
  (2,  'Thành phố Hà Nội', 'ha-noi', 2, 1, 2, UNIX_TIMESTAMP()),
  (3,  'Thành phố Đà Nẵng', 'da-nang', 3, 1, 1, UNIX_TIMESTAMP()),
  (4,  'Thành phố Hải Phòng', 'hai-phong', 4, 1, 0, UNIX_TIMESTAMP()),
  (5,  'Thành phố Cần Thơ', 'can-tho', 5, 1, 0, UNIX_TIMESTAMP()),
  (6,  'Tỉnh Huế', 'hue', 6, 1, 0, UNIX_TIMESTAMP()),
  (7,  'Tỉnh Lai Châu', 'lai-chau', 7, 1, 0, UNIX_TIMESTAMP()),
  (8,  'Tỉnh Điện Biên', 'dien-bien', 8, 1, 0, UNIX_TIMESTAMP()),
  (9,  'Tỉnh Sơn La', 'son-la', 9, 1, 0, UNIX_TIMESTAMP()),
  (10, 'Tỉnh Lạng Sơn', 'lang-son', 10, 1, 0, UNIX_TIMESTAMP()),
  (11, 'Tỉnh Quảng Ninh', 'quang-ninh', 11, 1, 0, UNIX_TIMESTAMP()),
  (12, 'Tỉnh Thanh Hoá', 'thanh-hoa', 12, 1, 0, UNIX_TIMESTAMP()),
  (13, 'Tỉnh Nghệ An', 'nghe-an', 13, 1, 0, UNIX_TIMESTAMP()),
  (14, 'Tỉnh Hà Tĩnh', 'ha-tinh', 14, 1, 0, UNIX_TIMESTAMP()),
  (15, 'Tỉnh Cao Bằng', 'cao-bang', 15, 1, 0, UNIX_TIMESTAMP()),
  (16, 'Tỉnh Tuyên Quang', 'tuyen-quang', 16, 1, 0, UNIX_TIMESTAMP()),
  (17, 'Tỉnh Lào Cai', 'lao-cai', 17, 1, 0, UNIX_TIMESTAMP()),
  (18, 'Tỉnh Thái Nguyên', 'thai-nguyen', 18, 1, 0, UNIX_TIMESTAMP()),
  (19, 'Tỉnh Phú Thọ', 'phu-tho', 19, 1, 0, UNIX_TIMESTAMP()),
  (20, 'Tỉnh Bắc Ninh', 'bac-ninh', 20, 1, 0, UNIX_TIMESTAMP()),
  (21, 'Tỉnh Hưng Yên', 'hung-yen', 21, 1, 0, UNIX_TIMESTAMP()),
  (22, 'Tỉnh Ninh Bình', 'ninh-binh', 22, 1, 0, UNIX_TIMESTAMP()),
  (23, 'Tỉnh Quảng Trị', 'quang-tri', 23, 1, 0, UNIX_TIMESTAMP()),
  (24, 'Tỉnh Quảng Ngãi', 'quang-ngai', 24, 1, 0, UNIX_TIMESTAMP()),
  (25, 'Tỉnh Gia Lai', 'gia-lai', 25, 1, 0, UNIX_TIMESTAMP()),
  (26, 'Tỉnh Khánh Hoà', 'khanh-hoa', 26, 1, 0, UNIX_TIMESTAMP()),
  (27, 'Tỉnh Lâm Đồng', 'lam-dong', 27, 1, 0, UNIX_TIMESTAMP()),
  (28, 'Tỉnh Đắk Lắk', 'dak-lak', 28, 1, 0, UNIX_TIMESTAMP()),
  (29, 'Tỉnh Đồng Nai', 'dong-nai', 29, 1, 0, UNIX_TIMESTAMP()),
  (30, 'Tỉnh Tây Ninh', 'tay-ninh', 30, 1, 0, UNIX_TIMESTAMP()),
  (31, 'Tỉnh Vĩnh Long', 'vinh-long', 31, 1, 0, UNIX_TIMESTAMP()),
  (32, 'Tỉnh Đồng Tháp', 'dong-thap', 32, 1, 0, UNIX_TIMESTAMP()),
  (33, 'Tỉnh Cà Mau', 'ca-mau', 33, 1, 0, UNIX_TIMESTAMP()),
  (34, 'Tỉnh An Giang', 'an-giang', 34, 1, 0, UNIX_TIMESTAMP());";

/* Timeslots */
$sql_create_module[] = "INSERT INTO " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_timeslots (weight, slot_minutes, status) VALUES
(1,5,1),(2,10,1),(3,15,1),(4,20,1),(5,30,1),(6,45,1),(7,60,1)";

/* Locations (id sẽ là 1..6 theo thứ tự chèn) */
$sql_create_module[] = "INSERT INTO " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_locations
(weight, name, address, open_hour, close_hour, slot_minutes, id_province, status) VALUES
(1,'Glow Hair Studio','12 Nguyễn Trãi, Q.1',9,21,30,1,1),
(2,'Style & Cut Salon','45 Trần Hưng Đạo, Q.5',10,22,30,1,1),
(3,'Hanoi Hair Lounge','78 Phố Huế, Q.Hai Bà Trưng',9,20,30,2,1),
(4,'Skyline Salon','150 Lê Duẩn, Q.Hoàn Kiếm',10,21,30,2,1),
(5,'Lumi Spa & Hair','88 Lý Thường Kiệt, Q.10',8,20,30,1,1),
(6,'Urban Barber','25 Trần Phú, Q.Hải Châu',9,19,20,3,1)";

/* Services (id 1..5) */
$sql_create_module[] = "INSERT INTO " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_services
(name, price, duration_min, status) VALUES
('Cắt tóc nữ',200000,45,1),
('Uốn lạnh',900000,120,1),
('Nhuộm phủ bóng',700000,90,1),
('Gội & sấy',80000,30,1),
('Cắt tóc nam',120000,30,1)";

/* Customers (id 1..4) */
$sql_create_module[] = "INSERT INTO " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_customers
(full_name, phone, email) VALUES
('Nguyễn Minh Anh','0909000111','anh.nguyen@example.com'),
('Trần Thuỳ Linh','0902333444','linh.tran@example.com'),
('Phạm Quốc Huy','0911777888','huy.pham@example.com'),
('Lê Hoàng','0933555666','hoang.le@example.com')";

/* Stylists (chú ý location_id khớp location đang có)  id 1..5 */
$sql_create_module[] = "INSERT INTO " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_stylists
(location_id, name, skill_level, is_active) VALUES
(1,'Thảo Phạm','master',1),
(1,'Lan Hương','senior',1),
(2,'Đức Long','senior',1),
(2,'Hà Mi','junior',1),
(3,'Tuấn Barber','master',1)";

/* Appointments (status: 0=booked,1=done,2=cancelled) — liên kết chuẩn FK */
$sql_create_module[] = "INSERT INTO " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_appointments
(location_id, service_id, stylist_id, customer_id, customer_name, date, time, end_time, status, note, weight, date_time) VALUES
(1, 1, 1, 1, 'Nguyễn Minh Anh', '2025-10-05', '10:00:00', '10:45:00', 0, 'Cắt tóc nữ', 1, UNIX_TIMESTAMP('2025-10-05 10:00:00')),
(1, 2, 2, 2, 'Trần Thuỳ Linh',  '2025-10-05', '11:00:00', '12:30:00', 1, 'Nhuộm nâu lạnh', 2, UNIX_TIMESTAMP('2025-10-05 11:00:00')),
(2, 3, 3, 3, 'Phạm Quốc Huy',   '2025-10-06', '10:00:00', '10:30:00', 0, 'Gội & sấy nhanh', 3, UNIX_TIMESTAMP('2025-10-06 10:00:00')),
(2, 4, 4, 1, 'Nguyễn Minh Anh', '2025-10-06', '14:00:00', '16:00:00', 2, 'Khách bận', 4, UNIX_TIMESTAMP('2025-10-06 14:00:00'))";

/* ====== FOREIGN KEYS (đặt sau khi đã tạo & seed để đảm bảo tồn tại) ====== */
$sql_create_module[] = "ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_locations
  ADD CONSTRAINT fk_locations_province
  FOREIGN KEY (id_province)
  REFERENCES " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_province (id)
  ON UPDATE CASCADE ON DELETE RESTRICT";

$sql_create_module[] = "ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_stylists
  ADD CONSTRAINT fk_stylists_location
  FOREIGN KEY (location_id)
  REFERENCES " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_locations (id)
  ON UPDATE CASCADE ON DELETE RESTRICT";

$sql_create_module[] = "ALTER TABLE " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_appointments
  ADD CONSTRAINT fk_appt_location
    FOREIGN KEY (location_id) REFERENCES " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_locations (id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
  ADD CONSTRAINT fk_appt_service
    FOREIGN KEY (service_id)  REFERENCES " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_services (id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
  ADD CONSTRAINT fk_appt_stylist
    FOREIGN KEY (stylist_id)  REFERENCES " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_stylists (id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
  ADD CONSTRAINT fk_appt_customer
    FOREIGN KEY (customer_id) REFERENCES " . $db_config['prefix'] . "_" . $lang . "_" . $module_data . "_customers (id)
      ON UPDATE CASCADE ON DELETE RESTRICT";
